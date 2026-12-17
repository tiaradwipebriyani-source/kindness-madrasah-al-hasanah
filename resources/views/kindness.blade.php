<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5efe4">
    <meta name="description" content="Kindness Project Madrasah Al Hasanah — gerakan sederhana untuk menebarkan kebaikan.">
    <title>Kindness Project | Madrasah Al Hasanah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream: #f5efe4;
            --paper: #fffdf8;
            --ink: #39372d;
            --muted: #777365;
            --green: #65745b;
            --green-dark: #465640;
            --sage: #dce3d3;
            --line: #e8dfd0;
            --sand: #e8d7bd;
            --shadow: 0 18px 55px rgba(68, 58, 42, .09);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 86px;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            line-height: 1.65;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .wrap {
            width: min(1120px, calc(100% - 44px));
            margin: 0 auto;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: rgba(255,253,248,.93);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(14px);
        }

        .nav {
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-weight: 700;
            letter-spacing: .02em;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 50% 50% 45% 45%;
            background: var(--green);
            color: white;
            display: grid;
            place-items: center;
            font-family: Georgia, serif;
            font-size: 20px;
        }

        .brand small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: .12em;
            font-weight: 600;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            color: #5f5b4e;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: var(--green-dark);
        }

        .nav-cta {
            background: var(--green);
            color: white !important;
            padding: 10px 17px;
            border-radius: 999px;
        }

        .hero {
            padding: 76px 0 68px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.08fr .92fr;
            gap: 52px;
            align-items: center;
        }

        .eyebrow {
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .19em;
            text-transform: uppercase;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        h1, h2 {
            font-family: 'Playfair Display', Georgia, serif;
        }

        h1 {
            font-size: clamp(44px, 6vw, 74px);
            line-height: 1.04;
            letter-spacing: -.035em;
            margin: 16px 0 21px;
            max-width: 680px;
        }

        h1 em {
            color: var(--green);
            font-style: normal;
        }

        .hero-copy {
            max-width: 540px;
            color: var(--muted);
            font-size: 16px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 21px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s ease;
        }

        .btn-primary {
            background: var(--green);
            color: white;
            box-shadow: 0 8px 20px rgba(70,86,64,.17);
        }

        .btn-primary:hover {
            background: var(--green-dark);
            transform: translateY(-2px);
        }

        .btn-light {
            border: 1px solid #d9d0c1;
            background: rgba(255,253,248,.6);
        }

        .hero-art {
            min-height: 390px;
            position: relative;
            display: grid;
            place-items: center;
        }

        .art-card {
            width: min(100%, 430px);
            min-height: 360px;
            border-radius: 48% 48% 28px 28px;
            background: var(--sage);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 35px;
        }

        .art-card:before,
        .art-card:after {
            content: '';
            position: absolute;
            border: 1px solid rgba(70,86,64,.18);
            border-radius: 50%;
            width: 280px;
            height: 280px;
        }

        .art-card:after {
            width: 360px;
            height: 360px;
        }

        .sun {
            width: 105px;
            height: 105px;
            background: #e9cfa6;
            border-radius: 50%;
            position: absolute;
            top: 42px;
            right: 45px;
        }

        .art-words {
            position: relative;
            z-index: 1;
            max-width: 280px;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 34px;
            line-height: 1.14;
            color: var(--green-dark);
        }

        .art-words span {
            display: block;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            letter-spacing: .17em;
            text-transform: uppercase;
            margin-top: 18px;
        }

        .spark {
            position: absolute;
            color: #9a805c;
            font-size: 25px;
        }

        .spark.one {
            left: 39px;
            top: 91px;
        }

        .spark.two {
            bottom: 47px;
            right: 53px;
        }

        .float-note {
            position: absolute;
            right: -5px;
            bottom: 11px;
            background: var(--paper);
            padding: 14px 18px;
            border-radius: 14px;
            box-shadow: var(--shadow);
            font-size: 12px;
            font-weight: 700;
        }

        .float-note span {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
        }

        .section {
            padding: 74px 0;
        }

        .section-white {
            background: var(--paper);
        }

        .section-head {
            max-width: 650px;
            margin: 0 auto 34px;
            text-align: center;
        }

        h2 {
            font-size: clamp(31px, 4vw, 46px);
            line-height: 1.12;
            margin: 10px 0 13px;
        }

        .section-head p {
            color: var(--muted);
            margin-bottom: 0;
        }

        .intro-grid {
            display: grid;
            grid-template-columns: .8fr 1.2fr;
            gap: 38px;
            align-items: center;
        }

        .quote-card {
            background: var(--green);
            color: white;
            border-radius: 24px;
            padding: 34px;
            min-height: 230px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .quote-mark {
            font-family: Georgia, serif;
            font-size: 58px;
            line-height: .7;
            color: #d6dfce;
        }

        .quote-card p {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 26px;
            line-height: 1.3;
            margin: 18px 0;
        }

        .quote-card small {
            color: #e0e7db;
            font-size: 11px;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .intro-text p {
            color: var(--muted);
        }

        .mini-points {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 24px;
        }

        .mini-point {
            background: var(--cream);
            padding: 15px;
            border-radius: 14px;
        }

        .mini-point strong {
            display: block;
            color: var(--green-dark);
            font-size: 14px;
        }

        .mini-point span {
            color: var(--muted);
            font-size: 11px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .detail-card {
            background: var(--paper);
            border: 1px solid var(--line);
            padding: 24px;
            border-radius: 18px;
        }

        .number {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            background: var(--sage);
            color: var(--green-dark);
            border-radius: 50%;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .detail-card h3 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 21px;
            margin-bottom: 8px;
        }

        .detail-card p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 0;
        }

        .identity {
            background: var(--sage);
            border-radius: 24px;
            padding: 34px;
            display: grid;
            grid-template-columns: .7fr 1.3fr;
            gap: 30px;
            align-items: center;
        }

        .identity h2 {
            margin-bottom: 0;
            color: var(--green-dark);
        }

        .identity-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px 25px;
        }

        .identity-item {
            border-bottom: 1px solid rgba(70,86,64,.2);
            padding-bottom: 10px;
        }

        .identity-item span {
            display: block;
            color: #68745f;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .identity-item strong {
            font-size: 14px;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 13px;
        }

        .photo {
            position: relative;
            min-height: 210px;
            border-radius: 16px;
            overflow: hidden;
            background: linear-gradient(145deg, #e3dccd, #cdd7c3);
        }

        .photo img {
            width: 100%;
            height: 100%;
            min-height: 210px;
            object-fit: cover;
            display: block;
        }

        .photo-placeholder {
            display: none;
            position: absolute;
            inset: 0;
            place-items: center;
            padding: 20px;
            text-align: center;
            color: #5d6854;
            font-size: 12px;
            font-weight: 600;
        }

        .video-box {
            background: #e9e1d4;
            border-radius: 22px;
            padding: 15px;
        }

        .video-box video {
            width: 100%;
            display: block;
            max-height: 470px;
            border-radius: 14px;
            background: #34352e;
        }

        .video-note {
            color: var(--muted);
            font-size: 12px;
            margin: 12px 5px 2px;
        }

        .closing {
            padding: 76px 0;
            text-align: center;
            background: var(--green-dark);
            color: white;
        }

        .closing h2 {
            max-width: 680px;
            margin: 10px auto 15px;
        }

        .closing p {
            color: #dce5d6;
            max-width: 570px;
            margin: 0 auto;
        }

        footer {
            padding: 22px 0;
            background: #343d31;
            color: #d6ddcf;
            text-align: center;
            font-size: 11px;
        }

        /* Tampilan tablet */
        @media (max-width: 820px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 22px;
            }

            .hero {
                padding: 55px 0 42px;
            }

            .hero-art {
                min-height: 330px;
            }

            .art-card {
                min-height: 315px;
            }

            .intro-grid {
                grid-template-columns: 1fr;
            }

            .identity {
                grid-template-columns: 1fr;
            }

            .gallery {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Tampilan HP */
        @media (max-width: 600px) {
            .wrap {
                width: min(100% - 30px, 1120px);
            }

            .nav {
                min-height: 64px;
                align-items: flex-start;
                padding: 12px 0;
                flex-direction: column;
                gap: 10px;
            }

            .nav-links {
                width: 100%;
                overflow-x: auto;
                gap: 17px;
                padding-bottom: 3px;
                white-space: nowrap;
                font-size: 12px;
            }

            .nav-cta {
                padding: 7px 12px;
            }

            .hero {
                padding: 42px 0 32px;
            }

            h1 {
                font-size: clamp(42px, 12vw, 58px);
            }

            .hero-copy {
                font-size: 14px;
            }

            .hero-art {
                min-height: 275px;
            }

            .art-card {
                min-height: 260px;
                border-radius: 46% 46% 22px 22px;
            }

            .art-words {
                font-size: 29px;
            }

            .sun {
                width: 75px;
                height: 75px;
                top: 28px;
                right: 31px;
            }

            .float-note {
                right: 0;
                bottom: 0;
            }

            .section {
                padding: 54px 0;
            }

            .mini-points {
                grid-template-columns: 1fr;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .identity {
                padding: 24px;
            }

            .identity-list {
                grid-template-columns: 1fr;
            }

            .gallery {
                gap: 9px;
            }

            .photo,
            .photo img {
                min-height: 145px;
            }

            .quote-card {
                min-height: 205px;
                padding: 25px;
            }

            .quote-card p {
                font-size: 22px;
            }

            .closing {
                padding: 60px 0;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="topbar">
        <div class="wrap nav">
            <a class="brand" href="#beranda">
                <span class="brand-mark">K</span>
                <span>
                    KINDNESS PROJECT
                    <small>MADRASAH AL HASANAH</small>
                </span>
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#rencana">Rencana Aksi</a>
                <a href="#dokumentasi">Dokumentasi</a>
                <a class="nav-cta" href="#identitas">Tentang Kelompok</a>
            </nav>
        </div>
    </header>

    <main>

        <!-- BERANDA -->
        <section class="hero" id="beranda">
            <div class="wrap hero-grid">
                <div>
                    <div class="eyebrow">
                        Satu langkah kecil, dampak yang berarti
                    </div>

                    <h1>
                        Mulai dari hati,<br>
                        <em>sebarkan kebaikan.</em>
                    </h1>

                    <p class="hero-copy">
                        Kindness Project adalah ajakan untuk menghadirkan
                        kebaikan melalui tindakan sederhana. Karena lingkungan
                        yang lebih baik tumbuh dari kepedulian yang dilakukan bersama.
                    </p>

                    <div class="actions">
                        <a class="btn btn-primary" href="#tentang">
                            Kenali proyek ini
                        </a>

                        <a class="btn btn-light" href="#dokumentasi">
                            Lihat dokumentasi
                        </a>
                    </div>
                </div>

                <div class="hero-art" aria-label="Ilustrasi pesan kebaikan">
                    <div class="art-card">
                        <div class="sun"></div>
                        <span class="spark one">✳</span>
                        <span class="spark two">✦</span>

                        <div class="art-words">
                            Kindness<br>
                            is a beautiful<br>
                            beginning.

                            <span>Madrasah Al Hasanah</span>
                        </div>
                    </div>

                    <div class="float-note">
                        Tebarkan kebaikan
                        <span>Mulai dari hal sederhana</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- TENTANG KINDNESS -->
        <section class="section section-white" id="tentang">
            <div class="wrap intro-grid">

                <div class="quote-card">
                    <div class="quote-mark">“</div>

                    <p>
                        Kebaikan sekecil apa pun tetap memiliki arti.
                    </p>

                    <small>Pesan Kindness Project</small>
                </div>

                <div class="intro-text">
                    <div class="eyebrow">Apa itu Kindness Project?</div>

                    <h2>
                        Kebaikan tidak harus menunggu hal besar.
                    </h2>

                    <p>
                        Kindness Project merupakan kegiatan yang dirancang
                        untuk menumbuhkan rasa peduli, saling membantu, dan
                        berbagi kepada sesama. Proyek ini mengajak setiap
                        anggota kelompok untuk merencanakan dan melakukan
                        aksi nyata yang bermanfaat bagi lingkungan sekitar.
                    </p>

                    <p>
                        Melalui kegiatan ini, kami belajar bahwa kebaikan
                        dapat dimulai dari perhatian, waktu, tenaga, dan niat
                        tulus untuk membantu.
                    </p>

                    <div class="mini-points">
                        <div class="mini-point">
                            <strong>Peduli</strong>
                            <span>Peka terhadap sekitar</span>
                        </div>

                        <div class="mini-point">
                            <strong>Berbagi</strong>
                            <span>Memberi dengan tulus</span>
                        </div>

                        <div class="mini-point">
                            <strong>Bersama</strong>
                            <span>Menciptakan dampak positif</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- RENCANA AKSI -->
        <section class="section" id="rencana">
            <div class="wrap">

                <div class="section-head">
                    <div class="eyebrow">Rencana kegiatan</div>

                    <h2>
                        Dari ide menjadi aksi nyata.
                    </h2>

                    <p>
                        Lima bagian utama yang menjadi dasar perencanaan
                        Kindness Project kelompok kami.
                    </p>
                </div>

                <div class="details-grid">

                    <article class="detail-card">
                        <div class="number">01</div>

                        <h3>Identitas Kelompok</h3>

                        <p>
                            <strong>Judul proyek:</strong> [Isi judul proyek]<br>
                            <strong>Kelas:</strong> [Isi kelas]<br>
                            <strong>Anggota:</strong> [Isi nama seluruh anggota kelompok]
                        </p>
                    </article>

                    <article class="detail-card">
                        <div class="number">02</div>

                        <h3>Gagasan dan Rencana Aksi</h3>

                        <p>
                            [Jelaskan gagasan kebaikan yang akan dilakukan
                            dan tahapan rencana kegiatannya.]
                        </p>
                    </article>

                    <article class="detail-card">
                        <div class="number">03</div>

                        <h3>Alasan Memilih Kegiatan</h3>

                        <p>
                            [Ceritakan alasan kelompok memilih kegiatan ini
                            dan masalah atau kebutuhan yang ingin dibantu.]
                        </p>
                    </article>

                    <article class="detail-card">
                        <div class="number">04</div>

                        <h3>Bentuk Aksi dan Penerima Manfaat</h3>

                        <p>
                            [Jelaskan bentuk aksi kebaikan serta siapa yang
                            akan menerima manfaat dari kegiatan.]
                        </p>
                    </article>

                    <article class="detail-card">
                        <div class="number">05</div>

                        <h3>Waktu, Tempat, dan Sumber Daya</h3>

                        <p>
                            <strong>Waktu:</strong> [Isi tanggal/waktu]<br>
                            <strong>Tempat:</strong> [Isi lokasi]<br>
                            <strong>Alat dan sumber daya:</strong> [Isi kebutuhan kegiatan]
                        </p>
                    </article>

                    <article class="detail-card">
                        <div class="number">06</div>

                        <h3>Harapan Kegiatan</h3>

                        <p>
                            Menumbuhkan kebiasaan peduli, mempererat
                            kebersamaan, dan menghadirkan manfaat yang
                            dapat dirasakan oleh penerima bantuan.
                        </p>
                    </article>

                </div>
            </div>
        </section>

        <!-- IDENTITAS KELOMPOK -->
        <section class="section section-white" id="identitas">
            <div class="wrap identity">

                <div>
                    <div class="eyebrow">Di balik proyek ini</div>

                    <h2>
                        Kenalan dengan kelompok kami.
                    </h2>
                </div>

                <div class="identity-list">

                    <div class="identity-item">
                        <span>Nama kelompok</span>
                        <strong>[Isi nama kelompok]</strong>
                    </div>

                    <div class="identity-item">
                        <span>Kelas</span>
                        <strong>[Isi kelas]</strong>
                    </div>

                    <div class="identity-item">
                        <span>Madrasah</span>
                        <strong>Madrasah Al Hasanah</strong>
                    </div>

                    <div class="identity-item">
                        <span>Judul proyek</span>
                        <strong>[Isi judul proyek]</strong>
                    </div>

                </div>
            </div>
        </section>

        <!-- DOKUMENTASI -->
        <section class="section" id="dokumentasi">
            <div class="wrap">

                <div class="section-head">
                    <div class="eyebrow">Cerita dalam gambar</div>

                    <h2>
                        Dokumentasi aksi kebaikan.
                    </h2>

                    <p>
                        Tambahkan foto dan video asli kegiatan kelompok
                        pada bagian ini.
                    </p>
                </div>

                <div class="gallery">

                    <div class="photo">
                        <img
                            src="{{ asset('images/kindness/foto1.jpg') }}"
                            alt="Dokumentasi kegiatan kebaikan 1"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"
                        >
                        <div class="photo-placeholder">
                            Foto 1<br>Tambahkan foto1.jpg
                        </div>
                    </div>

                    <div class="photo">
                        <img
                            src="{{ asset('images/kindness/foto2.jpg') }}"
                            alt="Dokumentasi kegiatan kebaikan 2"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"
                        >
                        <div class="photo-placeholder">
                            Foto 2<br>Tambahkan foto2.jpg
                        </div>
                    </div>

                    <div class="photo">
                        <img
                            src="{{ asset('images/kindness/foto3.jpg') }}"
                            alt="Dokumentasi kegiatan kebaikan 3"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"
                        >
                        <div class="photo-placeholder">
                            Foto 3<br>Tambahkan foto3.jpg
                        </div>
                    </div>

                    <div class="photo">
                        <img
                            src="{{ asset('images/kindness/foto4.jpg') }}"
                            alt="Dokumentasi kegiatan kebaikan 4"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"
                        >
                        <div class="photo-placeholder">
                            Foto 4<br>Tambahkan foto4.jpg
                        </div>
                    </div>

                </div>

                <div style="height:24px"></div>

                <div class="video-box">
                    <video controls playsinline preload="metadata">
                        <source
                            src="{{ asset('videos/kindness.mp4') }}"
                            type="video/mp4"
                        >

                        Browser kamu belum mendukung pemutar video.
                    </video>

                    <p class="video-note">
                        Video dokumentasi: simpan file kegiatan dengan nama
                        <strong>kindness.mp4</strong> di folder
                        <strong>public/videos/</strong>.
                    </p>
                </div>

            </div>
        </section>

        <!-- PENUTUP -->
        <section class="closing">
            <div class="wrap">

                <div class="eyebrow" style="color:#d9e2d1">
                    Kindness Project · Madrasah Al Hasanah
                </div>

                <h2>
                    Jadikan kebaikan sebagai kebiasaan,
                    bukan hanya sebuah kegiatan.
                </h2>

                <p>
                    Terima kasih telah mengunjungi website Kindness Project
                    kami. Semoga langkah sederhana ini menginspirasi lebih
                    banyak kebaikan.
                </p>

            </div>
        </section>

    </main>

    <footer>
        © {{ date('Y') }} Kindness Project · Madrasah Al Hasanah
    </footer>

</body>
</html>