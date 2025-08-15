<!-- Tailwind Navbar -->
<script src="https://cdn.tailwindcss.com"></script>
<nav class="fixed top-0 left-64 right-0 z-30 h-16 bg-gradient-to-br from-indigo-700 via-purple-700 to-blue-600 shadow-xl flex items-center px-8 rounded-b-xl">
    <div class="flex items-center justify-between w-full">
        <!-- Brand with icon -->
        <div class="flex items-center">
            <span class="inline-block bg-white/20 rounded-full p-2 mr-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.657-1.343-3-3-3s-3 1.343-3 3c0 1.657 1.343 3 3 3s3-1.343 3-3zm6 0c0-1.657-1.343-3-3-3s-3 1.343-3 3c0 1.657 1.343 3 3 3s3-1.343 3-3z" /></svg>
            </span>
            <a href="#" class="text-2xl font-extrabold tracking-wide text-white">IETI</a>
        </div>

        <!-- Left side links -->
        <ul class="flex space-x-6 ml-10">
            <li>
                <a href="#" class="flex items-center text-white/90 hover:text-white font-semibold transition">
                    <svg class="w-5 h-5 mr-2 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" /></svg>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center text-white/90 hover:text-white font-semibold transition">
                    <svg class="w-5 h-5 mr-2 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6" /></svg>
                    Reports
                </a>
            </li>
        </ul>

        <!-- Right side (profile / logout) -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                <span class="inline-block w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-lg font-bold text-white">{{ Auth::user()->first_name[0] ?? 'U' }}</span>
                <span class="text-white font-semibold">{{ Auth::user()->first_name ?? 'User' }}</span>
                <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
            </button>
            <!-- Dropdown -->
            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg py-2 transition duration-200">
                <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-indigo-50">Profile</a>
                <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-indigo-50">Settings</a>
                <hr class="my-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
