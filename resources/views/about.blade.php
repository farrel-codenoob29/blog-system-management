<x-Layout>
    <x-slot:title>{{ $title }}</x-slot>
<section class="max-h-screen  flex items-center justify-center px-2 py-6">
  <div class="max-w-4xl w-full bg-gray-50 rounded-xl shadow-lg p-8 md:flex md:space-x-8">

    <!-- FOTO PROFIL -->
    <div class="md:w-1/3 text-center mb-6 md:mb-0">
      <img src="img/diego.jpg" alt="Ini saya" class="w-40 h-40 rounded-full mx-auto border-4 border-blue-500 shadow-md">
      <h2 class="mt-4 text-xl font-bold text-gray-800">{{ $name }}</h2>
      <p class="text-gray-500">Software Developer</p>
    </div>

    <!-- DESKRIPSI DIRI -->
    <div class="md:w-2/3">
      <h3 class="text-2xl font-semibold text-gray-800 mb-4">Tentang Saya</h3>
      <p class="text-gray-700 mb-4">
        Saya adalah pelajar SMK jurusan Rekayasa Perangkat Lunak dengan minat tinggi dalam pengembangan aplikasi dan web. Saya senang mempelajari teknologi baru dan membuat proyek yang bermanfaat.
      </p>

      <x-skill></x-skill>

      <!-- OPSIONAL: Quote / Motto -->
      <blockquote class="mt-6 italic text-blue-600 border-l-4 pl-4 border-blue-500">
        {{ $quote }}
      </blockquote>
    </div>

  </div>
</section>

</x-Layout>
