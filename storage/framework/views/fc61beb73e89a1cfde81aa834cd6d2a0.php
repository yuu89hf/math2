<!-- Victory Overlay Card -->
<div id="victoryOverlay" class="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none hidden">
    <div class="pointer-events-auto relative w-full max-w-xs sm:max-w-sm bg-white/95 dark:bg-slate-900/95 border-2 border-emerald-500 rounded-2xl p-6 text-center shadow-2xl shadow-emerald-500/20 flex flex-col items-center gap-3 transform transition animate-victory-zoom">
        <div class="text-4xl sm:text-5xl">🎉</div>
        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-slate-100">Selesai! Tuntas!</h3>
        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300">
            Hasil <span id="summaryEq" class="font-mono font-bold text-emerald-600 dark:text-emerald-400 text-base">24 ÷ 2 = 12</span> tanpa sisa!
        </p>
        <div class="px-4 py-1.5 bg-gradient-to-r from-amber-500/15 to-orange-500/15 dark:from-amber-400/20 dark:to-orange-400/20 text-amber-600 dark:text-amber-400 font-extrabold rounded-full text-xs sm:text-sm flex items-center justify-center gap-1.5 border border-amber-300/80 dark:border-amber-700/60 shadow-sm">
            <span>⭐ Nilai Akhir:</span>
            <span id="victoryScore" class="font-extrabold text-sm sm:text-base text-amber-600 dark:text-amber-400">100</span>
            <span class="text-xs sm:text-sm text-amber-500/80 dark:text-amber-400/80">/ 100</span>
        </div>

        <?php if(auth()->guard()->guest()): ?>
            <!-- Guest Callout in Victory Modal -->
            <div class="w-full p-2.5 bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-700/60 rounded-xl text-left flex items-start gap-2">
                <i data-lucide="info" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"></i>
                <p class="text-[11px] text-slate-700 dark:text-slate-300 leading-tight">
                    🎉 Bagus! Rekor belajarmu tersimpan sebagai Guest. Buka <button type="button" onclick="document.getElementById('openStatsBtn').click()" class="font-bold text-indigo-600 dark:text-indigo-400 underline cursor-pointer">Rapor Statistik</button> atau <button type="button" onclick="document.getElementById('logoBtn').click()" class="font-bold text-purple-600 dark:text-purple-400 underline cursor-pointer">Buat Akun Member</button> agar tidak hilang!
                </p>
            </div>
        <?php endif; ?>

        <button id="resetVictoryBtn" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md flex items-center justify-center gap-2 text-xs sm:text-sm transition active:scale-95">
            <i data-lucide="check" class="w-4 h-4"></i> OK
        </button>
    </div>
</div>
<?php /**PATH C:\Users\weixi\scoop\persist\laragon\www\math2\resources\views/components/modal/victory.blade.php ENDPATH**/ ?>