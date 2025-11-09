<html lang="id">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>
   Maniak Matematika &amp; Bangun Datar 3 Dimensi
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <style>
   /* General body and font */
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #8ddba6;
      color: black;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    /* Header styles */
    header {
      display: flex;
      align-items: center;
      padding: 20px 30px;
      width: 100%;
      max-width: 1200px;
      background-color: #ffffffcc;
      box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
      border-radius: 0 0 15px 15px;
      z-index: 10;
    }
    .logo {
      width: 40px;
      margin-right: 10px;
    }
    .brand {
      font-size: 24px;
      font-weight: bold;
      color: darkred;
      user-select: none;
    }
    nav {
      margin-left: auto;
    }
    nav a {
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
      color: black;
      transition: color 0.3s ease;
    }
    nav a:hover {
      color: darkred;
    }

    /* Hero section */
    .hero {
      text-align: center;
      padding: 40px 20px 60px;
      max-width: 700px;
      color: white;
      font-weight: 700;
      font-size: 28px;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.4);
      user-select: none;
    }

    /* Rumus Section */
    .rumus-section {
      text-align: center;
      padding: 20px 15px 60px;
      width: 100%;
      max-width: 900px;
      color: black;
    }
    .rumus-section h2 {
      margin-bottom: 30px;
      font-weight: 700;
      font-size: 1.75rem;
      user-select: none;
    }
    .rumus-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      max-width: 900px;
      margin: auto;
    }
    .rumus-item {
      background-color: #ffffffcc;
      border-radius: 30px;
      padding: 15px;
      text-align: center;
      box-shadow: 0 6px 15px rgb(0 0 0 / 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
      user-select: none;
    }
    .rumus-item:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgb(0 0 0 / 0.2);
    }
    .rumus-item img {
      max-height: 120px;
      margin-bottom: 10px;
    }
    .rumus-item .label {
      font-weight: bold;
      margin: 10px 0;
      font-size: 1.1rem;
      color: #111827;
    }
    .click-button {
      margin-top: 10px;
      padding: 10px 15px;
      border-radius: 20px;
      background: linear-gradient(to right, #f8d49d, #faecd5);
      border: none;
      cursor: pointer;
      font-weight: bold;
      color: black;
      text-decoration: none;
      display: inline-block;
      transition: background 0.3s ease;
    }
    .click-button:hover {
      background: linear-gradient(to right, #f0c06b, #f7dcae);
    }

    /* Bangun Datar 3 Dimensi Section */
    .dimensi-container {
      max-width: 1200px;
      width: 100%;
      padding: 40px 20px 80px;
      background-color: #ffffffcc;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgb(0 0 0 / 0.1);
      margin-bottom: 60px;
      user-select: none;
    }
    .page-title {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      font-weight: 700;
      font-size: 2rem;
      color: #111827;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
      text-align: center;
      margin-bottom: 48px;
    }
    .grid-dimensi {
      display: grid;
      grid-template-columns: repeat(auto-fit,minmax(280px,1fr));
      gap: 40px;
      justify-items: center;
    }
    .card {
      animation: fadeInUp 0.6s ease forwards;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border-radius: 0.5rem;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      background-color: #d1d5db;
      cursor: pointer;
      width: 192px;
      padding: 24px 16px 32px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25);
      background-color: #e5e7eb;
    }
    .floating-img {
      animation: floatUpDown 3s ease-in-out infinite;
      border-radius: 0.375rem;
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
      width: 192px;
      height: 144px;
      object-fit: contain;
      margin-bottom: 12px;
    }
    .caption {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      font-weight: 700;
      font-size: 1.125rem;
      color: #111827;
      text-align: center;
      margin-top: 0.5rem;
      user-select: none;
    }

    /* Animations */
    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(20px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes floatUpDown {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-10px);
      }
    }

    /* Responsive tweaks */
    @media (max-width: 640px) {
      .rumus-grid {
        grid-template-columns: 1fr;
        max-width: 100%;
      }
      .dimensi-container {
        padding: 30px 15px 60px;
      }
      .card {
        width: 100%;
        max-width: 320px;
      }
    }
  </style>
 </head>
 <body>
  <header>
   <img alt="logo" class="logo" src="https://img.icons8.com/ios-filled/50/calculator.png"/>
   <div class="brand">
    Maniak
   </div>
   <nav>
    <a href="#">
     Beranda
    </a>
    <a href="#">
     Rumus
    </a>
    <a href="#">
     Soal
    </a>
   </nav>
  </header>
  <section class="hero">
   <h1>
    BELAJAR MATEMATIKA DENGAN MUDAH DAN MENYENANGKAN
   </h1>
  </section>
  <section aria-label="Macam-macam rumus" class="rumus-section">
   <h2>
    MACAM - MACAM RUMUS
   </h2>
   <div class="rumus-grid">
    <!-- Lingkaran -->
    <div class="rumus-item" style="background-color: #c25454;">
     <div class="label">
      Lingkaran
     </div>
     <img alt="Lingkaran" src="{{ asset('images/2.svg') }}"/>
     <a class="click-button" href="{{ url('/lingkaran') }}">
      Lihat Rumus
     </a>
    </div>
    <!-- Persegi Panjang -->
    <div class="rumus-item" style="background-color: #c4b92b;">
     <div class="label">
      Persegi Panjang
     </div>
     <img alt="Persegi Panjang" src="{{ asset('images/3.svg') }}"/>
     <a class="click-button" href="{{ url('/persegi_panjang') }}">
      Lihat Rumus
     </a>
    </div>
    <!-- layang-layang -->
    <div class="rumus-item" style="background-color: #6b8ec4;">
     <div class="label">
      layang-layang
     </div>
     <img alt="layang-layang" height="120" src="{{ asset('images/7.svg') }}" width="120"/>
     <a class="click-button" href="{{('/layang-layang') }}">
      Lihat rumus
     </a>
    </div>
    <!-- Segitiga -->
    <div class="rumus-item" style="background-color: #3cc254;">
     <div class="label">
      Segitiga
     </div>
     <img alt="Segitiga" src="{{ asset('images/4.svg') }}"/>
     <a class="click-button" href="{{ url('/segitiga') }}">
      Lihat Rumus
     </a>
    </div>
    <!-- Persegi -->
    <div class="rumus-item" style="background-color: #7bd8c7;">
     <div class="label">
      Persegi
     </div>
     <img alt="Persegi" src="{{ asset('images/5.svg') }}"/>
     <a class="click-button" href="{{ url('/persegi') }}">
      Lihat Rumus
     </a>
    </div>
    <div class="rumus-item" style="background-color: #c46b9e;">
     <div class="label">
      trapesium
     </div>
     <img alt="Persegi" src="{{ asset('images/6.svg') }}"/>
     <a class="click-button" href="{{ url('/trapesium') }}">
      Lihat Rumus
     </a>
    </div>
    <!-- trapesium -->
    <!-- <div class="rumus-item" style="background-color: #c46b9e;">
     <div class="label">
      trapesium
     </div>
     <img alt="trapesium"  src="{{asset('image/6.svg')}}"/>
     <a class="click-button" href="{{url('/trapesium')}}">
      Lihat rumus
     </a>
    </div> -->
   </div>
  </section>
  <section aria-label="Bangun Datar 3 Dimensi" class="dimensi-container">
   <h1 class="page-title">
    BANGUN DATAR 3 DIMENSI
   </h1>
   <div class="grid-dimensi">
    <div class="card" style="animation-delay: 0.1s;">
     <img alt="3D image of a colorful Rubik's cube with green, yellow, and blue sides visible" class="floating-img" height="144" src="https://storage.googleapis.com/a1aa/image/7fcfafef-0c0e-476a-b49a-904b23adab96.jpg" width="192"/>
     <p class="caption">
      Kubus
     </p>
    </div>
    <div class="card" style="animation-delay: 0.2s;">
     <img alt="3D image of a rectangular prism with red, yellow, and blue faces" class="floating-img" height="144" src="https://storage.googleapis.com/a1aa/image/af1f7f55-8678-460a-b2ba-43c6c2d6fd35.jpg" width="192"/>
     <p class="caption">
      Balok
     </p>
    </div>
    <div class="card" style="animation-delay: 0.3s;">
     <img alt="3D image of a cylinder with pink top, yellow bottom, and cyan body with labels r and t" class="floating-img" height="144" src="https://storage.googleapis.com/a1aa/image/1148d18b-8d6c-4b40-3799-5ed00c7d8e77.jpg" width="192"/>
     <p class="caption">
      Tabung
     </p>
    </div>
    <div class="card" style="animation-delay: 0.4s;">
     <img alt="3D image of a classic black and white soccer ball" class="floating-img" height="144" src="https://storage.googleapis.com/a1aa/image/3869dfc9-e2e2-407e-9b21-a441e8066a74.jpg" width="192"/>
     <p class="caption">
      Bola
     </p>
    </div>
    <div class="card" style="animation-delay: 0.5s;">
     <img alt="3D image of a pink cone with dashed lines on the base" class="floating-img" height="144" src="https://storage.googleapis.com/a1aa/image/03e06ec2-4610-4282-e1e2-97607a008c39.jpg" width="192"/>
     <p class="caption">
      Kerucut
     </p>
    </div>
    <div class="card" style="animation-delay: 0.6s;">
     <img alt="3D image of a solid green pentagon shape" class="floating-img" height="144" src="https://storage.googleapis.com/a1aa/image/cbd8e65f-1380-4a1b-cb64-8ef61e60c9a0.jpg" width="192"/>
     <p class="caption">
      Prisma
     </p>
    </div>
   </div>
  </section>
 </body>
</html>
