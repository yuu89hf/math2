<!-- Right Panel: Math2 Visual Canvas -->
<section id="panelPaperSection" class="lg:col-span-7 flex flex-col gap-2 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md p-2 sm:p-5 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm flex-1 h-full min-h-0 overflow-hidden">
    
    <div class="flex items-center justify-between pb-1.5 px-1 border-b border-slate-200 dark:border-slate-800 shrink-0">
        <h2 class="text-sm sm:text-base font-bold flex items-center gap-2">
            <i data-lucide="pen-tool" class="w-4 h-4 text-indigo-600 dark:text-indigo-400"></i> Visual Math2
        </h2>
        <div class="flex items-center gap-1 text-xs text-slate-500" id="statusIndicator">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
            <span id="statusText">Siap</span>
        </div>
    </div>

    <!-- Graph Paper Container -->
    <div class="relative flex-1 h-full min-h-0 w-full bg-white dark:bg-slate-900 border-2 border-slate-200 dark:border-slate-800 rounded-xl p-2.5 sm:p-6 flex flex-col items-center justify-start overflow-auto touch-pan-x touch-pan-y overscroll-contain shadow-inner bg-[linear-gradient(rgba(148,163,184,0.15)_1px,transparent_1px),linear-gradient(90deg,rgba(148,163,184,0.15)_1px,transparent_1px)] dark:bg-[linear-gradient(rgba(51,65,85,0.3)_1px,transparent_1px),linear-gradient(90deg,rgba(51,65,85,0.3)_1px,transparent_1px)] bg-[size:24px_24px]">
        
        <!-- Top Quotient Result Header (Sticky on Scroll) -->
        <div class="sticky top-0 z-20 flex flex-wrap items-center justify-center gap-1.5 px-4 py-2 bg-purple-50/95 dark:bg-purple-950/90 backdrop-blur-md border border-purple-200 dark:border-purple-800/60 rounded-2xl shadow-md mb-3 shrink-0 max-w-full transition-all">
            <span class="text-xs font-extrabold text-purple-600 dark:text-purple-400 shrink-0 flex items-center gap-1">
                ✨ Hasil (Atas):
            </span>
            <div class="font-mono text-xs sm:text-base font-bold flex flex-wrap items-center justify-center gap-1 max-w-full" id="quotientDigitsWrapper">
                <span class="text-slate-400">?</span>
            </div>
        </div>

        <!-- Main Math2 Board -->
        <div class="porogapit-board flex flex-col items-center font-mono my-1 select-none max-w-full" id="porogapitBoard">
            <div class="porogapit-symbol-container flex items-center justify-center text-3xl sm:text-4xl font-extrabold leading-none mb-1">
                <div class="divisor-side text-amber-600 dark:text-amber-400 pr-1 text-right shrink-0" id="boardDivisor">2</div>
                <div class="porogapit-roof flex items-center relative shrink-0">
                    <span class="roof-curve text-slate-800 dark:text-slate-200 text-4xl sm:text-5xl font-light -mr-1 transform scale-y-125">)</span>
                </div>
                <div class="dividend-inside font-mono text-3xl sm:text-4xl font-bold tracking-[0.08em] text-slate-900 dark:text-slate-100 pl-1 pt-0.5 border-t-4 border-slate-900 dark:border-slate-100 shrink-0" id="boardDividend">24</div>
            </div>

            <!-- Vertical Subtraction Steps -->
            <div class="vertical-steps-container flex flex-col items-end w-full gap-0.5" id="verticalStepsContainer"></div>
        </div>
    </div>
</section>
<?php /**PATH C:\Users\weixi\scoop\persist\laragon\www\math2\resources\views/components/math/visual-canvas.blade.php ENDPATH**/ ?>