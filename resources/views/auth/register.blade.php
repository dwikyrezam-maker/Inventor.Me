<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventor.Me - Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-white">

    <div class="w-[850px] h-[520px] bg-[#7C6AF0] rounded-[28px] shadow-xl flex flex-col justify-center px-16">

        <!-- Title -->
        <h1 class="text-center text-white font-bold text-xl mb-6">
            Create Your Account
        </h1>

        <form method="POST" action="{{ route('register') }}" class="w-[380px] mx-auto space-y-4">
            @csrf

            {{-- NAME --}}
            <div>
                <label class="text-white text-sm font-medium">Name</label>
                <input type="text" name="name" required autofocus
                       placeholder="Insert your name"
                       class="w-full mt-1 px-4 py-2 rounded-md bg-white text-gray-800 outline-none
                              focus:ring-2 focus:ring-purple-300">
            </div>

            {{-- EMAIL --}}
            <div>
                <label class="text-white text-sm font-medium">Email</label>
                <input type="email" name="email" required
                       placeholder="Insert email"
                       class="w-full mt-1 px-4 py-2 rounded-md bg-white text-gray-800 outline-none
                              focus:ring-2 focus:ring-purple-300">
            </div>

            {{-- PASSWORD --}}
            <div>
                <label class="text-white text-sm font-medium">Password</label>
                <input type="password" name="password" required
                       placeholder="Create password"
                       class="w-full mt-1 px-4 py-2 rounded-md bg-white text-gray-800 outline-none
                              focus:ring-2 focus:ring-purple-300">
            </div>

            {{-- CONFIRM PASSWORD --}}
            <div>
                <label class="text-white text-sm font-medium">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       placeholder="Repeat password"
                       class="w-full mt-1 px-4 py-2 rounded-md bg-white text-gray-800 outline-none
                              focus:ring-2 focus:ring-purple-300">
            </div>

            {{-- BUTTON --}}
            <button type="submit"
                class="w-full py-2 bg-white text-[#7C6AF0] font-semibold rounded-md
                       hover:bg-gray-100 transition">
                Register
            </button>

            {{-- Link ke login --}}
            <p class="text-center text-white text-sm pt-2">
                Already have an account?
                <a href="{{ route('login') }}" class="underline text-white hover:text-gray-200">Log in</a>
            </p>
            
        </form>

    </div>

</body>
</html>
