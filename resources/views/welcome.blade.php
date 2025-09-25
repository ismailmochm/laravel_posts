<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body class="bg-white w-screeen h-screen">

    <div class="flex flex-col w-full h-full">
        <nav class="bg-blue-400 p-4 shadow-md flex justify-between items-center">
            <div class="text-white text-xl font-bold">Dashboard</div>
            <div>
                <a href="/login" class="text-white hover:underline mx-2">Login</a>
                <a href="/register" class="text-white hover:underline mx-2">Register</a>
            </div>
        </nav>

        <div class="flex-col flex items-center justify-center h-full w-full">
            <h1 class="text-4xl font-bold mb-4">Welcome to the Dashboard</h1>
            <p class="text-lg">This is a simple dashboard layout using Tailwind CSS and Blade templating.</p>
        </div>
    </div>

</body>

</html>
