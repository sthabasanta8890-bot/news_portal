
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    {{-- @php
        $category_news = App\Models\Category::all();
    @endphp --}}

    <header class="sticky top-0 z-50 backdrop-blur-md bg-gradient-to-r from-slate-900 via-blue-900 to-cyan-900 shadow-2xl border-b border-white/10">

    <nav class="container mx-auto flex items-center justify-between px-4 sm:px-6 lg:px-8 py-4">

        <!-- Logo -->
        <a href="/" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-wide bg-gradient-to-r from-green-300 via-cyan-300 to-blue-400 bg-clip-text text-transparent hover:scale-105 transition duration-300">
            News Portal
        </a>

        <!-- Menu -->
        <ul id="menu" class="hidden lg:flex items-center gap-4 xl:gap-8 text-white font-medium">

            @foreach ($category_news as $news)
                <li>
                     <a href="#" class="relative transition-all duration-300 hover:text-cyan-300 after:absolute after:left-0 after:-bottom-2 after:h-[2px] after:w-0 after:bg-cyan-300 after:transition-all after:duration-300 hover:after:w-full">
                        {{ $news->title }}
                    </a>
                </li>
            @endforeach

        </ul>

        <!-- Mobile Menu Button -->
        <button id="menu-btn" class="lg:hidden text-white text-3xl">
            ☰
        </button>

    </nav>

    <!-- Mobile Menu -->
    <ul id="mobile-menu" class="hidden lg:hidden flex-col gap-4 px-6 pb-5 text-white font-medium">

        @foreach ($category_news as $news)
            <li>
                <a href="#" class="block hover:text-cyan-300 py-2">
                    {{ $news->title }}
                </a>
            </li>
        @endforeach

    </ul>

</header>

<script>
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    menuBtn.addEventListener('click', function () {
        mobileMenu.classList.toggle('hidden');
        mobileMenu.classList.toggle('flex');
    });
</script>

</body>
</html>
