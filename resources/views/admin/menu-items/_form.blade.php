<div class="contact-form">
    <div class="field">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" class="@error('category_id') is-invalid @enderror">
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $menuItem->category_id) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $menuItem->name) }}"
               class="@error('name') is-invalid @enderror">
        @error('name')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="@error('description') is-invalid @enderror">{{ old('description', $menuItem->description) }}</textarea>
        @error('description')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="price">Price (&#8369;)</label>
        <input type="number" id="price" name="price" step="0.01" min="0"
               value="{{ old('price', $menuItem->price) }}"
               class="@error('price') is-invalid @enderror">
        @error('price')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field field-check">
        <input type="hidden" name="is_available" value="0">
        <label>
            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $menuItem->is_available))>
            Available for ordering
        </label>
    </div>

    <button type="submit" class="btn">Save</button>
    <a href="{{ route('admin.menu-items.index') }}" class="btn btn-outline">Cancel</a>
</div>
