<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <style>
        nav ul { list-style: none; display: flex; gap: 20px; }
        nav ul li a { text-decoration: none; }
    </style>
</head>
<body>
    @include('navbar')
    <div>
        @yield('content')
    </div>
</body>
</html>
