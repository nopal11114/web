<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheer" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "home.css">
    <title>Home - PT. Multikreasi Prima Energi</title>
</head>
<body>
    <body>
        <header>
            <nav>
                <div class="logo">
                    <img src="img/logo/logo.png" alt="logo">
                </div>
                <div class="nav-li">
                    <li class="blue"><a href="index.php">Home</a></li>
                    <select class="dropdown">
                        <a href="#">
                            <option>Products</option>
                        </a>
                        <a href="#">
                            <option>Projects</option>
                        </a>
                    </select>
                    <li class="blue"><a href="aboutus.php">About Us</a></li>
                    <li class="red"><a href="#">Governance Document</a></li>
                    <li class="yellow"><a href="#">Contact</a></li>
                </div>
                <div class="logreg">
                    <a href="#">Sign Up</a>
                    <a href="#">Sign Up</a>
                </div>
            </nav>
        </header>
        <main>
            <div class="start">
                <img src="img/home/homebg.png" alt="home">
                <div class="start-text-box">
                    <p>Spesialisasi dalam Konstruksi Sipil, Mekanikal, Elektrikal, Perpipaan, Fabrikasi, dan EPCI untuk Minyak & Gas</p>
                </div>
                <div class="start-button">
                    <a href="aboutus.php">Selengkapnya</a>
                </div>
            </div>
            <div class="page1">
                <img src="img/home/page1/page1-subject.png" class="page1subject">
                <img src="img/home/page1/page1.png" alt="page1" class="page1img">
                <div class="page1-text-box">
                    <p>PT. Multikreasi Prima Energi (MPE) adalah perusahaan yang bergerak dalam bidang Civil Construction, Mechanical, Electrical, Plumbing, Fabrication, serta EPCI for Oil & Gas Plant .</p>
                </div>
            </div>
            <div class="page2">
                <img src="img/home/page2/page2-subject.png" class="page2subject">
                <img src="img/home/page2/page2.png" alt="page2" class="page2img">
                <div class="page2-content">
                    <div class="page2-title">
                        <h1><b>VISI</b></h1>
                    </div>
                    <div class="page2-text-box">
                        <p>Menjadi Perusahaan Konstruksi dan Rekayasa Teknik Terkemuka dan Tepercaya yang menawarkan produk-produk berkualitas tinggi dan menciptakan nilai optimal bagi klien, karyawan & pemegang saham, dan publik pada umumnya.</p>
                    </div>
                </div>
            </div>
            <div class="page3">
                <div class="subject-box3">
                    <img src="img/home/page3/page3-subject.png" class="page3subject">
                </div>
                <img src="img/home/page3/page3.png" alt="page3" class="page3img">
                <div class="page3-content">
                    <div class="page3-title">
                        <h1><b>MISI</b></h1>
                    </div>
                    <div class="page3-text-box">
                        <p>Mendukung pembangunan bangsa Indonesia melalui pengembangan proyek berskala besar maupunkecil, yang memenuhi spesifikasi klien melalui akurasi dalam kualitas, waktu penyelesaian, dan biaya, serta dengan dukungan dari Sumber Daya Manusia yang dapat diandalkan & teknologi yang efisien.</p>
                    </div>
                </div>
            </div>
            <div class="cta">
                <div class="head-text">
                    <h1>Ingin tahu lebih banyak tentang kami?</h1>
                </div>
                <div class="button">
                    <a href="aboutus.php">Selengkapnya</a>
                </div>
                <img src="img/home/morebg.png" class="ctaimg">
            </div>
            <div class="line"></div>
        </main>
        <footer>

        </footer>
    </body>
</body>
</html>