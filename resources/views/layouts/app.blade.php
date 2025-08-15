<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>@yield('title', 'IETI App')</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 text-white">
            <a class="navbar-brand" href="#">IETI</a>
        </nav>

        @include('partials.sidebar');

        <main class="container py-4">
            @yield('content');
        </main>

        <footer class="bg-light text-center p-3">
            &copy; {{ date('Y') }} IETI. All rights reserved.
        </footer>
    </body>
</html>
