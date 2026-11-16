<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartWaste')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        #loading {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .3);
            z-index: 2000;
        }
    </style>
</head>

<body class="bg-body-tertiary">

    @include('partials.navbar')

    <div id="loading" class="justify-content-center align-items-center">
        <div class="spinner-border text-light"></div>
    </div>

    <main class="container py-4">
        @include('partials.alert')
        @yield('content')
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ajaxStart(function() {
            $('#loading').css('display', 'flex');
        });
        $(document).ajaxStop(function() {
            $('#loading').hide();
        });

        var tema = localStorage.getItem('tema') || 'light';
        $('html').attr('data-bs-theme', tema);
        $('#btn-tema').click(function() {
            tema = (tema == 'light') ? 'dark' : 'light';
            $('html').attr('data-bs-theme', tema);
            localStorage.setItem('tema', tema);
        });
    </script>
    @stack('scripts')
</body>

</html>
