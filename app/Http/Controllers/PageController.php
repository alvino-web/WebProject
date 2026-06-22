<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    // ===== CATEGORY DEFINITIONS =====

    private function exploreCategories(): array
    {
        return [
            [
                'slug' => 'wisata-alam',
                'label' => 'Wisata Alam',
                'icon' => '🌿',
                'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?q=80&w=800&auto=format&fit=crop',
                'description' => 'Jelajahi keindahan hutan mangrove, pantai, dan sungai Delta Brantas.',
                'count' => 6,
            ],
            [
                'slug' => 'kuliner',
                'label' => 'Kuliner',
                'icon' => '🍜',
                'image' => 'https://images.unsplash.com/photo-1569056676629-40ca8060a1c8?q=80&w=800&auto=format&fit=crop',
                'description' => 'Nikmati cita rasa otentik kuliner khas Sidoarjo yang melegenda.',
                'count' => 8,
            ],
            [
                'slug' => 'budaya',
                'label' => 'Budaya',
                'icon' => '🎭',
                'image' => 'https://images.unsplash.com/photo-1528181304800-259b08848526?q=80&w=800&auto=format&fit=crop',
                'description' => 'Kenali warisan budaya dan tradisi lokal Delta Brantas.',
                'count' => 4,
            ],
            [
                'slug' => 'sejarah',
                'label' => 'Sejarah',
                'icon' => '🏛️',
                'image' => 'https://images.unsplash.com/photo-1590123715937-e59c0b60c5c7?q=80&w=800&auto=format&fit=crop',
                'description' => 'Susuri situs bersejarah peninggalan era Majapahit di Sidoarjo.',
                'count' => 4,
            ],
        ];
    }

    // ===== EXPLORE DATA BY CATEGORY =====

    private function wisataAlamItems(): array
    {
        return [
            [
                'slug' => 'wisata-bahari-tlocor',
                'category' => 'wisata-alam',
                'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Unggulan',
                'title' => 'Wisata Bahari Tlocor',
                'location' => 'Tlocor, Sidoarjo',
                'rating' => '4.9',
                'description' => 'Kawasan wisata bahari dengan pemandangan alam memukau, habitat burung migran, dan jalur mangrove yang eksotis.',
                'featured' => true,
            ],
            [
                'slug' => 'pulau-lusi',
                'category' => 'wisata-alam',
                'image' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Populer',
                'title' => 'Pulau Lusi',
                'location' => 'Delta Brantas, Sidoarjo',
                'rating' => '4.7',
                'description' => 'Pulau hasil sedimentasi lumpur yang menjadi habitat burung migran dan ekosistem unik di muara Brantas.',
                'featured' => false,
            ],
            [
                'slug' => 'mangrove-kedungpandan',
                'category' => 'wisata-alam',
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Eksotis',
                'title' => 'Mangrove Kedungpandan',
                'location' => 'Kedungpandan, Sidoarjo',
                'rating' => '4.6',
                'description' => 'Hutan mangrove lebat dengan jalur trekking yang menenangkan dan pemandangan sungai yang indah.',
                'featured' => false,
            ],
            [
                'slug' => 'petirtaan-kalipecabean',
                'category' => 'wisata-alam',
                'image' => 'https://images.unsplash.com/photo-1468413253725-0d5181091126?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Heritage',
                'title' => 'Petirtaan Kalipecabean',
                'location' => 'Kalipecabean, Sidoarjo',
                'rating' => '4.4',
                'description' => 'Situs pemandian kuno bersejarah yang menyatu dengan keindahan alam sekitar.',
                'featured' => false,
            ],
            [
                'slug' => 'eco-park-sidoarjo',
                'category' => 'wisata-alam',
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Baru',
                'title' => 'Eco Park Sidoarjo',
                'location' => 'Sidoarjo Kota',
                'rating' => '4.5',
                'description' => 'Taman ekologi modern dengan konsep edukasi lingkungan dan rekreasi keluarga.',
                'featured' => false,
            ],
            [
                'slug' => 'kawasan-delta-brantas',
                'category' => 'wisata-alam',
                'image' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Konservasi',
                'title' => 'Kawasan Delta Brantas',
                'location' => 'Delta Brantas, Sidoarjo',
                'rating' => '4.8',
                'description' => 'Kawasan konservasi alam di muara Sungai Brantas dengan panorama yang menakjubkan.',
                'featured' => false,
            ],
        ];
    }

    private function kulinerItems(): array
    {
        return [
            [
                'slug' => 'kupang-lontong',
                'category' => 'kuliner',
                'image' => 'https://images.unsplash.com/photo-1569056676629-40ca8060a1c8?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Legendaris',
                'title' => 'Kupang Lontong',
                'location' => 'Sidoarjo Kota',
                'rating' => '4.9',
                'description' => 'Hidangan khas Sidoarjo dari kerang kecil dengan kuah segar, lontong, dan petis.',
                'featured' => true,
            ],
            [
                'slug' => 'petis-udang-sidoarjo',
                'category' => 'kuliner',
                'image' => 'https://images.unsplash.com/photo-1563379926898-0571a8a67e34?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Oleh-oleh',
                'title' => 'Petis Udang Sidoarjo',
                'location' => 'Gedangan, Sidoarjo',
                'rating' => '4.7',
                'description' => 'Bumbu khas yang terbuat dari udang, pendamping sempurna untuk berbagai hidangan laut.',
                'featured' => false,
            ],
            [
                'slug' => 'bandeng-asap',
                'category' => 'kuliner',
                'image' => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Favorit',
                'title' => 'Bandeng Asap',
                'location' => 'Porong, Sidoarjo',
                'rating' => '4.6',
                'description' => 'Ikan bandeng yang diasap dengan teknik tradisional, menghasilkan cita rasa smoky yang khas.',
                'featured' => false,
            ],
            [
                'slug' => 'kerupuk-udang',
                'category' => 'kuliner',
                'image' => 'https://images.unsplash.com/photo-1562158073-d6a6c05ea184?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Oleh-oleh',
                'title' => 'Kerupuk Udang',
                'location' => 'Sidoarjo',
                'rating' => '4.5',
                'description' => 'Kerupuk renyah dari udang segar pesisir Sidoarjo, oleh-oleh favorit wisatawan.',
                'featured' => false,
            ],
            [
                'slug' => 'sate-bandeng',
                'category' => 'kuliner',
                'image' => 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Spesial',
                'title' => 'Sate Bandeng',
                'location' => 'Sidoarjo Kota',
                'rating' => '4.6',
                'description' => 'Sate ikan bandeng tanpa duri yang diolah dengan bumbu rempah khas Sidoarjo.',
                'featured' => false,
            ],
            [
                'slug' => 'rujak-cingur',
                'category' => 'kuliner',
                'image' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Populer',
                'title' => 'Rujak Cingur',
                'location' => 'Sidoarjo',
                'rating' => '4.8',
                'description' => 'Salad khas Jawa Timur dengan cingur sapi, sayuran, dan bumbu petis yang khas.',
                'featured' => false,
            ],
            [
                'slug' => 'otak-otak-bandeng',
                'category' => 'kuliner',
                'image' => 'https://images.unsplash.com/photo-1504679531773-57b6f3c0ab85?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Camilan',
                'title' => 'Otak-Otak Bandeng',
                'location' => 'Sidoarjo',
                'rating' => '4.4',
                'description' => 'Camilan khas dari olahan daging bandeng yang dibumbui dan dipanggang dalam daun pisang.',
                'featured' => false,
            ],
            [
                'slug' => 'lontong-kupang-merah',
                'category' => 'kuliner',
                'image' => 'https://images.unsplash.com/photo-1547592180-85f173990554?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Pedas',
                'title' => 'Lontong Kupang Merah',
                'location' => 'Sidoarjo',
                'rating' => '4.5',
                'description' => 'Variasi kupang dengan kuah merah pedas yang kaya rempah dan menggugah selera.',
                'featured' => false,
            ],
        ];
    }

    private function budayaItems(): array
    {
        return [
            [
                'slug' => 'batik-sidoarjo',
                'category' => 'budaya',
                'image' => 'https://images.unsplash.com/photo-1528181304800-259b08848526?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Warisan',
                'title' => 'Batik Sidoarjo',
                'location' => 'Sidoarjo, Jawa Timur',
                'rating' => '4.8',
                'description' => 'Motif batik khas dengan corak udang dan bandeng yang menjadi identitas kota Sidoarjo.',
                'featured' => true,
            ],
            [
                'slug' => 'wayang-kulit',
                'category' => 'budaya',
                'image' => 'https://images.unsplash.com/photo-1596402184320-4174ca1817e0?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Seni',
                'title' => 'Wayang Kulit',
                'location' => 'Sidoarjo, Jawa Timur',
                'rating' => '4.7',
                'description' => 'Seni pertunjukan wayang kulit yang masih aktif di beberapa desa budaya Sidoarjo.',
                'featured' => false,
            ],
            [
                'slug' => 'festival-delta-brantas',
                'category' => 'budaya',
                'image' => 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Event',
                'title' => 'Festival Delta Brantas',
                'location' => 'Delta Brantas, Sidoarjo',
                'rating' => '4.9',
                'description' => 'Festival budaya tahunan yang menampilkan seni, musik, dan kuliner khas Sidoarjo.',
                'featured' => false,
            ],
            [
                'slug' => 'seni-hadrah',
                'category' => 'budaya',
                'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Tradisi',
                'title' => 'Seni Hadrah',
                'location' => 'Sidoarjo, Jawa Timur',
                'rating' => '4.5',
                'description' => 'Kesenian musik rebana yang mengiringi shalawat dan acara keagamaan masyarakat.',
                'featured' => false,
            ],
        ];
    }

    private function sejarahItems(): array
    {
        return [
            [
                'slug' => 'candi-pari',
                'category' => 'sejarah',
                'image' => 'https://images.unsplash.com/photo-1470770841497-7b3202ee5da8?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Majapahit',
                'title' => 'Candi Pari',
                'location' => 'Pari, Sidoarjo',
                'rating' => '4.7',
                'description' => 'Candi peninggalan Majapahit yang menyimpan sejarah panjang kerajaan Nusantara.',
                'featured' => true,
            ],
            [
                'slug' => 'candi-trowulan',
                'category' => 'sejarah',
                'image' => 'https://images.unsplash.com/photo-1590123715937-e59c0b60c5c7?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Majapahit',
                'title' => 'Candi Trowulan',
                'location' => 'Trowulan, Sidoarjo',
                'rating' => '4.6',
                'description' => 'Kompleks candi peninggalan Kerajaan Majapahit dengan arsitektur yang megah.',
                'featured' => false,
            ],
            [
                'slug' => 'masjid-agung-sidoarjo',
                'category' => 'sejarah',
                'image' => 'https://images.unsplash.com/photo-1585036156171-384164a8c675?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Religi',
                'title' => 'Masjid Agung Sidoarjo',
                'location' => 'Sidoarjo Kota',
                'rating' => '4.6',
                'description' => 'Masjid bersejarah yang menjadi pusat kegiatan keagamaan masyarakat Sidoarjo.',
                'featured' => false,
            ],
            [
                'slug' => 'kampung-budaya-delta',
                'category' => 'sejarah',
                'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?q=80&w=800&auto=format&fit=crop',
                'badge' => 'Heritage',
                'title' => 'Kampung Budaya Delta',
                'location' => 'Delta Brantas, Sidoarjo',
                'rating' => '4.4',
                'description' => 'Perkampungan tradisional yang melestarikan budaya dan arsitektur lokal.',
                'featured' => false,
            ],
        ];
    }

    private function getItemsByCategory(string $category): array
    {
        return match ($category) {
            'wisata-alam' => $this->wisataAlamItems(),
            'kuliner' => $this->kulinerItems(),
            'budaya' => $this->budayaItems(),
            'sejarah' => $this->sejarahItems(),
            default => [],
        };
    }

    // ===== ARTICLES =====

    private function articles(): array
    {
        return [
            [
                'slug' => 'festival-budaya-delta-brantas-2026',
                'image' => 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=800&auto=format&fit=crop',
                'date' => '15 Juni 2026',
                'title' => 'Festival Budaya Delta Brantas 2026 Resmi Dibuka',
                'excerpt' => 'Festival tahunan yang menampilkan seni, budaya, dan kuliner khas Sidoarjo kembali digelar dengan konsep yang lebih meriah.',
            ],
            [
                'slug' => 'revitalisasi-hutan-mangrove',
                'image' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?q=80&w=800&auto=format&fit=crop',
                'date' => '10 Juni 2026',
                'title' => 'Revitalisasi Hutan Mangrove Wonorejo Rampung',
                'excerpt' => 'Program konservasi berhasil memperluas area mangrove dan menambah jalur trekking baru untuk wisatawan.',
            ],
            [
                'slug' => 'umkm-kuliner-sertifikasi-halal',
                'image' => 'https://images.unsplash.com/photo-1528181304800-259b08848526?q=80&w=800&auto=format&fit=crop',
                'date' => '5 Juni 2026',
                'title' => '10 UMKM Kuliner Sidoarjo Raih Sertifikasi Halal',
                'excerpt' => 'Pemerintah daerah mendukung pelaku usaha kuliner dalam memperoleh sertifikasi halal.',
            ],
            [
                'slug' => 'pemandu-wisata-digital',
                'image' => 'https://images.unsplash.com/photo-1596402184320-4174ca1817e0?q=80&w=800&auto=format&fit=crop',
                'date' => '1 Juni 2026',
                'title' => 'Aplikasi Pemandu Wisata Digital Diluncurkan',
                'excerpt' => 'Platform digital baru memudahkan wisatawan menjelajahi Delta Brantas dengan panduan interaktif.',
            ],
            [
                'slug' => 'festival-kuliner-delta',
                'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=800&auto=format&fit=crop',
                'date' => '28 Mei 2026',
                'title' => 'Festival Kuliner Delta Brantas Pecahkan Rekor Pengunjung',
                'excerpt' => 'Lebih dari 10.000 pengunjung hadir dalam festival kuliner tahunan yang menampilkan 50+ stan kuliner khas.',
            ],
            [
                'slug' => 'kerjasama-wisata-regional',
                'image' => 'https://images.unsplash.com/photo-1488646953014-85cb44f25828?q=80&w=800&auto=format&fit=crop',
                'date' => '20 Mei 2026',
                'title' => 'Kerja Sama Wisata Regional Jawa Timur Ditandatangani',
                'excerpt' => 'Sidoarjo bersama 5 kabupaten lain menandatangani kerja sama pengembangan wisata terpadu.',
            ],
        ];
    }

    // ===== PAGE METHODS =====

    public function home()
    {
        $categories = $this->exploreCategories();
        $featuredNature = $this->wisataAlamItems()[0];
        $articles = array_slice($this->articles(), 0, 3);

        return view('pages.home', compact('categories', 'featuredNature', 'articles'));
    }

    public function tentang()
    {
        return view('pages.tentang.index');
    }

    public function exploreIndex()
    {
        $categories = $this->exploreCategories();
        return view('pages.explore.index', compact('categories'));
    }

    public function exploreCategory(string $category)
    {
        $validCategories = ['wisata-alam', 'kuliner', 'budaya', 'sejarah'];
        if (!in_array($category, $validCategories)) abort(404);

        $categories = $this->exploreCategories();
        $items = $this->getItemsByCategory($category);
        $currentCategory = collect($categories)->firstWhere('slug', $category);
        $featured = collect($items)->firstWhere('featured', true);
        $regularItems = collect($items)->where('featured', false)->values()->all();

        return view('pages.explore.category', compact('categories', 'items', 'currentCategory', 'featured', 'regularItems', 'category'));
    }

    public function exploreDetail(string $category, string $slug)
    {
        $validCategories = ['wisata-alam', 'kuliner', 'budaya', 'sejarah'];
        if (!in_array($category, $validCategories)) abort(404);

        $items = $this->getItemsByCategory($category);
        $item = collect($items)->firstWhere('slug', $slug);
        if (!$item) abort(404);

        $categories = $this->exploreCategories();
        $currentCategory = collect($categories)->firstWhere('slug', $category);
        $relatedItems = collect($items)->where('slug', '!=', $slug)->take(4)->values()->all();

        return view('pages.explore.detail', compact('item', 'category', 'categories', 'currentCategory', 'relatedItems'));
    }

    public function beritaIndex()
    {
        $articles = $this->articles();
        return view('pages.berita.index', compact('articles'));
    }

    public function beritaShow(string $slug)
    {
        $article = collect($this->articles())->firstWhere('slug', $slug);
        if (!$article) abort(404);

        $relatedArticles = collect($this->articles())->where('slug', '!=', $slug)->take(4)->values()->all();

        return view('pages.berita.show', compact('article', 'relatedArticles'));
    }

    public function adminDashboard()
    {
        return view('pages.admin.dashboard');
    }
}
