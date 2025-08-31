<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"> {{-- atau gunakan bootstrap jika perlu --}}
</head>
<body>
    <div class="container mt-5">
        @yield('content')
    </div>
</body>
</html>
