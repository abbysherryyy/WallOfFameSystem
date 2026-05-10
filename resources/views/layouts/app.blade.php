<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wall of Fame</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Optional Font -->
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('images/LogoKPM.png') }}" type="image/png">
    
</head>
<body>
    <div class="page-wrapper">
    <!-- Navbar -->
    @include('components.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')
    </div>
</body>
</html>



