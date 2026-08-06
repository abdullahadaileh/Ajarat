<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @include('landingpage.includes.head')
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    
    @include('landingpage.includes.navbar')

    <main class="min-h-screen">
        @yield('content')
    </main>

    @include('landingpage.includes.footer')

</body>
</html>