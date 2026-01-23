<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rental PS BAMSV</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-gray-950 text-white overflow-y-scroll snap-y snap-mandatory h-screen">

    {{ $slot }}

    @livewireScripts
</body>
</html>
