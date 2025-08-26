<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMKN 4 KOTA BOGOR - Pusat Keunggulan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
            <style>
        .hero-bg {
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                        url('https://images.unsplash.com/photo-1523050854058-8df90110c9e1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
            </style>
    </head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <!-- Logo Sekolah -->
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center shadow-lg overflow-hidden">
                        <img src="/images/logosmkn.4.png" 
                             alt="Logo SMKN 4 KOTA BOGOR" 
                             class="w-full h-full object-cover"
                             onerror="this.src='https://via.placeholder.com/64x64/2563eb/ffffff?text=SMKN4'">
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">SMKN 4 KOTA BOGOR</h1>
                        <p class="text-sm text-gray-600">Mencetak Generasi Cerdas dan Berkarakter</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-6 text-sm">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-phone text-blue-600"></i>
                        <span class="text-gray-700">Telepon (0251) 7547381</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-envelope text-blue-600"></i>
                        <span class="text-gray-700">Email ambertheary@gmail.com</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-purple-200">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center">
                <div class="flex space-x-8">
                    <a href="#beranda" onclick="scrollToSection('beranda')" class="text-gray-800 py-4 px-2 hover:bg-purple-300 transition-colors font-medium">Home</a>
                    
                    <!-- Profile Kami dengan Dropdown -->
                    <div class="relative group">
                        <button class="text-gray-800 py-4 px-2 hover:bg-purple-300 transition-colors font-medium flex items-center">
                            Profile Kami
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </button>
                        <div class="absolute top-full left-0 bg-white shadow-lg rounded-lg py-2 min-w-48 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="#profile-sekolah" onclick="scrollToSection('profile-sekolah')" class="block px-4 py-2 text-gray-700 hover:bg-purple-100 transition-colors">
                                <i class="fas fa-school mr-2"></i>Profile Sekolah
                            </a>
                            <a href="#acara-sekolah" onclick="scrollToSection('acara-sekolah')" class="block px-4 py-2 text-gray-700 hover:bg-purple-100 transition-colors">
                                <i class="fas fa-calendar mr-2"></i>Acara Sekolah
                            </a>
                            <a href="#fasilitas-sekolah" onclick="scrollToSection('fasilitas-sekolah')" class="block px-4 py-2 text-gray-700 hover:bg-purple-100 transition-colors">
                                <i class="fas fa-building mr-2"></i>Fasilitas Sekolah
                            </a>
                        </div>
                    </div>

                    <!-- Kategori dengan Dropdown -->
                    <div class="relative group">
                        <button class="text-gray-800 py-4 px-2 hover:bg-purple-300 transition-colors font-medium flex items-center">
                            Kategori
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </button>
                        <div class="absolute top-full left-0 bg-white shadow-lg rounded-lg py-2 min-w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="#kategori-ekskul" onclick="scrollToSection('kategori-ekskul')" class="block px-4 py-2 text-gray-700 hover:bg-purple-100 transition-colors">
                                <i class="fas fa-people-group mr-2"></i>Ekstrakulikuler
                            </a>
                            <a href="#kategori-berita" onclick="scrollToSection('kategori-berita')" class="block px-4 py-2 text-gray-700 hover:bg-purple-100 transition-colors">
                                <i class="fas fa-newspaper mr-2"></i>Berita Terkini
                            </a>
                            <a href="#kategori-prestasi" onclick="scrollToSection('kategori-prestasi')" class="block px-4 py-2 text-gray-700 hover:bg-purple-100 transition-colors">
                                <i class="fas fa-medal mr-2"></i>Prestasi & Penghargaan
                            </a>
                        </div>
                    </div>
                    
                    <a href="#gallery" onclick="scrollToSection('gallery')" class="text-gray-800 py-4 px-2 hover:bg-purple-300 transition-colors font-medium">Gallery</a>
                    <a href="#login" onclick="scrollToSection('login')" class="text-gray-800 py-4 px-2 hover:bg-purple-300 transition-colors font-medium">LOGIN</a>
                </div>
                <div class="flex items-center space-x-2">
                    <input id="global-search" type="text" placeholder="Cari fitur..." class="px-3 py-2 rounded text-sm w-48 bg-gray-100 border-0 focus:ring-2 focus:ring-purple-300">
                    <button onclick="handleGlobalSearch()" class="bg-purple-300 text-gray-700 px-3 py-2 rounded hover:bg-purple-400">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section dengan Foto Berganti -->
    <section 
        id="hero" 
        class="relative bg-cover bg-center min-h-[600px] flex items-end justify-start transition-all duration-1000"
    >
        <div class="relative z-10 max-w-3xl px-6 pb-14">
            <div class="bg-white bg-opacity-70 backdrop-blur-sm p-6 rounded-lg shadow-xl">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 leading-tight">
                    SMKN 4 KOTA BOGOR <br>
                    <span class="text-blue-600">SEKOLAH PUSAT KEUNGGULAN</span>
                </h2>
                <p class="text-xl text-gray-700 font-semibold mt-3">
                    UNGGUL, BERKARYA, BERPRESTASI
                </p>
            </div>
        </div>
    </section>

    <!-- Beranda Section -->
    <section id="beranda" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Selamat Datang di SMKN 4 KOTA BOGOR</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-graduation-cap text-4xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">Pendidikan Berkualitas</h3>
                    <p class="text-gray-600">Menyediakan pendidikan berkualitas tinggi dengan kurikulum yang sesuai kebutuhan industri.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-users text-4xl text-green-600 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">Guru Berpengalaman</h3>
                    <p class="text-gray-600">Tim pengajar yang berpengalaman dan profesional di bidangnya masing-masing.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-trophy text-4xl text-yellow-600 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">Prestasi Unggulan</h3>
                    <p class="text-gray-600">Berbagai prestasi akademik dan non-akademik yang telah diraih oleh siswa.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Profile Sekolah Section -->
    <section id="profile-sekolah" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Profile Sekolah</h2>
            <div class="max-w-4xl mx-auto">
                <div class="bg-gray-50 p-8 rounded-lg">
                    <h3 class="text-2xl font-semibold mb-4 text-blue-600">Visi</h3>
                    <p class="text-gray-700 mb-6">Menjadi sekolah unggulan yang menghasilkan lulusan berkualitas, berakhlak mulia, dan siap memasuki dunia kerja.</p>
                    
                    <h3 class="text-2xl font-semibold mb-4 text-blue-600">Misi</h3>
                    <ul class="text-gray-700 space-y-2">
                        <li>• Menyelenggarakan pendidikan berkualitas sesuai standar nasional</li>
                        <li>• Mengembangkan karakter siswa yang berakhlak mulia</li>
                        <li>• Mempersiapkan siswa untuk memasuki dunia kerja</li>
                        <li>• Mengembangkan kerjasama dengan dunia industri</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Acara Sekolah Section -->
    <section id="acara-sekolah" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Acara Sekolah</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-blue-600 text-sm font-semibold mb-2">Januari 2024</div>
                    <h3 class="text-lg font-semibold mb-2">Penerimaan Siswa Baru</h3>
                    <p class="text-gray-600">Pendaftaran siswa baru untuk tahun ajaran 2024/2025</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-blue-600 text-sm font-semibold mb-2">Maret 2024</div>
                    <h3 class="text-lg font-semibold mb-2">Kunjungan Industri</h3>
                    <p class="text-gray-600">Kunjungan ke perusahaan mitra untuk praktik kerja</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-blue-600 text-sm font-semibold mb-2">Juni 2024</div>
                    <h3 class="text-lg font-semibold mb-2">Wisuda Angkatan 2024</h3>
                    <p class="text-gray-600">Acara wisuda siswa kelas XII angkatan 2024</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Sekolah Section -->
    <section id="fasilitas-sekolah" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Fasilitas Sekolah</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <i class="fas fa-laptop text-3xl text-blue-600 mb-4"></i>
                    <h3 class="font-semibold mb-2">Lab Komputer</h3>
                    <p class="text-sm text-gray-600">Lab komputer modern dengan perangkat terbaru</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <i class="fas fa-flask text-3xl text-green-600 mb-4"></i>
                    <h3 class="font-semibold mb-2">Lab Praktikum</h3>
                    <p class="text-sm text-gray-600">Laboratorium untuk praktik mata pelajaran</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <i class="fas fa-book text-3xl text-purple-600 mb-4"></i>
                    <h3 class="font-semibold mb-2">Perpustakaan</h3>
                    <p class="text-sm text-gray-600">Perpustakaan dengan koleksi buku lengkap</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <i class="fas fa-futbol text-3xl text-orange-600 mb-4"></i>
                    <h3 class="font-semibold mb-2">Lapangan Olahraga</h3>
                    <p class="text-sm text-gray-600">Lapangan olahraga untuk berbagai kegiatan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Placeholder sections for Kategori -->
    <section id="kategori-ekskul" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Ekstrakulikuler</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <template id="eks-template"></template>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <img src="https://picsum.photos/seed/eks1/600/360" alt="Ekskul 1" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg">Paskibra</h3>
                        <p class="text-gray-600 text-sm">Latihan disiplin dan baris-berbaris setiap minggu.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <img src="https://picsum.photos/seed/eks2/600/360" alt="Ekskul 2" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg">Pramuka</h3>
                        <p class="text-gray-600 text-sm">Kegiatan kepramukaan: tali-temali, survival, penjelajahan.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <img src="https://picsum.photos/seed/eks3/600/360" alt="Ekskul 3" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg">Futsal</h3>
                        <p class="text-gray-600 text-sm">Pembinaan tim futsal sekolah untuk kejuaraan antar sekolah.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kategori-berita" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Berita Terkini</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <img src="https://picsum.photos/seed/berita1/600/360" alt="Berita 1" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-1">Upacara Peringatan</h3>
                        <p class="text-gray-600 text-sm mb-3">Upacara bendera dengan tema kebangsaan.</p>
                        <a href="https://contoh-berita-1.com" target="_blank" class="text-blue-600 text-sm font-medium hover:underline">Baca berita →</a>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <img src="https://picsum.photos/seed/berita2/600/360" alt="Berita 2" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-1">Kunjungan Industri</h3>
                        <p class="text-gray-600 text-sm mb-3">Siswa berkunjung ke perusahaan mitra untuk belajar langsung.</p>
                        <a href="https://contoh-berita-2.com" target="_blank" class="text-blue-600 text-sm font-medium hover:underline">Baca berita →</a>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <img src="https://picsum.photos/seed/berita3/600/360" alt="Berita 3" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-1">Seminar Karier</h3>
                        <p class="text-gray-600 text-sm mb-3">Sharing dari alumni dan HR mengenai persiapan karier.</p>
                        <a href="https://contoh-berita-3.com" target="_blank" class="text-blue-600 text-sm font-medium hover:underline">Baca berita →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kategori-prestasi" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Prestasi & Penghargaan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <img src="https://picsum.photos/seed/prestasi1/600/360" alt="Prestasi 1" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg">Juara Futsal Antar Sekolah</h3>
                        <p class="text-gray-600 text-sm">Tim futsal meraih juara 1 tingkat kota.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <img src="https://picsum.photos/seed/prestasi2/600/360" alt="Prestasi 2" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg">Lomba Karya Ilmiah</h3>
                        <p class="text-gray-600 text-sm">Siswa meraih juara 2 lomba karya ilmiah remaja.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <img src="https://picsum.photos/seed/prestasi3/600/360" alt="Prestasi 3" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg">Olimpiade Matematika</h3>
                        <p class="text-gray-600 text-sm">Medali perak olimpiade matematika tingkat provinsi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pesan Section -->
    <section id="pesan" class="py-10 bg-transparent">
        <div class="container mx-auto px-4">
            <div class="p-0">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
                    <!-- Kolom 1: Info Sekolah -->
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-600 to-blue-600 flex items-center justify-center text-white font-bold shrink-0">4</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">SMKN 4 kota bogor</h4>
                            <p class="text-xs text-gray-700 leading-relaxed mb-3">Jl. Raya R. Soerjono, RT.04/RW.04,
                                Kel. Muarasari, Kec. Bogor Selatan, Kota Bogor, Jawa Barat 16137</p>
                            <div class="flex items-center gap-2 text-gray-600 text-xs mb-3">
                                <i class="fab fa-facebook"></i>
                                <i class="fab fa-instagram"></i>
                                <i class="fab fa-youtube"></i>
                            </div>
                            <div class="rounded overflow-hidden border border-gray-300 w-[140px] h-[100px]">
                                <iframe
                                    src="https://maps.google.com/maps?q=SMKN%204%20Bogor&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                    width="140" height="100" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom 2: Tentang Kami -->
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-3">Tentang Kami</h4>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-gray-700 rounded-full"></span> Sejarah</li>
                            <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-gray-700 rounded-full"></span> Fasilitas</li>
                            <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-gray-700 rounded-full"></span> Ekstrakulikuler</li>
                        </ul>
                    </div>

                    <!-- Kolom 3: Form Pesan -->
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-3">Pesan</h4>
                        <div class="bg-white rounded-xl p-4 shadow">
                            <form id="message-form" class="space-y-3">
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Nama:</label>
                                    <input name="name" type="text" class="w-full px-3 py-2 rounded border border-gray-200 text-sm" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Email:</label>
                                    <input name="email" type="email" class="w-full px-3 py-2 rounded border border-gray-200 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Pesan Anda:</label>
                                    <textarea name="content" class="w-full px-3 py-2 rounded border border-gray-200 text-sm h-24" required></textarea>
                                </div>
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Kirim</button>
                                <p id="message-status" class="text-xs mt-2"></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Daftar foto lokal dari folder public/images
        const images = [
            "/images/fototampilan1.jpeg",
            "/images/fototampilan2.jpeg",
            "/images/fototampilan3.jpeg"
        ];

        let currentIndex = 0;
        const hero = document.getElementById("hero");

        // Fungsi untuk mengganti foto
        function changeImage() {
            currentIndex = (currentIndex + 1) % images.length;
            hero.style.backgroundImage = `url('${images[currentIndex]}')`;
        }

        // Set foto pertama
        hero.style.backgroundImage = `url('${images[currentIndex]}')`;

        // Ganti foto tiap 5 detik
        setInterval(changeImage, 5000);

        // Tambahan: Ganti foto dengan klik (opsional)
        hero.addEventListener('click', changeImage);

        // Fungsi untuk scroll ke section
        function scrollToSection(sectionId) {
            const element = document.getElementById(sectionId);
            if (element) {
                element.scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }

        // API test function
        async function testAPI() {
            try {
                const response = await fetch('/api/test');
                const data = await response.json();
                console.log('API Status:', data.message);
            } catch (error) {
                console.error('API Error:', error.message);
            }
        }
        
        // Test API saat halaman dimuat
        testAPI();

        function handleGlobalSearch() {
            const q = document.getElementById('global-search').value.toLowerCase();
            if (!q) return;
            const map = {
                'home': 'beranda',
                'beranda': 'beranda',
                'profile sekolah': 'profile-sekolah',
                'acara sekolah': 'acara-sekolah',
                'fasilitas sekolah': 'fasilitas-sekolah',
                'ekstrakulikuler': 'kategori-ekskul',
                'berita terkini': 'kategori-berita',
                'prestasi': 'kategori-prestasi',
                'penghargaan': 'kategori-prestasi',
                'galeri': 'gallery',
                'login': 'login',
                'pesan': 'pesan'
            };
            for (const key in map) {
                if (q.includes(key)) {
                    scrollToSection(map[key]);
                    return;
                }
            }
            alert('Tidak ditemukan. Coba kata lain.');
        }

        // Fetch pesan terbaru
        async function loadMessages() {
            const list = document.getElementById('messages-list');
            try {
                const res = await fetch('/api/messages');
                const data = await res.json();
                if (!Array.isArray(data) || data.length === 0) {
                    list.innerHTML = '<p class="text-gray-600">Belum ada pesan.</p>';
                    return;
                }
                list.innerHTML = data.map(m => `
                    <div class="bg-white p-4 rounded border border-gray-200">
                        <div class="flex items-center justify-between mb-1">
                            <div class="font-semibold">${m.name} ${m.email ? `<span class=\"text-gray-500 text-sm\">(${m.email})</span>` : ''}</div>
                            <div class="text-xs text-gray-500">${new Date(m.created_at).toLocaleString('id-ID')}</div>
                        </div>
                        <div class="text-sm text-gray-700">${m.subject ? `<span class=\"font-medium\">${m.subject}:</span> ` : ''}${m.content}</div>
                    </div>
                `).join('');
            } catch (e) {
                list.innerHTML = '<p class="text-red-600">Gagal memuat pesan.</p>';
            }
        }

        // Kirim pesan
        document.getElementById('message-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const statusEl = document.getElementById('message-status');
            statusEl.textContent = 'Mengirim...';
            statusEl.className = 'text-sm text-gray-600 mt-2';
            try {
                const body = {
                    name: form.name.value,
                    email: form.email.value || null,
                    subject: form.subject.value || null,
                    content: form.content.value,
                };
                const res = await fetch('/api/messages', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(body),
                });
                if (!res.ok) throw new Error('Gagal mengirim pesan');
                form.reset();
                statusEl.textContent = 'Pesan berhasil dikirim!';
                statusEl.className = 'text-sm text-green-600 mt-2';
                loadMessages();
            } catch (err) {
                statusEl.textContent = err.message;
                statusEl.className = 'text-sm text-red-600 mt-2';
            }
        });

        // Muat pesan saat halaman dibuka
        loadMessages();
    </script>
    </body>
</html>
