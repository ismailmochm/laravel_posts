<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>


<body class="flex flex-col items-center justify-center h-screen w-screen bg-white">

    @if (!empty($successMessage))
        <div class="alert alert-success">
            {{ $successMessage }}
        </div>
    @endif

    <a href="{{ route('posts.index') }}"
        style="display:inline-block; background-color:#3B82F6; color:#fff; 
          padding:12px 24px; border-radius:6px; text-decoration:none; font-size:16px;">
        Masuk ke Dashboard
    </a>

</body>

</html>
