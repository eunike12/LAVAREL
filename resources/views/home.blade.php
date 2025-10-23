@extends('layout.master')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1 class="hero-title">Selamat Datang di <span>Yaviz Chicken</span></h1>
    <p class="hero-subtitle">Experience the Art of Premium Chicken Cuisine</p>
    <p class="hero-description">
      Menghadirkan cita rasa ayam premium dengan resep turun-temurun, 
      dipadu dengan bahan-bahan pilihan dan teknik memasak modern.
    </p>
    <div class="hero-buttons">
      <a href="{{ route('menu') }}" class="btn btn-primary">
        <i class="fas fa-utensils"></i> Jelajahi Menu
      </a>
      <a href="{{ route('contact') }}" class="btn btn-secondary">
        <i class="fas fa-store"></i> Kunjungi Outlet
      </a>
    </div>
  </div>
</section>

<!-- Features Section -->
<section class="features-section">
  <div class="container">
    <div class="section-header">
      <h2>Mengapa Memilih Yaviz Chicken?</h2>
      <p>Keunggulan yang membuat kami berbeda</p>
    </div>
    
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-leaf"></i>
        </div>
        <h3>Bahan Premium</h3>
        <p>Menggunakan ayam segar pilihan dan bumbu rempah asli berkualitas tinggi</p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-clock"></i>
        </div>
        <h3>Fresh Cooked</h3>
        <p>Dimasak langsung saat pemesanan untuk menjaga kesegaran dan cita rasa</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-truck"></i>
        </div>
        <h3>Delivery Eksklusif</h3>
        <p>Pengiriman cepat dengan packaging premium untuk menjaga kualitas</p>
      </div>
    </div>
  </div>
</section>
@endsection