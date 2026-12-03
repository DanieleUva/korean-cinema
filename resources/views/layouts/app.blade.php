<!DOCTYPE html>
<html lang="it" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cinema coreano')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- NAVBAR ELEGANTE -->
    <header class="navbar">
      <div class="navbar__inner">
        <a href="#" class="navbar__logo">Cinema Coreano</a>
        <nav class="navbar__links">
          <a href="#park-chan-wook">Park Chan-wook</a>
          <a href="#bong-joon-ho">Bong Joon-ho</a>
          <a href="#altri-registi">Altri Registi</a>
        </nav>
      </div>
    </header>

    @yield('content')

</body>
</html>