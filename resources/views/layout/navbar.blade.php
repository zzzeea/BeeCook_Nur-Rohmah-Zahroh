<nav class="bg-white">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-10 py-4">

        <!-- LOGO -->
        <div class="flex items-center gap-2">
            <img
                src="/images/logo-beecook-color.png"
                class="w-28"
                alt="logo"
            >
        </div>

        <!-- MENU -->
        <div class="flex items-center gap-10 text-sm text-gray-500">

            <!-- BERANDA -->
            <a
                href="/"
                class="{{ request()->is('/') ? 'text-yellow-500 font-medium' : 'hover:text-yellow-500 transition duration-200' }}"
            >
                Beranda
            </a>

            <!-- RESEP -->
            <a
                href="/recipes"
                class="{{ request()->is('recipes') ? 'text-yellow-500 font-medium' : 'hover:text-yellow-500 transition duration-200' }}"
            >
                Resep
            </a>

            <!-- KELOLA -->
            <a
                href="#"
                class="hover:text-yellow-500 transition duration-200"
            >
                Kelola
            </a>

        </div>

    </div>
</nav>