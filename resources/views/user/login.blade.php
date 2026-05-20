<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login - Online Library</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-6">

    <div class="bg-white w-full max-w-md p-10 rounded-2xl shadow-lg">

        <h1 class="text-4xl font-bold text-center text-slate-800 mb-2">
            Online Library
        </h1>

        <p class="text-center text-gray-500 mb-8">
            Login to continue
        </p>

        <form action="{{route('user.login')}}" class="space-y-5" action="" method = "POST">
            @csrf
            @method('POST')
            <div>
                <label class="block mb-2 font-medium">
                    Email
                </label>

                <input 
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-slate-500"
                >
            </div>

            <div>
                <label class="block mb-2 font-medium">
                    Password
                </label>

                <input 
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-slate-500"
                >
            </div>

            <button 
                type="submit"
                class="w-full bg-slate-800 text-white py-3 rounded-xl hover:bg-slate-700 transition"
            >
                Login
            </button>

        </form>

    </div>

</body>
</html>