<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bina Jaya motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="Home_page.css">
    <link rel="icon" href="image/bjm logo.png">
</head>
<body>
    <section class="header">
        <nav>
            <a href="./Home_page_2.php"><img src="image/bjm logo.png"></a>
            <div class="nav-links">
                <ul>
                    <li><a href="Home_page_2.php">Home</a></li>
                    <li><a href="#about us">About Us</a></li>
                    <li><a href="#galery">Galery</a></li>
                    <li><a href="#contact us">Contact</a></li>
                    <li><a href="">Riwayat</a></li>
                    <li><a href="adminlogin.php">Login Admin</a></li>
                </ul>
            </div>
        </nav>
    <div class="text-box" ><br>
        
        <h2>Perawatan Motor <br><span>Tanpa Ribet dengan </span><br> Layanan Penjemputan Kami!</h2><br>
        <p>"Selamat datang di situs bengkel kami. Kini, menjaga performa motor Anda <br>
             menjadi lebih mudah. Kami siap menjemput motor Anda untuk mendapatkan <br> 
             layanan perawatan yang Anda butuhkan."<br>
        </p>
    </div>
    </section>
    <section id="about us" class="about">
        <h1 class="tulisan"> <span> About </span> Us </h1>
        <div class="row">
            <div class="image-about">
                <img src="image/tampilan.jpeg" alt="">
            </div>
            <div class="content">
                <h3> Bina Jaya Motor </h3>
                <p>Bengkel Bina Jaya Motor hadir sebagai solusi terpercaya 
                    untuk perawatan dan perbaikan motor Anda. Dengan dukungan teknisi 
                    berpengalaman, kami berkomitmen memberikan pelayanan terbaik dan 
                    kemudahan bagi pelanggan, termasuk layanan penjemputan motor dari 
                    rumah. Kami selalu memastikan setiap kendaraan yang ditangani kembali 
                    dalam kondisi prima. Bengkel Bina Jaya Motor adalah pilihan tepat untuk 
                    Anda yang mengutamakan kualitas, kenyamanan, dan kepuasan dalam layanan bengkel.
                </p>        
            </div>
        </div>
    </section>
    <section id="galery">
        <h1 class="tulisan"> <span>Galeri Laya</span>nan Bengkel </h1>
        <div class="container-galery">
            <div class="box"><img src="image/about us.jpeg" alt=""></div>
            <div class="box"><img src="image/gambar1.jpeg" alt=""></div>
            <div class="box"><img src="image/gambar2.jpeg" alt=""></div>
            <div class="box"><img src="image/gambar3.jpeg" alt=""></div>
            <div class="box"><img src="image/gambar4.jpeg" alt=""></div>
            <div class="box"><img src="image/gambar5.jpeg" alt=""></div>
        </div>
    </section>
    <h1 class="tulisan"> <span>Click here to</span> make an order! </h1>
    <section class="penjemputan">
        <div class="penjemputan-form">
            <form>
                <label for="nama">Your Nama:</label>
                <input type="text" id="nama" name="nama" required>
            
                <div class="flex-container">
                    <div class="flex-item">
                        <label for="email">Email:</label>
                        <input type="text" id="email" name="email" required>
                    </div>
                    <div class="flex-item">
                        <label for="tel">No Telepon:</label>
                        <input type="text" id="tel" name="tel" required>
                    </div>
                </div>
            
                <label for="alamat">Alamat:</label>
                <textarea type="text" name="alamat" id="alamat" required></textarea>
            
                <div class="flex-container">
                    <div class="flex-item">
                        <label for="merk">Merk Motor:</label>
                        <input type="text" id="merk" name="merk" required>
                    </div>
            
                    <div class="flex-item">
                        <label for="plat">Plat Motor:</label>
                        <input type="text" id="plat" name="plat" required>
                    </div>
                </div>
            
                <label for="kendala">Kendala Motor:</label>
                <textarea type="text" name="kendala" id="kendala" required></textarea>
                <br>
                <button type="submit">Pesanan</button>
            </form>   
        </div>
      
        
        <div class="penjemputan-gambar">
            <img src="image/mechanic (1).png" alt="">
        </div>
    </section>

    <footer>
        <div class="container-footer" id="contact us">
            <div class="footer-kontak">
                <h3><span>Contact </span> Us</h3>
                <div>
                <i class="fa-regular fa-envelope"></i>   
                <p>BinaJayaMotor@gmail.com</p>
                </div>
                <div><i class="fa-solid fa-phone"></i>
                <p>(021) 88978585</p>
                </div>
                <div>
                <i class="fa-brands fa-instagram"></i>   
                <p>@Bina_Jaya_Motor</p>
                </div>
            </div>
            <div class="footer-center">
                <h2><span>Waktu</span> Operasional</h2>
                <h4>Senin s/d Kamis, Sabtu & Minggu</h4><br>
                <p>9.00 - 17.00</p><br>
                <h4>Jumat</h4><br>
                <p>Bengkel Libur</p>
            </div>
            <div class="footer-right">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.5597934443413!2d106.99659617429843!3d-6.1896112606412!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698bddb80a8385%3A0x62477dc5a0ac9bdb!2sBina%20Jaya%20Motor!5e0!3m2!1sid!2sid!4v1731419256016!5m2!1sid!2sid" 
                    width="280" 
                    height="195" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; Copyright 2024 | Bina Jaya Motor  All Rights Reserved.
        </div>
    </footer>
</body>
</html>