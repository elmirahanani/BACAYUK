@extends('front.base')
@section('content')

<!--detail book-->
<section class="bg-white min-h-full">
  <div class="max-w-7xl mx-auto px-6 py-16 lg:flex lg:gap-24">
    <!--image-->
    <div class="lg:w-1/2 flex justify-center">
      <div class="bg-white rounded-xl p-6 w-full max-w-lg">
        <img src="{{ asset('storage/' . $book->cover) }}" alt="detail" class="w-full h-105 object-contain mx-auto">
      </div>
    </div>
    <!--text-->
    <div class="lg:w-1/2 mt-8 lg:mt-0 flex flex-col">
      <h1 class="text-2xl font-medium leading-snug text-balance xl:text-xl">{{ $book->title }}</h1>
      <span class="font-inter text-lg font-medium text-alucard-night block mt-2 xl:text-xl">{{ $book->author }}</span>
      <!--desc-->
      <div class="mt-8 max-w-xl">
        <p class="text-sm font-medium tracking-wider text-gray-700 xl:text-base">Sinopsis :</p>
        <p class="font-inter mt-2 text-sm leading-6 tracking-wide text-balance text-gray-700">
          {{ $book->description }}
        </p>
      </div>
      <!--button-->
      <div class="mt-8">
        <button onclick="openModal()" class="bg-palatinate-blue py-3 px-6 rounded-md text-white uppercase tracking-wider text-sm xl:text-base w-full sm:w-auto">
          Baca Sekarang
        </button>
      </div>
    </div>
  </div>
</section>

<!--reviews-->
<section class="h-full mt-5">
  <div class="bg-[#f2f3f4] px-6 py-10">
    <div class="text-left lg:mx-30">
      <h1 class="text-2xl font-medium tracking-wider xl:text-2xl">Ulasan Buku</h1>
      <p class="text-2xl font-medium mt-6 tracking-wide xl:text-base">5.0 <span class="text-xl font-normal">|</span> <span class="text-base font-normal">tidak ada komentar</span></p>
    </div>
  </div>
</section>

<!--rekomendasi-->
<section class="bg-white py-16">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-2xl font-medium mb-8">Rekomendasi Buku Untukmu</h2>
    <div id="sliderWrapper" class="overflow-hidden relative">
      <div id="slider" class="flex gap-6 transition-transform duration-500">
        <div class="min-w-40">
          <img src="./asset/conan.png" class="w-full rounded-lg">
          <p class="text-sm mt-2 text-center">Detective Conan</p>
        </div>
        <div class="min-w-40">
          <img src="./asset/how to be a taipan.png" class="w-full rounded-lg">
          <p class="text-sm mt-2 text-center">How To Be A Taipan</p>
        </div>
        <div class="min-w-40">
          <img src="./asset/janji.png" class="w-full rounded-lg">
          <p class="text-sm mt-2 text-center">Janji</p>
        </div>
        <div class="min-w-40">
          <img src="./asset/power.png" class="w-full rounded-lg">
          <p class="text-sm mt-2 text-center">Power</p>
        </div>
        <div class="min-w-40">
          <img src="./asset/conan.png" class="w-full rounded-lg">
          <p class="text-sm mt-2 text-center">Detective Conan</p>
        </div>
        <div class="min-w-40">
          <img src="./asset/how to be a taipan.png" class="w-full rounded-lg">
          <p class="text-sm mt-2 text-center">How To Be A Taipan</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!--footer-->
<footer class="bg-alucard-night text-white py-15 mt-0">
  <div class="max-w-6xl mx-8 grid grid-cols-2 md:grid-cols-4 gap-10">
    <div class="space-y-4">
      <h2 class="font-semibold text-lg">Informasi</h2>
      <ul class="space-y-2 text-sm">
        <li>Tentang Bacayuk</li>
        <li><a href="#">Cara Meminjam</a></li>
        <li><a href="#">Syarat dan Ketentuan</a></li>
        <li><a href="#">Kebijakan Privasi</a></li>
      </ul>
    </div>
    <div class="space-y-4">
      <h2 class="font-semibold text-lg">Koleksi</h2>
      <ul class="space-y-2 text-sm">
        <li><a href="#">Kategori Buku</a></li>
        <li><a href="#">Buku Terpopuler</a></li>
        <li><a href="#">Rekomendasi</a></li>
        <li><a href="#">Buku Baru</a></li>
      </ul>
    </div>
    <div class="space-y-4">
      <h2 class="font-semibold text-lg">Layanan</h2>
      <ul class="space-y-2 text-sm">
        <li><a href="#">Baca Online</a></li>
        <li><a href="#">Download Buku</a></li>
        <li><a href="#">Pencarian Buku</a></li>
        <li><a href="#">Bookmark</a></li>
      </ul>
    </div>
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

