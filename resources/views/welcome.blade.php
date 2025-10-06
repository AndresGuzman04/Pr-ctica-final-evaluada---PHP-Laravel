<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proyectos - @yield('title')</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

        @stack('css-datatable')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
        <link href="{{ asset('css/template.css') }}" rel="stylesheet" />
        
        @stack('css')
</head>
<body class="sb-nav-fixed">
    <x-navigation-header/>

    <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <x-navigation-menu/>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    @yield('content')
                </main>
                <x-footer/>
            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>  
        <script src="{{ asset('js/scripts.js') }}"></script>
        @stack('js')
</body>
</html>