<!-- Tailwind Sidebar -->
<script src="https://cdn.tailwindcss.com"></script>
<nav class="fixed top-0 left-0 h-screen w-64 bg-gradient-to-br from-indigo-700 via-purple-700 to-blue-600 shadow-xl flex flex-col px-7 py-8 text-white z-40" aria-label="Primary Sidebar">
  <div class="flex items-center mb-10">
    <span class="inline-block bg-white/20 rounded-full p-2 mr-3">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.657-1.343-3-3-3s-3 1.343-3 3c0 1.657 1.343 3 3 3s3-1.343 3-3zm6 0c0-1.657-1.343-3-3-3s-3 1.343-3 3c0 1.657 1.343 3 3 3s3-1.343 3-3z" /></svg>
    </span>
    <h3 class="text-2xl font-extrabold tracking-wide">MyApp</h3>
  </div>
  <ul class="space-y-2">
    <li>
      <a href="#dashboard" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/10 transition font-semibold">
        <svg class="w-5 h-5 mr-3 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" /></svg>
        Dashboard
      </a>
    </li>
    <li>
      <a href="#profile" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/10 transition font-semibold">
        <svg class="w-5 h-5 mr-3 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9.001 9.001 0 0112 15c2.21 0 4.21.805 5.879 2.146M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
        Profile
      </a>
    </li>
    <li>
      <a href="#settings" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/10 transition font-semibold">
        <svg class="w-5 h-5 mr-3 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
        Settings
      </a>
    </li>
    <li>
      <a href="#help" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/10 transition font-semibold">
        <svg class="w-5 h-5 mr-3 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6" /></svg>
        Help
      </a>
    </li>
    <li>
      <a href="{{route ('logout') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-red-600/80 transition font-semibold">
        <svg class="w-5 h-5 mr-3 text-red-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7" /></svg>
        Logout
      </a>
    </li>
  </ul>
</nav>
