import katex from 'katex';
import confetti from 'canvas-confetti';

/**
 * Division Visualizer Class (Math2)
 */
export class DivisionVisualizer {
    constructor() {
        this.boardDivisor = document.getElementById('boardDivisor');
        this.boardDividend = document.getElementById('boardDividend');
        this.quotientDigitsWrapper = document.getElementById('quotientDigitsWrapper');
        this.verticalStepsContainer = document.getElementById('verticalStepsContainer');
        this.explanationList = document.getElementById('explanationList');
        this.victoryOverlay = document.getElementById('victoryOverlay');
        this.summaryEq = document.getElementById('summaryEq');
        this.autoCloseTimer = null;
        this.sessionStartTime = null;
    }

    initBoard(dividend, divisor) {
        this.sessionStartTime = null;

        if (!this.boardDivisor) return;
        this.boardDivisor.textContent = divisor;
        this.boardDividend.textContent = dividend;
        
        this.quotientDigitsWrapper.innerHTML = `<span class="q-placeholder">?</span>`;
        this.verticalStepsContainer.innerHTML = '';
        this.explanationList.innerHTML = `
            <div class="p-2 bg-slate-100 dark:bg-slate-800/80 rounded-lg text-xs border border-slate-200 dark:border-slate-700/60 text-slate-700 dark:text-slate-300">
                Mulai pembagian: <strong class="text-indigo-600 dark:text-indigo-400 font-mono">${dividend} ÷ ${divisor}</strong>.
            </div>
        `;
        
        this.hideVictory();
    }

    startTimer() {
        if (!this.sessionStartTime) {
            this.sessionStartTime = Date.now();
        }
    }

    renderQuotientParts(quotientParts, isFinished = false) {
        if (!this.quotientDigitsWrapper) return;
        if (quotientParts.length === 0) {
            this.quotientDigitsWrapper.innerHTML = `<span class="text-slate-400">?</span>`;
            return;
        }

        let html = '';
        let total = 0;

        quotientParts.forEach((part, index) => {
            total += part;
            html += `<span class="px-1.5 py-0.5 bg-emerald-500/15 dark:bg-emerald-400/20 text-emerald-600 dark:text-emerald-400 font-bold rounded-md animate-quotient-drop inline-block text-xs sm:text-sm shrink-0">${part}</span>`;
            if (index < quotientParts.length - 1) {
                html += `<span class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm font-semibold shrink-0">+</span>`;
            }
        });

        if (isFinished) {
            html += ` <span class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm font-semibold shrink-0">=</span> <span class="text-purple-600 dark:text-purple-400 text-base sm:text-lg font-extrabold border-b-2 border-purple-600 dark:border-purple-400 animate-total-pop inline-block shrink-0">${total}</span>`;
        }
        this.quotientDigitsWrapper.innerHTML = html;
    }

    renderStepRow(step, isLast = false) {
        if (!this.verticalStepsContainer) return;
        const rowBlock = document.createElement('div');
        rowBlock.className = 'flex flex-col items-end w-full mb-1.5 animate-step-row';
        rowBlock.id = `step-row-${step.stepIndex}`;

        const productDiv = document.createElement('div');
        productDiv.className = 'font-mono text-3xl sm:text-4xl font-bold tracking-[0.08em] text-purple-600 dark:text-purple-400 text-right leading-none animate-product-glow';
        productDiv.textContent = step.product;

        const lineRow = document.createElement('div');
        lineRow.className = 'relative w-full flex items-center justify-end my-1 overflow-visible';
        lineRow.innerHTML = `
            <div class="h-[2.5px] bg-slate-500 dark:bg-slate-400 w-full rounded-sm origin-right animate-draw-line"></div>
            <span class="absolute -right-5 sm:-right-6 text-xl sm:text-2xl font-bold text-red-500 animate-pop-minus">−</span>
        `;

        const remainderDiv = document.createElement('div');
        const isFinalZero = isLast && step.newRemainder === 0;
        remainderDiv.className = `font-mono text-3xl sm:text-4xl font-bold tracking-[0.08em] text-emerald-600 dark:text-emerald-400 text-right leading-none ${isFinalZero ? 'text-emerald-600 dark:text-emerald-500 text-3xl sm:text-4xl animate-final-zero' : 'animate-pop-remainder'}`;
        remainderDiv.textContent = step.newRemainder;

        rowBlock.appendChild(productDiv);
        rowBlock.appendChild(lineRow);
        rowBlock.appendChild(remainderDiv);

        this.verticalStepsContainer.appendChild(rowBlock);
        rowBlock.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    addExplanation(stepObj) {
        if (!this.explanationList) return;
        const expItem = document.createElement('div');
        expItem.className = 'p-2 bg-slate-100 dark:bg-slate-800/80 rounded-lg text-xs border border-slate-200 dark:border-slate-700/60 flex flex-col gap-0.5';
        expItem.innerHTML = `
            <div class="font-bold text-indigo-600 dark:text-indigo-400">Langkah ${stepObj.stepIndex}: <span class="text-slate-700 dark:text-slate-200">Pengali <code class="px-1 py-0.2 bg-indigo-100 dark:bg-indigo-900/50 rounded font-mono font-bold text-indigo-600 dark:text-indigo-400">${stepObj.multiplier}</code></span></div>
            <div class="text-slate-600 dark:text-slate-300">• ${this.boardDivisor.textContent} × ${stepObj.multiplier} = <strong class="text-purple-600 dark:text-purple-400">${stepObj.product}</strong></div>
            <div class="text-slate-600 dark:text-slate-300">• Sisa: ${stepObj.oldRemainder} − ${stepObj.product} = <strong class="text-emerald-600 dark:text-emerald-400">${stepObj.newRemainder}</strong></div>
        `;
        this.explanationList.appendChild(expItem);
        expItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    showVictory(dividend, divisor, quotient, totalSteps = 1, hintsUsed = 0, mode = 'interactive', autoCloseMs = 0, score = 100) {
        if (!this.victoryOverlay) this.victoryOverlay = document.getElementById('victoryOverlay');
        if (!this.summaryEq) this.summaryEq = document.getElementById('summaryEq');

        if (!this.victoryOverlay) return;

        if (this.summaryEq) {
            try {
                katex.render(`${dividend} \\div ${divisor} = ${quotient}`, this.summaryEq, { throwOnError: false });
            } catch (e) {
                this.summaryEq.textContent = `${dividend} ÷ ${divisor} = ${quotient}`;
            }
        }

        const victoryScoreEl = document.getElementById('victoryScore');
        if (victoryScoreEl) {
            victoryScoreEl.textContent = score;
        }

        this.victoryShowTimestamp = Date.now();
        this.victoryOverlay.classList.remove('hidden', 'pointer-events-none');
        this.victoryOverlay.classList.add('pointer-events-auto');

        try {
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 }
            });
        } catch (e) {
            console.log('Confetti effect trigger:', e);
        }

