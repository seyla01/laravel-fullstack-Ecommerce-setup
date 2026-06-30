<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ÉLIXIR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-playfair {
            font-family: 'Playfair Display', serif;
        }
        .text-gradient-gold {
            background: -webkit-linear-gradient(45deg, #d4af37, #b48811);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md p-10 space-y-8 bg-white rounded-2xl shadow-xl">
        <div class="text-center">
            <h1 class="font-playfair text-4xl font-bold text-gradient-gold">ÉLIXIR</h1>
            <h2 class="mt-2 text-xl font-semibold text-gray-700">Admin Panel</h2>
            <p class="mt-1 text-sm text-gray-500">Sign in to manage your store</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-400 text-red-700 p-4 rounded-r-lg" role="alert">
                <p class="font-bold">Authentication Failed</p>
                <p>{{ $errors->first('email') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-6">
            @csrf
            <div>
                <label for="email" class="text-sm font-medium text-gray-700 sr-only">Email</label>
                <input id="email" name="email" type="email" required
                       placeholder="Email address"
                       class="w-full px-4 py-3 mt-1 text-gray-700 bg-gray-100 border border-gray-200 rounded-lg focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition">
            </div>

            <div>
                <label for="password" class="text-sm font-medium text-gray-700 sr-only">Password</label>
                <input id="password" name="password" type="password" required
                       placeholder="Password"
                       class="w-full px-4 py-3 mt-1 text-gray-700 bg-gray-100 border border-gray-200 rounded-lg focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition">
            </div>

            <div>
                <button type="submit"
                        class="w-full px-4 py-3 font-semibold text-white bg-gray-800 rounded-lg hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition-transform transform hover:scale-105">
                    Sign In
                </button>
            </div>
        </form>

        <div class="text-center">
            <a href="#" class="text-sm text-gray-500 hover:text-amber-600 hover:underline">
                Forgot your password?
            </a>
        </div>
    </div>

</body>
</html>