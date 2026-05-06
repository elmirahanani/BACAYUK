@extends('front.base')
@section('content')

<!--slider-->
  <section class="bg-white">
    <div class="text-center px-6 py-15">
      <h1 class="text-2xl font-medium tracking-wide  xl:text-2xl 2xl:text-2xl">Jelajahi Semua Buku</h1>
      <p class="text-sm mt-4 font-medium xl:text-base 2xl:text-lg">Cari, pilih, dan baca buku favoritmu dengan mudah.</p>
    </div>
    <!--all books slider-->
    <div class="relative px-6">
      <div
        class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory [&::-webkit-scrollbar]:hidden xl:gap-30 2xl:gap-36">
        <!--item-->
        <div class="min-w-65 snap-center bg-gray-100 rounded-xl p-6 flex flex-col items-center justify-center">
          <img src="./asset/rumah.png" class="h-20 object-contain mb-4">
          <p class="text-sm font-medium xl:text-base">Novel</p>
        </div>

        <div class="min-w-65 snap-center bg-gray-100 rounded-xl p-6 flex flex-col items-center justify-center">
          <img src="./asset/kecerdasan emosional.png" class="h-20 object-contain mb-4">
          <p class="text-sm font-medium xl:text-base">Pengembangan Diri</p>
        </div>

        <div class="min-w-65 snap-center bg-gray-100 rounded-xl p-6 flex flex-col items-center justify-center">
          <img src="./asset/power.png" class="h-20 object-contain mb-4">
          <p class="text-sm font-medium xl:text-lg">Pelajaran</p>
        </div>

        <div class="min-w-65 snap-center bg-gray-100 rounded-xl p-6 flex flex-col items-center justify-center">
          <img src="./asset/komik.png" class="h-20 object-contain mb-4">
          <p class="text-sm font-medium xl:text-base">Komik</p>
        </div>
      </div>
    </div>
  </section>

  <!--all books-->
  <section class="bg-white min-h-screen lg:min-h-16">
    <!-- product grid -->
    <div class="grid grid-cols-2 gap-y-4 gap-x-20 mt-20 mx-10 mb-10 lg:grid-cols-4 lg:mx-10">
      <!-- product 1 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <a href="./detail.html"><img src="./asset/anak kecil.png" class="img-product w-32 lg:w-36 object-contain"></a>
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight lg:text-base">Anak Kecil yang Kehilangan Pundaknya</p>
        </div>
      </div>
      <!-- product 2 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/conan.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Detective Conan</p>
        </div>
      </div>
      <!-- product 3 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/janji.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Janji</p>
        </div>
      </div>
      <!-- product 4 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/kecerdasan emosional.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Kecerdasan Emosional</p>
        </div>
      </div>
      <!-- product 5 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/komik.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Alfatih vs Vlad Dracula</p>
        </div>
      </div>
      <!-- product 6 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/laut bercerita.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Laut Bercerita</p>
        </div>
      </div>
      <!-- product 7 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/perjamuan khong guan.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Perjamuan Khong Guan</p>
        </div>
      </div>
      <!-- product 8 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/power.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Power</p>
        </div>
      </div>
      <!-- product 9 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/rumah.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Rumah: Sebuah Novel</p>
        </div>
      </div>
      <!-- product 10 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/sang alkemis.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Sang Alkemis</p>
        </div>
      </div>
      <!-- product 11 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/sang eksekutor.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Sang Eksekutor</p>
        </div>
      </div>
      <!-- product 12 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/sepatu ayah dompet ibu.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Dompet Ayah Sepatu Ibu</p>
        </div>
      </div>
      <!-- product 13 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/seporsi mie ayam.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">Seporsi Mie Ayam Sebelum Mati</p>
        </div>
      </div>
      <!-- product 14 -->
      <div class="group flex flex-col items-center">
        <div class="relative overflow-hidden flex justify-center">
          <img src="./asset/how to be a taipan.png" class="img-product w-32 lg:w-36 object-contain">
        </div>
        <div class="text-center mt-3 w-32 lg:w-36">
          <p class="text-sm font-medium leading-tight">How To Be A Taipan</p>
        </div>
      </div>
      


    </div>

    <div class="flex justify-center">
      <button class="border border-baby-grey bg-grey-palicidity py-2 px-4 rounded-lg text-lg text-alucard-night">Lainnya</button>
    </div>
  </section>

  <!--footer-->
  <footer class="bg-alucard-night text-white py-15 mt-10 ">
    <div class="max-w-6xl mx-8 grid grid-cols-2 md:grid-cols-4 gap-10">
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