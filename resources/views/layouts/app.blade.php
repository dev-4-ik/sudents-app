<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Two</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="min-h-screen">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </div>
    @livewireScripts
</body>
</html>
