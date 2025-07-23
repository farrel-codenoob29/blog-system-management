<footer class="bg-gray-800 text-gray-300 mt-16">
  <div class="max-w-6xl mx-auto px-4 py-10 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">

    <!-- Branding -->
    <div>
      <h3 class="text-white text-lg font-semibold mb-4">Tentang Blog</h3>
      <p class="text-sm leading-relaxed">
        Blog ini membahas seputar teknologi, pemrograman, dan inspirasi digital. Ditulis untuk para developer muda Indonesia.
      </p>
    </div>

    <!-- Navigasi -->
    <div>
      <h3 class="text-white text-lg font-semibold mb-4">Navigasi</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="/" class="hover:underline">Home</a></li>
        <li><a href="/posts" class="hover:underline">Blog</a></li>
        <li><a href="/about" class="hover:underline">About</a></li>
        <li><a href="/kontak" class="hover:underline">Kontak</a></li>
      </ul>
    </div>

    <!-- Sosial Media -->
    <div>
      <h3 class="text-white text-lg font-semibold mb-4">Sosial Media</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="https://instagram.com/religoo_29" class="hover:underline" target="_blank">Instagram</a></li>
        <li><a href="https://github.com/farrel-codenoob29" class="hover:underline" target="_blank">Github</a></li>
        <li><a href="mailto:farreldiego29@gmail.com" class="hover:underline">Email</a></li>
      </ul>
    </div>

    <!-- Kategori Populer -->
    <div>
      <h3 class="text-white text-lg font-semibold mb-4">Kategori Populer</h3>
      <ul class="space-y-2 text-sm">
        <li>Web Design</li>
        <li>UI UX</li>
        <li>Data Structure</li> --
        <li>Machine Learning</li>
      </ul>
    </div>

  </div>

  <!-- Copyright -->
  <div class="bg-gray-900 text-center text-sm py-4">
    &copy; {{ date('Y') }} Blog Saya. Dibuat dengan Laravel & TailwindCSS.
  </div>
</footer>
