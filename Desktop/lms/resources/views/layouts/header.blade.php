<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width , initial-scale=1">
    <meta charset="UTF-8">
    <title>SGLMS</title>


    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

</head>


<body class="bg-gray-100">

    <!-- Mobile Top Bar -->
    <!-- Mobile Top Bar -->
    <header
        class="md:hidden bg-white border-b border-gray-300
         px-4 py-3 flex items-center justify-between
         sticky top-0 z-50">

        <!-- LEFT: Title -->
        <div class="leading-tight">
            <span class="block text-base font-semibold text-gray-800">
                SGLMS
            </span>
            <span class="block text-xs text-gray-500">
                Library Management System
            </span>
        </div>

        <!-- RIGHT: Menu Button -->
        <button onclick="toggleSidebar()"
            class="text-2xl font-bold text-gray-800
           focus:outline-none active:scale-95 transition"
            aria-label="Open Menu">
            ☰
        </button>

    </header>

  <!-- Sidebar -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-300
         transform -translate-x-full md:translate-x-0
         transition-transform duration-300 ease-in-out
         z-40 h-screen">


            <!-- Logo -->
            <div class="border-b border-gray-300">
                <div class="flex items-center gap-4 p-4">
                    <div class="w-12 h-12 bg-black rounded-xl flex items-center justify-center">
                        <div class="flex gap-1">
                            <span class="w-1 h-6 bg-white rounded"></span>
                            <span class="w-1 h-4 bg-white rounded mt-2"></span>
                            <span class="w-1 h-5 bg-white rounded mt-1"></span>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold">SGLMS</h1>
                        <p class="text-sm text-gray-500">Library System</p>
                    </div>
                </div>
            </div>

            <!-- Menu -->
            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}"

                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-500 focus:bg-black focus:text-white transition">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('books.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-500 focus:bg-black focus:text-white transition">
                    <i class="fa-solid fa-book"></i>
                    <span>Books</span>
                </a>

                <a href="{{ route('issue.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-500 transition">
                    <i class="fa-solid fa-right-left"></i>
                    <span>Issue & Return</span>
                </a>


                <a href="{{ route('student.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-500 focus:bg-black focus:text-white transition">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Students</span>
                </a>
                 <a href="{{ route('category.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-500 transition">
                    <i class="fa-solid fa-building"></i>
                    <span>Category</span>
                </a>

                <a href="{{ route('departments.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-500 transition">
                    <i class="fa-solid fa-building"></i>
                    <span>Departments</span>
                </a>



                <a href="/test"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-500 focus:bg-black focus:text-white transition">
                    <i class="fa-solid fa-vial"></i>
                    <span>Test</span>
                </a>

            </nav>

        </aside>

    <div class="flex min-h-screen">

      
        <!-- RIGHT SIDE -->
        <div class="flex-1 flex flex-col md:ml-64">


          <!-- DESKTOP HEADER -->
<header
    class="hidden md:flex bg-white px-6 py-4
           items-center justify-between
           border-b border-gray-300
           sticky top-0 z-50">

    <div>
        <h2 class="text-xl font-semibold">
            Sushma Godawari College Library
        </h2>
        <p class="text-sm text-gray-500">
            Management System
        </p>
    </div>

    <!-- Professional Admin Dropdown -->
<div class="relative">

    <button onclick="toggleAdminMenu()"
        class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 transition duration-200">

        <div class="text-right hidden sm:block leading-tight">
            <p class="text-sm font-semibold text-gray-800">
                {{ auth('admin')->user()->username }}
            </p>
            <p class="text-xs text-gray-400">
                Administrator
            </p>
        </div>

        <div
            class="w-9 h-9 bg-gray-900 text-white rounded-full
            flex items-center justify-center text-sm font-semibold">
            {{ strtoupper(substr(auth('admin')->user()->username, 0, 2)) }}
        </div>

        <i class="fa-solid fa-chevron-down text-xs text-gray-400 ml-1"></i>

    </button>

    <!-- Dropdown -->
    <div id="adminMenu"
        class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 py-2">

        <div class="px-4 py-2 border-b border-gray-100">
            <p class="text-sm font-medium text-gray-800">
                {{ auth('admin')->user()->username }}
            </p>
            <p class="text-xs text-gray-400">
                Logged in
            </p>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                <i class="fa-solid fa-right-from-bracket text-gray-500"></i>
                Logout
            </button>
        </form>

    </div>

</div>

</header>

            
            <main class="flex-1 overflow-y-auto p-6">
                <script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('-translate-x-full');
}

function toggleAdminMenu() {
    const menu = document.getElementById('adminMenu');
    menu.classList.toggle('hidden');
}

window.addEventListener('click', function(e) {
    const menu = document.getElementById('adminMenu');
    if (!e.target.closest('.relative')) {
        if (menu) menu.classList.add('hidden');
    }
});
</script>
