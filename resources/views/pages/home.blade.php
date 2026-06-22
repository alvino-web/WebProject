@extends('layouts.app')

@section('title', 'Beranda - Portal Wisata & Budaya Delta Brantas Sidoarjo')
@section('meta_description', 'Jelajahi keindahan wisata, budaya, dan kuliner khas kawasan Delta Brantas Sidoarjo.')

@section('content')

    {{-- HERO --}}
    <x-hero
        badge="Portal Wisata & Budaya"
        title='Mengenal Lebih Dekat<br><span class="highlight">Delta Brantas Sidoarjo</span>'
        description="Jelajahi kekayaan alam, budaya, dan kuliner khas kawasan Delta Brantas. Dari hutan mangrove hingga situs bersejarah, temukan pesona yang tak terlupakan."
        image="https://images.unsplash.com/photo-1596402184320-4174ca1817e0?q=80&w=2070&auto=format&fit=crop"
        :buttons="[
            ['url' => '/explore', 'label' => 'Mulai Jelajah', 'style' => 'btn-primary', 'icon' => '<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'18\' height=\'18\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><circle cx=\'11\' cy=\'11\' r=\'8\'/><path d=\'m21 21-4.3-4.3\'/></svg>'],
            ['url' => '/tentang', 'label' => 'Pelajari Selengkapnya', 'style' => 'btn-outline'],
        ]"
    />

    {{-- TENTANG DELTA BRANTAS PREVIEW --}}
    <section class="section">
        <div class="container">
            <div class="about-preview-grid reveal">
                <div class="about-preview-content">
                    <span class="section-label">Tentang</span>
                    <h2 class="section-title">Kota Delta — Sebuah<br>Identitas yang Mengalir</h2>
                    <p class="section-subtitle">Sejak zaman dahulu, wilayah ini telah menjadi pusat geografis yang strategis. Air yang mengalir membawa kehidupan, delta yang menetap menggugah niat untuk terus berkembang.</p>

                    <div class="about-stats-row">
                        <div class="about-stat">
                            <span class="about-stat-number">1859</span>
                            <span class="about-stat-label">TAHUN DIDIRIKAN</span>
                        </div>
                        <div class="about-stat">
                            <span class="about-stat-number">714 km²</span>
                            <span class="about-stat-label">LUAS WILAYAH</span>
                        </div>
                    </div>

                    <a href="/tentang" class="btn btn-outline" style="margin-top: 24px;">Selengkapnya
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="about-preview-image reveal reveal-delay-2">
                    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=800&auto=format&fit=crop" alt="Delta Brantas Sidoarjo">
                    <blockquote class="about-quote">"Air yang mengalir membawa kehidupan, delta yang menetap menggugah niat."</blockquote>
                </div>
            </div>
        </div>
    </section>

    {{-- EXPLORE CATEGORIES --}}
    <section class="section section-alt">
        <div class="container">
            <div class="reveal">
                <span class="section-label">Explore</span>
                <h2 class="section-title">Jelajahi Keajaiban<br>Delta Brantas</h2>
                <p class="section-subtitle">Temukan pengalaman wisata yang sesuai dengan minat Anda, dari alam hingga budaya.</p>
            </div>

            <div class="explore-category-grid">
                @foreach($categories as $cat)
                    <a href="/explore/{{ $cat['slug'] }}" class="explore-category-card reveal reveal-delay-{{ $loop->iteration }}">
                        <div class="explore-category-image">
                            <img src="{{ $cat['image'] }}" alt="{{ $cat['label'] }}" loading="lazy">
                            <div class="explore-category-overlay"></div>
                            <span class="explore-category-count">{{ $cat['count'] }} Destinasi</span>
                        </div>
                        <div class="explore-category-body">
                            <span class="explore-category-icon">{{ $cat['icon'] }}</span>
                            <h3>{{ $cat['label'] }}</h3>
                            <p>{{ $cat['description'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FEATURED DESTINATION --}}
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-label">Destinasi Unggulan</span>
                    <h2 class="section-title">{{ $featuredNature['title'] }}</h2>
                </div>
                <p class="section-subtitle">Sekitar 30 menit dari pusat kota Sidoarjo, destinasi ini menawarkan pengalaman alam yang tak terlupakan.</p>
            </div>

            <div class="featured-dest-grid reveal">
                <div class="featured-dest-main">
                    <div class="destination-card featured-card">
                        <div class="destination-card-image">
                            <img src="{{ $featuredNature['image'] }}" alt="{{ $featuredNature['title'] }}" loading="lazy">
                            <div class="card-overlay"></div>
                            @if($featuredNature['badge'])
                                <span class="card-badge">{{ $featuredNature['badge'] }}</span>
                            @endif
                        </div>
                        <div class="destination-card-body">
                            <h3>
                                <a href="/explore/{{ $featuredNature['category'] }}/{{ $featuredNature['slug'] }}">{{ $featuredNature['title'] }}</a>
                            </h3>
                            <div class="card-location">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                {{ $featuredNature['location'] }}
                            </div>
                            <p class="card-desc">{{ $featuredNature['description'] }}</p>
                            <a href="/explore/{{ $featuredNature['category'] }}/{{ $featuredNature['slug'] }}" class="btn btn-primary btn-sm">
                                Jelajahi
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17l9.2-9.2M17 17V7H7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-more reveal">
                <a href="/explore/wisata-alam" class="btn btn-outline">Lihat Semua Wisata Alam
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- VISI & MISI PREVIEW --}}
    <section class="section section-alt">
        <div class="container">
            <div class="vision-preview reveal">
                <span class="section-label">Visi & Misi</span>
                <h2 class="section-title">Visi & Misi Kami</h2>
                <blockquote class="vision-quote">
                    "Menjadi destinasi wisata dan pusat ekonomi kreatif berbasis warisan budaya yang mandiri, lestari, dan mendorong pertumbuhan ekonomi berkelanjutan."
                </blockquote>
                <div class="vision-points">
                    <div class="vision-point">
                        <span class="vision-point-number">1</span>
                        <p>Melestarikan ekosistem alam dan keanekaragaman hayati Delta Brantas.</p>
                    </div>
                    <div class="vision-point">
                        <span class="vision-point-number">2</span>
                        <p>Membangun infrastruktur wisata yang ramah lingkungan dan berkelanjutan.</p>
                    </div>
                    <div class="vision-point">
                        <span class="vision-point-number">3</span>
                        <p>Memberdayakan masyarakat lokal melalui program ekonomi kreatif.</p>
                    </div>
                    <div class="vision-point">
                        <span class="vision-point-number">4</span>
                        <p>Mempromosikan Delta Brantas sebagai destinasi wisata internasional.</p>
                    </div>
                </div>
                <a href="/tentang" class="btn btn-outline" style="margin-top: 32px;">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>

    {{-- HARMONI DI TANAH DELTA --}}
    <section class="section">
        <div class="container">
            <div class="harmoni-grid reveal">
                <div class="harmoni-content">
                    <span class="section-label">Statistik</span>
                    <h2 class="section-title">Harmoni di Tanah Delta</h2>
                    <p class="section-subtitle">Delta Brantas menyimpan keseimbangan ekologis yang unik antara alam dan kehidupan manusia. Dari hamparan tambak hingga situs budaya, setiap sudutnya menyimpan cerita.</p>

                    <div class="harmoni-stats">
                        <div class="harmoni-stat">
                            <div class="stat-number" data-target="150" data-suffix="k+">0</div>
                            <div class="stat-label">HEKTAR TAMBAK</div>
                        </div>
                        <div class="harmoni-stat">
                            <div class="stat-number" data-target="350" data-suffix="+">0</div>
                            <div class="stat-label">SITUS BUDAYA</div>
                        </div>
                    </div>
                </div>
                <div class="harmoni-image reveal reveal-delay-2">
                    <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=800&auto=format&fit=crop" alt="Harmoni Delta Brantas">
                </div>
            </div>
        </div>
    </section>

    {{-- BERITA PREVIEW --}}
    <section class="section section-alt">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-label">Berita</span>
                    <h2 class="section-title">Berita Terbaru</h2>
                </div>
                <p class="section-subtitle">Informasi terkini seputar wisata, budaya, dan event di Delta Brantas.</p>
            </div>

            <div class="article-grid">
                @foreach($articles as $article)
                    <x-article-card :image="$article['image']" :date="$article['date']" :title="$article['title']" :excerpt="$article['excerpt']" :url="'/berita/' . $article['slug']" />
                @endforeach
            </div>

            <div class="section-more reveal">
                <a href="/berita" class="btn btn-outline">Lihat Semua Berita
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta-section">
        <div class="container">
            <div class="cta-box reveal">
                <h2>Siap Menemukan Keajaiban<br>Sidoarjo?</h2>
                <p>Mulai perjalanan Anda menjelajahi keindahan Delta Brantas hari ini juga.</p>
                <a href="/explore" class="btn-cta">
                    Mulai Jelajahi Sidoarjo
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

@endsection
