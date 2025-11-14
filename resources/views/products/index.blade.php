<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight text-center">
            {{ __('Book Shop') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-indigo-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Add New Product Button -->
            <div class="flex justify-end mb-6">
                <a href="{{ route('admin.products.create') }}">
                    <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 text-white">
                        {{ __('Add New Product') }}
                    </x-primary-button>
                </a>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Shop Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse ($products as $product)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform transition duration-300 hover:scale-105">
                        <!-- Image Placeholder -->
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-500">Book Image</span>
                        </div>
                        <!-- Product Info -->
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $product->name }}</h3>
                            <p class="text-gray-600 mb-2">Price: ${{ number_format($product->price, 2) }}</p>
                            <p class="text-gray-500 mb-4">Stock: {{ $product->stock }}</p>

                            <!-- Actions -->
                            <div class="flex justify-between items-center">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>

                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500 text-lg">No books found.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>

        </div>
    </div>

    <!-- Optional JS for subtle fade-in effect -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const products = document.querySelectorAll('.grid > div');
            products.forEach((card, i) => {
                card.style.opacity = 0;
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease-out';
                    card.style.opacity = 1;
                    card.style.transform = 'translateY(0)';
                }, i * 100);
            });
        });
    </script>
</x-app-layout>
