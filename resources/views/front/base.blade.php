<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bacayuk</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css"
    integrity="sha512-XcIsjKMcuVe0Ucj/xgIXQnytNwBttJbNjltBV18IOnru2lDPe9KRRyvCXw6Y5H415vbBLRm8+q6fmLUU7DfO6Q=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="./src/output.css">
  <!-- Styles / Scripts -->
 @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js'])
</head>

<body class="font-poppins">

  <!--navbar-->
  <header class="sticky top-0 z-50 bg-white">
    <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
      <!--kiri-->
      <div class="flex items-center gap-6">
        <button id="menuBtn" class="lg:hidden text-2xl">
          <i class="ri-menu-line"></i>
        </button>

        <nav class="hidden lg:flex gap-6 text-sm tracking-wider">
          <a href="#" class="hover:opacity-60">Tentang</a>
          <a href="#" class="hover:opacity-60">Kategori</a>
          <a href="#" class="hover:opacity-60">Buku Terlaris</a>
          <a href="#" class="hover:opacity-60">Rekomendasi</a>
        </nav>
      </div>
      <a href="./index.html" class="text-2xl font-semibold uppercase tracking-widest font-quicksand">
        Bacayuk
      </a>

      <!--kanan-->
      <div class="flex items-center gap-6 text-sm tracking-wider">
        <a href="#" class="hidden lg:block hover:opacity-60">Search</a>
        <a href="./login.html" class="hidden lg:block hover:opacity-60">Log in Admin</a>
        <a href="./all-books.html" class="hidden lg:block hover:opacity-60">All Books</a>
        <a href="#" class="hidden lg:block hover:opacity-60">Blog</a>
      </div>
    </div>
    <!--mobile menu-->
    <div id="mobileMenu" class="hidden lg:hidden fixed inset-0 bg-white px-6 py-10">

      <div class="flex justify-between mb-10">
        <span class="text-xl font-semibold uppercase">Bacayuk</span>
        <button id="closeBtn" class="text-2xl">
          <i class="ri-close-line"></i>
        </button>
      </div>

      <nav class="flex flex-col gap-6 text-xl">
        <a href="#">Tentang</a>
        <a href="#">Kategori</a>
        <a href="#">Buku Terlaris</a>
        <a href="#">Rekomendasi</a>
        <a href="#">Search</a>
        <a href="./all-books.html">All Books</a>
        <a href="#">Blog</a>
        <a href="./login.html">Login Admin</a>
      </nav>
    </div>
  </header>

  @yield('content')

  <script src="./js/main.js"></script>
</body>
</html>