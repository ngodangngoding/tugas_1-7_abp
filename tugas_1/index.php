<?php
if (isset($_GET['action']) && $_GET['action'] === 'contact') {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'message' => 'me.dafamaulana@gmail.com'
    ]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Sederhana</title>
    <link rel="stylesheet" href="style.css">

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- File AJAX -->
    <script src="ajax.js" defer></script>
</head>

<body>

    <nav class="navbar">
        <div class="container nav-content">
            <div class="logo">DAFA MAULANA</div>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section class="hero" id="home">
        <div class="container hero-content">
            <div class="hero-text">
                <p class="tag">Web Developer</p>
                <h1>Halo, saya Backend Developer</h1>
                <p>
                    Saya adalah mahasiswa Informatika semester 6 yang memiliki minat besar di bidang
                    pengembangan web. Saya senang mempelajari berbagai teknologi web modern seperti
                    HTML, CSS, JavaScript, PHP, dan framework pendukung lainnya untuk membangun
                    tampilan website yang menarik, responsif, dan mudah digunakan. Bagi saya,
                    dunia web development adalah bidang yang terus berkembang dan sangat menarik
                    untuk dipelajari lebih dalam.
                </p>
                <a href="#contact" class="btn">Hubungi Saya</a>
            </div>

            <div class="hero-image">
                <img src="asset/foto_profil.jpg" alt="Foto Profil">
            </div>
        </div>
    </section>

    <section class="skills" id="skills">
        <div class="container">
            <h2>Skills / Framework</h2>
            <div class="skill-list">
                <div class="card">
                    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" alt="Laravel">
                    <h3>Laravel</h3>
                </div>

                <div class="card">
                    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/django/django-plain.svg" alt="Django">
                    <h3>Django</h3>
                </div>

                <div class="card">
                    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg" alt="Vue">
                    <h3>Vue</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="contact" id="contact">
        <div class="container">
            <h2>Contact</h2>
            <button id="loadContactBtn" class="btn">Tampilkan Kontak</button>
            <p id="contactResult"></p>
        </div>
    </section>

</body>

</html>