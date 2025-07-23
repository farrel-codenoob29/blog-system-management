<x-Layout>
    <x-slot:title>{{ $title }}</x-slot>
<section class="max-h-screen bg-gray-100 flex items-center justify-center px-4 py-6">
  <div class="max-w-xl w-full bg-white rounded-xl shadow-lg p-8">
    <!-- Judul -->
    <h2 class="text-3xl font-bold text-gray-800 mb-4 text-center">Hubungi Saya</h2>
    <p class="text-center text-gray-600 mb-6">Saya senang jika kamu ingin menghubungi saya lewat info berikut:</p>

    <!-- Informasi Kontak -->
    <div class="space-y-4">
      <!-- Nama -->

      <!-- No HP -->
      <div class="flex items-center space-x-3">
        <span class="text-gray-600 w-32">Nomor HP</span>
        <a href="https://wa.me/{{ $nohp }}" target="_blank" class="text-blue-600 hover:underline">{{ $nohp }}</a>
      </div>

      <!-- Email -->
      <div class="flex items-center space-x-3">
        <span class="text-gray-600 w-32">Email</span>
        <a href="mailto:farrel@example.com" class="text-blue-600 hover:underline">farreldiego29@gmail.com</a>
      </div>

      <!-- Instagram -->
      <div class="flex items-center space-x-3">
        <span class="text-gray-600 w-32">Instagram</span>
        <a href="https://instagram.com/religoo_29" target="_blank" class="text-blue-600 hover:underline">@religoo_29</a>
      </div>
    </div>

    <!-- Foto Profil (Opsional) -->
    <div class="mt-8 text-center">
      <p class="text-sm text-gray-500 mt-2">Terima kasih sudah mampir!</p>
    </div>
  </div>
</section>

</x-Layout>