        // Tampilkan notifikasi toast selesai langsung dengan Nilai Akhir
        if (typeof window.showMath2Toast === 'function') {
            const toastMsg = mode === 'auto'
                ? `🎉 Mode Otomatis Selesai! ${dividend} ÷ ${divisor} = ${quotient}`
                : `🎉 Selamat! Pembagian ${dividend} ÷ ${divisor} = ${quotient} selesai! (Nilai: ${score})`;
            window.showMath2Toast(toastMsg, 'success');
        }

        if (this.autoCloseTimer) {
            clearTimeout(this.autoCloseTimer);
            this.autoCloseTimer = null;
        }

        // Mode otomatis TIDAK dihitung & TIDAK disimpan ke database
        if (mode === 'auto') {
            return;
        }

        // Direct Auto-Save to Laravel Database (MySQL) hanya untuk Mode Interaktif
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const durationSeconds = Math.max(1, Math.round((Date.now() - (this.sessionStartTime || Date.now())) / 1000));

        fetch('/api/sessions/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                dividend: isNaN(parseInt(dividend, 10)) ? 0 : parseInt(dividend, 10),
                divisor: isNaN(parseInt(divisor, 10)) ? 1 : parseInt(divisor, 10),
                quotient: isNaN(parseInt(quotient, 10)) ? 0 : parseInt(quotient, 10),
                mode: 'interactive',
                total_steps: Math.max(1, parseInt(totalSteps, 10) || 1),
                hints_used: Math.max(0, parseInt(hintsUsed, 10) || 0),
                duration_seconds: durationSeconds,
                score: isNaN(parseInt(score, 10)) ? 100 : parseInt(score, 10)
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                console.log('Math session recorded into database:', data);
                if (typeof window.refreshMath2Stats === 'function') {
                    window.refreshMath2Stats();
                }
            } else {
                console.warn('Failed to save math session:', data);
            }
        })
        .catch(err => console.error('Error saving session:', err));

        if (autoCloseMs > 0) {
            this.autoCloseTimer = setTimeout(() => {
                this.hideVictory();
            }, autoCloseMs);
        }
    }

    hideVictory() {
        if (this.autoCloseTimer) {
            clearTimeout(this.autoCloseTimer);
            this.autoCloseTimer = null;
        }
        if (this.victoryOverlay) {
            this.victoryOverlay.classList.add('hidden', 'pointer-events-none');
            this.victoryOverlay.classList.remove('pointer-events-auto');
        }
    }
}

// Global Toast Notification Utility
window.showMath2Toast = function(message, type = 'success') {
    let container = document.getElementById('math2ToastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'math2ToastContainer';
        container.className = 'fixed top-5 right-5 z-[9999] flex flex-col gap-2 max-w-sm w-full px-4 pointer-events-none';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const isSuccess = type === 'success';
    const bgClass = isSuccess ? 'bg-emerald-600/95 text-white shadow-emerald-500/20 border border-emerald-400/40' : 'bg-rose-600/95 text-white shadow-rose-500/20 border border-rose-400/40';
    const icon = isSuccess ? '🎉' : '⚠️';

    toast.className = `pointer-events-auto flex items-center justify-between gap-3 p-3.5 rounded-xl shadow-2xl backdrop-blur-md font-bold text-xs sm:text-sm transform transition-all duration-300 translate-y-[-10px] opacity-0 ${bgClass}`;
    toast.innerHTML = `
        <div class="flex items-center gap-2.5 flex-1 min-w-0">
            <span class="text-base shrink-0">${icon}</span>
            <div class="flex-1 leading-snug truncate">${message}</div>
        </div>
        <button type="button" onclick="this.closest('#math2ToastContainer > div').remove()" class="text-white/80 hover:text-white text-xs font-extrabold px-2 py-1 rounded bg-black/20 hover:bg-black/30 shrink-0 cursor-pointer">✕</button>
    `;

    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-[-10px]', 'opacity-0');
    });

    setTimeout(() => {
        if (toast && toast.parentElement) {
            toast.classList.add('opacity-0', 'translate-y-[-10px]');
            setTimeout(() => toast.remove(), 300);
        }
    }, 7000);
};
