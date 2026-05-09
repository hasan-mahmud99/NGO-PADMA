<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        @yield('title')
    </title>
    {{-- favicon --}}
    @php($siteFaviconVersion = favicon_version())
    <link rel="icon" href="{{ url('/favicon.ico') }}?v={{ $siteFaviconVersion }}">
    <link rel="shortcut icon" href="{{ url('/favicon.ico') }}?v={{ $siteFaviconVersion }}">
 
    {{-- bootstrap css --}}
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    {{-- css --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        .breadcrumbs {
            position: relative;
            padding: 78px 0 112px;
            background-color: #0b2530;
            overflow: hidden;
            border-bottom: 4px solid #ef233c;
        }
        .breadcrumbs::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, rgba(10, 35, 56, 0.88), rgba(49, 150, 185, 0.78));
            z-index: 0;
        }
        .breadcrumbs > .container {
            position: relative;
            z-index: 2;
        }
        .breadcrumbs h2 {
            font-size: clamp(1.8rem, 3.4vw, 3rem);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 8px;
            color: #ffffff;
        }
        .breadcrumbs p,
        .breadcrumbs .text-light {
            color: #dbeafe !important;
        }
        .breadcrumbs .breadcrumb {
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: 0.7px;
        }
    </style>
    @stack('css')
</head>
<body>
    @include('header')

        @yield('content')

    @include('footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>
    {{-- <script>
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });
    </script> --}}

    @stack('js')

</body>
</html>
