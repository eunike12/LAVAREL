@extends('layout.master')

@section('title', 'Kontak')

@section('content')
<!-- Hero Section -->
<section class="contact-hero">
  <div class="container">
    <h1>Hubungi Yaviz Chicken</h1>
    <p class="hero-subtitle">
      Kami siap melayani Anda dengan sepenuh hati. Silakan hubungi kami untuk informasi, 
      pemesanan, atau sekedar menyampaikan saran.
    </p>
  </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
  <div class="container">
    <div class="contact-wrapper">
      <!-- Contact Form -->
      <div class="contact-form-container">
        <div class="form-header">
          <h2><i class="fas fa-comment-dots"></i> Form Masukan & Saran</h2>
          <p>Isi form berikut dan kami akan merespon secepatnya</p>
        </div>

        <form action="{{ route('contact.submit') }}" method="POST" class="contact-form">
          @csrf
          
          <div class="form-row">
            <div class="form-group">
              <label for="name">
                <i class="fas fa-user"></i> Nama Lengkap
              </label>
              <input 
                type="text" 
                name="name" 
                id="name" 
                placeholder
                class="form-input"
              >
            </div>

            <div class="form-group">
              <label for="phone">
                <i class="fas fa-phone"></i> Nomor HP / WhatsApp
              </label>
              <input 
                type="tel" 
                name="phone" 
                id="phone" 
                placeholder
                class="form-input"
              >
            </div>
          </div>

          <div class="form-group full-width">
            <label for="address">
              <i class="fas fa-map-marker-alt"></i> Alamat Lengkap
            </label>
            <input 
              type="text" 
              name="address" 
              id="address" 
              placeholder
              class="form-input"
            >
          </div>

          <div class="form-group full-width">
            <label for="message">
              <i class="fas fa-edit"></i> Pesan / Saran
            </label>
            <textarea
              name="message" 
              id="message" 
              placehold
              class="form-textarea"
            >
          </textarea>
          </div>

          <button type="submit" class="submit-btn">
            <i class="fas fa-paper-plane"></i>
            <span>Kirim Pesan</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Map Section -->
<section class="map-section">
  <div class="container">
    <div class="section-header">
      <h2><i class="fas fa-map"></i> Temukan Lokasi Kami</h2>
      <p>Kunjungi outlet Yaviz Chicken terdekat di kota Anda</p>
    </div>
    
    <div class="map-placeholder">
      <div class="map-content">
        <i class="fas fa-map-marked-alt"></i>
        <h3>Dusun II,Wirogunan,Kec.Kartasura</h3>
        <p>Outlet utama Yaviz Chicken</p>
        <div class="map-features">
          <div class="feature">
            <i class="fas fa-car"></i>
            <span>Parkir Luas</span>
          </div>
          <div class="feature">
            <i class="fas fa-wifi"></i>
            <span>Free WiFi</span>
          </div>
          <div class="feature">
            <i class="fas fa-utensils"></i>
            <span>Dine-in Available</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="contact-cta">
  <div class="container">
    <div class="cta-content">
      <h2>Siap Menikmati Kelezatan Yaviz Chicken?</h2>
      <p>Pesan sekarang dan rasakan pengalaman kuliner terbaik</p>
      <div class="cta-buttons">
        <a href="{{ route('menu') }}" class="btn btn-primary">
          <i class="fas fa-utensils"></i> Lihat Menu Lengkap
        </a>
        <a href="https://wa.me/6281234567890" class="btn btn-whatsapp">
          <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
        </a>
      </div>
    </div>
  </div>
</section>

<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endsection