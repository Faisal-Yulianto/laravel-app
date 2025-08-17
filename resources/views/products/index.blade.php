<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            {{ __('All Product') }}
        </h2>
        @include('products.partials.filter-form', ['categories' => $categories])
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    <div class="bg-white shadow-sm rounded-lg p-4">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                            class="w-full h-40 object-cover rounded">
                        <h3 class="mt-2 font-semibold text-gray-800">{{ $product->name }}</h3>
                        <p class="text-gray-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <a href="{{ route('products.show', $product->id) }}"
                            class="mt-2 inline-block bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 w-full text-center">
                            Detail
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
