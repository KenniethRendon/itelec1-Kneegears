# itelec1-Kneegears
IT ELECTIVE 1 - Final Project

Group Name : Kneegears

Members : 
Rendon, Kennieth L.

Tan, Eldrich Kristian E.

Cogo, Matt Kerby D. 

## About the project

**Scenario:** Campus canteen.
**Organization:** A food stall in the UCLM canteen that serves students.

Students with short breaks between classes lose much of their time lining up for food, and the stall has trouble tracking orders during peak hours. This Laravel system lets students browse the menu and pre-order for pickup, and lets the stall organize and prepare orders on time.

## Features

- Menu catalog loaded from MySQL, with search and category filter
- Pre-order form with validation; the order and its items are saved together in one `DB::transaction()`
- Order status page and a Track Order lookup by reference number
- Home, About, Menu and Contact Us pages (validated Contact form saved to the database)
- One Blade layout with reusable header, navigation bar and footer components, usable at phone width
- Admin pages under `/admin`: create, list, edit and delete menu items, and update order status
- JSON endpoint at `/api/catalog`
- Flash messages, session use, escaped output, CSRF tokens on every form

## Milestone 3 

1. `php artisan serve`, then open http://127.0.0.1:8000
2. Home, About, Menu and Contact Us all open from the navigation bar.
3. Menu: type "adobo" and press Filter. Pick a category and press Filter. Press Reset.
4. Contact Us: submit it empty to see the error messages. Type an invalid email to see the error and check that the other typed values stay. Submit a valid message and look for the green success message.
5. In phpMyAdmin, open `canteen` > `contact_messages` > Browse to see the saved message.
6. Phone width: in Chrome or Edge press F12, then Ctrl+Shift+M (device mode) and check each page at about 375 px wide. The menu button (three lines) should open the navigation.

## Milestone 4 
1. Open http://127.0.0.1:8000/order
2. Submit empty: errors for name and "Please choose at least one item".
3. Enter a name, a past pickup time and an item: error "Pickup time must be in the future". Check the name and quantities stay filled in (old input).
4. Enter a name, a future time and quantities, then Place order. You land on the status page with a green flash message, the reference number, the items and the total.
5. In phpMyAdmin (canteen database), `orders` has 1 new row and `order_items` has one row per item.
6. Go back to /order: your name is already filled in and "Your last order" shows the reference (session).
7. /track: enter the reference number to open the status page again.

## Milestone 5 

Start the app with `php artisan serve`, then:

1. Admin menu list: http://127.0.0.1:8000/admin/menu-items (also linked as "Admin" in the footer).
2. Create: click "Add menu item". Save empty to see errors. Add a valid item and look for the green message.
3. Edit: click Edit on an item, change the price, Save.
4. Delete: click Delete. A confirmation box appears. Cancel keeps the item, OK deletes it.
   An item that is already part of an order cannot be deleted. You get a red message telling you to mark it as not available instead.
5. Orders: http://127.0.0.1:8000/admin/orders. Change the status dropdown of an order and press Update. Open the order to see its items. Then open the customer status page (/orders/ORD-XXXXXX) and check the status changed.
6. JSON: http://127.0.0.1:8000/api/catalog
   Optional filters: /api/catalog?category=1  and  /api/catalog?q=adobo

## Requirements

- Git
- PHP 8.2 or newer
- Composer
- MySQL (for example XAMPP)



## Setup steps
1. Clone the repository and open the folder:
   ```bash
   git clone https://github.com/<username>/itelec1-kneegears.git
   cd itelec1-kneegears
   ```
2. Install dependencies:
   ```bash
   composer install
   ```
3. Copy the environment file and generate the app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. In MySQL (phpMyAdmin or CLI), create an empty database named `canteen`.
5. Open `.env` and set your own MySQL details (never commit `.env`):
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=canteen
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. Build the tables and load the sample menu:
   ```bash
   php artisan migrate:fresh --seed
   ```
7. Start the app:
   ```bash
   php artisan serve

## Pages

| Address | Page |
| --- | --- |
| `/` | Home |
| `/about` | About |
| `/menu` | Menu with search and category filter |
| `/order` | Place an order |
| `/orders/{reference}` | Order status |
| `/track` | Track an order by reference number |
| `/contact` | Contact Us |
| `/admin/menu-items` | Admin: menu items (create, list, edit, delete) |
| `/admin/orders` | Admin: orders and status updates |
| `/api/catalog` | JSON menu (optional `?category=ID` and `?q=text`) |

## Database

Tables: `categories`, `menu_items`, `orders`, `order_items`, `contact_messages`.
A category has many menu items, an order has many order items, and a menu item has many order items.

## Updating your copy

Run `git pull`. If migrations or seeders changed, run `php artisan migrate:fresh --seed` again (this rebuilds the database and erases local orders).

## Milestone tags

`m1`, `m2`, `m3`, `m4`, `m5` and `final`.