<!--modal pinjam-->
<div id="modalPinjam" class="fixed inset-0 bg-black/50 {{ $errors->any() ? 'flex' : 'hidden' }} items-center justify-center z-50">
  <!--box-->
  <div onclick="event.stopPropagation()" class="bg-white rounded-2xl p-6 w-[90%] max-w-md shadow-xl relative transition duration-300">
    <!--close-->
    <button onclick="closeModal()" class="absolute top-3 right-4 text-xl text-gray-500">
      &times;
    </button>

    <h2 class="text-xl font-semibold mb-2">{{ $book->title }}</h2>
    <p class="text-sm text-gray-600 mb-4">{{ $book->description }}</p>

    <!--info buku-->
    <div class="flex items-center gap-4 mb-4">
      <img src="{{ asset('storage/' . $book->cover) }}" class="w-16 rounded">
      <div>
        <h3 class="text-sm font-medium">{{ $book->title }}</h3>
        <p class="text-xs text-gray-500">{{ $book->author }}</p>
      </div>
    </div>

    @if ($book->stock > 0)
      <form action="{{ route('book.borrow.front', $book->id) }}" method="POST">
        @csrf
        <div class="space-y-3">

          <div>
            <input name="name" type="text" placeholder="Nama Kamu"
              value="{{ old('name') }}"
              class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-palatinate-blue {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }}">
            @error('name')
              <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <input name="email" type="email" placeholder="Email"
              value="{{ old('email') }}"
              class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-palatinate-blue {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }}">
            @error('email')
              <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <select name="duration"
              class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-palatinate-blue {{ $errors->has('duration') ? 'border-red-500' : 'border-gray-300' }}">
              <option value="">Pilih Durasi Pinjam</option>
              <option value="3"  {{ old('duration') == '3'  ? 'selected' : '' }}>3 Hari</option>
              <option value="7"  {{ old('duration') == '7'  ? 'selected' : '' }}>7 Hari</option>
              <option value="14" {{ old('duration') == '14' ? 'selected' : '' }}>14 Hari</option>
            </select>
            @error('duration')
              <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

        </div>
        <div class="flex gap-3 mt-5">
          <button type="button" onclick="closeModal()" class="w-1/2 border rounded-lg py-2 text-sm">
            Batal
          </button>
          <button type="submit" class="w-1/2 bg-palatinate-blue text-white rounded-lg py-2 text-sm hover:scale-105 transition">
            Pinjam Sekarang
          </button>
        </div>
      </form>

    @else
      <div class="text-center py-4">
        <p class="text-red-500 font-semibold text-sm mb-4">Stok buku sedang habis.</p>
        <button onclick="closeModal()" class="w-full border rounded-lg py-2 text-sm">
          Tutup
        </button>
      </div>
    @endif

  </div>
</div>

<!--modal berhasil-->
@if (session('borrow_success'))
<div id="successModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
  <div class="bg-white rounded-2xl p-6 w-[320px] text-center shadow-xl">
    <h2 class="text-xl font-semibold mb-2">Peminjaman Berhasil!</h2>
    <p class="text-sm text-gray-500 mb-4">Tunjukkan kode ini ke petugas perpustakaan saat mengambil buku</p>
    <!--kode pinjam-->
    <div class="border border-dashed rounded-lg py-4 mb-4">
      <p class="text-xs text-gray-400">Kode Peminjaman</p>
      <p class="font-bold text-lg tracking-widest mt-1">{{ session('borrow_code')}}</p>
    </div>
    <div class="text-left text-sm space-y-1 mb-4">
      <p><span class="font-medium">Nama:</span> {{ session('borrow_name') }}</p>
      <p><span class="font-medium">Buku:</span> {{ $book->title }}</p>
      <p><span class="font-medium">Durasi:</span> {{ session('borrow_duration') }} Hari</p>
      <p><span class="font-medium text-red-500">Kembali:</span> {{ session('borrow_return') }}</p>
    </div>
    <a href="{{ route('book.detail.front', $book->id) }}"
      class="block w-full bg-palatinate-blue text-white py-2 rounded-lg text-sm">
      Mengerti, Tutup
    </a>
  </div>
</div>
@endif

<script>
  const menuBtn = document.getElementById("menuBtn");
  const closeBtn = document.getElementById("closeBtn");
  const mobileMenu = document.getElementById("mobileMenu");

  menuBtn.addEventListener("click", () => {
    mobileMenu.classList.remove("hidden");
  });

  closeBtn.addEventListener("click", () => {
    mobileMenu.classList.add("hidden");
  });

  function openModal() {
    const modal = document.getElementById("modalPinjam");
    modal.classList.remove("hidden");
    modal.classList.add("flex");
    setTimeout(() => {
      modal.firstElementChild.classList.remove("scale-95", "opacity-0");
      modal.firstElementChild.classList.add("scale-100", "opacity-100");
    }, 10);
  }

  function closeModal() {
    const modal = document.getElementById("modalPinjam");
    modal.classList.remove("flex");
    modal.classList.add("hidden");
  }

  // auto slide
  const slider = document.getElementById("slider");
  let scrollAmount = 0;
  const speed = 0.5;

  function autoSlide() {
    scrollAmount += speed;
    if (scrollAmount >= slider.scrollWidth / 2) {
      scrollAmount = 0;
    }
    slider.style.transform = `translateX(-${scrollAmount}px)`;
    requestAnimationFrame(autoSlide);
  }
  autoSlide();
</script>

@endsection