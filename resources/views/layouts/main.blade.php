<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - SIMJK</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
        <a class="navbar-brand" href="/">SIMJK</a>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>
</body>
</html>
