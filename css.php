<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        <style>
        /* BAB 3: CSS BACKGROUND */
        .latihan-bg div {
            width: 80%;
            margin: 0 auto;
            height: 100px;
            margin-bottom: 10px; 
            color: white; 
            text-shadow: 1px 1px 2px black;
        }
        
        .bgcolor { background-color: #ff4533; }
        
        .bgimage { 
            background-image: url("batako.jpg"); 
            color: black !important;
        }
        
        .bgposition {
            height: 350px !important;
            background: url("logo.png") #382004 no-repeat left;
        }
        
        .gradient1 { background: linear-gradient(to right, red, yellow, green); }
        .gradient2 { background: linear-gradient(red, yellow, green); }


        /* BAB 4: WIDTH, HEIGHT, MARGIN, PADDING */

        div.container-layout {
            margin: 0 auto;
            width: 90%;
            background-color: #ccc; 
            margin-bottom: 50px;
            overflow: auto; 
        }
        
        header {
            width: 100%;
            height: 100px;
            background-color: #820215;
            color: white;
            padding-top: 1px; 
        }
        
        nav.layout-nav {
            width: 20%;
            height: 400px; 
            background: #002f42;
            float: left;
            color: white;
        }
        
        div.content-layout {
            width: 80%;
            height: 400px; 
            background: #fff;
            float: right;
            border: 1px solid #000;
        }
        
        footer {
            width: 100%;
            height: 50px;
            background: #230160;
            clear: both; /* Penting setelah float */
            color: white;
            padding-top: 10px;
        }


        /* BAB 5: CSS TEXT */
        .maroon { color: #800000; }
        .navy { color: #000080; }
        .indigo { color: #4B0082; }
        
        .spacing {
            letter-spacing: 2px;
            word-spacing: 5px;
            line-height: 20px;
        }
        
        .uppercase { text-transform: uppercase; }
        .lowercase { text-transform: lowercase; }
        .capitalize { text-transform: capitalize; }
        
        .paragraf {
            font-family: "Courier New", Courier, monospace;
            font-size: 14px;
        }
        
        ul.text-list { list-style-type: circle; }
        ul.text-list li {
            font-family: "Tahoma", sans-serif;
            font-size: 15px;
        }


        /* BAB 6: CSS BORDER */
        .btn-red { padding: 10px; background: #fc0202; color: #fff; margin: 5px; }
        .btn-blue { padding: 10px; background: #02496d; color: #fff; margin: 5px; }
        .btn-green { padding: 10px; background: #338401; color: #fff; margin: 5px; }
        
        .solid { border-style: solid; border-width: 4px; border-color: #000; }
        .dotted { border-style: dotted; border-width: 4px; border-color: #000; }
        .double { border-style: double; border-width: 4px; border-color: #000; }
        .ridge { border-style: ridge; border-width: 4px; border-color: white; }
        .inset { border-style: inset; border-width: 4px; border-color: white; }
        .outset { border-style: outset; border-width: 4px; border-color: white; }
        
        .round { border-radius: 20px; }


        /* BAB 7: POSITION & OVERFLOW*/
        .container-pos {
            width: 50%;
            height: 200px;
            overflow: auto;
            margin: 0 auto;
            border: 1px solid #333;
            position: relative;
            background-color: #f0f0f0;
        }
        
        .static { position: static; border: 2px solid green; background: #eaffea; }
        
        .relative {
            position: relative;
            border: 2px solid red;
            left: 20px;
            bottom: 0;
            background: #ffeaea;
        }
        
        .absolute {
            position: absolute;
            border: 2px solid blue;
            left: 20px;
            bottom: 10px; 
            background: #eaeaff;
            width: 80%;
        }
        
        .fixed {
            position: fixed;
            border: 2px solid black;
            bottom: 0;
            right: 0;
            background: yellow;
            padding: 10px;
            z-index: 999;
        }
        
        .sticky {
            position: sticky;
            top: 0;
            left: 20px;
            background: darkblue;
            color: white;
            border: 2px solid yellow;
            padding: 5px;
        }


        /* BAB 8: NAVIGATION BAR */
        .menu-wrapper { margin: 0; width: 100%; position: sticky; top: 0; z-index: 100; }
        
        /* Nav Horizontal */
        ul.horizontal {
            list-style-type: none;
            padding: 0;
            margin: 0;
            overflow: hidden;
            background-color: #d10202;
        }
        ul.horizontal li { float: left; }
        ul.horizontal li a {
            display: block;
            text-decoration: none;
            color: white;
            padding: 15px;
            text-align: center;
        }
        ul.horizontal li a:hover { background-color: #6b0101; }
        
        /* Nav Vertical */
        nav.nav-vertical {
            width: 20%;
            background: #e2e0e0;
            float: left; 
            margin-right: 20px;
            border: 1px solid #ccc;
        }
        ul.vertical {
            list-style-type: none;
            padding: 0;
            margin: 0;
            overflow: hidden;
            background-color: #e2e0e0;
        }
        ul.vertical li a {
            display: block;
            text-decoration: none;
            color: black;
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }
        ul.vertical li a:hover {
            background-color: #777777;
            color: white;
        }


        /* BAB 9: MULTIPLE COLUMN */
        div.news {
            margin: 20px auto;
            width: 70%;
            height: auto;
            column-count: 2;
            column-gap: 30px;
            column-rule-style: solid;
            column-rule-width: 2px;
            column-rule-color: #000;
            text-align: justify;
        }


        /* BAB 10: IMAGE GALLERY */
        .gallery-wrapper {
            overflow: hidden; 
            padding: 20px;
        }
        div.box {
            display: inline-block;
            width: 200px;
            float: left;
            border: 2px solid #ddd;
            margin: 10px;
            transition: 0.3s;
        }
        div.box img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background-color: #eee; 
        }
        div.box:hover {
            border: 3px solid #000;
        }
        div.box div.deskripsi {
            padding: 15px;
            text-align: center;
        }
        

    </style>
</head>
<body>

    <h2 style="text-align: center;">8. Navigation Bar (Horizontal)</h2>
    <div class="menu-wrapper">
        <ul class="horizontal">
            <li><a href="#">Beranda</a></li>
            <li><a href="#">Profil</a></li>
            <li><a href="#">Kontak</a></li>
            <li><a href="#">Layanan</a></li>
        </ul>
    </div>
    <hr>

    <h2 style="text-align: center;">3. CSS Background</h2>
    <div class="latihan-bg">
        <div class="bgcolor">
            <h1 align="center">Background Color</h1>
        </div>
        <div class="bgimage">
            <h1 align="center">Background Image</h1>
        </div>
        <div class="bgposition">
            <h1 align="center">Background Position</h1>
        </div>
        <div class="gradient1">
            <h1 align="center">Gradient 1</h1>
        </div>
        <div class="gradient2">
            <h1 align="center">Gradient 2</h1>
        </div>
    </div>
    <hr>

    <h2 style="text-align: center;">4. Layout (Width, Height, Margin, Padding)</h2>
    <div class="container-layout">
        <header>
            <h1 align="center">Web Header</h1>
        </header>
        
        <nav class="layout-nav">
            <h1 align="center">Navigasi Pane</h1>
        </nav>
        
        <div class="content-layout">
            <h4 align="center">Content Web</h4>
            <p style="padding: 10px;">Ini adalah area konten utama yang menggunakan float right.</p>
        </div>
        
        <footer>
            <h1 align="center">Web Footer</h1>
        </footer>
    </div>
    <hr>

    <h2 style="text-align: center;">5. CSS Text</h2>
    <fieldset>
        <legend>Text Color</legend>
        <p class="maroon">Ini warna maroon</p>
        <p class="navy">Ini warna navy</p>
        <p class="indigo">Ini warna indigo</p>
    </fieldset>

    <fieldset>
        <legend>Spacing</legend>
        <p class="spacing">
            It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.
        </p>
    </fieldset>

    <fieldset>
        <legend>Transform</legend>
        <p class="uppercase">ini adalah contoh transform uppercase.</p>
        <p class="lowercase">INI ADALAH CONTOH TRANSFORM LOWERCASE.</p>
        <p class="capitalize">ini adalah contoh transform capitalized.</p>
    </fieldset>

    <fieldset>
        <legend>Font Style & List</legend>
        <p class="paragraf">
            CSS dapat mengatur style dari teks yang ada pada halaman web yang dibuat.
            Terdapat beberapa property yang dapat digunakan:
        </p>
        <ul class="text-list">
            <li>text-align: perataan teks (left, center, right).</li>
            <li>color: warna teks.</li>
            <li>letter-spacing: jarak antar karakter.</li>
            <li>word-spacing: jarak antar kata.</li>
        </ul>
    </fieldset>
    <hr>

    <h2 style="text-align: center;">6. CSS Border</h2>
    <fieldset>
        <legend>Border Style</legend>
        <p class="btn-red solid"><b>Solid</b></p>
        <p class="btn-blue dotted"><b>Dotted</b></p>
        <p class="btn-green ridge"><b>Ridge</b></p>
        <p class="btn-red double"><b>Double</b></p>
        <p class="btn-blue inset"><b>Inset</b></p>
        <p class="btn-green outset"><b>Outset</b></p>
    </fieldset>

    <fieldset class="round">
        <legend>Round Border</legend>
        <p class="btn-red solid round"><b>Solid Round</b></p>
        <p class="btn-blue dotted round"><b>Dotted Round</b></p>
    </fieldset>
    <hr>

    <h2 style="text-align: center;">7. CSS Position & Overflow</h2>
    <p align="center">Scroll kotak di bawah ini untuk melihat efek sticky dan overflow.</p>
    <div class="container-pos">
        <p class="sticky">Ini adalah contoh posisi STICKY (tetap saat di-scroll)</p>
        
        <p class="static">
            <b>Ini adalah contoh position Static.</b><br>
            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
        </p>
        
        <p class="relative">
            <b>Ini adalah contoh position Relative.</b><br>
            Bergeser 20px dari kiri. Lorem Ipsum is simply dummy text.
        </p>
        
        <p class="absolute">
            <b>Ini adalah contoh position Absolute.</b><br>
            Mengambang di atas elemen lain, berpatokan pada kotak container ini.
        </p>
        
        <br><br><br><br><br><br><br> <p>Teks tambahan agar scrollbar muncul...</p>
    </div>
    
    <div class="fixed">
        Ini Position Fixed (Pojok Kanan Bawah)
    </div>
    <hr>

    <h2 style="text-align: center;">8. Navigation Bar (Vertical)</h2>
    <div style="overflow: hidden; padding: 20px;">
        <nav class="nav-vertical">
            <ul class="vertical">
                <li><a href="#">Beranda</a></li>
                <li><a href="#">Profil</a></li>
                <li><a href="#">Kontak</a></li>
                <li><a href="#">Layanan</a></li>
            </ul>
        </nav>
        <div style="float: left; padding: 10px;">
            <p><-- Ini adalah contoh menu vertikal.</p>
        </div>
    </div>
    <hr>

    <h2 style="text-align: center;">9. Text in Multiple Column</h2>
    <div class="news">
        <p>
            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
            Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,
            when an unknown printer took a galley of type and scrambled it to make a type
            specimen book. It has survived not only five centuries, but also the leap into
            electronic typesetting.
        </p>
        <p>
            It is a long established fact that a reader will be distracted by the readable
            content of a page when looking at its layout. The point of using Lorem Ipsum is
            that it has a more-or-less normal distribution of letters, as opposed to using
            'Content here, content here', making it look like readable English.
        </p>
    </div>
    <hr>

    <h2 style="text-align: center;">10. Image Gallery</h2>
    <div class="gallery-wrapper">
        <div class="box">
            <img src="Anak Madura.jpeg" alt="Datta Banu Firdaus">
            <div class="deskripsi">Datta Banu Firdaus</div>
        </div>
        <div class="box">
            <img src="Bos Gacor.jpeg" alt="Alfian Bagas Firzatullah">
            <div class="deskripsi">Alfian Bagas Firzatullah</div>
        </div>
        <div class="box">
            <img src="Duo Alomani.jpeg" alt="Foto Duo Alomani">
            <div class="deskripsi">Anggita Dewi Madhina dan Fildzah Lail Azizi</div>
        </div>
        <div class="box">
            <img src="Pardenk.jpeg" alt="Foto Pardenk">
            <div class="deskripsi">M.Nasywan AlFardan</div>

        </div>
        </div>
        <div class="box">
            <img src="Kelas.jpeg" alt="Foto Kelas">
            <div class="deskripsi">Kelas X RPL 7 SMK Telkom Malang</div>
        </div>
    </div>
    <br><br><br>
        
    
</head>
<body>
   
</body>
</html>