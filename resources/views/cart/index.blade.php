<x-guest-layout>
    <!-- Background and page theme -->
    <div class="w-32 bg-gradient-to-b from-indigo-50 to-white py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header / Hero-like Title -->
            <h1 class="text-4xl font-extrabold text-indigo-700 text-center mb-10 tracking-tight">
                Your Shopping Cart
            </h1>

            {{-- Success & Error Alerts --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow animate-fade-in">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg shadow animate-fade-in">
                    {{ session('error') }}
                </div>
            @endif

            @if (Cart::count() > 0)
                <!-- Cart Table -->
                <div class="w-[500px] bg-white shadow-xl rounded-lg overflow-hidden border border-gray-200">
                    <table class="w-[500px] text-sm">
                        <thead class="bg-indigo-100 text-gray-700 uppercase text-xs font-semibold">
                            <tr>
                                <th class="py-3 px-4 text-left">Product</th>
                                <th class="py-3 px-4 text-left">Price</th>
                                <th class="py-3 px-4 text-left">Quantity</th>
                                <th class="py-3 px-4 text-left">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (Cart::content() as $item)
                                <tr class="border-b hover:bg-gray-50 transition-all duration-150">
                                    <td class="py-3 px-4 font-medium text-gray-800">{{ $item->name }}</td>
                                    <td class="py-3 px-4">${{ number_format($item->price, 2) }}</td>
                                    <td class="py-3 px-4">{{ $item->qty }}</td>
                                    <td class="py-3 px-4 font-semibold">${{ number_format($item->subtotal, 2) }}</td>
                                    <td class="py-3 px-4">
                                        <form action="{{ route('cart.destroy', $item->rowId) }}" method="POST" onsubmit="return confirmRemove(event)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium transition">
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                            <tr class="font-bold bg-gray-50">
                                <td colspan="3" class="py-3 px-4 text-right">Total</td>
                                <td class="py-3 px-4 text-indigo-700">${{ Cart::total() }}</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col md:flex-row justify-between items-center mt-8 gap-4">
                    <div class="flex items-center gap-4">
                        <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirmClear(event)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-gray-600 hover:text-red-600 font-medium transition">
                                Clear Cart
                            </button>
                        </form>

                        <a href="{{ route('shop.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold transition">
                            Continue Shopping
                        </a>
                    </div>

                    <a href="{{ route('checkout.index') }}">
                        <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 text-white text-lg px-6 py-3 rounded-lg shadow transition transform hover:scale-105">
                            Proceed to Checkout
                        </x-primary-button>
                    </a>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="bg-white shadow-lg rounded-lg p-10 mt-10 text-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png"
                         alt="Empty Cart" class="mx-auto w-32 mb-6 opacity-80 transition-transform hover:scale-105">
                    <p class="text-gray-500 mb-4 text-lg">Your cart is empty.</p>
                    <a href="{{ route('shop.index') }}" class="text-indigo-600 hover:text-indigo-900 font-semibold text-base transition">
                        Continue Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Small JS for Animation + Confirmation -->
    <script>
        // Fade in alerts
        document.querySelectorAll('.animate-fade-in').forEach(el => {
            el.style.opacity = 0;
            setTimeout(() => {
                el.style.transition = 'opacity 0.6s ease-in-out';
                el.style.opacity = 1;
            }, 100);
        });

        // Confirmations
        function confirmRemove(e) {
            if (!confirm('Are you sure you want to remove this item from your cart?')) {
                e.preventDefault();
                return false;
            }
        }

        function confirmClear(e) {
            if (!confirm('Clear all items in your cart?')) {
                e.preventDefault();
                return false;
            }
        }
    </script>
</x-guest-layout>
