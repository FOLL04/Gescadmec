{{-- resources/views/layouts/app.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'GESCADMEC') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- Si tu utilises Vite --}}
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">

  <body>
    @include('layouts.sidebar')

    <main class="main-content">
        @yield('content')
  

    </main>

        <div class="mt-8">
            {{-- Footer --}}
            @include('layouts.footer')
        </div>
    </div>

</body>
</html>
<style>
.main-content {
    margin-left: 280px; /* même largeur que la sidebar */
    padding: 30px;
    background-color: #f8fafc;
    min-height: 100vh;
}
</style>