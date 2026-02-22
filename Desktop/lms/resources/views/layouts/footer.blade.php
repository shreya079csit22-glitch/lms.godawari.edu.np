<footer class="mt-8 bg-gray-100 border-t border-gray-300">
    <div class="max-w-screen-xl mx-auto px-6 py-5">

        <!-- Top Row -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">

            <!-- System Info -->
            <div class="text-center md:text-left">
                <h3 class="text-lg font-semibold text-gray-800">
                    Library Management System
                </h3>
                <p class="text-sm text-gray-600">
                    Admin Dashboard · Sushma Godawari College
                </p>
            </div>

            <!-- Links -->
            <ul class="flex items-center gap-6 text-sm text-gray-600">
                <li>
                    <a href="#" class="hover:text-gray-900 transition">About</a>
                </li>
                <li>
                    <a href="#" class="hover:text-gray-900 transition">Privacy Policy</a>
                </li>
                <li>
                    <a href="#" class="hover:text-gray-900 transition">Contact</a>
                </li>
            </ul>
        </div>

        <!-- Divider -->
        <hr class="my-4 border-gray-300">

        <!-- Bottom Row -->
        <div class="flex flex-col md:flex-row items-center justify-between text-sm text-gray-500 gap-2">

            <span>
                © {{ date('Y') }} 
                <span class="font-medium text-gray-700">
                    Sushma Godawari College
                </span>. All rights reserved.
            </span>

            <span>
                Logged in as 
                <span class="font-medium text-gray-700">
                    {{ auth('admin')->user()->username ?? 'Admin' }}
                </span>
            </span>
        </div>

    </div>
</footer>
