<!-- Seamless SPA Statistics Modal Drawer Backdrop & Panel -->
<div id="statisticsDrawerBackdrop" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300 opacity-0 pointer-events-none">
    <div id="statisticsDrawerPanel" class="fixed inset-y-0 right-0 w-full max-w-2xl bg-white dark:bg-slate-900 border-l border-slate-200 dark:border-slate-800 shadow-2xl p-4 sm:p-6 flex flex-col justify-between transform translate-x-full transition-transform duration-300 ease-out overflow-y-auto">
        
        <div class="flex flex-col gap-5">
            <!-- Drawer Header -->
            <div class="flex items-center justify-between pb-3.5 border-b border-slate-200 dark:border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center text-white shadow-md">
                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold leading-none">Rapor Belajar <span class="text-indigo-600 dark:text-indigo-400">Math2</span></h2>
                        <p class="text-xs text-slate-500">Statistik Kemampuan & Progress Latihan</p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5">
                    <button id="closeStatisticsDrawerBtn" type="button" class="p-1.5 sm:px-2.5 sm:py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition flex items-center gap-1.5 text-xs font-semibold text-slate-500 cursor-pointer" title="Tekan Esc untuk menutup">
                        <kbd class="hidden sm:inline-block px-1.5 py-0.5 text-[10px] font-mono font-bold text-slate-500 bg-slate-200 dark:bg-slate-700 rounded">ESC</kbd>
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- 4 High-Impact Metric Cards Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <!-- Card 1: Nilai Rata-Rata -->
                <div class="p-3.5 bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-950/30 dark:to-orange-950/20 border border-amber-200 dark:border-amber-800/50 rounded-xl flex flex-col gap-1 shadow-sm">
                    <div class="flex items-center justify-between text-[10px] font-extrabold uppercase text-amber-700 dark:text-amber-400">
                        <span>Rata Nilai</span>
                        <span>⭐</span>
                    </div>
                    <div class="text-xl sm:text-2xl font-extrabold font-mono text-amber-600 dark:text-amber-400" id="statAvgScore">100</div>
                    <span class="text-[9px] text-amber-600/80 dark:text-amber-400/80 leading-tight font-medium">Per Soal (Skala 100)</span>
                </div>

                <!-- Card 2: Total Skor Akumulasi -->
                <div class="p-3.5 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-950/30 dark:to-purple-950/20 border border-indigo-200 dark:border-indigo-800/50 rounded-xl flex flex-col gap-1 shadow-sm">
                    <div class="flex items-center justify-between text-[10px] font-extrabold uppercase text-indigo-700 dark:text-indigo-400">
                        <span>Total Skor</span>
                        <span>🏆</span>
                    </div>
                    <div class="text-xl sm:text-2xl font-extrabold font-mono text-indigo-600 dark:text-indigo-400" id="statTotalScore">0</div>
                    <span class="text-[9px] text-indigo-600/80 dark:text-indigo-400/80 leading-tight font-medium">Semua Soal Tuntas</span>
                </div>

                <!-- Card 3: Total Soal -->
                <div class="p-3.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800 rounded-xl flex flex-col gap-1 shadow-sm">
                    <div class="flex items-center justify-between text-[10px] font-bold uppercase text-slate-400">
                        <span>Total Soal</span>
                        <span>📝</span>
                    </div>
                    <div class="text-xl sm:text-2xl font-extrabold font-mono text-slate-800 dark:text-slate-100" id="statTotalSessions">0</div>
                    <span class="text-[9px] text-slate-400 leading-tight">Selesai Diketik</span>
                </div>

                <!-- Card 4: Rata Waktu -->
                <div class="p-3.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800 rounded-xl flex flex-col gap-1 shadow-sm">
                    <div class="flex items-center justify-between text-[10px] font-bold uppercase text-slate-400">
                        <span>Rata Waktu</span>
                        <span>⏱️</span>
                    </div>
                    <div class="text-xl sm:text-2xl font-extrabold font-mono text-purple-600 dark:text-purple-400" id="statAvgDuration">0s</div>
                    <span class="text-[9px] text-slate-400 leading-tight">Per Soal</span>
                </div>
            </div>

            <!-- History Table Panel -->
            <div class="p-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800 rounded-xl flex flex-col gap-3 shadow-sm">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold text-slate-700 dark:text-slate-200 flex items-center gap-1.5" id="statHistoryHeading">
                        <i data-lucide="history" class="w-4 h-4 text-indigo-600 dark:text-indigo-400"></i> <span id="statHistoryTitleText">Riwayat Soal Terakhir</span>
                    </h3>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200/60 dark:border-indigo-800/60">
                        Hasil & Skor Per Soal
                    </span>
                </div>
                <div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700/60">
                    <table class="w-full text-left text-[11px]">
                        <thead class="bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 uppercase font-bold text-[10px]">
                            <tr class="border-b border-slate-200 dark:border-slate-700">
                                <th class="py-2.5 px-3">No</th>
                                <th class="py-2.5 px-3">Soal Pembagian</th>
                                <th class="py-2.5 px-3">Hasil</th>
                                <th class="py-2.5 px-3">Nilai Diperoleh</th>
                                <th class="py-2.5 px-3">Langkah</th>
                                <th class="py-2.5 px-3">Bantuan</th>
                                <th class="py-2.5 px-3">Durasi</th>
                                <th class="py-2.5 px-3 text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody id="statHistoryTableBody" class="divide-y divide-slate-200 dark:divide-slate-700/60 font-mono bg-white dark:bg-slate-900/60">
                            <tr><td colspan="8" class="py-4 text-center text-slate-400 font-sans">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
                <!-- Toggle More History Button Container -->
                <div id="toggleMoreHistoryContainer" class="text-center pt-1 hidden">
                    <button id="toggleMoreHistoryBtn" type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-950/50 border border-indigo-200 dark:border-indigo-800 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-600 hover:text-white dark:hover:bg-indigo-600 dark:hover:text-white transition text-xs font-bold cursor-pointer">
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5" id="toggleMoreHistoryIcon"></i>
                        <span id="toggleMoreHistoryText">Tampilkan Riwayat Terakhir</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="pt-4 text-center border-t border-slate-200 dark:border-slate-800 text-[10px] text-slate-400">
            Math2 SPA Statistics &copy; 2026
        </div>
    </div>
</div>
<?php /**PATH C:\Users\weixi\scoop\persist\laragon\www\math2\resources\views/components/drawer/statistics.blade.php ENDPATH**/ ?>