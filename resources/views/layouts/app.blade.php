<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saffron Sanctuary</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <!-- AOS CSS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

</head>
<body class="bg-white text-gray-900 font-sans overflow-x-hidden">

  <!-- NAVBAR -->
  @include('partials.nav')

  <!-- Page Content -->
  <main>
    @yield('content')
  </main>

    @include('partials.footer')
  <!-- Alpine.js for Mobile Menu -->
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <script>
    const btn = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');
    btn.addEventListener('click', () => {
      menu.classList.toggle('hidden');
    });
  </script>
  <!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,       // animation duration in ms
    easing: 'ease-in-out', 
    once: true,          // animate only once
    mirror: false
  });
</script>

</body>
</html>
