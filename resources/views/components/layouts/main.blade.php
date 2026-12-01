<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Barroc Intens</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/logo-groot/Logo6_groot.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>
    <header>
        <x-navbar />
    </header>
    <main>
        {{ $slot }}
    </main>
    <footer>
    </footer>
</body>

</html>
