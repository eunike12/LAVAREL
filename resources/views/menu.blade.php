@extends('layout.master')

@section('title', 'Menu')

@section('content')
<!-- Hero Section Menu -->
<section class="menu-hero">
  <div class="container">
    <h1>Menu Premium Yaviz Chicken</h1>
    <p class="lead">
      Nikmati berbagai pilihan menu lezat dengan kualitas premium yang dibuat khusus untuk Anda
    </p>
  </div>
</section>

<!-- Menu Grid Section -->
<section class="menu-section">
  <div class="container">
    <div class="menu-grid">
      <!-- Paket A -->
      <div class="menu-card">
        <div class="menu-image">
          <img src="{{ asset('asset/img/PAKET-A.jpg') }}" alt="Paket A">
          <div class="menu-badge">Best Seller</div>
        </div>
        <div class="menu-content">
          <h3>PAKET A</h3>
          <ul class="menu-items">
            <li><i class="fas fa-check"></i> AYAM BAKAR SPESIAL</li>
            <li><i class="fas fa-check"></i> ES TEH MANIS</li>
            <li><i class="fas fa-check"></i> NASI PUTIH</li>
            <li><i class="fas fa-check"></i> SAMBAL</li>
          </ul>
          <div class="price">Rp 18.000</div>
          <button class="order-btn">
            <i class="fas fa-shopping-cart"></i> Pesan Sekarang
          </button>
        </div>
      </div>

      <!-- Paket B -->
      <div class="menu-card">
        <div class="menu-image">
          <img src="{{ asset('asset/img/PAKET-B.jpg') }}" alt="Paket B">
          <div class="menu-badge">Crispy</div>
        </div>
        <div class="menu-content">
          <h3>PAKET B</h3>
          <ul class="menu-items">
            <li><i class="fas fa-check"></i> AYAM KREMES RENYAH</li>
            <li><i class="fas fa-check"></i> ES TEH MANIS</li>
            <li><i class="fas fa-check"></i> NASI PUTIH</li>
            <li><i class="fas fa-check"></i> SAMBAL</li>
          </ul>
          <div class="price">Rp 15.000</div>
          <button class="order-btn">
            <i class="fas fa-shopping-cart"></i> Pesan Sekarang
          </button>
        </div>
      </div>

      <!-- Paket C -->
      <div class="menu-card">
        <div class="menu-image">
          <img src="{{ asset('asset/img/PAKET-C.jpg') }}" alt="Paket C">
          <div class="menu-badge">Spicy</div>
        </div>
        <div class="menu-content">
          <h3>PAKET C</h3>
          <ul class="menu-items">
            <li><i class="fas fa-check"></i> AYAM GEPREK PEDAS</li>
            <li><i class="fas fa-check"></i> ES TEH MANIS</li>
            <li><i class="fas fa-check"></i> NASI PUTIH</li>
            <li><i class="fas fa-check"></i> SAMBAL</li>
          </ul>
          <div class="price">Rp 15.000</div>
          <button class="order-btn">
            <i class="fas fa-shopping-cart"></i> Pesan Sekarang
          </button>
        </div>
      </div>

      <!-- Paket D -->
      <div class="menu-card">
        <div class="menu-image">
          <img src="{{ asset('asset/img/PAKET-D.jpg') }}" alt="Paket D">
          <div class="menu-badge">Grilled</div>
        </div>
        <div class="menu-content">
          <h3>PAKET D</h3>
          <ul class="menu-items">
            <li><i class="fas fa-check"></i> LELE BAKAR SPESIAL</li>
            <li><i class="fas fa-check"></i> ES TEH MANIS</li>
            <li><i class="fas fa-check"></i> NASI PUTIH</li>
            <li><i class="fas fa-check"></i> SAMBAL</li>
          </ul>
          <div class="price">Rp 15.000</div>
          <button class="order-btn">
            <i class="fas fa-shopping-cart"></i> Pesan Sekarang
          </button>
        </div>
      </div>

      <!-- Paket E -->
      <div class="menu-card">
        <div class="menu-image">
          <img src="{{ asset('asset/img/PAKET-E.jpg') }}" alt="Paket E">
          <div class="menu-badge">Crispy</div>
        </div>
        <div class="menu-content">
          <h3>PAKET E</h3>
          <ul class="menu-items">
            <li><i class="fas fa-check"></i> LELE GORENG RENYAH</li>
            <li><i class="fas fa-check"></i> ES TEH MANIS</li>
            <li><i class="fas fa-check"></i> NASI PUTIH</li>
            <li><i class="fas fa-check"></i> SAMBAL</li>
          </ul>
          <div class="price">Rp 12.000</div>
          <button class="order-btn">
            <i class="fas fa-shopping-cart"></i> Pesan Sekarang
          </button>
        </div>
      </div>

      <!-- Paket F - Special Combo -->
      <div class="menu-card featured">
        <div class="menu-image">
          <img src="{{ asset('asset/img/PAKET-FAMILY.jpg') }}" alt="Paket Special">
          <div class="menu-badge special">Special</div>
        </div>
        <div class="menu-content">
          <h3>PAKET FAMILY</h3>
          <ul class="menu-items">
            <li><i class="fas fa-check"></i> AYAM BAKAR 1 EKOR </li>
            <li><i class="fas fa-check"></i> 4 ES TEH MANIS</li>
            <li><i class="fas fa-check"></i> NASI PUTIH 4 PORSI</li>
            <li><i class="fas fa-check"></i> 4 JENIS SAMBAL</li>
          </ul>
          <div class="price">Rp 65.000</div>
          <div class="discount">Hemat Rp 15.000</div>
          <button class="order-btn special-btn">
            <i class="fas fa-crown"></i> Pesan Paket Keluarga
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="menu-cta">
  <div class="container">
    <div class="cta-content">
      <h2>Masih Bingung Memilih Menu?</h2>
      <p>Hubungi kami untuk konsultasi menu terbaik sesuai selera Anda</p>
      <div class="cta-buttons">
        <a href="https://wa.me/6281234567890" class="btn btn-whatsapp">
          <i class="fab fa-whatsapp"></i> Chat via WhatsApp
        </a>
        <a href="{{ route('contact') }}" class="btn btn-secondary">
          <i class="fas fa-phone"></i> Hubungi Kami
        </a>
      </div>
    </div>
  </div>
</section>
@endsection