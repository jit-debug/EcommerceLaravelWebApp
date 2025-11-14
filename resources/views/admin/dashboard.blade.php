<x-app-layout>
    <div class="p-6 text-gray-900">

         
        <h1 class="text-3xl font-extrabold mb-8 bg-gradient-to-r from-blue-600 to-purple-600 text-transparent bg-clip-text">
            Admin Dashboard
        </h1>

         
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
 
            <div class="bg-white/70 backdrop-blur-xl shadow-xl rounded-2xl p-6 border border-gray-200 hover:scale-[1.02] transition-transform duration-300">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-700">Total Books</h2>
                    <div class="p-3 bg-blue-100 rounded-xl">
                        📚
                    </div>
                </div>
                <p id="totalBooks" class="text-4xl font-extrabold mt-3 text-gray-900">0</p>
            </div>
 
            <div class="bg-white/70 backdrop-blur-xl shadow-xl rounded-2xl p-6 border border-gray-200 hover:scale-[1.02] transition-transform duration-300">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-700">Total Orders</h2>
                    <div class="p-3 bg-green-100 rounded-xl">
                        🛒
                    </div>
                </div>
                <p id="totalOrders" class="text-4xl font-extrabold mt-3 text-gray-900">0</p>
            </div>

             
            <div class="bg-white/70 backdrop-blur-xl shadow-xl rounded-2xl p-6 border border-gray-200 hover:scale-[1.02] transition-transform duration-300">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-700">Total Users</h2>
                    <div class="p-3 bg-purple-100 rounded-xl">
                        👤
                    </div>
                </div>
                <p id="totalUsers" class="text-4xl font-extrabold mt-3 text-gray-900">0</p>
            </div>

        </div>
 
        <div class="mt-12 bg-white/70 backdrop-blur-xl border border-gray-200 shadow-xl rounded-2xl p-8">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Recent Orders</h2>

            <div class="overflow-hidden rounded-xl border border-gray-200">
                <table class="w-full text-left">
                    <thead class="bg-gray-100/80">
                        <tr>
                            <th class="p-4">Order ID</th>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Book</th>
                            <th class="p-4">Amount</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTable" class="divide-y divide-gray-200"></tbody>
                </table>
            </div>
        </div>

    </div>

    
    <script>
        const dashboardData = {
            totalBooks: 120,
            totalOrders: 35,
            totalUsers: 18,
            recentOrders: [
                { id: "#001", customer: "Jasper", book: "Atomic Habits", amount: "950" },
                { id: "#002", customer: "Chalil", book: "Daily Stoic", amount: "450" },
                { id: "#003", customer: "Jet", book: "48 Laws of Power", amount: "450" }
            ]
        };

        
        document.getElementById("totalBooks").innerText = dashboardData.totalBooks;
        document.getElementById("totalOrders").innerText = dashboardData.totalOrders;
        document.getElementById("totalUsers").innerText = dashboardData.totalUsers;

         
        const table = document.getElementById("ordersTable");
        dashboardData.recentOrders.forEach(order => {
            const row = `
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4">${order.id}</td>
                    <td class="p-4">${order.customer}</td>
                    <td class="p-4">${order.book}</td>
                    <td class="p-4 font-semibold text-gray-700">${order.amount}</td>
                </tr>
            `;
            table.innerHTML += row;
        });
    </script>
</x-app-layout>
