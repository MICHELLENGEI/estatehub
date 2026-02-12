<nav class="fixed top-0 left-0 right-0 z-50 bg-burgundy-500 shadow border-b border-burgundy-600 transition-colors duration-300">
  <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-16">
    <!-- Logo -->
    <a href="{{ url('/') }}" class="flex items-center text-2xl font-bold group">
      <span class="text-white">Saffron</span>
      <span class="ml-1 text-white group-hover:text-butter-500 transition">Sanctuary</span>
    </a>

    <!-- Desktop Menu -->
    <div class="hidden md:flex items-center gap-8">
      @php
        $links = [
          ['name' => 'Home', 'url' => url('/')],
          ['name' => 'Services', 'url' => url('/services')],
          ['name' => 'About', 'url' => url('/about')],
          ['name' => 'Gift Cards', 'url' => url('/gifts')],
          ['name' => 'Contact', 'url' => url('/contact')],
        ];
      @endphp

      @foreach($links as $link)
        <a href="{{ $link['url'] }}"
           class="relative font-medium text-sm text-white transition-colors duration-300
                  {{ Request::url() == $link['url'] ? 'border-b-2 border-white' : 'hover:text-butter-500 hover:border-b-2 hover:border-butter-500' }}">
          {{ $link['name'] }}
        </a>
      @endforeach

      <a href="{{ url('/book') }}" 
         class="ml-4 rounded-md bg-white hover:bg-gray-100 px-5 py-2.5 text-sm font-medium text-burgundy-500 shadow transition">
        Book Now
      </a>
    </div>

    <!-- Mobile Toggle -->
    <div class="md:hidden flex items-center gap-3">
      <button id="menu-toggle" class="text-white hover:text-butter-500 transition p-2 rounded-lg">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="md:hidden hidden border-t border-burgundy-600 bg-burgundy-500 transition-colors duration-300">
    <div class="flex flex-col p-6 space-y-4">
      @foreach($links as $link)
        <a href="{{ $link['url'] }}" class="text-white hover:text-butter-500 transition font-medium">
          {{ $link['name'] }}
        </a>
      @endforeach
      <a href="{{ url('/book') }}" class="block rounded-md bg-white hover:bg-gray-100 px-4 py-2 text-center text-burgundy-500 font-medium">
        Book Now
      </a>
    </div>
  </div>
</nav>
