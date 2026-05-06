@extends('front.base')
@section('content')

  <!--hero-->
  <section class="bg-white h-full overflow-x-hidden">
    <div class="text-left flex flex-col gap-4 text-balance mx-10 line clamp-3 py-30 lg:mx-40 lg:mt-10 lg:text-center">
      <h1 class="text-6xl font-bold text-black-russian lg:text-7xl"><span class="text-palatinate-blue">Buka</span> Buku,
        Buka <span class="text-palatinate-blue">Dunia</span></h1>
      <p class="text-xl lg:text-2xl">Temukan cerita seru dan ilmu baru dalam satu tempat</p>
      <div class="flex gap-6 py-5 lg:justify-center lg:gap-10">
        <button class="border py-2 px-4 rounded-xl  border-alucard-night bg-alucard-night text-white hover:border-black-russian hover:bg-white hover:text-black-russian lg:text-lg lg:py-3 lg:px-5">
          Mulai Baca
        </button>
        <form action="{{ route('allbook') }}" method="GET">
        <button type="submit" class="border py-2 px-4 rounded-xl border-alucard-night bg-alucard-night text-white hover:border-black-russian hover:bg-white hover:text-black-russian lg:text-lg lg:py-3 lg:px-5">
          Lihat Koleksi
        </button>
        </form>
      </div>
    </div>
    <!--image-->
    <div class="relative ml-10 mr-10 h-75 overflow-hidden">
      <!--image 1-->
      <img src="./asset/power.png"
        class="absolute w-40 hover:scale-105 hover:shadow-xl transition-all duration-300 top-0 left-1/2 translate-x-[-180%] rotate-[-10deg]">
      <!--image 2-->
      <img src="./asset/kecerdasan emosional.png"
        class="absolute w-40 hover:scale-105 hover:shadow-xl transition-all duration-300 top-0 left-1/2 translate-x-[-120%] -rotate-6">
      <!--image 3-->
      <img src="./asset/sepatu ayah dompet ibu.png"
        class="absolute w-40 hover:scale-105 hover:shadow-xl transition-all duration-300 top-0 left-1/2 translate-x-[-60%] -rotate-3">
      <!--image 4-->
      <img src="./asset/seporsi mie ayam.png"
        class="absolute w-44 z-10 hover:scale-105 hover:shadow-xl transition-all duration-300 top-0 left-1/2 -translate-x-1/2">
      <!--image5-->
      <img src="./asset/laut bercerita.png"
        class="absolute w-40 hover:scale-105 hover:shadow-xl transition-all duration-300 top-0 left-1/2 translate-x-[60%] rotate-3">
      <!--image 6-->
      <img src="./asset/janji.png"
        class="absolute w-40 hover:scale-105 hover:shadow-xl transition-all duration-300 top-0 left-1/2 translate-x-[120%] rotate-6">
    </div>
  </section>

  <!--slider kategori-->
  <section class="bg-white h-full overflow-x-hidden">
    <div class="mt-20 px-10 lg:mx-10">
      <h1 class="text-3xl font-medium lg:mb-10">Kategori</h1>
    </div>
    <div id="carousel" class="flex gap-10 overflow-x-auto scroll-smooth snap-x snap-mandatory [&::-webkit-scrollbar]:hidden px-10 mt-8 lg:mx-40 lg:gap-55">
      <!--kategori 1-->
      <div class="w-32 shrink-0 snap-center text-center">
        <img src="./asset/rumah.png" class="w-20 h-20 object-contain mx-auto lg:w-38 lg:h-38"/>
        <h1 class="font-medium font-inter mt-2">Novel</h1>
      </div>
      <!--kategori 2-->
      <div class="w-32 shrink-0 snap-center text-center">
        <img src="./asset/kecerdasan emosional.png" class="w-20 h-20 object-contain mx-auto lg:w-38 lg:h-38"/>
        <h1 class="font-medium font-inter mt-2">Pengembangan Diri</h1>
      </div>
      <!--kategori 3-->
      <div class="w-32 shrink-0 snap-center text-center">
        <img src="./asset/power.png" class="w-20 h-20 object-contain mx-auto lg:w-38 lg:h-38"/>
        <h1 class="font-medium font-inter mt-2">Pelajaran</h1>
      </div>
      <!--kategori 4-->
      <div class="w-32 shrink-0 snap-center text-center">
        <img src="./asset/komik.png" class="w-20 h-20 object-contain mx-auto lg:w-38 lg:h-38"/>
        <h1 class="font-medium font-inter mt-2">Komik</h1>
      </div>
      <!--kategori 5-->
      <div class="w-32 shrink-0 snap-center text-center">
        <img src="./asset/pandu indonesia.png" class="w-20 h-20 object-contain mx-auto lg:w-38 lg:h-38"/>
        <h1 class="font-medium font-inter mt-2">Sejarah</h1>
      </div>
      <!--kategori 6-->
      <div class="w-32 shrink-0 snap-center text-center">
        <img src="./asset/teknik.png" class="w-20 h-20 object-contain mx-auto lg:w-38 lg:h-38"/>
        <h1 class="font-medium font-inter mt-2">Teknologi & Teknik</h1>
      </div>
    </div>
  </section>

  <!--buku terlaris-->
  <section class="bg-white h-full">
    <div class="mt-15 px-10 lg:mx-10">
      <h1 class="text-3xl font-medium">Buku Terlaris</h1>
    </div>

    <div class="lg:grid lg:grid-cols-2">
        @forelse ($books as $book)
             <!--best book 1--> 
            <a href="{{ route ('book.detail.front', $book->id) }}">
                <div class="relative mt-10 bg-[#bb080b] mr-10 ml-10 rounded-xl lg:mx-40 group overflow-visible min-h-48">
            <img src="{{ asset('storage/' . $book->cover) }}" alt="buku 1" class="w-35 transition-all duration-300 ease-in-out group-hover:-translate-y-6 group-hover:scale-105 group-hover:drop-shadow-xl">
            <!--teks sebelum hover-->
            <h1 class="absolute top-1/2 left-68 -translate-x-1/2 -translate-y-1/2 text-white text-center font-semibold text-4xl font-hanken-grotesk tracking-wider whitespace-nowrap opacity-100 group-hover:opacity-0 transition-opacity duration-200">
                {{ $book->title }}
            </h1>
            <!--teks hover-->
            <h1 class="absolute top-3 left-30 right-0 text-white text-center font-semibold text-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-100 lg:text-xl">
                {{ $book->title }}
            </h1>
            <p class="absolute top-10 left-40 right-2 mt-3 text-white text-left text-pretty font-inter opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-150 lg:text-lg">
                {{ $book->description }}
            </p>
            <p class="absolute bottom-6 left-40 right-2 mt-3 text-white text-left text-pretty font-semibold opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-200 lg:text-lg">
                {{ $book->year }}
            </p>
            </div>
        </a>
        @empty
            <p class="no-books">buku ini tidak ada</p>
        @endforelse


    </div>
  </section>

  <!--kenapa-->
  <section class="bg-[#f2f3f4] h-full">
    <div class="mt-10 py-5">
      <!--teks-->
      <div class="pb-8 px-10 lg:mx-10">
        <h1 class="text-3xl font-medium mt-8 lg:text-4xl">Kenapa Harus <span class="text-2xl font-semibold uppercase tracking-widest font-quicksand text-pretty">Bacayuk</span> ?</h1>
      </div>
      <!--kolom-->
      <div class="grid grid-cols-2 md:grid-cols-3 gap-1 px-10 pb-10 lg:mx-10">
        <!--icon 1-->
        <div class="flex items-start justify-start space-y-1 py-2 px-2 gap-x-2">
          <i class="ri-book-shelf-line text-2xl"></i>
          <p class="text-sm font-medium pb-1 lg:text-lg">Koleksi Buku Lengkap</p>
        </div>
        <!--icon 2-->
        <div class="flex items-start justify-start space-y-1 py-2 px-2 gap-x-2">
          <i class="ri-flashlight-line text-2xl"></i>
          <p class="text-sm font-medium pb-1 lg:text-lg">Akses Mudah dan Cepat</p>
        </div>
        <!--icon 3-->
        <div class="flex items-start justify-start space-y-1 py-2 px-2 gap-x-2">
          <i class="ri-bard-line text-2xl"></i>
          <p class="text-sm font-medium pb-1 lg:text-lg">Rekomendasi Buku Terbaik</p>
        </div>
        <!--icon 4-->
        <div class="flex items-start justify-start space-y-1 py-2 px-2 gap-x-2">
          <i class="ri-device-line text-2xl"></i>
          <p class="text-sm font-medium pb-1 lg:text-lg">Tampilan Nyaman</p>
        </div>
        <!--icon 5-->
        <div class="flex items-start justify-start space-y-1 py-2 px-2 gap-x-2">
          <i class="ri-focus-2-line text-2xl"></i>
          <p class="text-sm font-medium pb-1 text-pretty lg:text-lg">Bacaan Sesuai Minatmu!</p>
        </div>
        <!--icon 6-->
        <div class="flex items-center justify-center space-y-1 py-2 px-2 gap-x-2 lg:mr-50">
          <i class="ri-earth-line text-2xl"></i>
          <p class="text-sm font-medium pb-1 text-balance lg:text-lg lg:text-nowrap">Baca Kapan Saja, Dimana Saja</p>
        </div>
      </div>
    </div>
  </section>

  <!--cara-->
  <section class="bg-white h-full">
    <div class="mt-10 mx-10 lg:mx-20">
      <!--judul-->
      <div class="pb-8">
        <h1 class="text-3xl leading-10 font-medium mt-8 text-balance lg:text-4xl">Cara Mudah <span class="bg-palatinate-blue text-white px-2">Mulai Membaca</span></h1>
      </div>
      <!--langkah-->
      <div>
        <ol class="list-decimal list-inside space-y-3">
          <li class="text-balance lg:text-lg">Temukan Buku Favoritmu</li>
          <li class="text-balance lg:text-lg">Lihat Detail Buku</li>
          <li class="text-balance lg:text-lg">Klik dan Mulai Membaca</li>
          <p class="text-balance px-4 lg:text-lg">Tekan <span class="font-semibold">"Tombol Baca Sekarang"</span> dan nikmati isi bukunya</p>
          <li class="text-balance lg:text-lg">Nikmati Pengalaman Membaca</li>
        </ol>
      </div>
    </div>
  </section>

   <!--footer-->
  <footer class="bg-alucard-night text-white py-15 mt-10 ">
    <div class="max-w-6xl mx-8 grid grid-cols-2 md:grid-cols-4 gap-10 lg:mx-50">
      <!--column 1-->
      <div class="space-y-4">
        <h2 class="font-semibold text-lg">Informasi</h2>
        <ul class="space-y-2 text-sm">
          <li><a href="#"></a>Tentang Bacayuk</li>
          <li><a href="#">Cara Meminjam</a></li>
          <li><a href="#">Syarat dan Ketentuan</a></li>
          <li><a href="#">Kebijakan Privasi</a></li>
        </ul>
      </div>
      <!--column 2-->
      <div class="space-y-4">
        <h2 class="font-semibold text-lg">Koleksi</h2>
        <ul class="space-y-2 text-sm">
          <li><a href="#">Kategori Buku</a></li>
          <li><a href="#">Buku Terpopuler</a></li>
          <li><a href="#">Rekomendasi</a></li>
          <li><a href="#">Buku Baru</a></li>
        </ul>
      </div>
      <!--column 3-->
      <div class="space-y-4">
        <h2 class="font-semibold text-lg">Layanan</h2>
        <ul class="space-y-2 text-sm">
          <li><a href="#">Baca Online</a></li>
          <li><a href="#">Download Buku</a></li>
          <li><a href="#">Pencarian Buku</a></li>
          <li><a href="#">Bookmark</a></li>
        </ul>
      </div>
      <!--column 4-->
      <div class="space-y-4">
        <h2 class="font-semibold text-lg">Dukungan</h2>
        <ul class="space-y-2 text-sm">
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Pusat Bantuan</a></li>
          <li><a href="#">Hubungi Kami</a></li>
          <li><a href="#">Laporkan Masalah</a></li>
        </ul>
      </div>
    </div>
    <div class="text-center text-sm mt-20">
      &copy; 2026 Bacayuk. All rights reserved.
    </div>
  </footer>

  @endsection
