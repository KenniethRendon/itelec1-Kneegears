<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /** Show the order form with every available menu item. */
    public function create()
    {
        $categories = Category::with(['menuItems' => fn ($query) => $query
            ->where('is_available', true)
            ->orderBy('name')])
            ->orderBy('name')
            ->get()
            ->filter(fn ($category) => $category->menuItems->isNotEmpty());

        return view('orders.create', compact('categories'));
    }

    /** Validate the form and save the order and its items in one transaction. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:100'],
            'pickup_time' => ['required', 'date', 'after:now'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:20'],
        ], [
            'pickup_time.after' => 'Pickup time must be in the future.',
            'items.*.integer' => 'Quantities must be whole numbers.',
            'items.*.min' => 'Quantities cannot be negative.',
            'items.*.max' => 'You can order at most 20 of one item.',
        ]);

        // Keep only the items the student actually wants (quantity above 0).
        $quantities = collect($data['items'])
            ->map(fn ($quantity) => (int) $quantity)
            ->filter(fn ($quantity) => $quantity > 0);

        if ($quantities->isEmpty()) {
            throw ValidationException::withMessages(['items' => 'Please choose at least one item.']);
        }

        // Prices always come from the database, never from the form.
        $menuItems = MenuItem::whereIn('id', $quantities->keys()->all())
            ->where('is_available', true)
            ->get()
            ->keyBy('id');

        if ($menuItems->count() !== $quantities->count()) {
            throw ValidationException::withMessages(['items' => 'One or more selected items are no longer available.']);
        }

        // Both tables are saved together. If anything fails, nothing is saved.
        $order = DB::transaction(function () use ($data, $quantities, $menuItems) {
            $order = Order::create([
                'reference_no' => $this->newReferenceNumber(),
                'student_name' => $data['student_name'],
                'pickup_time' => $data['pickup_time'],
                'status' => 'Pending',
                'total' => 0,
            ]);

            $total = 0;

            foreach ($quantities as $menuItemId => $quantity) {
                $menuItem = $menuItems[$menuItemId];
                $subtotal = $menuItem->price * $quantity;

                $order->items()->create([
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $quantity,
                    'unit_price' => $menuItem->price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $order->update(['total' => $total]);

            return $order;
        });

        // Remember the visitor's name and last reference number in the session.
        session([
            'student_name' => $order->student_name,
            'last_reference' => $order->reference_no,
        ]);

        return redirect()->route('orders.show', $order->reference_no)
            ->with('success', 'Your order has been placed! Keep your reference number: ' . $order->reference_no);
    }

    /** Status page: the saved order with its items. */
    public function show(Order $order)
    {
        $order->load('items.menuItem');

        return view('orders.show', compact('order'));
    }

    /** Form to look up an order by reference number. */
    public function track()
    {
        return view('orders.track');
    }

    public function find(Request $request)
    {
        $request->validate([
            'reference' => ['required', 'string', 'max:20'],
        ]);

        $order = Order::where('reference_no', strtoupper(trim($request->input('reference'))))->first();

        if (! $order) {
            return back()
                ->withErrors(['reference' => 'No order found with that reference number.'])
                ->withInput();
        }

        return redirect()->route('orders.show', $order->reference_no);
    }

    private function newReferenceNumber(): string
    {
        do {
            $reference = 'ORD-' . strtoupper(Str::random(6));
        } while (Order::where('reference_no', $reference)->exists());

        return $reference;
    }
}
