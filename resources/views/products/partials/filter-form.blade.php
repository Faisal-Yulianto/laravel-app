<form method="GET" action="{{ route('products.index') }}" class="mb-6 flex gap-4 flex-wrap">
    {{-- seacrh --}}
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
        class="border p-2 rounded w-1/3">
    {{-- filter kategori --}}
    <select name="category_id" class="border p-2 rounded w-48">
        <option value="">Kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    {{-- filter range harga --}}
    <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min Harga"
        class="border p-2 rounded w-28" min="0">
    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Harga"
        class="border p-2 rounded w-28" min="0">
    {{-- sort nama --}}
    <select name="sort" class="border p-2 rounded w-48">
        <option value="">Urutkan</option>
        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama Z-A</option>
    </select>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Filter</button>
</form>
