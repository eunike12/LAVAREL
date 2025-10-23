<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') | Yaviz Chicken</title>
  
  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  
  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('asset/mystyle.css') }}">
</head>
<body>

  <!-- HEADER -->
  <header class="main-header">
    <nav class="navbar">
      <div class="nav-container">
        <a href="{{ route('home') }}" class="nav-logo">
        <img src="{{ asset('asset/img/logo-ayam.jpg') }}" alt="Yaviz Chicken" class="logo-img">
          <span class="brand-text">Yaviz Chicken</span>
        </a>

        <ul class="nav-menu">
          <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Home</span>
          </a></li>
          <li><a href="{{ route('menu') }}" class="nav-link {{ request()->routeIs('menu') ? 'active' : '' }}">
            <i class="fas fa-utensils"></i>
            <span>Menu</span>
          </a></li>
          <li><a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
            <i class="fas fa-info-circle"></i>
            <span>Tentang</span>
          </a></li>
          <li><a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
            <i class="fas fa-envelope"></i>
            <span>Kontak</span>
          </a></li>
        </ul>

        <a href="{{ route('menu') }}" class="cta-btn">
          <i class="fas fa-shopping-cart"></i>
          <span>Pesan Sekarang</span>
        </a>
      </div>
    </nav>
  </header>

  <!-- MAIN CONTENT -->
  <main class="main-content">
    @yield('content')
  </main>

  <!-- FOOTER -->
  <footer class="main-footer">
    <div class="footer-container">
      <div class="footer-content">
        <div class="footer-logo">
          <img src="{{ asset('asset/img/logo-ayam.jpg') }}" alt="Yaviz Chicken" class="footer-logo-img">
          <h3>Yaviz Chicken</h3>
        </div>
        <p class="footer-tagline">Experience Premium Chicken Cuisine</p>
        
        <div class="footer-links">
          <a href="{{ route('home') }}">Home</a>
          <a href="{{ route('menu') }}">Menu</a>
          <a href="{{ route('about') }}">Tentang</a>
          <a href="{{ route('contact') }}">Kontak</a>
        </div>
        
        <div class="footer-contact">
          <p><i class="fas fa-map-marker-alt"></i> Dusun II,Wirogunan,Kec.Kartasura</p>
          <p><i class="fas fa-phone"></i> +62 817-7289-3680</p>
          <p><i class="fas fa-clock"></i> 08:00 - 22:00 WIB</p>
        </div>
        
        <div class="social-links">
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>
      
      <div class="footer-bottom">
        <p>&copy; 2025 Yaviz Chicken. All rights reserved.</p>
      </div>
    </div>
  </footer>

</body>
</html>