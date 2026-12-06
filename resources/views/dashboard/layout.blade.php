<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>AI Builds My Website</title>
</head>

<body class="m-0 h-screen overflow-hidden bg-gray-100 font-[Arial,sans-serif] text-gray-900">

    <nav class="flex h-[65px] shrink-0 items-center justify-between border-b border-gray-200 bg-white px-3 min-[651px]:px-[25px]">

        <h2 class="m-0 text-base font-bold min-[651px]:text-xl">
            AI Builds My Website
        </h2>

        <div class="flex items-center gap-[18px]">
            <span>
                {{ auth()->user()->name }}
            </span>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf

                <button
                    class="cursor-pointer rounded-md border-none bg-red-600 px-[14px] py-2 text-white transition-colors hover:bg-red-700"
                    type="submit"
                >
                    Log out
                </button>
            </form>
        </div>

    </nav>

    <div class="flex h-[calc(100vh-65px)]">

        @include('dashboard.sidebar')

        <main class="flex min-w-0 flex-1">

            <section class="flex min-w-0 flex-1 flex-col border-r border-gray-200">
                @include('dashboard.chat')
            </section>

            <section class="hidden min-w-0 flex-1 flex-col min-[900px]:flex">
                @include('dashboard.preview')
            </section>

        </main>

    </div>

</body>
</html>
