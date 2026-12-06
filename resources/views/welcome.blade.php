
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>AI Builds My Website</title>
</head>

<body class="m-0 box-border bg-gray-50 font-sans text-gray-900">

    <nav class="flex h-[75px] items-center justify-between border-b border-gray-200 bg-white px-[5%] min-[701px]:px-[8%]">
        <div class="text-[17px] font-bold text-gray-900 min-[701px]:text-[21px]">
            AI Builds My Website
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}"
               class="rounded-lg border border-blue-600 px-5 py-[11px] text-sm font-bold text-blue-600 transition-colors duration-200 hover:bg-blue-50">
                Log in
            </a>

            <a href="{{ route('register') }}"
               class="rounded-lg border border-blue-600 bg-blue-600 px-5 py-[11px] text-sm font-bold text-white transition-colors duration-200 hover:bg-blue-700">
                Get Started
            </a>
        </div>
    </nav>

    <section class="flex min-h-[550px] flex-col items-center justify-center bg-gradient-to-br from-blue-50 to-violet-50 px-5 py-24 text-center min-[701px]:min-h-[620px] min-[701px]:py-[100px]">

        <div class="mb-[25px] rounded-full bg-blue-100 px-[15px] py-2 text-[13px] font-bold text-blue-700">
            Your business deserves a website
        </div>

        <h1 class="m-0 max-w-[800px] text-[clamp(38px,6vw,64px)] leading-[1.12] tracking-[-2px]">
            Your website.<br>
            <span class="text-blue-600">Built by AI.</span>
        </h1>

        <p class="my-[25px] mb-8 max-w-[620px] text-lg leading-[1.7] text-gray-500">
            Tell us about your business, share your existing information
            and let AI turn it into a professional website ready to publish.
            No coding required.
        </p>

        <div class="flex flex-wrap justify-center gap-[14px]">
            <a href="{{ route('register') }}"
               class="rounded-lg border border-blue-600 bg-blue-600 px-[25px] py-[15px] text-[15px] font-bold text-white transition-colors duration-200 hover:bg-blue-700">
                Build My Website &rarr;
            </a>

            <a href="{{ route('login') }}"
               class="rounded-lg border border-blue-600 px-[25px] py-[15px] text-[15px] font-bold text-blue-600 transition-colors duration-200 hover:bg-blue-50">
                I Already Have an Account
            </a>
        </div>

    </section>

    <section class="px-[5%] py-[75px] text-center min-[701px]:px-[8%]">

        <h2 class="mb-3 text-[32px] font-bold">
            From business information to website
        </h2>

        <p class="mb-[45px] text-gray-500">
            Everything you need to establish your online presence.
        </p>

        <div class="mx-auto grid max-w-[1100px] grid-cols-1 gap-[25px] min-[701px]:grid-cols-3">

            <div class="rounded-xl border border-gray-200 bg-white p-[30px] text-left">
                <div class="mb-[18px] text-[30px]">📄</div>
                <h3 class="mb-[10px] text-lg font-bold">
                    Share Your Information
                </h3>
                <p class="text-sm leading-[1.6] text-gray-500">
                    Provide your business details, social media links,
                    documents, price lists and photos.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-[30px] text-left">
                <div class="mb-[18px] text-[30px]">✨</div>
                <h3 class="mb-[10px] text-lg font-bold">
                    Let AI Build It
                </h3>
                <p class="text-sm leading-[1.6] text-gray-500">
                    AI analyzes your information and creates website
                    content and sections tailored to your business.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-[30px] text-left">
                <div class="mb-[18px] text-[30px]">🌐</div>
                <h3 class="mb-[10px] text-lg font-bold">
                    Publish Your Website
                </h3>
                <p class="text-sm leading-[1.6] text-gray-500">
                    Customize your generated website, make changes
                    and publish it to a public URL.
                </p>
            </div>

        </div>

    </section>

    <footer class="border-t border-gray-200 px-6 py-[25px] text-center text-[13px] text-gray-400">
        &copy; {{ date('Y') }} AI Builds My Website. All rights reserved.
    </footer>

</body>
</html>
