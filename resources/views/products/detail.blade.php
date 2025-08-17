<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            {{ __('Detail Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="w-[85%] mx-auto sm:px-6 lg:px-8 space-y-10">
            {{-- Detail Produk --}}
            <div class="bg-white shadow-sm rounded-lg p-6 ">
                <div class="flex md:flex-row gap-6">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                        class="md:w-1/2 h-30 object-cover rounded-lg">
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-gray-800">{{ $product->name }}</h1>
                        <p class="text-gray-600 mt-2">{{ $product->description }}</p>
                        <p class="mt-4 text-lg font-semibold text-blue-600">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Kategori: {{ $product->category->name ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Variants --}}
            @if ($product->variants->count())
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-4">Varian Produk</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($product->variants as $variant)
                            <div class="border rounded-lg p-4">
                                <img src="{{ $variant->image_url }}" alt="{{ $variant->variant_name }}"
                                    class="w-full h-40 object-cover rounded">
                                <h3 class="mt-2 font-semibold text-gray-800">{{ $variant->variant_name }}</h3>
                                <p class="text-gray-600">
                                    Harga Varian : Rp {{ number_format($variant->additional_price, 0, ',', '.') }}
                                </p>
                                <p class="text-sm text-gray-500">Stok: {{ $variant->stock }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Reviews --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex justify-between px-10">
                    <h2 class="text-xl font-semibold mb-4">Ulasan</h2>
                    <h2 class="text-xl font-semibold mb-4">Rating</h2>
                </div>
                @if ($product->reviews->count())
                    <div class="space-y-10 p-10">
                        @foreach ($product->reviews as $review)
                            <div class="flex justify-between items-center border-b pb-2 ">
                                <div class="font-semibold text-gray-800 w-[20%]">{{ $review->user->name ?? 'Anonim' }}
                                    :</div>
                                <div class=" px-4 text-gray-600 w-[60%]">{{ $review->comment }}</div>
                                <div class="text-yellow-500 font-bold w-[20%] text-right">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $review->rating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 p-10">Belum ada ulasan.</p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
