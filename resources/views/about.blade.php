@extends('layout.master')

@section('title', 'Tentang Kami')

@section('content')
<!-- Hero Section -->
<section class="page-hero">
  <div class="container">
    <h1>Tentang Yaviz Chicken</h1>
    <p class="hero-subtitle">Cerita di Balik Kelezatan Setiap Gigitan</p>
  </div>
</section>

<!-- Story Section -->
<section class="story-section">
  <div class="container">
    <div class="story-grid">
      <div class="story-content">
        <div class="section-header">
          <h2>Our Story</h2>
          <p class="accent-text">Since 2020</p>
        </div>
        <p class="story-description">
          Yaviz Chicken lahir dari passion terhadap cita rasa ayam yang autentik. 
          Berdiri sejak 2020, kami berkomitmen menghadirkan pengalaman kuliner premium 
          dengan menggunakan bahan-bahan terbaik dan resep turun-temurun.
        </p>
        <p class="story-description">
          Setiap hidangan kami sajikan dengan penuh cinta dan perhatian terhadap detail, 
          menjadikan Yaviz Chicken destinasi utama para pecinta ayam berkualitas.
        </p>
        
        <div class="story-stats">
          <div class="stat-item">
            <div class="stat-number">5+</div>
            <div class="stat-label">Tahun Pengalaman</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">50K+</div>
            <div class="stat-label">Pelanggan Setia</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">15+</div>
            <div class="stat-label">Menu Premium</div>
          </div>
        </div>
      </div>
      
      <div class="story-image">
        <div class="image-placeholder">
          <i class="fas fa-utensils"></i>
          <p>Our Kitchen</p>
        </div>
        <div class="image-overlay"></div>
      </div>
    </div>
  </div>
</section>

<!-- Values Section -->
<section class="values-section">
  <div class="container">
    <div class="section-header center">
      <h2>Nilai Kami</h2>
      <p>Prinsip yang kami pegang teguh</p>
    </div>
    
    <div class="values-grid">
      <div class="value-card">
        <div class="value-icon">
          <i class="fas fa-star"></i>
        </div>
        <h3>Kualitas Terbaik</h3>
        <p>Hanya menggunakan bahan premium dan proses terbaik</p>
      </div>
      
      <div class="value-card">
        <div class="value-icon">
          <i class="fas fa-heart"></i>
        </div>
        <h3>Dibuat dengan Cinta</h3>
        <p>Setiap hidangan disiapkan dengan passion dan perhatian</p>
      </div>
      
      <div class="value-card">
        <div class="value-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Hygienis & Aman</h3>
        <p>Standar kebersihan dan keamanan pangan yang ketat</p>
      </div>
    </div>
  </div>
</section>
@endsection