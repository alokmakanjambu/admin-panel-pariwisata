<!-- Sidebar -->
<aside class="fixed inset-y-0 left-0 z-50 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 sidebar-transition"
       :class="[
           sidebarOpen ? 'w-64' : 'w-20',
           sidebarMobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
       ]">
    
    <!-- Logo -->
    <div class="h-16 flex items-center justify-between px-4 border-b border-gray-200 dark:border-gray-700">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-map-marked-alt text-white text-lg"></i>
            </div>
            <span x-show="sidebarOpen" x-transition class="font-bold text-xl text-gray-800 dark:text-white">
                Pariwisata
            </span>
        </a>
        
        <!-- Close button (mobile) -->
        <button @click="sidebarMobileOpen = false" class="lg:hidden text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-3">
        <!-- Main Menu -->
        <div class="space-y-1">
            <p x-show="sidebarOpen" class="px-3 mb-2 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                Main Menu
            </p>
            
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group
                      {{ request()->routeIs('dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg 
                            {{ request()->routeIs('dashboard') ? 'bg-primary-100 dark:bg-primary-800/50' : 'bg-gray-100 dark:bg-gray-700 group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }}">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
                <span x-show="sidebarOpen" x-transition class="ml-3 font-medium">Dashboard</span>
            </a>

            <!-- Destinasi -->
            <a href="{{ route('destinations.index') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group
                      {{ request()->routeIs('destinations.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg 
                            {{ request()->routeIs('destinations.*') ? 'bg-primary-100 dark:bg-primary-800/50' : 'bg-gray-100 dark:bg-gray-700 group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }}">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <span x-show="sidebarOpen" x-transition class="ml-3 font-medium">Destinasi</span>
                @php $destCount = \App\Models\Destination::count(); @endphp
                <span x-show="sidebarOpen" class="ml-auto bg-primary-100 dark:bg-primary-800 text-primary-600 dark:text-primary-300 text-xs px-2 py-0.5 rounded-full">
                    {{ $destCount }}
                </span>
            </a>

            <!-- Kategori -->
            <a href="{{ route('categories.index') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group
                      {{ request()->routeIs('categories.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg 
                            {{ request()->routeIs('categories.*') ? 'bg-primary-100 dark:bg-primary-800/50' : 'bg-gray-100 dark:bg-gray-700 group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }}">
                    <i class="fas fa-folder"></i>
                </div>
                <span x-show="sidebarOpen" x-transition class="ml-3 font-medium">Kategori</span>
            </a>

            <!-- Galeri -->
            <a href="{{ route('galleries.index') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group
                      {{ request()->routeIs('galleries.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg 
                            {{ request()->routeIs('galleries.*') ? 'bg-primary-100 dark:bg-primary-800/50' : 'bg-gray-100 dark:bg-gray-700 group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }}">
                    <i class="fas fa-images"></i>
                </div>
                <span x-show="sidebarOpen" x-transition class="ml-3 font-medium">Galeri</span>
            </a>

            <!-- Fasilitas -->
            <a href="{{ route('facilities.index') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group
                      {{ request()->routeIs('facilities.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg 
                            {{ request()->routeIs('facilities.*') ? 'bg-primary-100 dark:bg-primary-800/50' : 'bg-gray-100 dark:bg-gray-700 group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }}">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <span x-show="sidebarOpen" x-transition class="ml-3 font-medium">Fasilitas</span>
            </a>
        </div>

        <!-- Moderation -->
        <div class="mt-8 space-y-1">
            <p x-show="sidebarOpen" class="px-3 mb-2 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                Moderasi
            </p>

            <!-- Reviews -->
            <a href="{{ route('reviews.index') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group
                      {{ request()->routeIs('reviews.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg 
                            {{ request()->routeIs('reviews.*') ? 'bg-primary-100 dark:bg-primary-800/50' : 'bg-gray-100 dark:bg-gray-700 group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }}">
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <span x-show="sidebarOpen" x-transition class="ml-3 font-medium">Review</span>
                @php $pendingReviews = \App\Models\Review::pending()->count(); @endphp
                @if($pendingReviews > 0)
                <span x-show="sidebarOpen" class="ml-auto bg-yellow-100 dark:bg-yellow-800 text-yellow-600 dark:text-yellow-300 text-xs px-2 py-0.5 rounded-full animate-pulse">
                    {{ $pendingReviews }}
                </span>
                @endif
            </a>
        </div>

        <!-- Management -->
        <div class="mt-8 space-y-1">
            <p x-show="sidebarOpen" class="px-3 mb-2 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                Manajemen
            </p>

            <!-- Users -->
            <a href="{{ route('users.index') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group
                      {{ request()->routeIs('users.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg 
                            {{ request()->routeIs('users.*') ? 'bg-primary-100 dark:bg-primary-800/50' : 'bg-gray-100 dark:bg-gray-700 group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }}">
                    <i class="fas fa-users"></i>
                </div>
                <span x-show="sidebarOpen" x-transition class="ml-3 font-medium">Users</span>
            </a>

            <!-- Settings -->
            <a href="{{ route('settings.index') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group
                      {{ request()->routeIs('settings.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg 
                            {{ request()->routeIs('settings.*') ? 'bg-primary-100 dark:bg-primary-800/50' : 'bg-gray-100 dark:bg-gray-700 group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }}">
                    <i class="fas fa-cog"></i>
                </div>
                <span x-show="sidebarOpen" x-transition class="ml-3 font-medium">Settings</span>
            </a>
        </div>
    </nav>

    <!-- Sidebar Toggle Button -->
    <div class="hidden lg:block absolute -right-3 top-20">
        <button @click="sidebarOpen = !sidebarOpen" 
                class="w-6 h-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center shadow-md hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
            <i class="fas fa-chevron-left text-xs text-gray-500 dark:text-gray-400 transition-transform duration-300" :class="{ 'rotate-180': !sidebarOpen }"></i>
        </button>
    </div>

    <!-- User Profile (Bottom) -->
    <div class="border-t border-gray-200 dark:border-gray-700 p-4">
        <div class="flex items-center" :class="sidebarOpen ? '' : 'justify-center'">
            <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name=Admin' }}" 
                 alt="Avatar" 
                 class="w-10 h-10 rounded-full object-cover ring-2 ring-primary-500">
            <div x-show="sidebarOpen" x-transition class="ml-3 overflow-hidden">
                <p class="font-medium text-gray-800 dark:text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->roles->first()->name ?? 'User' }}</p>
            </div>
        </div>
    </div>
</aside>
