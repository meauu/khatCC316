@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="hero-box">
        <h1 style="font-size: 3.5rem; margin-bottom: 1rem;">Welcome to CARLOS POGI SHOP</h1>
        <p style="font-size: 1.3rem; color: #666; max-width: 800px; margin: 0 auto;">Curated minimalist essentials with timeless style and unmatched quality.</p>
    </div>

    <div class="products-grid">
        <div class="product-card">
            <img src="{{ asset('images/kjh.jpg') }}" alt="MULTIFUNCTIONAL NAIL CLIPPER">
            <h3>MULTIFUNCTIONAL NAIL CLIPPER</h3>
            <p>$129.00</p>
        </div>
        <div class="product-card">
            <img src="{{ asset('images/asd.jpg') }}" alt="CYCLOPS EYEGLASSES">
            <h3>CYCLOPS EYEGLASSES</h3>
            <p>$89.00</p>
        </div>
        <div class="product-card">
            <img src="{{ asset('images/awe.jpg') }}" alt="PORTABLE FLASHDRIVE">
            <h3>THUMB PORTABLE FLASHDRIVE</h3>
            <p>$199.00</p>
        </div>
    </div>
@endsection