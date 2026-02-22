<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Library Management System</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-gray-100 flex flex-col min-h-screen">

<!-- ================= HEADER ================= -->
<header class="bg-gray-200 px-6 md:px-10 py-4 flex items-center justify-between shadow-sm">
    <div class="flex items-center space-x-3">
        <img src="{{ asset('images/sushmalogo.png') }}" class="h-10 w-10" />
        <div>
            <h1 class="text-lg font-semibold text-gray-800">
                Sushma Godawari College
            </h1>
            <p class="text-sm text-teal-700">
                Library Management System
            </p>
        </div>
    </div>

    <button onclick="openModal()"
        class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">
        Login
    </button>
</header>

<!-- ================= HERO ================= -->
<section class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-teal-800 py-28 px-4 flex-1">
    
    <!-- Decorative blur -->
    <div class="absolute inset-0">
        <div class="absolute top-1/3 left-1/2 w-96 h-96 bg-teal-600/20 rounded-full blur-3xl -translate-x-1/2"></div>
    </div>

    <div class="relative max-w-4xl mx-auto text-center text-white">

        <div class="mb-6 flex justify-center">
            <div class="bg-white/10 p-4 rounded-full backdrop-blur">
                <i class="fa-solid fa-user-shield text-3xl text-teal-300"></i>
            </div>
        </div>

        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4">
            Library Admin Portal
        </h1>

        <p class="text-lg opacity-90 mb-10 max-w-2xl mx-auto">
            Securely manage books, users, issues, and returns from one centralized system 📚
        </p>

        <button onclick="openModal()"
            class="bg-teal-600 hover:bg-teal-700 px-10 py-4 rounded-2xl text-lg font-semibold shadow-xl transition transform hover:scale-105">
            Sign in to Continue
        </button>

        <p class="mt-6 text-sm opacity-70">
            Authorized administrators only
        </p>
    </div>
</section>


<!-- ================= FOOTER ================= -->
<footer class="bg-gray-200 text-center text-sm text-gray-600 py-4">
    © {{ date('Y') }} Sushma Godawari College · Library Management System
</footer>

<!-- ================= LOGIN MODAL ================= -->
<div id="loginModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6 relative">

        <!-- Close -->
        <button onclick="closeModal()"
            class="absolute top-3 right-3 text-gray-500 text-xl">
            &times;
        </button>

        <h2 class="text-2xl font-semibold text-center mb-2">
            Admin Login
        </h2>
        <p class="text-center text-sm text-gray-500 mb-6">
            Enter your credentials to continue
        </p>

        <!-- Error -->
        @if ($errors->has('login_error'))
            <div class="bg-red-100 text-red-700 text-sm px-4 py-2 rounded mb-4">
                {{ $errors->first('login_error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm text-gray-600 mb-1">Username</label>
                <input type="text" name="username" required
                    class="w-full border px-4 py-2 rounded-lg focus:ring-2 focus:ring-teal-500">
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Password</label>
                <input type="password" name="password" id="password" required
                    class="w-full border px-4 py-2 rounded-lg focus:ring-2 focus:ring-teal-500">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" onclick="togglePassword()">
                    <span>Show password</span>
                </label>
            </div>

            <button
                class="w-full bg-teal-600 text-white py-2 rounded-lg hover:bg-teal-700 transition">
                Log in
            </button>
        </form>
    </div>
</div>

<!-- ================= JS ================= -->
<script>
function openModal() {
    document.getElementById('loginModal').classList.remove('hidden');
}
function closeModal() {
    document.getElementById('loginModal').classList.add('hidden');
}
function togglePassword() {
    const pw = document.getElementById('password');
    pw.type = pw.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>
