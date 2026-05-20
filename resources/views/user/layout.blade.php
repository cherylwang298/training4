<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    
   <title>@yield('title', 'Online Library')</title>


    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

    <!-- Navbar -->
{{-- <nav class="bg-slate-800 text-white px-10 py-5 flex justify-between items-center shadow-md">

    <h1 class="text-3xl font-bold tracking-wide">
        BookSpace
    </h1>

    <ul class="flex gap-8 text-sm font-medium">

        <li>
            <a href="/" class="hover:text-gray-300 transition">
                Home
            </a>
        </li>

        @auth

            <li>
                <a href="/books" class="hover:text-gray-300 transition">
                    Books
                </a>
            </li>

            <li>
                <a href="/collection" class="hover:text-gray-300 transition">
                    Collection
                </a>
            </li>

            <li>
                <a href="/profile" class="hover:text-gray-300 transition">
                    Profile
                </a>
            </li>

            <li>
                <a class="hover:text-gray-300 transition">
                   
                   <form action="{{route('logout')}}" method="POST">
                    @csrf
                    @method('POST')
                    <button type="submit">
                    Logout
                    </button>
                </form>
                </a>
            </li>

        @endauth

        @guest

            <li>
                <a href="{{ route('open.login') }}" class="hover:text-gray-300 transition">
                    Login
                </a>
            </li>

        @endguest

    </ul>

</nav> --}}

<nav class="bg-slate-800 text-white px-10 py-5 flex justify-between items-center shadow-md">

    <h1 class="text-3xl font-bold tracking-wide">
        Online Library
    </h1>

    <ul class="flex gap-8 text-sm font-medium items-center">

        <li>
            <a href="{{route('home')}}" class="hover:text-gray-300 transition">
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


@yield('content')

@yield('script')
</body>
</html>