<x-app-layout title="Beranda">
    @vite('resources/css/home.css')
    <div class="hero-section">
        <div class="container">
            <div class="hero-grid">
                <img src="{{ asset('image/Rajutan.png') }}" alt="Wanita sedang merajut di sofa" class="hero-image">
                
                <div class="hero-content">
                    <h1>Gunakan Rajutan<br><span class="highlight-text">Terbaik Kami</span></h1>
                    <p class="subtitle">Rajutan handmade berkualitas tinggi untuk tas, pakaian, dan aksesoris.</p>
                    <div class="button-group">
                        @auth
                            <a href="{{ route('products.index') }}" class="btn btn-primary">Lihat Produk</a>
                            <a href="{{ route('cart.index') }}" class="btn btn-secondary">Keranjang Belanja</a>
                        @else
                            <a href="#products" class="btn btn-primary">Belanja Sekarang</a>
                            <a href="{{ route('register') }}" class="btn btn-secondary">Daftar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="product-section" id="products">
        <div class="container">
            <div class="section-header">
                <h2>Produk <span class="highlight-text">Rajutan Pilihan</span></h2>
                <p>Jelajahi koleksi produk populer dan temukan rilisan terbaru yang siap melengkapi gaya Anda.</p>
            </div>

            <div class="category-wrapper">
                <div class="category-header">
                    <h3>Produk Populer</h3>
                    <p>Dipilih dari produk dengan penjualan dan minat tertinggi.</p>
                </div>
                <div class="product-grid">
                    @forelse($popularProducts as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="empty-state">
                            <h3>Belum Ada Produk Populer</h3>
                            <p>Produk populer akan muncul ketika ada penjualan atau interaksi yang tinggi.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="category-wrapper">
                <div class="category-header">
                    <h3>Produk Terbaru</h3>
                    <p>Update terbaru dari katalog kami.</p>
                </div>
                
                <div class="filter-container">
                    <form method="GET" action="{{ route('home') }}" class="filter-form">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk rajutan..." class="search-input">
                        <select name="category_id" class="category-select">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-search">Cari</button>
                    </form>
                </div>

                <div class="product-grid">
                    @forelse($latestProducts as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="empty-state">
                            <h3>Produk Tidak Ditemukan</h3>
                            <p>Maaf, tidak ada produk yang cocok dengan pencarian Anda.</p>
                            <a href="{{ route('home') }}" class="btn btn-primary">Lihat Semua Produk</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>