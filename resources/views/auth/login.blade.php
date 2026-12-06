<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Login</title>
</head>

<body class="m-0 flex min-h-screen items-center justify-center bg-gray-100 font-sans">

    <div class="w-full max-w-[420px] rounded-xl bg-white p-[35px] shadow-[0_4px_20px_rgba(0,0,0,0.08)]">

        <h1 class="mb-2 text-2xl font-bold text-gray-900">
            Welcome back
        </h1>

        <p class="mb-7 text-gray-500">
            Log in to manage your websites.
        </p>

        @if ($errors->any())
            <div class="mb-[18px] rounded-lg bg-red-100 p-3 text-sm text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-[18px]">
                <label for="email" class="mb-[7px] block text-sm font-bold text-gray-700">
                    Email address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    class="w-full rounded-lg border border-gray-300 p-3 text-[15px] outline-none transition focus:border-blue-600"
                >
            </div>

            <div class="mb-[18px]">
                <label for="password" class="mb-[7px] block text-sm font-bold text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-gray-300 p-3 text-[15px] outline-none transition focus:border-blue-600"
                >
            </div>

            <button
                type="submit"
                class="w-full cursor-pointer rounded-lg bg-blue-600 p-[13px] text-base font-bold text-white transition-colors duration-200 hover:bg-blue-700"
            >
                Log in
            </button>
        </form>

        <div class="mt-[22px] text-center text-sm text-gray-500">
            Don't have an account?
            <a href="{{ url('/register') }}" class="text-blue-600 no-underline hover:underline">
                Create account
            </a>
        </div>

    </div>

</body>
</html>