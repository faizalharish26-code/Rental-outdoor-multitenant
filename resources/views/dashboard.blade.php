<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temukan Toko Outdoor — NusaCamp Rental Platform</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        beige: {
                            bg: '#F6F3EB',
                            dark: '#EBE5D5'
                        },
                        forest: {
                            DEFAULT: '#214635',
                            hover: '#183528',
                            light: '#2D5C46'
                        },
                        sage: {
                            light: '#E7EDE7',
                            mid: '#78907A',
                            dark: '#5C735E'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F6F3EB] text-slate-800 font-sans antialiased selection:bg-[#214635] selection:text-white min-h-screen flex flex-col">

    <!-- ==========================================
         NAVBAR ATAS (Putih Bersih #FFFFFF)
         ========================================== -->
    <header class="bg-white sticky top-0 z-40 border-b border-stone-200/60 shadow-xs">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            
            <!-- Brand Logo (Kiri) -->
            <a href="#" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-[#214635] flex items-center justify-center text-white shadow-sm group-hover:bg-[#183528] transition-colors">
                    <!-- Minimalist Tent & Mountain SVG Logo -->
                    <svg class="w-6 h-6" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 5L3 26H29L16 5Z" fill="#78907A"/>
                        <path d="M16 14L9 26H23L16 14Z" fill="#FFFFFF"/>
                    </svg>
                </div>
                <div>
                    <span class="font-display font-bold text-xl tracking-tight text-[#214635] block leading-none">NusaCamp</span>
                    <span class="text-[11px] font-medium text-[#78907A] tracking-wide uppercase">Outdoor Rental Hub</span>
                </div>
            </a>

            <!-- Menu Navigasi Tengah (Desktop) -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="#" class="text-sm font-medium text-slate-500 hover:text-[#214635] transition-colors">Beranda</a>
                <a href="#" class="text-sm font-semibold text-[#214635] relative py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-[#214635] after:rounded-full">Temukan Toko</a>
                <a href="#katalog-populer" onclick="showToast('Menampilkan semua mitra toko outdoor terverifikasi')" class="text-sm font-medium text-slate-500 hover:text-[#214635] transition-colors">Katalog Alat</a>
                <a href="#cara-sewa" onclick="toggleHowItWorksModal(true)" class="text-sm font-medium text-slate-500 hover:text-[#214635] transition-colors">Cara Sewa</a>
            </nav>

            <!-- Tombol Aksi Kanan (Sesuai Pill Button di Mockup) -->
            <div class="flex items-center gap-3">
                <button onclick="showToast('Fitur Daftar Mitra Toko siap digunakan!')" class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium text-[#214635] hover:bg-[#E7EDE7]/60 transition-colors">
                    Buka Toko
                </button>
                <button onclick="showToast('Silakan masuk untuk mengelola pesanan sewa Anda')" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#E7EDE7] hover:bg-[#d8e3d8] text-[#214635] font-semibold text-sm transition-all active:scale-95">
                    <i data-lucide="user" class="w-4 h-4"></i>
                    <span>Masuk / Daftar</span>
                </button>
                <!-- Mobile Menu Toggle -->
                <button id="mobile-menu-btn" onclick="toggleMobileMenu()" class="md:hidden p-2.5 rounded-xl bg-[#E7EDE7] text-[#214635]">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-stone-100 px-4 pt-3 pb-5 space-y-2">
            <a href="#" class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-600 hover:bg-[#F6F3EB]">Beranda</a>
            <a href="#" class="block px-3 py-2 rounded-xl text-sm font-semibold bg-[#E7EDE7] text-[#214635]">Temukan Toko</a>
            <a href="#" onclick="showToast('Menampilkan katalog alat dari seluruh mitra')" class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-600 hover:bg-[#F6F3EB]">Katalog Alat</a>
            <a href="#" onclick="toggleHowItWorksModal(true)" class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-600 hover:bg-[#F6F3EB]">Cara Sewa</a>
        </div>
    </header>

    <!-- ==========================================
         MAIN CONTENT CONTAINER
         ========================================== -->
    <main class="flex-grow max-w-[1280px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 pb-20">

        <!-- 1. HERO / SEARCH BANNER (Kotak Hijau Tua Besar #214635) -->
        <section class="relative bg-[#214635] rounded-2xl p-6 sm:p-10 lg:p-12 overflow-hidden shadow-md mb-8">
            <div class="relative z-10 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-[#E7EDE7] text-xs font-medium mb-4 backdrop-blur-xs">
                    <i data-lucide="compass" class="w-3.5 h-3.5 text-[#9cb89e]"></i>
                    <span>Jaringan Rental Alat Gunung & Camping Terpercaya</span>
                </div>
                
                <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight leading-tight mb-3">
                    Temukan Toko Rental Outdoor Terdekat
                </h1>
                
                <p class="text-[#E7EDE7]/85 text-sm sm:text-base mb-7 leading-relaxed max-w-xl">
                    Sewa tenda, carrier, sepatu gunung, dan perlengkapan kemah berkualitas dari ratusan mitra basecamp terverifikasi di seluruh Indonesia.
                </p>

                <!-- Search Bar Terpadu -->
                <div class="bg-white p-2 rounded-2xl shadow-lg flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    <div class="flex-1 flex items-center gap-3 px-3 py-2">
                        <i data-lucide="search" class="w-5 h-5 text-[#78907A] shrink-0"></i>
                        <input 
                            type="text" 
                            id="search-input"
                            placeholder="Cari nama toko, kota (misal: Malang, Bandung), atau alat..." 
                            class="w-full text-sm text-slate-800 placeholder-slate-400 focus:outline-none bg-transparent"
                        >
                        <button id="clear-search-btn" onclick="clearSearch()" class="hidden text-slate-400 hover:text-slate-600 p-1">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <button 
                        onclick="applyFilters()" 
                        class="bg-[#214635] hover:bg-[#183528] text-white font-semibold text-sm px-6 py-3 rounded-xl transition-all flex items-center justify-center gap-2 shrink-0 cursor-pointer active:scale-98"
                    >
                        <span>Cari Toko</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- Ilustrasi Vektor Gunung / Tenda Geometris Minimalis di Kanan (Sesuai Mockup) -->
            <div class="hidden md:block absolute right-6 lg:right-14 bottom-0 pointer-events-none select-none opacity-95">
                <svg width="310" height="215" viewBox="0 0 310 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Gunung/Segitiga Belakang Kecil -->
                    <polygon points="75,215 145,105 215,215" fill="#2D5C46" opacity="0.65"/>
                    <!-- Segitiga Utama Besar (Sesuai Siluet Mockup) -->
                    <polygon points="110,215 205,48 300,215" fill="#78907A"/>
                    <!-- Aksen Bayangan Geometris Halus -->
                    <polygon points="205,48 242,215 300,215" fill="#677F69"/>
                </svg>
            </div>
        </section>

        <!-- 2. SECTION HEADER & FILTER BAR -->
        <section class="mb-8">
            <!-- Baris Pertama: Judul Section di Kiri & Tombol Urutkan / Lokasi di Kanan (Kotak Hijau Tua Rounded di Mockup) -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                <div>
                    <h2 class="font-display text-xl sm:text-2xl font-bold text-[#214635]">
                        Daftar Mitra Toko Outdoor
                    </h2>
                    <p class="text-sm text-slate-600 mt-0.5">
                        Menampilkan <span id="store-count" class="font-bold text-[#214635]">6</span> mitra penyewaan aktif
                    </p>
                </div>

                <!-- Tombol Aksi / Urutkan di Kanan (Sesuai Pill Hijau Tua di Kanan Mockup) -->
                <div class="flex items-center gap-2.5 self-start sm:self-auto">
                    <div class="relative">
                        <select 
                            id="sort-select" 
                            onchange="applyFilters()" 
                            aria-label="Urutkan Toko"
                            class="appearance-none bg-[#214635] hover:bg-[#183528] text-white text-sm font-medium pl-4 pr-10 py-2.5 rounded-xl cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#78907A] transition-colors shadow-xs"
                        >
                            <option value="recommended">Urutkan: Rekomendasi</option>
                            <option value="rating">Rating Tertinggi</option>
                            <option value="items">Alat Terbanyak</option>
                            <option value="nearest">Jarak Terdekat</option>
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-white absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>
            </div>

            <!-- Baris Kedua: Filter Chips / Pills Wilayah & Status (Sesuai Dua Pill + Ekstensi di Mockup) -->
            <div class="flex items-center gap-2.5 overflow-x-auto pb-2 no-scrollbar" id="city-filters">
                <button 
                    data-city="Semua" 
                    onclick="selectCity('Semua')" 
                    class="city-chip active px-4 py-2 rounded-xl text-sm font-semibold transition-all whitespace-nowrap cursor-pointer bg-[#214635] text-white shadow-xs"
                >
                    Semua Kota
                </button>
                <button 
                    data-city="Malang" 
                    onclick="selectCity('Malang')" 
                    class="city-chip px-4 py-2 rounded-xl text-sm font-medium transition-all whitespace-nowrap cursor-pointer bg-[#E7EDE7] text-[#214635] hover:bg-[#d8e3d8]"
                >
                    Malang
                </button>
                <button 
                    data-city="Surabaya" 
                    onclick="selectCity('Surabaya')" 
                    class="city-chip px-4 py-2 rounded-xl text-sm font-medium transition-all whitespace-nowrap cursor-pointer bg-[#E7EDE7] text-[#214635] hover:bg-[#d8e3d8]"
                >
                    Surabaya
                </button>
                <button 
                    data-city="Batu" 
                    onclick="selectCity('Batu')" 
                    class="city-chip px-4 py-2 rounded-xl text-sm font-medium transition-all whitespace-nowrap cursor-pointer bg-[#E7EDE7] text-[#214635] hover:bg-[#d8e3d8]"
                >
                    Batu
                </button>
                <button 
                    data-city="Yogyakarta" 
                    onclick="selectCity('Yogyakarta')" 
                    class="city-chip px-4 py-2 rounded-xl text-sm font-medium transition-all whitespace-nowrap cursor-pointer bg-[#E7EDE7] text-[#214635] hover:bg-[#d8e3d8]"
                >
                    Yogyakarta
                </button>
                <button 
                    data-city="Bandung" 
                    onclick="selectCity('Bandung')" 
                    class="city-chip px-4 py-2 rounded-xl text-sm font-medium transition-all whitespace-nowrap cursor-pointer bg-[#E7EDE7] text-[#214635] hover:bg-[#d8e3d8]"
                >
                    Bandung
                </button>
                
                <!-- Divider -->
                <span class="h-5 w-px bg-stone-300 mx-1 shrink-0"></span>

                <!-- Toggle Hanya Buka Sekarang -->
                <button 
                    id="open-only-btn"
                    onclick="toggleOpenOnly()" 
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all whitespace-nowrap cursor-pointer bg-white border border-stone-200 text-slate-600 hover:border-[#214635] flex items-center gap-2"
                >
                    <span id="open-dot" class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Buka Sekarang</span>
                </button>
            </div>
        </section>

        <!-- 3. GRID KARTU TOKO OUTDOOR (3 Kolom pada Desktop sesuai Mockup) -->
        <section id="stores-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Kartu akan dirender secara dinamis oleh JavaScript -->
        </section>

        <!-- Empty State jika pencarian tidak ditemukan -->
        <div id="empty-state" class="hidden bg-white rounded-2xl p-12 text-center border border-stone-200/60 shadow-xs">
            <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-[#E7EDE7] flex items-center justify-center">
                <svg class="w-12 h-12" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="8,52 32,16 56,52" fill="#78907A"/>
                    <polygon points="22,52 32,32 42,52" fill="#214635"/>
                </svg>
            </div>
            <h3 class="font-display text-lg font-bold text-[#214635] mb-1">Toko Tidak Ditemukan</h3>
            <p class="text-sm text-slate-500 max-w-md mx-auto mb-6">
                Maaf, kami tidak menemukan toko outdoor yang sesuai dengan kata kunci atau filter kota yang Anda pilih.
            </p>
            <button onclick="resetAllFilters()" class="px-5 py-2.5 rounded-xl bg-[#214635] text-white text-sm font-semibold hover:bg-[#183528] transition-colors cursor-pointer">
                Reset Semua Filter
            </button>
        </div>

    </main>

    <!-- ==========================================
         FOOTER SEDERHANA
         ========================================== -->
    <footer class="bg-white border-t border-stone-200/70 py-8 mt-auto">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div class="flex items-center gap-2.5">
                <span class="w-3 h-3 rounded-full bg-[#214635]"></span>
                <span class="font-semibold text-[#214635]">NusaCamp</span>
                <span>&copy; 2026 Platform Sewa Perlengkapan Outdoor Multi-Tenant.</span>
            </div>
            <div class="flex items-center gap-6">
                <a href="#" class="hover:text-[#214635] transition-colors">Syarat & Ketentuan</a>
                <a href="#" class="hover:text-[#214635] transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-[#214635] transition-colors">Bantuan</a>
            </div>
        </div>
    </footer>

    <!-- ==========================================
         MODAL DETAIL TOKO & KATALOG ALAT POPULER
         ========================================== -->
    <div id="store-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs transition-opacity">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden shadow-2xl flex flex-col animate-in fade-in zoom-in-95 duration-200">
            
            <!-- Modal Header dengan Ilustrasi Sage & Tenda Geometris -->
            <div class="relative bg-[#E7EDE7] px-6 py-6 flex items-center justify-between border-b border-stone-200/60">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-white/80 flex items-center justify-center shadow-xs shrink-0">
                        <svg class="w-11 h-11" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="6,52 32,14 58,52" fill="#78907A"/>
                            <polygon points="21,52 32,31 43,52" fill="#214635"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span id="modal-status-badge" class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Buka</span>
                            <span class="text-xs font-semibold text-amber-600 flex items-center gap-1">
                                ★ <span id="modal-rating">4.9</span> (<span id="modal-reviews">128</span> ulasan)
                            </span>
                        </div>
                        <h3 id="modal-store-name" class="font-display text-xl font-bold text-[#214635]">Nama Toko</h3>
                        <p id="modal-store-location" class="text-xs sm:text-sm text-slate-600 flex items-center gap-1 mt-0.5">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#78907A]"></i>
                            <span>Alamat Lengkap</span>
                        </p>
                    </div>
                </div>
                <button onclick="closeStoreModal()" class="p-2 rounded-xl bg-white/80 hover:bg-white text-slate-600 hover:text-[#214635] transition-colors cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="p-6 overflow-y-auto space-y-6">
                <!-- Info Singkat Toko -->
                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="bg-[#F6F3EB] p-3 rounded-xl">
                        <span class="block text-xs text-slate-500">Total Unit</span>
                        <span id="modal-items-count" class="font-display font-bold text-[#214635] text-base">48 Alat</span>
                    </div>
                    <div class="bg-[#F6F3EB] p-3 rounded-xl">
                        <span class="block text-xs text-slate-500">Jam Operasional</span>
                        <span id="modal-hours" class="font-display font-bold text-[#214635] text-sm sm:text-base">08:00 - 21:00</span>
                    </div>
                    <div class="bg-[#F6F3EB] p-3 rounded-xl">
                        <span class="block text-xs text-slate-500">Jarak Estimasi</span>
                        <span id="modal-distance" class="font-display font-bold text-[#214635] text-base">2.4 km</span>
                    </div>
                </div>

                <!-- Daftar Alat Populer yang Disewakan -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-display font-bold text-base text-[#214635]">Katalog Alat Populer</h4>
                        <span class="text-xs text-slate-500">Harga sewa / 24 jam</span>
                    </div>
                    <div id="modal-gear-list" class="space-y-2.5">
                        <!-- List item alat diisi via JS -->
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-4 sm:px-6 bg-stone-50 border-t border-stone-200/70 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-slate-500 text-center sm:text-left">
                    Jaminan ketersediaan stok real-time dari mitra toko.
                </p>
                <div class="flex items-center gap-2.5 w-full sm:w-auto">
                    <button onclick="closeStoreModal()" class="flex-1 sm:flex-initial px-4 py-2.5 rounded-xl border border-stone-300 text-slate-700 font-medium text-sm hover:bg-stone-100 transition-colors cursor-pointer">
                        Tutup
                    </button>
                    <button onclick="bookFromModal()" class="flex-1 sm:flex-initial px-6 py-2.5 rounded-xl bg-[#214635] hover:bg-[#183528] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2 cursor-pointer">
                        <span>Mulai Booking Sewa</span>
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         MODAL CARA SEWA SINGKAT
         ========================================== -->
    <div id="how-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-display text-lg font-bold text-[#214635]">Cara Sewa Alat di NusaCamp</h3>
                <button onclick="toggleHowItWorksModal(false)" class="p-1.5 rounded-xl hover:bg-stone-100 text-slate-500">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="space-y-4 text-sm text-slate-600 mb-6">
                <div class="flex gap-3.5">
                    <span class="w-7 h-7 rounded-lg bg-[#E7EDE7] text-[#214635] font-bold flex items-center justify-center shrink-0">1</span>
                    <div>
                        <p class="font-semibold text-slate-800">Pilih Toko Outdoor Terdekat</p>
                        <p class="text-xs mt-0.5">Cari mitra basecamp yang dekat dengan rumah atau jalur pendakian tujuan Anda.</p>
                    </div>
                </div>
                <div class="flex gap-3.5">
                    <span class="w-7 h-7 rounded-lg bg-[#E7EDE7] text-[#214635] font-bold flex items-center justify-center shrink-0">2</span>
                    <div>
                        <p class="font-semibold text-slate-800">Tentukan Tanggal & Daftar Alat</p>
                        <p class="text-xs mt-0.5">Cek stok tenda, carrier, atau sepatu gunung dan pilih durasi penyewaan.</p>
                    </div>
                </div>
                <div class="flex gap-3.5">
                    <span class="w-7 h-7 rounded-lg bg-[#E7EDE7] text-[#214635] font-bold flex items-center justify-center shrink-0">3</span>
                    <div>
                        <p class="font-semibold text-slate-800">Ambil di Toko atau Antar Kurir</p>
                        <p class="text-xs mt-0.5">Tunjukkan kode booking & identitas (KTP/SIM) saat pengambilan perlengkapan.</p>
                    </div>
                </div>
            </div>
            <button onclick="toggleHowItWorksModal(false)" class="w-full py-2.5 rounded-xl bg-[#214635] text-white font-semibold text-sm hover:bg-[#183528] transition-colors">
                Mengerti
            </button>
        </div>
    </div>

    <!-- ==========================================
         TOAST NOTIFICATION (Pengganti Alert)
         ========================================== -->
    <div id="toast-notification" class="fixed bottom-5 right-5 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-[#214635] text-white px-4 py-3 rounded-xl shadow-lg flex items-center gap-3 text-sm font-medium">
            <i data-lucide="info" class="w-4 h-4 text-[#E7EDE7] shrink-0"></i>
            <span id="toast-message">Pesan notifikasi</span>
        </div>
    </div>

    <!-- ==========================================
         JAVASCRIPT LOGIC & DATA TOKO
         ========================================== -->
    <script>
        // Data Mitra Toko Outdoor Multi-Tenant
        const outdoorStores = [
            {
                id: 1,
                name: "Semeru Outdoor Malang",
                city: "Malang",
                address: "Jl. Soekarno Hatta No. 42, Lowokwaru, Malang",
                distanceKm: 1.8,
                rating: 4.9,
                reviews: 214,
                isOpen: true,
                hours: "07:00 - 22:00",
                itemsCount: 64,
                categories: ["Tenda", "Carrier", "Sleeping Bag", "Cooking Set"],
                popularGear: [
                    { name: "Tenda Dome Kapasitas 4 Orang (Double Layer)", price: "Rp 45.000", stock: 8 },
                    { name: "Carrier Eiger / Osprey 60L + Raincover", price: "Rp 35.000", stock: 12 },
                    { name: "Kompor Portable + Nesting Set Lengkap", price: "Rp 20.000", stock: 15 }
                ]
            },
            {
                id: 2,
                name: "Rinjani Basecamp Gear",
                city: "Surabaya",
                address: "Jl. Raya Gubeng No. 88, Gubeng, Surabaya",
                distanceKm: 3.2,
                rating: 4.8,
                reviews: 176,
                isOpen: true,
                hours: "08:00 - 21:00",
                itemsCount: 52,
                categories: ["Tenda", "Sepatu Gunung", "Trekking Pole", "Headlamp"],
                popularGear: [
                    { name: "Tenda Ultralight 2P Aluminium Frame", price: "Rp 50.000", stock: 5 },
                    { name: "Sepatu Hiking Waterproof (Size 39-44)", price: "Rp 30.000", stock: 10 },
                    { name: "Trekking Pole Carbon (Sepasang)", price: "Rp 15.000", stock: 14 }
                ]
            },
            {
                id: 3,
                name: "Bromo Camp Equip",
                city: "Batu",
                address: "Jl. Panglima Sudirman No. 19, Kota Batu",
                distanceKm: 4.5,
                rating: 4.9,
                reviews: 142,
                isOpen: true,
                hours: "06:00 - 23:00",
                itemsCount: 48,
                categories: ["Jaket Gunung", "Tenda", "Matras", "Kursi Lipat"],
                popularGear: [
                    { name: "Jaket Polar / Windbreaker Gunung", price: "Rp 25.000", stock: 18 },
                    { name: "Paket Camping Keluarga (Tenda 4P + 2 Kursi)", price: "Rp 75.000", stock: 6 },
                    { name: "Sleeping Bag Bulu Angsa / Polar Tebal", price: "Rp 15.000", stock: 20 }
                ]
            },
            {
                id: 4,
                name: "Merapi Adventure Store",
                city: "Yogyakarta",
                address: "Jl. Kaliurang KM 5.5, Sleman, Yogyakarta",
                distanceKm: 2.1,
                rating: 4.7,
                reviews: 198,
                isOpen: true,
                hours: "08:00 - 21:30",
                itemsCount: 70,
                categories: ["Tenda", "Carrier", "Flysheet", "Hammock"],
                popularGear: [
                    { name: "Tenda Kapasitas 2-3 Orang Alloy", price: "Rp 35.000", stock: 11 },
                    { name: "Carrier 50L Ergonomic Back System", price: "Rp 30.000", stock: 9 },
                    { name: "Flysheet 3x4m + Tiang Pasak Lengkap", price: "Rp 20.000", stock: 12 }
                ]
            },
            {
                id: 5,
                name: "Gede Pangrango Rent",
                city: "Bandung",
                address: "Jl. Setiabudi No. 114, Sukasari, Bandung",
                distanceKm: 3.9,
                rating: 4.8,
                reviews: 165,
                isOpen: false,
                hours: "09:00 - 20:00",
                itemsCount: 45,
                categories: ["Tenda", "Matras", "Lampu Tenda", "Kompor"],
                popularGear: [
                    { name: "Tenda Dome 4P Waterproof", price: "Rp 40.000", stock: 7 },
                    { name: "Matras Foil & Matras Spons Gulung", price: "Rp 8.000", stock: 25 },
                    { name: "Headlamp LED Rechargeable", price: "Rp 12.000", stock: 16 }
                ]
            },
            {
                id: 6,
                name: "Ijen Crater Gear",
                city: "Malang",
                address: "Jl. Raya Tlogomas No. 27, Dinoyo, Malang",
                distanceKm: 5.1,
                rating: 4.9,
                reviews: 119,
                isOpen: true,
                hours: "07:30 - 22:00",
                itemsCount: 58,
                categories: ["Carrier", "Tenda", "Masker Respirator", "Jaket"],
                popularGear: [
                    { name: "Paket Pendakian Hemat (Carrier + SB + Matras)", price: "Rp 50.000", stock: 9 },
                    { name: "Tenda Kapasitas 6 Orang Family", price: "Rp 65.000", stock: 4 },
                    { name: "Meja & Kursi Lipat Portable Camping", price: "Rp 30.000", stock: 10 }
                ]
            }
        ];

        // State Filter
        let currentCity = "Semua";
        let onlyOpen = false;
        let selectedStore = null;

        // Render Kartu Toko ke dalam Grid 3 Kolom
        function renderStores(stores) {
            const grid = document.getElementById("stores-grid");
            const emptyState = document.getElementById("empty-state");
            const countSpan = document.getElementById("store-count");

            countSpan.textContent = stores.length;
            grid.innerHTML = "";

            if (stores.length === 0) {
                grid.classList.add("hidden");
                emptyState.classList.remove("hidden");
                return;
            }

            grid.classList.remove("hidden");
            emptyState.classList.add("hidden");

            stores.forEach((store) => {
                const statusBadge = store.isOpen
                    ? `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/95 text-[#214635] shadow-xs">
                         <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Buka
                       </span>`
                    : `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/90 text-slate-500 shadow-xs">
                         <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Tutup
                       </span>`;

                const cardHTML = `
                    <article class="bg-white rounded-2xl p-4 sm:p-5 shadow-xs hover:shadow-md border border-stone-200/50 transition-all duration-200 flex flex-col justify-between group">
                        <div>
                            <!-- Thumbnail Ilustrasi Tenda Geometris Sage Green (Sesuai Mockup) -->
                            <div class="relative w-full h-44 rounded-xl bg-[#E7EDE7] overflow-hidden flex items-end justify-center mb-4">
                                <!-- Badge Status & Rating di Sudut Atas -->
                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between z-10">
                                    ${statusBadge}
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-white/95 text-slate-800 shadow-xs">
                                        <span class="text-amber-500">★</span> ${store.rating}
                                    </span>
                                </div>

                                <!-- Ilustrasi Vektor Tenda Geometris (Persis seperti SVG Mockup) -->
                                <svg class="w-4/5 h-32 mb-4 transform group-hover:scale-105 transition-transform duration-300" viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- Badan Tenda Sage Mid (#78907A) -->
                                    <polygon points="10,115 120,18 230,115" fill="#78907A"/>
                                    <!-- Pintu Tenda Forest Green (#214635) -->
                                    <polygon points="86,115 120,52 154,115" fill="#214635"/>
                                </svg>
                            </div>

                            <!-- Informasi Toko (Bagian Tengah Kartu) -->
                            <div class="px-1">
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <h3 class="font-display font-bold text-lg text-[#214635] group-hover:text-[#183528] transition-colors line-clamp-1">
                                        ${store.name}
                                    </h3>
                                </div>

                                <!-- Lokasi & Kota -->
                                <p class="text-xs sm:text-sm text-slate-500 flex items-start gap-1.5 mb-3 line-clamp-1">
                                    <i data-lucide="map-pin" class="w-4 h-4 text-[#78907A] shrink-0 mt-0.5"></i>
                                    <span>${store.city} • ${store.address}</span>
                                </p>

                                <!-- Ringkasan Jumlah Alat & Kategori -->
                                <div class="pt-3 pb-4 border-t border-stone-100 flex items-center justify-between text-xs text-slate-600">
                                    <span class="font-semibold text-[#214635] bg-[#E7EDE7]/70 px-2.5 py-1 rounded-lg">
                                        ${store.itemsCount} Alat Tersedia
                                    </span>
                                    <span class="text-slate-500 truncate max-w-[55%]">
                                        ${store.categories.slice(0, 3).join(", ")}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol CTA Full-Width Hijau Hutan Tua (#214635) sesuai Mockup -->
                        <button 
                            onclick="openStoreModal(${store.id})" 
                            class="w-full py-3 px-4 rounded-xl bg-[#214635] hover:bg-[#183528] text-white font-semibold text-sm transition-all flex items-center justify-center gap-2 cursor-pointer active:scale-99 shadow-xs"
                        >
                            <span>Lihat Katalog Toko</span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </article>
                `;
                grid.insertAdjacentHTML("beforeend", cardHTML);
            });

            // Re-initialize Lucide icons for newly rendered cards
            lucide.createIcons();
        }

        // Filter & Pengurutan Real-time
        function applyFilters() {
            const searchInput = document.getElementById("search-input");
            const query = searchInput.value.trim().toLowerCase();
            const sortBy = document.getElementById("sort-select").value;
            const clearBtn = document.getElementById("clear-search-btn");

            // Toggle tombol clear search
            if (query.length > 0) {
                clearBtn.classList.remove("hidden");
            } else {
                clearBtn.classList.add("hidden");
            }

            let filtered = outdoorStores.filter((store) => {
                // Filter kota
                const matchCity = currentCity === "Semua" || store.city === currentCity;
                // Filter buka sekarang
                const matchOpen = !onlyOpen || store.isOpen;
                // Filter pencarian teks (nama toko, kota, alamat, atau kategori alat)
                const matchQuery =
                    query === "" ||
                    store.name.toLowerCase().includes(query) ||
                    store.city.toLowerCase().includes(query) ||
                    store.address.toLowerCase().includes(query) ||
                    store.categories.some((cat) => cat.toLowerCase().includes(query));

                return matchCity && matchOpen && matchQuery;
            });

            // Pengurutan
            if (sortBy === "rating") {
                filtered.sort((a, b) => b.rating - a.rating);
            } else if (sortBy === "items") {
                filtered.sort((a, b) => b.itemsCount - a.itemsCount);
            } else if (sortBy === "nearest") {
                filtered.sort((a, b) => a.distanceKm - b.distanceKm);
            }

            renderStores(filtered);
        }

        // Pilih Chip Kota
        function selectCity(city) {
            currentCity = city;
            const chips = document.querySelectorAll(".city-chip");
            chips.forEach((chip) => {
                if (chip.dataset.city === city) {
                    chip.classList.remove("bg-[#E7EDE7]", "text-[#214635]", "hover:bg-[#d8e3d8]", "font-medium");
                    chip.classList.add("bg-[#214635]", "text-white", "font-semibold", "shadow-xs");
                } else {
                    chip.classList.remove("bg-[#214635]", "text-white", "font-semibold", "shadow-xs");
                    chip.classList.add("bg-[#E7EDE7]", "text-[#214635]", "hover:bg-[#d8e3d8]", "font-medium");
                }
            });
            applyFilters();
        }

        // Toggle Filter Buka Sekarang
        function toggleOpenOnly() {
            onlyOpen = !onlyOpen;
            const btn = document.getElementById("open-only-btn");
            if (onlyOpen) {
                btn.classList.remove("bg-white", "border-stone-200", "text-slate-600");
                btn.classList.add("bg-[#214635]", "border-[#214635]", "text-white");
            } else {
                btn.classList.add("bg-white", "border-stone-200", "text-slate-600");
                btn.classList.remove("bg-[#214635]", "border-[#214635]", "text-white");
            }
            applyFilters();
        }

        // Bersihkan Input Pencarian
        function clearSearch() {
            document.getElementById("search-input").value = "";
            applyFilters();
        }

        // Reset Semua Filter
        function resetAllFilters() {
            document.getElementById("search-input").value = "";
            document.getElementById("sort-select").value = "recommended";
            if (onlyOpen) toggleOpenOnly();
            selectCity("Semua");
        }

        // Buka Modal Detail Toko
        function openStoreModal(storeId) {
            const store = outdoorStores.find((s) => s.id === storeId);
            if (!store) return;

            selectedStore = store;

            document.getElementById("modal-store-name").textContent = store.name;
            document.getElementById("modal-store-location").querySelector("span").textContent = `${store.address} (${store.city})`;
            document.getElementById("modal-rating").textContent = store.rating;
            document.getElementById("modal-reviews").textContent = store.reviews;
            document.getElementById("modal-items-count").textContent = `${store.itemsCount} Alat`;
            document.getElementById("modal-hours").textContent = store.hours;
            document.getElementById("modal-distance").textContent = `${store.distanceKm} km`;

            const badge = document.getElementById("modal-status-badge");
            if (store.isOpen) {
                badge.textContent = "Buka Sekarang";
                badge.className = "px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800";
            } else {
                badge.textContent = "Sedang Tutup";
                badge.className = "px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-600";
            }

            // Render Daftar Alat Populer
            const gearList = document.getElementById("modal-gear-list");
            gearList.innerHTML = store.popularGear
                .map(
                    (item) => `
                    <div class="flex items-center justify-between p-3.5 rounded-xl border border-stone-200/80 hover:border-[#78907A] transition-colors bg-white">
                        <div>
                            <p class="font-semibold text-sm text-slate-800">${item.name}</p>
                            <span class="text-xs text-emerald-700 font-medium">Tersedia ${item.stock} unit</span>
                        </div>
                        <div class="text-right shrink-0 ml-3">
                            <span class="font-display font-bold text-sm text-[#214635] block">${item.price}</span>
                            <span class="text-[11px] text-slate-400">/ hari</span>
                        </div>
                    </div>
                `
                )
                .join("");

            const modal = document.getElementById("store-modal");
            modal.classList.remove("hidden");
            modal.classList.add("flex");
            document.body.style.overflow = "hidden";
            lucide.createIcons();
        }

        // Tutup Modal Detail Toko
        function closeStoreModal() {
            const modal = document.getElementById("store-modal");
            modal.classList.add("hidden");
            modal.classList.remove("flex");
            document.body.style.overflow = "";
        }

        // Aksi Booking dari Modal
        function bookFromModal() {
            if (!selectedStore) return;
            const storeName = selectedStore.name;
            closeStoreModal();
            showToast(`Membuka halaman katalog & pemesanan untuk ${storeName}...`);
        }

        // Toggle Modal Cara Sewa
        function toggleHowItWorksModal(show) {
            const modal = document.getElementById("how-modal");
            if (show) {
                modal.classList.remove("hidden");
                modal.classList.add("flex");
            } else {
                modal.classList.add("hidden");
                modal.classList.remove("flex");
            }
        }

        // Toggle Mobile Menu
        function toggleMobileMenu() {
            const menu = document.getElementById("mobile-menu");
            menu.classList.toggle("hidden");
        }

        // Toast Notification
        let toastTimeout;
        function showToast(message) {
            const toast = document.getElementById("toast-notification");
            const toastMsg = document.getElementById("toast-message");
            toastMsg.textContent = message;

            toast.classList.remove("translate-y-20", "opacity-0");
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.add("translate-y-20", "opacity-0");
            }, 3200);
        }

        // Event Listener Pencarian Real-time saat mengetik
        document.getElementById("search-input").addEventListener("input", applyFilters);

        // Tutup modal saat klik area luar modal
        document.getElementById("store-modal").addEventListener("click", (e) => {
            if (e.target.id === "store-modal") closeStoreModal();
        });
        document.getElementById("how-modal").addEventListener("click", (e) => {
            if (e.target.id === "how-modal") toggleHowItWorksModal(false);
        });

        // Inisialisasi awal saat halaman dimuat
        window.addEventListener("DOMContentLoaded", () => {
            renderStores(outdoorStores);
            lucide.createIcons();
        });
    </script>
</body>
</html>