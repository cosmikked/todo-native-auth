<!DOCTYPE html>
<html lang="en" data-theme="lofi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - To Do' : 'To Do' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body id="body">
<nav id="navbar">
    <div id="navbar-start">
        <a href="/register" id="navbar-brand">To Do</a>
    </div>
    <div id="navbar-end">
        <a href="/login" id="btn-signin">Sign In</a>
        <a href="/register" id="btn-signup">Sign Up</a>
    </div>
</nav>

<main id="main-content">
    {{ $slot }}
</main>

{{--    <footer id="footer">--}}
{{--        <div id="footer-content">--}}
{{--            <p id="footer-text">© {{ date('Y') }} Chirper - Built with Laravel and ❤️</p>--}}
{{--        </div>--}}
{{--    </footer>--}}
</body>

</html>
