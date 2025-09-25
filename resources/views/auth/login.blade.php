<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body class="flex flex-col items-center justify-center h-screen w-screen bg-white">

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="w-100 h-100">
        <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

        <form method="POST" action="{{ url('/login') }}" class="border border-gray-300 shadow p-6 rounded bg-white">
            @csrf
            <div class="flex flex-col mb-3">
                <label class="mb-2">Email</label>
                <input placeholder="Enter your email" type="email" name="email"
                    class="border border-gray-300 p-2 rounded text-gray-300" required>
            </div>

            <div class="flex flex-col mb-3">
                <label class="mb-2">Password</label>
                <input placeholder="Enter your password" type="password" name="password"
                    class="border border-gray-300 p-2 rounded  text-gray-300" required>
            </div>

            <button type="submit" class="bg-blue-500 text-white w-full px-5 py-2 rounded mt-3">Login</button>
        </form>
    </div>

</body>

</html>
