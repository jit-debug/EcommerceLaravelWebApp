<x-app-layout>
     
    <nav class="bg-blue shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-600">📚 BookHaven</h1>
 

            <button id="themeToggle" class="px-3 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                🌙
            </button>
        </div>
    </nav>
    
    <section id="add-product" class="bg-gray-50">
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Add New Product') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-blue overflow-hidden shadow-sm sm:rounded-lg">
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

                        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mt-4">
                                <x-input-label for="image" :value="__('Product Image')" />
                                <input id="image" name="image" type="file" class="block mt-1 w-full" />
                                <x-input-error :messages="$errors->get('image')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="name" :value="__('Name')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                                    :value="old('name')" required autofocus />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" name="description"
                                    class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description') }}</textarea>
                            </div>

                            <div class="mt-4">
                                <x-input-label for="price" :value="__('Price')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" name="price"
                                    :value="old('price')" required step="0.01" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="stock" :value="__('Stock')" />
                                <x-text-input id="stock" class="block mt-1 w-full" type="number" name="stock"
                                    :value="old('stock')" required />
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <a href="{{ route('products.index') }}"
                                class="text-gray-600 hover:text-gray-900 mr-20">
                                    {{ __('Cancel') }}
                                </a>

                            </div>

                                 <x-primary-button>
                                    {{ __('Save Product') }}
                                </x-primary-button>



                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <footer class="bg-gray-900 text-gray-300 py-10 mt-16">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
            <div>
                <h5 class="text-xl font-bold text-black">📚 BookHaven</h5>
                <p class="text-sm mt-2">Your trusted online bookstore admin panel.</p>
            </div>
            <p class="mt-4 md:mt-0 text-sm">&copy; {{ date('Y') }} BookHaven. All rights reserved.</p>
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

         
        const themeToggle = document.getElementById('themeToggle');
        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            document.body.classList.toggle('bg-gray-900');
            document.body.classList.toggle('text-gray-100');
        });
    </script>
</x-app-layout>
