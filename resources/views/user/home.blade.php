<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Online Library</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

<!-- Navbar -->
<nav class="bg-slate-800 text-white px-10 py-5 flex justify-between items-center shadow-md">

    <h1 class="text-3xl font-bold tracking-wide">
        BookSpace
    </h1>

    <ul class="flex gap-8 text-sm font-medium items-center">

        <li>
            <a href="/" class="hover:text-gray-300 transition">
                Home
            </a>
        </li>

        @if(session()->has('user'))

            <li>
                <a href="{{route('books')}}" class="hover:text-gray-300 transition">
                    Books
                </a>
            </li>

            <li>
                <a href="/library" class="hover:text-gray-300 transition">
                    Library
                </a>
            </li>

            <li>
                <a href="/profile" class="hover:text-gray-300 transition">
                    Profile
                </a>
            </li>

            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="hover:text-gray-300 transition">
                        Logout
                    </button>
                </form>
            </li>

        @else

            <li>
                <a href="{{ route('open.login') }}"
                   class="hover:text-gray-300 transition">

                    Login

                </a>
            </li>

        @endif

    </ul>

</nav>

<!-- Hero Section -->
<section class="flex-1 flex items-center justify-center px-6">

    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-lg p-16 text-center">

        <h2 class="text-5xl font-bold mb-6 text-slate-800 leading-tight">
            Online Library
        </h2>

        <p class="text-gray-600 text-lg max-w-2xl mx-auto mb-8 leading-relaxed">
            Discover your favorite books, explore categories,
            and enjoy a simple online library experience.
        </p>

        @if(!session()->has('user'))

            <a href="{{ route('open.login') }}"
               class="inline-block bg-slate-800 text-white px-8 py-3 rounded-xl hover:bg-slate-700 transition duration-300 shadow">

                Login to Continue

            </a>

        @else

            <a href="/books"
               class="inline-block bg-slate-800 text-white px-8 py-3 rounded-xl hover:bg-slate-700 transition duration-300 shadow">

                Explore Books

            </a>

        @endif

    </div>

</section>

</body>
</html>