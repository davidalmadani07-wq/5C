<!doctype html>
<html lang="id">
<head>
    @include('layouts.components.head')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        @include('layouts.components.nav')
        @include('layouts.components.sidebar')
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <h1 class="mb-0 fs-3">@yield('judul')</h1>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    @include('layouts.components.pesan')
                    @yield('content')
                </div>
            </div>
        </main>
        @include('layouts.components.footer')
    </div>
    @include('layouts.components.scripts')
</body>
</html>
