<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Create Account</title>
</head>

<body class="m-0 flex min-h-screen items-center justify-center bg-gray-100 font-sans">

    <div class="w-full max-w-[420px] rounded-xl bg-white p-[35px] shadow-[0_4px_20px_rgba(0,0,0,0.08)]">

        <h1 class="mb-2 text-2xl font-bold text-gray-900">
            Create an account
        </h1>

        <p class="mb-7 text-gray-500">
            Get started with AI Builds My Website.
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

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <div class="mb-[18px]">
                <label for="name" class="mb-[7px] block text-sm font-bold text-gray-700">
                    Full name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                    class="w-full rounded-lg border border-gray-300 p-3 text-[15px] outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15"
                >
            </div>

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
                    class="w-full rounded-lg border border-gray-300 p-3 text-[15px] outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15"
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
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 p-3 text-[15px] outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15"
                >
            </div>

            <div class="mb-[18px]">
                <label for="password_confirmation" class="mb-[7px] block text-sm font-bold text-gray-700">
                    Confirm password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 p-3 text-[15px] outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15"
                >
            </div>

            <button
                type="submit"
                class="w-full cursor-pointer rounded-lg bg-blue-600 p-[13px] text-base font-bold text-white transition-colors duration-200 hover:bg-blue-700"
            >
                Create account
            </button>
        </form>

        <div class="mt-[22px] text-center text-sm text-gray-500">
            Already have an account?
            <a href="{{ url('/login') }}" class="text-blue-600 no-underline hover:underline">
                Log in
            </a>
        </div>

    </div>

</body>
</html>