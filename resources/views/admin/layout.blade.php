<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Panel - Online Library</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex min-h-screen">

    <aside class="w-64 bg-slate-900 text-white flex flex-col p-6 space-y-6">

        <h1 class="text-2xl font-bold">
            Admin Panel
        </h1>

        <nav class="flex flex-col gap-4 text-sm">

            <a href="/admin/dashboard" class="hover:bg-slate-700 p-2 rounded">
                Dashboard
            </a>

            <a href="{{route('admin.add-books')}}" class="hover:bg-slate-700 p-2 rounded">
                Add Book
            </a>

            <a href="/admin/books" class="hover:bg-slate-700 p-2 rounded">
                Manage Books
            </a>

            <a href="/" class="hover:bg-slate-700 p-2 rounded">
                Back to Website
            </a>

            <a class="hover:bg-slate-700 p-2 rounded">
               <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="hover:text-gray-300 transition">
                        Logout
                    </button>
                </form>
            </a>

        </nav>

    </aside>

    <main class="flex-1 p-10">

        @yield('content')

    </main>

</body>
</html>