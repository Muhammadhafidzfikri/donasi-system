<!-- index.php -->
<?php include '../admin/header_side.php'; ?>
        <div class="flex-1 p-6">
            <div class="bg-teal-500 text-white p-6 rounded-lg shadow-lg">
                <h1 class="text-3xl font-bold">Welcome to the Admin Dashboard</h1>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <h3 class="text-xl font-bold">Total Users</h3>
                    <p class="text-gray-600">1,234</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <h3 class="text-xl font-bold">New Orders</h3>
                    <p class="text-gray-600">567</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <h3 class="text-xl font-bold">Revenue</h3>
                    <p class="text-gray-600">$12,345</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <h3 class="text-xl font-bold">Feedback</h3>
                    <p class="text-gray-600">89</p>
                </div>
            </div>
            <div class="mt-6">
                <h2 class="text-2xl font-bold mb-4">Recent Users</h2>
                <div class="overflow-x-auto">
                    <table class="min-w -full bg-white rounded-lg shadow-lg">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 bg-gray-800 text-white">Name</th>
                                <th class="py-2 px-4 bg-gray-800 text-white">Email</th>
                                <th class="py-2 px-4 bg-gray-800 text-white">Joined</th>
                                <th class="py-2 px-4 bg-gray-800 text-white">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="bg-gray-100">
                                <td class="py-2 px-4">John Doe</td>
                                <td class="py-2 px-4">john@example.com</td>
                                <td class="py-2 px-4">2023-01-01</td>
                                <td class="py-2 px-4">Active</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4">Jane Smith</td>
                                <td class="py-2 px-4">jane@example.com</td>
                                <td class="py-2 px-4">2023-01-02</td>
                                <td class="py-2 px-4">Inactive</td>
                            </tr>
                            <tr class="bg-gray-100">
                                <td class="py-2 px-4">Bob Johnson</td>
                                <td class="py-2 px-4">bob@example.com</td>
                                <td class="py-2 px-4">2023-01-03</td>
                                <td class="py-2 px-4">Active</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4">Alice Brown</td>
                                <td class="py-2 px-4">alice@example.com</td>
                                <td class="py-2 px-4">2023-01-04</td>
                                <td class="py-2 px-4">Active</td>
                            </tr>
                            <tr class="bg-gray-100">
                                <td class="py-2 px-4">Charlie Davis</td>
                                <td class="py-2 px-4">charlie@example.com</td>
                                <td class="py-2 px-4">2023-01-05</td>
                                <td class="py-2 px-4">Inactive</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <footer class="bg-gray-800 text-white text-center py-4 mt-6">
        <p>&copy; 2023 Admin Dashboard. All rights reserved.</p>
    </footer>
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function() {
            var menu = document.getElementById('menu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>