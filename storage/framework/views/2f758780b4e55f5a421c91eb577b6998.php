<!-- Ultra-Compact Header with Interactive Logo Button -->
<header class="flex items-center justify-between gap-2 p-2.5 sm:p-3 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm shrink-0 mb-1.5 sm:mb-3">
    
    <!-- Clickable Logo Button -> Opens Account Drawer -->
    <button id="logoBtn" type="button" class="flex items-center gap-2.5 hover:opacity-85 transition cursor-pointer text-left group outline-none focus:outline-none focus:ring-0 select-none" title="Klik untuk Pengaturan Akun & Profil">
        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center text-white shadow-md shadow-indigo-500/20 group-hover:scale-105 transition">
            <i data-lucide="divide" class="w-5 h-5"></i>
        </div>
        <div>
            <h1 class="text-base sm:text-xl font-extrabold tracking-tight leading-none flex items-center gap-1">
                Math<span class="text-indigo-600 dark:text-indigo-400">2</span>
                <i data-lucide="user-cog" class="w-3.5 h-3.5 text-slate-400 opacity-60 group-hover:opacity-100 group-hover:text-indigo-600 transition"></i>
            </h1>
            <p class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400">Visual Math & BGM</p>
        </div>
    </button>

    <!-- Action Buttons -->
    <div class="flex items-center gap-1.5">
        <!-- SPA Rapor Statistik Belajar Modal Button -->
        <button id="openStatsBtn" type="button" class="p-2 rounded-lg bg-indigo-50 dark:bg-indigo-950/50 border border-indigo-200 dark:border-indigo-800 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-600 hover:text-white transition flex items-center gap-1.5 text-xs font-bold cursor-pointer" title="Tekan 'S' untuk buka/tutup Rapor Statistik">
            <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
            <span class="hidden sm:inline">Rapor Statistik</span>
            <kbd class="hidden sm:inline-block px-1.5 py-0.5 text-[10px] font-mono font-semibold text-indigo-600 dark:text-indigo-300 bg-indigo-100 dark:bg-indigo-900/60 border border-indigo-300 dark:border-indigo-700 rounded shadow-2xs">S</kbd>
        </button>
        <!-- BGM Button Icon -->
        <button id="bgmToggleBtnMobile" class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-purple-600 hover:text-white transition" title="Toggle Musik BGM">
            <i data-lucide="music-2" class="w-4 h-4"></i>
        </button>
        <!-- Sound Effects -->
        <button id="soundToggleBtnMobile" class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-indigo-600 hover:text-white transition" title="Toggle Efek Suara">
            <i data-lucide="volume-2" class="w-4 h-4"></i>
        </button>
        <!-- Theme Toggle -->
        <button id="themeToggleBtnMobile" class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-indigo-600 hover:text-white transition" title="Toggle Tema">
            <i data-lucide="moon" class="w-4 h-4"></i>
        </button>
        <!-- View Toggle Button (Mobile) -->
        <button id="hamburgerBtn" class="lg:hidden p-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition" title="Tampilkan Visual Math2">
            <i data-lucide="pen-tool" class="w-4 h-4"></i>
        </button>
    </div>
</header>
<?php /**PATH C:\Users\weixi\scoop\persist\laragon\www\math2\resources\views/components/header.blade.php ENDPATH**/ ?>