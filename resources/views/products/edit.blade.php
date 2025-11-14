<x-app-layout>
   
    <nav class="bg-white shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-600">📚 BookVerse</h1>

            <ul class="hidden md:flex space-x-6 text-gray-700 font-medium">
                <li><a href="#home" class="hover:text-indigo-600">Home</a></li>
                <li><a href="#edit" class="hover:text-indigo-600">Edit Product</a></li>
                <li><a href="#about" class="hover:text-indigo-600">About</a></li>
            </ul>

            <button id="darkModeToggle" class="px-3 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                🌙
            </button>
        </div>
    </nav>

    <section id="edit" class="bg-gray-50">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        @if ($errors->any())
                            <div class="mb-4">
                                <ul class="list-disc list-inside text-sm text-red-600">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
                            @csrf
                            @method('PUT') 
                            <div>
                                <x-input-label for="name" :value="__('Name')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $product->name)" required autofocus />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $product->description) }}</textarea>
                            </div>

                            <div class="mt-4">
                                <x-input-label for="price" :value="__('Price')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price', $product->price)" required step="0.01" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="stock" :value="__('Stock')" />
                                <x-text-input id="stock" class="block mt-1 w-full" type="number" name="stock" :value="old('stock', $product->stock)" required />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="category_id" :value="__('Category')" />
                                <select name="category_id" id="category_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">Select a category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                    {{ __('Cancel') }}
                                </a>
                                <x-primary-button>
                                    {{ __('Update Product') }}
                                </x-primary-button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <footer class="bg-gray-900 text-gray-300 py-10 mt-16">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
            <div>
                <h5 class="text-xl font-bold text-black">📚 BookVerse</h5>
                <p class="text-sm mt-2">Your trusted bookstore admin panel.</p>
            </div>
            <p class="mt-4 md:mt-0 text-sm">&copy; {{ date('Y') }} BookVerse. All rights reserved.</p>
        </div>
    </footer>

    
    <script>
        
        document.querySelector('.animate-float').animate([
            { transform: 'translateY(0px)' },
            { transform: 'translateY(-15px)' },
            { transform: 'translateY(0px)' }
        ], {
            duration: 4000,
            iterations: Infinity
        });

        
        const darkBtn = document.getElementById('darkModeToggle');
        darkBtn.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            document.body.classList.toggle('bg-gray-900');
            document.body.classList.toggle('text-gray-100');
        });
    </script>
</x-app-layout>
