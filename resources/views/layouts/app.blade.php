<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Bocoum Immobilière')</title>

    <!-- Tailwind CDN (rapide pour dev) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <!-- Meta -->
    <meta name="description" content="Bocoum Immobilière - Agence immobilière">
</head>
<body class="bg-gray-50 text-gray-800">

@include('partials.header')

<main class="container mx-auto px-4 py-8">
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

@include('partials.footer')

<!-- Petit script pour le menu mobile -->
<script>
    function toggleMenu() {
        const m = document.getElementById('mobile-menu');
        m.classList.toggle('hidden');
    }
    function previewImages() {
        const preview = document.getElementById('preview');
        preview.innerHTML = '';
        const files = document.getElementById('images').files;
        if(files) {
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('w-full','h-32','object-cover','rounded');
                    preview.appendChild(img);
                }
                reader.readAsDataURL(file);
            });
        }
    }

</script>

</body>
</html>
