<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Destinasi - Wisata Magelang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, #6d4c41 0%, #5d4037 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .nav-links a:hover {
            opacity: 0.8;
        }

        /* Hero Section with Background */
        .detail-hero {
            position: relative;
            height: 400px;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1600') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.6));
        }

        .back-button {
            position: absolute;
            top: 2rem;
            left: 2rem;
            padding: 0.8rem 1.5rem;
            background: rgba(255, 255, 255, 0.9);
            color: #5d4037;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s;
            z-index: 10;
        }

        .back-button:hover {
            background: white;
            transform: translateX(-5px);
        }

        /* Content Container */
        .detail-container {
            max-width: 1200px;
            margin: -80px auto 4rem;
            padding: 0 2rem;
            position: relative;
            z-index: 10;
        }

        .content-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .content-wrapper {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 3rem;
            padding: 3rem;
        }

        /* Left Column - Info */
        .info-section {
            display: flex;
            flex-direction: column;
        }

        .destination-title {
            font-size: 2.5rem;
            color: #5d4037;
            margin-bottom: 1rem;
        }

        .category-tag {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: #ff6b35;
            color: white;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            width: fit-content;
        }

        .description {
            color: #666;
            line-height: 1.8;
            margin-bottom: 2rem;
            font-size: 1.05rem;
        }

        .info-title {
            font-size: 1.3rem;
            color: #5d4037;
            margin-bottom: 1rem;
            font-weight: bold;
        }

        .info-list {
            list-style: none;
            margin-bottom: 2rem;
        }

        .info-list li {
            padding: 0.8rem 0;
            padding-left: 1.5rem;
            position: relative;
            color: #555;
            line-height: 1.6;
        }

        .info-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #ff6b35;
            font-weight: bold;
        }

        .location-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        .rating-section {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stars {
            color: #ffa500;
            font-size: 1.5rem;
        }

        .rating-text {
            font-size: 1.2rem;
            font-weight: bold;
            color: #5d4037;
        }

        /* Right Column - Images */
        .image-section {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .main-image {
            width: 100%;
            height: 350px;
            border-radius: 15px;
            overflow: hidden;
        }

        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .small-image {
            height: 150px;
            border-radius: 10px;
            overflow: hidden;
        }

        .small-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .small-image:hover img {
            transform: scale(1.1);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: #ff6b35;
            color: white;
        }

        .btn-primary:hover {
            background: #ff5722;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: white;
            color: #5d4037;
            border: 2px solid #5d4037;
        }

        .btn-secondary:hover {
            background: #5d4037;
            color: white;
        }

        /* Footer */
        footer {
            background: #5d4037;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .content-wrapper {
                grid-template-columns: 1fr;
                padding: 2rem;
            }

            .destination-title {
                font-size: 2rem;
            }

            .detail-hero {
                height: 300px;
            }

            .back-button {
                top: 1rem;
                left: 1rem;
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav>
            <div class="logo">Wisata Magelang</div>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="destinasi.html">Destinasi</a></li>
                <li><a href="#galeri">Galeri</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section with Background -->
    <section class="detail-hero" id="heroSection">
        <div class="hero-overlay"></div>
        <a href="destinasi.html" class="back-button">← Kembali</a>
    </section>

    <!-- Detail Content -->
    <div class="detail-container">
        <div class="content-card">
            <div class="content-wrapper">
                <!-- Left Column - Information -->
                <div class="info-section">
                    <h1 class="destination-title" id="destName">Gunung Andong</h1>
                    <span class="category-tag" id="destCategory">GUNUNG</span>
                    
                    <div class="location-info">
                        <span>📍</span>
                        <span id="destLocation">Magelang, Jawa Tengah</span>
                    </div>

                    <div class="rating-section">
                        <span class="stars">⭐⭐⭐⭐⭐</span>
                        <span class="rating-text" id="destRating">4.5</span>
                    </div>

                    <p class="description" id="destDescription">
                        Gunung Andong adalah gunung dengan ketinggian 1.726 mdpl yang cocok untuk pendaki pemula. Pemandangan sunrise dan hamparan bukit hijau yang menakjubkan menanti Anda di puncak.
                    </p>

                    <h3 class="info-title">Informasi penting:</h3>
                    <ul class="info-list" id="infoList">
                        <li>Lokasi: Berada di perbatasan Kabupaten Magelang dan Semarang</li>
                        <li>Ketinggian: 1.726 meter di atas permukaan laut (mdpl)</li>
                        <li>Waktu tempuh: Sekitar 2-3 jam perjalanan dari Kota Magelang</li>
                        <li>Jalur pendakian: Ada beberapa jalur, yang populer melalui Dushu Sawit</li>
                        <li>Pemandangan: View sunrise yang spektakuler dan hamparan sabana</li>
                        <li>Fasilitas: Area parkir dan warung sederhana di basecamp</li>
                        <li>Trekking dan shelter dan area camp di Sabocagung</li>
                    </ul>

                    <div class="action-buttons">
                        <button class="btn btn-primary" onclick="bookNow()">Booking Sekarang</button>
                        <button class="btn btn-secondary" onclick="shareDestination()">Bagikan</button>
                    </div>
                </div>

                <!-- Right Column - Images -->
                <div class="image-section">
                    <div class="main-image">
                        <img id="mainImage" src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800" alt="Gunung Andong">
                    </div>
                    <div class="image-grid">
                        <div class="small-image">
                            <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=400" alt="View 1">
                        </div>
                        <div class="small-image">
                            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400" alt="View 2">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Wisata Magelang. Semua hak dilindungi.</p>
    </footer>

    <script>
        // Data destinasi (sama seperti di halaman destinasi)
        const destinations = {
            1: {
                nama: "Gunung Andong",
                kategori: "gunung",
                lokasi: "Magelang, Jawa Tengah",
                deskripsi: "Gunung Andong adalah gunung dengan ketinggian 1.726 mdpl yang cocok untuk pendaki pemula. Pemandangan sunrise dan hamparan bukit hijau yang menakjubkan menanti Anda di puncak.",
                image: "https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800",
                rating: 4.5,
                info: [
                    "Lokasi: Berada di perbatasan Kabupaten Magelang dan Semarang",
                    "Ketinggian: 1.726 meter di atas permukaan laut (mdpl)",
                    "Waktu tempuh: Sekitar 2-3 jam perjalanan dari Kota Magelang",
                    "Jalur pendakian: Ada beberapa jalur, yang populer melalui Dusun Sawit",
                    "Pemandangan: View sunrise yang spektakuler dan hamparan sabana",
                    "Fasilitas: Area parkir dan warung sederhana di basecamp",
                    "Trekking dan shelter dan area camp di Sabocagung"
                ]
            },
            2: {
                nama: "Gunung Telomoyo",
                kategori: "gunung",
                lokasi: "Magelang, Jawa Tengah",
                deskripsi: "Gunung dengan ketinggian 1.894 mdpl ini menawarkan pemandangan Rawa Pening yang indah. Jalur pendakian yang menantang dengan view 360 derajat dari puncak.",
                image: "https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800",
                rating: 4.7,
                info: [
                    "Ketinggian: 1.894 meter di atas permukaan laut",
                    "Jalur pendakian: Via Ngablak atau via Kledung",
                    "Waktu pendakian: 3-4 jam dari basecamp",
                    "Pemandangan: View Rawa Pening dan pegunungan sekitar",
                    "Sunrise spot yang menakjubkan",
                    "Terdapat warung dan homestay di basecamp",
                    "Cocok untuk pendaki menengah"
                ]
            },
            3: {
                nama: "Gunung Merbabu",
                kategori: "gunung",
                lokasi: "Magelang, Jawa Tengah",
                deskripsi: "Gunung Merbabu dengan ketinggian 3.145 mdpl adalah salah satu gunung favorit para pendaki. Savana yang luas dan pemandangan alam yang spektakuler menjadi daya tarik utama.",
                image: "https://images.unsplash.com/photo-1519904981063-b0cf448d479e?w=800",
                rating: 4.8,
                info: [
                    "Ketinggian: 3.145 meter di atas permukaan laut",
                    "Jalur populer: Selo, Wekas, Suwanting, Chuntel, dan Thekelan",
                    "Waktu pendakian: 5-7 jam perjalanan ke puncak",
                    "Pemandangan: Savana luas dan view Merapi-Merbabu",
                    "Puncak: Syarif, Kenteng Songo, Triangulasi",
                    "Fasilitas: Pos pendakian dan area camping",
                    "Cocok untuk pendaki berpengalaman"
                ]
            },
            4: {
                nama: "Candi Borobudur",
                kategori: "candi",
                lokasi: "Borobudur, Magelang",
                deskripsi: "Candi Buddha terbesar di dunia dan warisan dunia UNESCO. Dibangun pada abad ke-8, candi ini memiliki arsitektur yang memukau dengan ribuan relief dan ratusan arca Buddha.",
                image: "https://images.unsplash.com/photo-1598854863841-1a2b4f3e9b44?w=800",
                rating: 5.0,
                info: [
                    "Situs Warisan Dunia UNESCO sejak 1991",
                    "Dibangun pada abad ke-8 Masehi masa Dinasti Syailendra",
                    "Terdiri dari 9 tingkat dengan 2.672 panel relief",
                    "504 arca Buddha tersebar di seluruh candi",
                    "Jam operasional: 06.00 - 17.00 WIB",
                    "Sunrise tour tersedia dengan reservasi",
                    "Fasilitas lengkap: museum, restoran, dan toko souvenir"
                ]
            },
            5: {
                nama: "Candi Mendut",
                kategori: "candi",
                lokasi: "Mendut, Magelang",
                deskripsi: "Candi dengan arca Buddha terbesar di Indonesia. Terletak 3 km dari Borobudur, candi ini memiliki nilai sejarah dan spiritual yang tinggi dengan relief-relief indah.",
                image: "https://images.unsplash.com/photo-1587474260584-136574528ed5?w=800",
                rating: 4.6,
                info: [
                    "Dibangun pada masa Raja Indra dari Dinasti Syailendra",
                    "Arca Buddha utama setinggi 3 meter",
                    "Relief cerita Jataka dan Tantri yang indah",
                    "Lokasi: 3 km sebelah timur Candi Borobudur",
                    "Arsitektur unik dengan gaya Buddha Mahayana",
                    "Tempat upacara Waisak setiap tahun",
                    "Tiket terintegrasi dengan Borobudur tersedia"
                ]
            },
            7: {
                nama: "Punthuk Setumbu",
                kategori: "punthuk",
                lokasi: "Borobudur, Magelang",
                deskripsi: "Spot terbaik untuk menyaksikan sunrise dengan latar Candi Borobudur. Pemandangan kabut pagi yang membalut lembah dan pegunungan Menoreh sangat memukau.",
                image: "https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=800",
                rating: 4.9,
                info: [
                    "Spot sunrise terbaik untuk view Borobudur",
                    "Ketinggian: 400 meter di atas permukaan laut",
                    "Waktu terbaik: Pukul 05.00 - 06.30 WIB",
                    "Reservasi diperlukan untuk sunrise tour",
                    "Trekking ringan sekitar 15-20 menit",
                    "Fasilitas: Gazebo, toilet, dan kafe kecil",
                    "Pemandangan kabut dan sunrise yang iconic"
                ]
            }
        };

        // Get ID from URL parameter
        function getDestinationId() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('id') || '1'; // Default ke ID 1
        }

        // Load destination details
        function loadDestination() {
            const id = getDestinationId();
            const dest = destinations[id];

            if (dest) {
                document.getElementById('destName').textContent = dest.nama;
                document.getElementById('destCategory').textContent = dest.kategori.toUpperCase();
                document.getElementById('destLocation').textContent = dest.lokasi;
                document.getElementById('destRating').textContent = dest.rating;
                document.getElementById('destDescription').textContent = dest.deskripsi;
                document.getElementById('mainImage').src = dest.image;
                
                // Update hero background
                document.getElementById('heroSection').style.backgroundImage = 
                    `linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('${dest.image}')`;

                // Update info list
                const infoList = document.getElementById('infoList');
                infoList.innerHTML = '';
                dest.info.forEach(info => {
                    const li = document.createElement('li');
                    li.textContent = info;
                    infoList.appendChild(li);
                });

                // Update page title
                document.title = `${dest.nama} - Wisata Magelang`;
            }
        }

        // Action functions
        function bookNow() {
            alert('Fitur booking akan segera hadir!\nHubungi kami untuk reservasi.');
        }

        function shareDestination() {
            const id = getDestinationId();
            const dest = destinations[id];
            if (navigator.share) {
                navigator.share({
                    title: dest.nama,
                    text: dest.deskripsi,
                    url: window.location.href
                });
            } else {
                alert('Link berhasil disalin!\n' + window.location.href);
            }
        }

        // Load on page load
        window.addEventListener('DOMContentLoaded', loadDestination);
    </script>
</body>
</html>