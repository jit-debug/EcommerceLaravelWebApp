<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-6">

           
           <div class="bg-white dark:bg-white-800 p-6 rounded-lg shadow mb-6 mt-[80px]">
                <h1 class="text-2xl font-bold">Welcome, {{ Auth::user()->name }}!</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-100">You're logged in.</p>
            </div>

            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <div class="bg-white dark:bg-white-800 p-4 rounded-lg shadow">
                    <p class="text-gray-600 dark:text-gray-300">Books Purchased</p>
                    <h3 class="text-xl font-semibold">12</h3>
                </div>

                <div class="bg-white dark:bg-white-800 p-4 rounded-lg shadow">
                    <p class="text-gray-600 dark:text-gray-300">Wishlist</p>
                    <h3 class="text-xl font-semibold">7</h3>
                </div>

                <div class="bg-white dark:bg-white-800 p-4 rounded-lg shadow">
                    <p class="text-gray-600 dark:text-gray-300">Orders</p>
                    <h3 class="text-xl font-semibold">3</h3>
                </div>

                <div class="bg-white dark:bg-white-800 p-4 rounded-lg shadow">
                    <p class="text-gray-600 dark:text-gray-300">Messages</p>
                    <h3 class="text-xl font-semibold">1</h3>
                </div>

            </div>

            <!-- Recent Activity -->
            <div class="bg-white dark:bg-white-800 p-6 rounded-lg shadow mt-6">
                <h3 class="text-lg font-semibold mb-3">Recent Activity</h3>
                <ul class="list-disc ml-5 text-black-700 dark:text-gray-300 space-y-2">
                    <li>Purchased “The Silent Patient”.</li>
                    <li>Added “Atomic Habits” to wishlist.</li>
                    <li>Your order #1294 was shipped.</li>
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>
