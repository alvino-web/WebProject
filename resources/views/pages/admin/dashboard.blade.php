@extends('layouts.app')

@section('title', 'Dashboard Admin - Portal Wisata & Budaya Delta Brantas')

@section('content')

    <section class="section admin-section">
        <div class="container">
            {{-- Admin Header --}}
            <div class="admin-header reveal">
                <div>
                    <span class="section-label">Dashboard</span>
                    <h2 class="section-title">Dashboard Admin</h2>
                    <p class="section-subtitle">Kelola konten Portal Wisata & Budaya Delta Brantas Sidoarjo.</p>
                </div>
                <a href="/" class="btn btn-outline">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Lihat Website
                </a>
            </div>

            {{-- Stats Overview --}}
            <div class="admin-stats-grid reveal">
                <div class="admin-stat-card">
                    <div class="admin-stat-icon">🌿</div>
                    <div class="admin-stat-info">
                        <span class="admin-stat-number">48</span>
                        <span class="admin-stat-label">Destinasi</span>
                    </div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-icon">🏛️</div>
                    <div class="admin-stat-info">
                        <span class="admin-stat-number">24</span>
                        <span class="admin-stat-label">Budaya & Sejarah</span>
                    </div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-icon">🍜</div>
                    <div class="admin-stat-info">
                        <span class="admin-stat-number">16</span>
                        <span class="admin-stat-label">Kuliner</span>
                    </div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-icon">📰</div>
                    <div class="admin-stat-info">
                        <span class="admin-stat-number">32</span>
                        <span class="admin-stat-label">Artikel</span>
                    </div>
                </div>
            </div>

            {{-- Admin Content Modules --}}
            <div class="admin-modules reveal">
                <div class="admin-module-card">
                    <div class="admin-module-header">
                        <h3>🌿 Destinasi Wisata</h3>
                        <a href="#" class="btn btn-primary btn-sm">+ Tambah</a>
                    </div>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Lokasi</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Hutan Mangrove Wonorejo</td>
                                <td>Wonorejo, Sidoarjo</td>
                                <td>4.9</td>
                                <td><span class="status-active">Aktif</span></td>
                                <td><a href="#" class="table-action">Edit</a> <a href="#" class="table-action danger">Hapus</a></td>
                            </tr>
                            <tr>
                                <td>Pantai Kedung Mutih</td>
                                <td>Kedung Mutih, Sidoarjo</td>
                                <td>4.7</td>
                                <td><span class="status-active">Aktif</span></td>
                                <td><a href="#" class="table-action">Edit</a> <a href="#" class="table-action danger">Hapus</a></td>
                            </tr>
                            <tr>
                                <td>Candi Pari Sidoarjo</td>
                                <td>Pari, Sidoarjo</td>
                                <td>4.5</td>
                                <td><span class="status-draft">Draft</span></td>
                                <td><a href="#" class="table-action">Edit</a> <a href="#" class="table-action danger">Hapus</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="admin-module-card">
                    <div class="admin-module-header">
                        <h3>📰 Artikel Terbaru</h3>
                        <a href="#" class="btn btn-primary btn-sm">+ Tambah</a>
                    </div>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Festival Budaya Delta Brantas 2026 Resmi Dibuka</td>
                                <td>15 Juni 2026</td>
                                <td><span class="status-active">Publikasi</span></td>
                                <td><a href="#" class="table-action">Edit</a> <a href="#" class="table-action danger">Hapus</a></td>
                            </tr>
                            <tr>
                                <td>Revitalisasi Hutan Mangrove Wonorejo Rampung</td>
                                <td>10 Juni 2026</td>
                                <td><span class="status-active">Publikasi</span></td>
                                <td><a href="#" class="table-action">Edit</a> <a href="#" class="table-action danger">Hapus</a></td>
                            </tr>
                            <tr>
                                <td>10 UMKM Kuliner Sidoarjo Raih Sertifikasi Halal</td>
                                <td>5 Juni 2026</td>
                                <td><span class="status-draft">Draft</span></td>
                                <td><a href="#" class="table-action">Edit</a> <a href="#" class="table-action danger">Hapus</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="admin-module-card">
                    <div class="admin-module-header">
                        <h3>🍜 Kuliner Khas</h3>
                        <a href="#" class="btn btn-primary btn-sm">+ Tambah</a>
                    </div>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Kupang Lontong</td>
                                <td>Makanan</td>
                                <td><span class="status-active">Aktif</span></td>
                                <td><a href="#" class="table-action">Edit</a> <a href="#" class="table-action danger">Hapus</a></td>
                            </tr>
                            <tr>
                                <td>Petis Udang Sidoarjo</td>
                                <td>Bumbu</td>
                                <td><span class="status-active">Aktif</span></td>
                                <td><a href="#" class="table-action">Edit</a> <a href="#" class="table-action danger">Hapus</a></td>
                            </tr>
                            <tr>
                                <td>Bandeng Asap</td>
                                <td>Makanan</td>
                                <td><span class="status-active">Aktif</span></td>
                                <td><a href="#" class="table-action">Edit</a> <a href="#" class="table-action danger">Hapus</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

@endsection
