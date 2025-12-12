<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventor.Me - Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-white">

    <div class="w-[850px] h-[420px] bg-[#7C6AF0] rounded-[28px] shadow-xl flex flex-col justify-center px-16">

        <!-- Title -->
        <h1 class="text-center text-white font-bold text-xl mb-6">
            Inventor.me
        </h1>

        <form method="POST" action="{{ route('login') }}" class="w-[350px] mx-auto space-y-4">
            @csrf

            <!-- EMAIL -->
            <div>
                <label class="text-white text-sm font-medium">Email</label>
                <input type="email" name="email" required autofocus
                       placeholder="Insert email"
                       class="w-full mt-1 px-4 py-2 rounded-md bg-white text-gray-800 outline-none
                              focus:ring-2 focus:ring-purple-300">
            </div>

            <!-- PASSWORD -->
            <div>
                <label class="text-white text-sm font-medium">Password</label>
                <input type="password" name="password" required
                       placeholder="Insert password"
                       class="w-full mt-1 px-4 py-2 rounded-md bg-white text-gray-800 outline-none
                              focus:ring-2 focus:ring-purple-300">
            </div>

            <!-- REMEMBER (opsional Breeze) -->
            <div class="flex items-center gap-2 text-white text-sm">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-white bg-transparent text-purple-500 focus:ring-purple-200">
                <label for="remember_me">Remember me</label>
            </div>

            <!-- BUTTON -->
            <button type="submit"
                class="w-full py-2 bg-white text-[#7C6AF0] font-semibold rounded-md
                       hover:bg-gray-100 transition">
                Log in
            </button>
            <p class="text-sm text-gray-500 text-center mt-4">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                    Daftar sekarang
                </a>
            </p>
        </form>

    </div>

</body>
</html>
