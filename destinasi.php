<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinasi Wisata - Magelang</title>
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
            background: #f5f5f5;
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

        /* Hero Section */
        .page-hero {
            background: linear-gradient(rgba(93, 64, 55, 0.8), rgba(93, 64, 55, 0.8)), 
                        url('https://images.unsplash.com/photo-1598854863841-1a2b4f3e9b44?w=1600') center/cover;
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .page-hero h1 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }

        .page-hero p {
            font-size: 1.2rem;
        }

        /* Filter Section */
        .filter-section {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .filter-tabs {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .filter-btn {
            padding: 0.8rem 2rem;
            border: 2px solid #5d4037;
            background: white;
            color: #5d4037;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: bold;
            transition: all 0.3s;
        }

        .filter-btn:hover {
            background: #5d4037;
            color: white;
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: #5d4037;
            color: white;
        }

        /* Destinations Grid */
        .destinations-container {
            max-width: 1200px;
            margin: 0 auto 4rem;
            padding: 0 2rem;
        }

        .destinations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
        }

        .dest-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s;
            cursor: pointer;
        }

        .dest-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }

        .card-image {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .dest-card:hover .card-image img {
            transform: scale(1.1);
        }

        .category-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 0.5rem 1rem;
            background: rgba(255, 107, 53, 0.9);
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-title {
            font-size: 1.5rem;
            color: #5d4037;
            margin-bottom: 0.5rem;
        }

        .card-location {
            display: flex;
            align-items: center;
            color: #666;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .location-icon {
            margin-right: 0.5rem;
        }

        .card-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .stars {
            color: #ffa500;
        }

        .view-details {
            padding: 0.6rem 1.5rem;
            background: #ff6b35;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
            font-weight: bold;
        }

        .view-details:hover {
            background: #ff5722;
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            color: #666;
        }

        .no-results h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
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
        @media (max-width: 768px) {
            .page-hero h1 {
                font-size: 2rem;
            }

            .filter-tabs {
                gap: 0.5rem;
            }

            .filter-btn {
                padding: 0.6rem 1.5rem;
                font-size: 0.9rem;
            }

            .destinations-grid {
                grid-template-columns: 1fr;
            }

            nav {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
  
    <header>
        <nav>
            <div class="logo">Wisata Magelang</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="destinasi.php">Destinasi</a></li>
                <li><a href="#galeri">Galeri</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>
    </header>

   
    <section class="page-hero">
        <h1>Destinasi Wisata Magelang</h1>
        <p>Jelajahi berbagai tempat menarik di Magelang</p>
    </section>

  
    <section class="filter-section">
        <div class="filter-tabs">
            <button class="filter-btn active" data-category="semua">Semua</button>
            <button class="filter-btn" data-category="gunung">Gunung</button>
            <button class="filter-btn" data-category="candi">Candi</button>
            <button class="filter-btn" data-category="punthuk">Punthuk</button>
        </div>
    </section>


    <section class="destinations-container">
        <div class="destinations-grid" id="destinationsGrid">
          
        </div>
        <div class="no-results" id="noResults" style="display: none;">
            <h3>Tidak ada destinasi ditemukan</h3>
            <p>Coba pilih kategori lain</p>
        </div>
    </section>


    <footer>
        <p>&copy; 2024 Wisata Magelang. Semua hak dilindungi.</p>
    </footer>

    <script>
       
        const destinations = [
            {
                id: 1,
                nama: "Gunung Andong",
                kategori: "gunung",
                lokasi: "Magelang, Jawa Tengah",
                deskripsi: "Gunung Andong adalah gunung dengan ketinggian 1.726 mdpl yang cocok untuk pendaki pemula. Pemandangan sunrise dan hamparan bukit hijau yang menakjubkan menanti Anda di puncak.",
                image: "https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500",
                rating: 4.5
            },
            {
                id: 2,
                nama: "Gunung Telomoyo",
                kategori: "gunung",
                lokasi: "Magelang, Jawa Tengah",
                deskripsi: "Gunung dengan ketinggian 1.894 mdpl ini menawarkan pemandangan Rawa Pening yang indah. Jalur pendakian yang menantang dengan view 360 derajat dari puncak.",
                image: "https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=500",
                rating: 4.7
            },
            {
                id: 3,
                nama: "Gunung Merbabu",
                kategori: "gunung",
                lokasi: "Magelang, Jawa Tengah",
                deskripsi: "Gunung Merbabu dengan ketinggian 3.145 mdpl adalah salah satu gunung favorit para pendaki. Savana yang luas dan pemandangan alam yang spektakuler menjadi daya tarik utama.",
                image: "https://images.unsplash.com/photo-1519904981063-b0cf448d479e?w=500",
                rating: 4.8
            },
            {
                id: 4,
                nama: "Candi Borobudur",
                kategori: "candi",
                lokasi: "Borobudur, Magelang",
                deskripsi: "Candi Buddha terbesar di dunia dan warisan dunia UNESCO. Dibangun pada abad ke-8, candi ini memiliki arsitektur yang memukau dengan ribuan relief dan ratusan arca Buddha.",
                image: "https://images.unsplash.com/photo-1598854863841-1a2b4f3e9b44?w=500",
                rating: 5.0
            },
            {
                id: 5,
                nama: "Candi Mendut",
                kategori: "candi",
                lokasi: "Mendut, Magelang",
                deskripsi: "Candi dengan arca Buddha terbesar di Indonesia. Terletak 3 km dari Borobudur, candi ini memiliki nilai sejarah dan spiritual yang tinggi dengan relief-relief indah.",
                image: "https://images.unsplash.com/photo-1587474260584-136574528ed5?w=500",
                rating: 4.6
            },
            {
                id: 6,
                nama: "Candi Pawon",
                kategori: "candi",
                lokasi: "Borobudur, Magelang",
                deskripsi: "Candi kecil yang terletak di antara Candi Borobudur dan Mendut. Arsitektur yang elegan dan relief yang indah membuat candi ini istimewa untuk dikunjungi.",
                image: "https://images.unsplash.com/photo-1548013146-72479768bada?w=500",
                rating: 4.4
            },
            {
                id: 7,
                nama: "Punthuk Setumbu",
                kategori: "punthuk",
                lokasi: "Borobudur, Magelang",
                deskripsi: "Spot terbaik untuk menyaksikan sunrise dengan latar Candi Borobudur. Pemandangan kabut pagi yang membalut lembah dan pegunungan Menoreh sangat memukau.",
                image: "https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=500",
                rating: 4.9
            },
            {
                id: 8,
                nama: "Punthuk Mongkrong",
                kategori: "punthuk",
                lokasi: "Borobudur, Magelang",
                deskripsi: "Bukit dengan view Borobudur dari ketinggian. Tempat yang instagramable dengan spot foto ayunan dan gardu pandang yang keren untuk berburu sunrise.",
                image: "https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500",
                rating: 4.5
            },
            {
                id: 9,
                nama: "Punthuk Sukmojoyo",
                kategori: "punthuk",
                lokasi: "Borobudur, Magelang",
                deskripsi: "Destinasi sunrise dengan pemandangan pegunungan Sumbing dan Sindoro. Lokasi yang lebih sepi namun menawarkan pemandangan yang tidak kalah indah.",
                image: "https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=500",
                rating: 4.6
            }
        ];

       
        function renderDestinations(category = 'semua') {
            const grid = document.getElementById('destinationsGrid');
            const noResults = document.getElementById('noResults');
            
            
            const filtered = category === 'semua' 
                ? destinations 
                : destinations.filter(dest => dest.kategori === category);

           
            grid.innerHTML = '';

            if (filtered.length === 0) {
                noResults.style.display = 'block';
                return;
            } else {
                noResults.style.display = 'none';
            }

            
            filtered.forEach(dest => {
                const card = `
                    <div class="dest-card" data-id="${dest.id}">
                        <div class="card-image">
                            <img src="${dest.image}" alt="${dest.nama}">
                            <span class="category-badge">${dest.kategori.toUpperCase()}</span>
                        </div>
                        <div class="card-content">
                            <h3 class="card-title">${dest.nama}</h3>
                            <div class="card-location">
                                <span class="location-icon">📍</span>
                                ${dest.lokasi}
                            </div>
                            <p class="card-description">${dest.deskripsi}</p>
                            <div class="card-footer">
                                <div class="rating">
                                    <span class="stars">⭐</span>
                                    <span>${dest.rating}</span>
                                </div>
                                <button class="view-details" onclick="viewDetails(${dest.id})">Lihat Detail</button>
                            </div>
                        </div>
                    </div>
                `;
                grid.innerHTML += card;
            });
        }

        
        function viewDetails(id) {
            alert(`Lihat detail destinasi ID: ${id}\n(Nanti akan diarahkan ke halaman detail)`);
        
        }

        
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
              
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                
                
                this.classList.add('active');
                
           
                const category = this.getAttribute('data-category');
                renderDestinations(category);
            });
        });

        // Initial render
        renderDestinations();
    </script>
</body>
</html>