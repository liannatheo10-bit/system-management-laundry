<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #fff;
        }

        .content-wrapper {
            min-height: calc(100vh - 120px);
        }

        .menu-link {
            display: block;
            padding: 10px 12px;
            color: #6c757d;
            border-radius: 8px;
            text-decoration: none;
        }

        .menu-link.active,
        .menu-link:hover {
            background: #eef2ff;
            color: #0d6efd;
        }

        .card-icon {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
@if(Route::currentRouteName() != 'order.rate.page')
{{-- Top Navbar --}}
@include('partials.navbar')


<div class="d-flex">
    {{-- Sidebar --}}
    @include('partials.sidebar')
@endif
    

    {{-- Main ContentT --}}
    <div class="flex-grow-1 p-4 content-wrapper">
        @yield('content')
    </div>
</div>

@if(Route::currentRouteName() != 'order.rate.page')
{{-- Footer --}}
@include('partials.footer')
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
