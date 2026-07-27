import { createIcons, icons } from 'lucide';
import { SoundEffects, BGMController } from './audio.js';
import { DivisionEngine } from './engine.js';
import { DivisionVisualizer } from './visualizer.js';

export function initMath2App() {
    // Render initial Lucide icons
    createIcons({ icons });

    // Instantiations
    const soundFx = new SoundEffects();
    const bgmPlayer = new BGMController();
    const engine = new DivisionEngine(24, 2);
    const visualizer = new DivisionVisualizer();

    window.soundFx = soundFx;
    window.bgmPlayer = bgmPlayer;
    window.DivisionVisualizer = DivisionVisualizer;

    // UI Element References
    const divisionForm = document.getElementById('divisionForm');
    const dividendInput = document.getElementById('dividendInput');
    const divisorInput = document.getElementById('divisorInput');
    const modeCards = document.querySelectorAll('.radio-card');
    
    // Interactive Mode Controls
    const interactiveStepBox = document.getElementById('interactiveStepBox');
    const stepCounterBadge = document.getElementById('stepCounterBadge');
    const currentDivisorText = document.getElementById('currentDivisorText');
    const currentRemainderText = document.getElementById('currentRemainderText');
    const formulaDivisor = document.getElementById('formulaDivisor');
    const userMultiplierInput = document.getElementById('userMultiplierInput');
    const multiplierResultPreview = document.getElementById('multiplierResultPreview');
    const userSubResult = document.getElementById('userSubResult');
    const submitStepBtn = document.getElementById('submitStepBtn');
    const hintBtn = document.getElementById('hintBtn');
    const stepFeedback = document.getElementById('stepFeedback');

    // Auto Play Controls
    const autoControlsBox = document.getElementById('autoControlsBox');
    const autoPlayPauseBtn = document.getElementById('autoPlayPauseBtn');
    const autoPrevStepBtn = document.getElementById('autoPrevStepBtn');
    const autoNextStepBtn = document.getElementById('autoNextStepBtn');
    const randomBtn = document.getElementById('randomBtn');
    const randomPresetBtn = document.getElementById('randomPresetBtn');

    // Inline Warning Elements
    const invalidDivisionWarning = document.getElementById('invalidDivisionWarning');
    const warningCalcText = document.getElementById('warningCalcText');
    const fixNumberBtn = document.getElementById('fixNumberBtn');
    const suggestedCleanText = document.getElementById('suggestedCleanText');

    // Status & Header
    const statusText = document.getElementById('statusText');
    const themeToggleBtn = document.getElementById('themeToggleBtn');
    const themeToggleBtnMobile = document.getElementById('themeToggleBtnMobile');
    const soundToggleBtn = document.getElementById('soundToggleBtn');
    const soundToggleBtnMobile = document.getElementById('soundToggleBtnMobile');
    
    // BGM UI Elements
    const bgmToggleBtnMobile = document.getElementById('bgmToggleBtnMobile');
    const drawerNavBgm = document.getElementById('drawerNavBgm');
    const drawerBgmStatus = document.getElementById('drawerBgmStatus');

    const presetBtns = document.querySelectorAll('.preset-btn');
    const resetVictoryBtn = document.getElementById('resetVictoryBtn');
    const closeVictoryBtn = document.getElementById('closeVictoryBtn');

    // Mobile Hamburger & Tab Elements
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mobileTabControl = document.getElementById('mobileTabControl');
    const mobileTabPaper = document.getElementById('mobileTabPaper');
    const panelControlSection = document.getElementById('panelControlSection');
    const panelPaperSection = document.getElementById('panelPaperSection');

    if (!divisionForm || !dividendInput || !divisorInput) {
        // Not on math2 main page
        return;
    }

    let currentMode = 'interactive';
    let currentMobileView = 'control';
    let sessionHintsUsed = 0;
    let autoPlayer = {
        timer: null,
        isPlaying: false,
        steps: [],
        currentIndex: 0,
        speed: 2500
    };

    function setMobileView(view) {
        currentMobileView = view;
        const isMobile = window.innerWidth < 1024;

        if (!isMobile) {
            if (panelControlSection) panelControlSection.classList.remove('hidden');
            if (panelPaperSection) panelPaperSection.classList.remove('hidden');
            return;
        }

        if (view === 'paper') {
            if (panelControlSection) panelControlSection.classList.add('hidden');
            if (panelPaperSection) panelPaperSection.classList.remove('hidden');

            if (mobileTabPaper) mobileTabPaper.className = 'flex-1 py-1.5 px-3 text-xs font-extrabold rounded-lg bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-sm flex items-center justify-center gap-1.5 transition';
            if (mobileTabControl) mobileTabControl.className = 'flex-1 py-1.5 px-3 text-xs font-extrabold rounded-lg text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white flex items-center justify-center gap-1.5 transition';

            if (hamburgerBtn) {
                hamburgerBtn.title = "Tampilkan Soal & Hitung";
                hamburgerBtn.innerHTML = `<i data-lucide="sliders" class="w-4 h-4"></i>`;
                createIcons({ icons });
            }
        } else {
            if (panelControlSection) panelControlSection.classList.remove('hidden');
            if (panelPaperSection) panelPaperSection.classList.add('hidden');

            if (mobileTabControl) mobileTabControl.className = 'flex-1 py-1.5 px-3 text-xs font-extrabold rounded-lg bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-sm flex items-center justify-center gap-1.5 transition';
            if (mobileTabPaper) mobileTabPaper.className = 'flex-1 py-1.5 px-3 text-xs font-extrabold rounded-lg text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white flex items-center justify-center gap-1.5 transition';

            if (hamburgerBtn) {
                hamburgerBtn.title = "Tampilkan Visual Math2";
                hamburgerBtn.innerHTML = `<i data-lucide="pen-tool" class="w-4 h-4"></i>`;
                createIcons({ icons });
            }
        }
    }

    window.addEventListener('resize', () => {
        setMobileView(currentMobileView);
    });

    if (mobileTabControl) {
        mobileTabControl.addEventListener('click', () => {
            soundFx.playClick();
            setMobileView('control');
        });
    }

    if (mobileTabPaper) {
        mobileTabPaper.addEventListener('click', () => {
            soundFx.playClick();
            setMobileView('paper');
        });
    }

    if (hamburgerBtn) {
        hamburgerBtn.addEventListener('click', () => {
            soundFx.playClick();
            setMobileView(currentMobileView === 'paper' ? 'control' : 'paper');
        });
    }

    function updateBgmUI(isOn) {
        if (bgmToggleBtnMobile) {
            bgmToggleBtnMobile.className = isOn
                ? 'p-2 rounded-lg bg-purple-600 text-white shadow-md shadow-purple-500/30 transition'
                : 'p-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-purple-600 hover:text-white transition';
        }

        if (drawerBgmStatus) {
            drawerBgmStatus.textContent = isOn ? 'ON 🎵' : 'OFF';
            drawerBgmStatus.className = isOn
                ? 'px-2 py-0.5 text-[10px] font-bold rounded-full bg-purple-600 text-white'
                : 'px-2 py-0.5 text-[10px] rounded-full bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-400';
        }
    }

    const toggleBgmFn = () => {
        soundFx.playClick();
        const isOn = bgmPlayer.toggleBGM();
        updateBgmUI(isOn);
    };

    if (bgmToggleBtnMobile) bgmToggleBtnMobile.addEventListener('click', toggleBgmFn);
    if (drawerNavBgm) drawerNavBgm.addEventListener('click', toggleBgmFn);

    updateBgmUI(false);

    function startNewProblem() {
        sessionHintsUsed = 0;
        const dividend = parseInt(dividendInput.value, 10);
        const divisor = parseInt(divisorInput.value, 10);

        dividendInput.className = 'w-full p-2 bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg font-mono text-base sm:text-lg font-bold text-center outline-none focus:ring-2 focus:ring-indigo-500';
        divisorInput.className = 'w-full p-2 bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg font-mono text-base sm:text-lg font-bold text-center outline-none focus:ring-2 focus:ring-indigo-500';

        if (isNaN(dividend) || isNaN(divisor) || divisor <= 0 || dividend % divisor !== 0) {
            if (isNaN(dividend) || (divisor > 0 && dividend % divisor !== 0)) {
                dividendInput.className = 'w-full p-2 bg-red-50 dark:bg-red-950/50 border-2 border-red-500 rounded-lg font-mono text-base sm:text-lg font-bold text-center text-red-600 dark:text-red-400 outline-none ring-2 ring-red-500/50';
            }
            if (isNaN(divisor) || divisor <= 0 || (dividend > 0 && dividend % divisor !== 0)) {
                divisorInput.className = 'w-full p-2 bg-red-50 dark:bg-red-950/50 border-2 border-red-500 rounded-lg font-mono text-base sm:text-lg font-bold text-center text-red-600 dark:text-red-400 outline-none ring-2 ring-red-500/50';
            }

            interactiveStepBox.classList.add('opacity-40', 'pointer-events-none');
            if (userMultiplierInput) userMultiplierInput.disabled = true;
            if (submitStepBtn) submitStepBtn.disabled = true;

            const validDiv = isNaN(divisor) || divisor <= 0 ? 2 : divisor;
            const validDivd = isNaN(dividend) ? 24 : dividend;
            const rawQuot = validDivd / validDiv;
            const nearestClean = validDiv * Math.round(rawQuot);
            const suggested = nearestClean > 0 && nearestClean !== validDivd ? nearestClean : validDiv * (Math.floor(rawQuot) || 1);

            if (warningCalcText) warningCalcText.textContent = `${isNaN(dividend) ? '?' : dividend} ÷ ${isNaN(divisor) ? '?' : divisor} = ${isNaN(rawQuot) ? '?' : rawQuot.toFixed(2)}`;
            if (suggestedCleanText) suggestedCleanText.textContent = suggested;

            if (fixNumberBtn) {
                fixNumberBtn.onclick = () => {
                    soundFx.playClick();
                    dividendInput.value = suggested;
                    divisorInput.value = validDiv;
                    startNewProblem();
                };
            }

            if (invalidDivisionWarning) invalidDivisionWarning.classList.remove('hidden');
            stopAutoPlayer();
            if (statusText) statusText.textContent = 'Angka Tidak Habis Dibagi';
            return false;
        }

        if (invalidDivisionWarning) invalidDivisionWarning.classList.add('hidden');
        interactiveStepBox.classList.remove('opacity-40', 'pointer-events-none');
        if (userMultiplierInput) userMultiplierInput.disabled = false;
        if (submitStepBtn) submitStepBtn.disabled = false;

        stopAutoPlayer();
        engine.reset(dividend, divisor);
        visualizer.initBoard(dividend, divisor);

        if (currentMode === 'interactive') {
            interactiveStepBox.classList.remove('hidden');
            autoControlsBox.classList.add('hidden');
            setupInteractiveStep();
            if (statusText) statusText.textContent = 'Mode Interaktif';
        } else {
            interactiveStepBox.classList.add('hidden');
            autoControlsBox.classList.remove('hidden');
            setupAutoPlayer();
            if (statusText) statusText.textContent = 'Mode Otomatis';

            if (window.innerWidth < 1024) {
                setMobileView('paper');
            }
        }
        return true;
    }

    function setupInteractiveStep() {
        if (stepCounterBadge) stepCounterBadge.textContent = `Langkah ${engine.steps.length + 1}`;
        if (currentDivisorText) currentDivisorText.textContent = engine.divisor;
        if (currentRemainderText) currentRemainderText.textContent = engine.currentRemainder;
        if (formulaDivisor) formulaDivisor.textContent = engine.divisor;
        
        if (userMultiplierInput) userMultiplierInput.value = '';
        if (multiplierResultPreview) multiplierResultPreview.textContent = '?';
        if (userSubResult) userSubResult.textContent = '0';
        if (stepFeedback) {
            stepFeedback.textContent = '';
            stepFeedback.className = 'text-xs font-semibold min-h-[16px]';
        }

        if (userMultiplierInput) userMultiplierInput.focus();
    }

    function restrictDigitsOnly(...inputs) {
        inputs.forEach(inputEl => {
            if (!inputEl) return;
            inputEl.addEventListener('keydown', (e) => {
                if (e.isComposing || e.ctrlKey || e.metaKey || e.altKey) return;
                if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Enter', 'Home', 'End'].includes(e.key)) return;
                if (!/^[0-9]$/.test(e.key)) {
                    e.preventDefault();
                }
            });
            inputEl.addEventListener('input', () => {
                if (/[^0-9]/.test(inputEl.value)) {
                    inputEl.value = inputEl.value.replace(/[^0-9]/g, '');
                }
            });
        });
    }

    restrictDigitsOnly(dividendInput, divisorInput, userMultiplierInput);

    function triggerInputChange() {
        if (userMultiplierInput && userMultiplierInput.value.trim().length > 0) {
            visualizer.startTimer();
        }
        const val = parseInt(userMultiplierInput.value, 10);
        if (!isNaN(val) && val > 0) {
            const product = engine.divisor * val;
            if (multiplierResultPreview) multiplierResultPreview.textContent = product;
            if (userSubResult) userSubResult.textContent = product;
            
            if (product > engine.currentRemainder) {
                if (multiplierResultPreview) multiplierResultPreview.className = 'font-mono text-base font-bold text-red-500 min-w-[35px] text-center';
            } else {
                if (multiplierResultPreview) multiplierResultPreview.className = 'font-mono text-base font-bold text-purple-600 dark:text-purple-400 min-w-[35px] text-center';
            }
        } else {
            if (multiplierResultPreview) multiplierResultPreview.textContent = '?';
            if (userSubResult) userSubResult.textContent = '0';
        }
    }

    if (userMultiplierInput) userMultiplierInput.addEventListener('input', triggerInputChange);

    function submitInteractiveStep() {
        const multiplier = parseInt(userMultiplierInput.value, 10);
        const result = engine.executeStep(multiplier);

        if (!result.success) {
            soundFx.playError();
            if (stepFeedback) {
                stepFeedback.textContent = result.message;
                stepFeedback.className = 'text-xs font-semibold min-h-[16px] text-red-500';
            }
            return;
        }

        soundFx.playStepSuccess();
        if (stepFeedback) {
            stepFeedback.textContent = 'Bagus! Langkah benar.';
            stepFeedback.className = 'text-xs font-semibold min-h-[16px] text-emerald-600 dark:text-emerald-400';
        }

        visualizer.renderQuotientParts(engine.quotientParts, result.isFinished);
        visualizer.renderStepRow(result.step, result.isFinished);
        visualizer.addExplanation(result.step);

        if (window.innerWidth < 1024) {
            setMobileView('paper');
        }

        if (result.isFinished) {
            soundFx.playVictory();
            const durationSeconds = visualizer.sessionStartTime ? Math.max(1, Math.round((Date.now() - visualizer.sessionStartTime) / 1000)) : 1;
            const finalScore = engine.calculateScore(sessionHintsUsed, durationSeconds);
            visualizer.showVictory(engine.dividend, engine.divisor, result.totalQuotient, engine.steps.length, sessionHintsUsed, 'interactive', 0, finalScore);
            interactiveStepBox.classList.add('hidden');
            if (statusText) statusText.textContent = 'Pembagian Selesai!';
        } else {
            setTimeout(() => {
                setupInteractiveStep();
            }, 500);
        }
    }

    if (submitStepBtn) {
        submitStepBtn.addEventListener('click', (e) => {
            e.preventDefault();
            submitInteractiveStep();
        });
    }

    if (userMultiplierInput) {
        userMultiplierInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                submitInteractiveStep();
            }
        });
    }

    if (hintBtn) {
        hintBtn.addEventListener('click', (e) => {
            e.preventDefault();
            sessionHintsUsed++;
            soundFx.playClick();
            const hintText = engine.getHint();
            if (stepFeedback) {
                stepFeedback.textContent = hintText;
                stepFeedback.className = 'text-xs font-semibold min-h-[16px] text-amber-600 dark:text-amber-400';
            }
            if (userMultiplierInput) {
                userMultiplierInput.focus();
            }
        });
    }

    function setupAutoPlayer() {
        const fullSol = engine.generateFullSolution();
        autoPlayer.steps = fullSol.steps;
        autoPlayer.currentIndex = 0;
        autoPlayer.isPlaying = true;
        if (autoPlayPauseBtn) {
            autoPlayPauseBtn.innerHTML = `<i data-lucide="pause" class="w-3.5 h-3.5"></i> Pause`;
            createIcons({ icons });
        }

        playNextAutoStep();
    }

    function playNextAutoStep() {
        if (!autoPlayer.isPlaying) return;

        if (autoPlayer.currentIndex < autoPlayer.steps.length) {
            const stepObj = autoPlayer.steps[autoPlayer.currentIndex];
            const result = engine.executeStep(stepObj.multiplier);

            soundFx.playStepSuccess();
            visualizer.renderQuotientParts(engine.quotientParts, result.isFinished);
            visualizer.renderStepRow(stepObj, result.isFinished);
            visualizer.addExplanation(stepObj);

            autoPlayer.currentIndex++;

            if (result.isFinished) {
                autoPlayer.isPlaying = false;
                if (autoPlayPauseBtn) {
                    autoPlayPauseBtn.innerHTML = `<i data-lucide="play" class="w-3.5 h-3.5"></i> Ulangi`;
                    createIcons({ icons });
                }
                setTimeout(() => {
                    soundFx.playVictory();
                    visualizer.showVictory(engine.dividend, engine.divisor, result.totalQuotient, engine.steps.length, 0, 'auto');
                }, 500);
                return;
            }

            autoPlayer.timer = setTimeout(() => {
                playNextAutoStep();
            }, autoPlayer.speed);
        }
    }

    function stopAutoPlayer() {
        if (autoPlayer.timer) {
            clearTimeout(autoPlayer.timer);
            autoPlayer.timer = null;
        }
        autoPlayer.isPlaying = false;
    }

    if (autoPlayPauseBtn) {
        autoPlayPauseBtn.addEventListener('click', () => {
            soundFx.playClick();
            if (autoPlayer.isPlaying) {
                stopAutoPlayer();
                autoPlayPauseBtn.innerHTML = `<i data-lucide="play" class="w-3.5 h-3.5"></i> Lanjutkan`;
            } else {
                if (autoPlayer.currentIndex >= autoPlayer.steps.length) {
                    startNewProblem();
                } else {
                    autoPlayer.isPlaying = true;
                    autoPlayPauseBtn.innerHTML = `<i data-lucide="pause" class="w-3.5 h-3.5"></i> Pause`;
                    playNextAutoStep();
                }
            }
            createIcons({ icons });
        });
    }

    if (autoNextStepBtn) {
        autoNextStepBtn.addEventListener('click', () => {
            soundFx.playClick();
            stopAutoPlayer();
            if (autoPlayPauseBtn) {
                autoPlayPauseBtn.innerHTML = `<i data-lucide="play" class="w-3.5 h-3.5"></i> Lanjutkan`;
                createIcons({ icons });
            }
            if (autoPlayer.currentIndex < autoPlayer.steps.length) {
                const stepObj = autoPlayer.steps[autoPlayer.currentIndex];
                const result = engine.executeStep(stepObj.multiplier);
                visualizer.renderQuotientParts(engine.quotientParts, result.isFinished);
                visualizer.renderStepRow(stepObj, result.isFinished);
                visualizer.addExplanation(stepObj);
                autoPlayer.currentIndex++;

                if (result.isFinished) {
                    visualizer.showVictory(engine.dividend, engine.divisor, result.totalQuotient, engine.steps.length, 0, 'auto');
                }
            }
        });
    }

    function generateRandomProblem() {
        const divCandidates = [2, 3, 4, 5, 6, 7, 8, 9, 12, 15, 20, 25];
        const quotCandidates = [12, 14, 15, 18, 20, 24, 25, 30, 32, 36, 45, 50, 52, 64, 75, 84, 96, 100, 125, 144];

        const randomDivisor = divCandidates[Math.floor(Math.random() * divCandidates.length)];
        const randomQuotient = quotCandidates[Math.floor(Math.random() * quotCandidates.length)];
        const randomDividend = randomDivisor * randomQuotient;

        dividendInput.value = randomDividend;
        divisorInput.value = randomDivisor;

        soundFx.playClick();
        startNewProblem();
    }

    if (randomBtn) randomBtn.addEventListener('click', generateRandomProblem);
    if (randomPresetBtn) randomPresetBtn.addEventListener('click', generateRandomProblem);

    if (dividendInput) {
        dividendInput.addEventListener('input', startNewProblem);
        dividendInput.addEventListener('change', startNewProblem);
    }
    if (divisorInput) {
        divisorInput.addEventListener('input', startNewProblem);
        divisorInput.addEventListener('change', startNewProblem);
    }

    modeCards.forEach(card => {
        card.addEventListener('click', () => {
            soundFx.playClick();
            modeCards.forEach(c => {
                c.classList.remove('active', 'border-indigo-600', 'bg-indigo-50', 'dark:bg-indigo-950/40');
                c.classList.add('border-slate-200', 'dark:border-slate-800', 'bg-slate-50', 'dark:bg-slate-800/40');
            });

            card.classList.add('active', 'border-indigo-600', 'bg-indigo-50', 'dark:bg-indigo-950/40');
            card.classList.remove('border-slate-200', 'dark:border-slate-800', 'bg-slate-50', 'dark:bg-slate-800/40');

            const radio = card.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
            currentMode = card.dataset.mode;
            startNewProblem();
        });
    });

    presetBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            soundFx.playClick();
            dividendInput.value = btn.dataset.dividend;
            divisorInput.value = btn.dataset.divisor;
            startNewProblem();
        });
    });

    if (divisionForm) {
        divisionForm.addEventListener('submit', (e) => {
            e.preventDefault();
            generateRandomProblem();
        });
    }

    if (resetVictoryBtn) {
        resetVictoryBtn.addEventListener('click', () => {
            soundFx.playClick();
            visualizer.hideVictory();
        });
    }

    if (closeVictoryBtn) {
        closeVictoryBtn.addEventListener('click', () => {
            soundFx.playClick();
            visualizer.hideVictory();
        });
    }

    function applyTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
            if (themeToggleBtn) themeToggleBtn.innerHTML = `<i data-lucide="sun" class="w-4 h-4"></i>`;
            if (themeToggleBtnMobile) themeToggleBtnMobile.innerHTML = `<i data-lucide="sun" class="w-4 h-4"></i>`;
        } else {
            document.documentElement.classList.add('light');
            document.documentElement.classList.remove('dark');
            if (themeToggleBtn) themeToggleBtn.innerHTML = `<i data-lucide="moon" class="w-4 h-4"></i>`;
            if (themeToggleBtnMobile) themeToggleBtnMobile.innerHTML = `<i data-lucide="moon" class="w-4 h-4"></i>`;
        }
        createIcons({ icons });
    }

    const savedTheme = localStorage.getItem('math2_theme') || 'light';
    applyTheme(savedTheme);

    const toggleThemeFn = () => {
        soundFx.playClick();
        const isDark = document.documentElement.classList.contains('dark');
        const newTheme = isDark ? 'light' : 'dark';
        localStorage.setItem('math2_theme', newTheme);
        applyTheme(newTheme);
    };

    if (themeToggleBtn) themeToggleBtn.addEventListener('click', toggleThemeFn);
    if (themeToggleBtnMobile) themeToggleBtnMobile.addEventListener('click', toggleThemeFn);

    const toggleSoundFn = () => {
        const isEnabled = soundFx.toggleSound();
        const iconHtml = isEnabled ? `<i data-lucide="volume-2" class="w-4 h-4"></i>` : `<i data-lucide="volume-x" class="w-4 h-4"></i>`;
        if (soundToggleBtn) soundToggleBtn.innerHTML = iconHtml;
        if (soundToggleBtnMobile) soundToggleBtnMobile.innerHTML = iconHtml;
        createIcons({ icons });
        if (isEnabled) soundFx.playClick();
    };

    if (soundToggleBtn) soundToggleBtn.addEventListener('click', toggleSoundFn);
    if (soundToggleBtnMobile) soundToggleBtnMobile.addEventListener('click', toggleSoundFn);

    // Account Drawer Controls & AJAX Auth Handlers
    const logoBtn = document.getElementById('logoBtn');
    const accountDrawerBackdrop = document.getElementById('accountDrawerBackdrop');
    const accountDrawerPanel = document.getElementById('accountDrawerPanel');
    const closeAccountDrawerBtn = document.getElementById('closeAccountDrawerBtn');
    const authAlert = document.getElementById('authAlert');

    const tabLoginBtn = document.getElementById('tabLoginBtn');
    const tabRegisterBtn = document.getElementById('tabRegisterBtn');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const profileForm = document.getElementById('profileForm');
    const logoutBtn = document.getElementById('logoutBtn');

    function openAccountDrawer() {
        if (accountDrawerBackdrop && accountDrawerPanel) {
            soundFx.playClick();
            accountDrawerBackdrop.classList.remove('opacity-0', 'pointer-events-none');
            accountDrawerBackdrop.classList.add('opacity-100', 'pointer-events-auto');
            accountDrawerPanel.classList.remove('-translate-x-full');
            accountDrawerPanel.classList.add('translate-x-0');
        }
    }

    function closeAccountDrawer() {
        if (accountDrawerBackdrop && accountDrawerPanel) {
            accountDrawerBackdrop.classList.add('opacity-0', 'pointer-events-none');
            accountDrawerBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
            accountDrawerPanel.classList.add('-translate-x-full');
            accountDrawerPanel.classList.remove('translate-x-0');
        }
    }

    if (logoBtn) logoBtn.addEventListener('click', openAccountDrawer);
    if (closeAccountDrawerBtn) closeAccountDrawerBtn.addEventListener('click', closeAccountDrawer);
    if (accountDrawerBackdrop) {
        accountDrawerBackdrop.addEventListener('click', (e) => {
            if (e.target === accountDrawerBackdrop) closeAccountDrawer();
        });
    }

    // Guest Auth Tab Switcher
    if (tabLoginBtn && tabRegisterBtn) {
        tabLoginBtn.addEventListener('click', () => {
            soundFx.playClick();
            tabLoginBtn.className = 'flex-1 py-1.5 text-xs font-extrabold rounded-lg bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-sm transition';
            tabRegisterBtn.className = 'flex-1 py-1.5 text-xs font-extrabold rounded-lg text-slate-500 hover:text-slate-900 dark:hover:text-white transition';
            if (loginForm) loginForm.classList.remove('hidden');
            if (registerForm) registerForm.classList.add('hidden');
        });

        tabRegisterBtn.addEventListener('click', () => {
            soundFx.playClick();
            tabRegisterBtn.className = 'flex-1 py-1.5 text-xs font-extrabold rounded-lg bg-white dark:bg-slate-900 text-purple-600 dark:text-purple-400 shadow-sm transition';
            tabLoginBtn.className = 'flex-1 py-1.5 text-xs font-extrabold rounded-lg text-slate-500 hover:text-slate-900 dark:hover:text-white transition';
            if (registerForm) registerForm.classList.remove('hidden');
            if (loginForm) loginForm.classList.add('hidden');
        });
    }

    function showAlert(msg, isSuccess = true) {
        if (!authAlert) return;
        authAlert.textContent = msg;
        authAlert.className = `mt-3 p-3 rounded-xl text-xs font-semibold flex items-center gap-2 ${
            isSuccess 
                ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-300 dark:border-emerald-700/60' 
                : 'bg-red-50 dark:bg-red-950/40 text-red-600 dark:text-red-400 border border-red-300 dark:border-red-700/60'
        }`;
        authAlert.classList.remove('hidden');
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    // Explicit Enter key submission support for Auth Forms
    [loginForm, registerForm, profileForm].forEach(form => {
        if (form) {
            form.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.stopPropagation();
                }
            });
        }
    });

    // AJAX Login Handler (Supports Username or Email)
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            soundFx.playClick();
            const login = document.getElementById('loginLogin')?.value || document.getElementById('loginEmail')?.value;
            const password = document.getElementById('loginPassword')?.value;
            const remember = document.getElementById('loginRemember')?.checked;

            fetch('/auth/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify({ login, password, remember })
            })
            .then(res => {
                if (res.status === 419) {
                    showAlert('Sesi keamanan diperbarui. Memuat ulang...', false);
                    setTimeout(() => window.location.reload(), 700);
                    return null;
                }
                return res.json();
            })
            .then(data => {
                if (!data) return;
                if (data.success) {
                    showAlert(data.message, true);
                    setTimeout(() => window.location.reload(), 600);
                } else {
                    const msg = data.errors ? Object.values(data.errors).flat().join(', ') : (data.message || 'Username/Email atau kata sandi salah.');
                    showAlert(msg, false);
                }
            })
            .catch(err => showAlert('Terjadi kesalahan jaringan.', false));
        });
    }

    // AJAX Register Handler (Requires Unique Username)
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            soundFx.playClick();
            const username = document.getElementById('regUsername')?.value || document.getElementById('regName')?.value;
            const email = document.getElementById('regEmail')?.value;
            const password = document.getElementById('regPassword')?.value;
            const password_confirmation = document.getElementById('regPasswordConfirmation')?.value;

            fetch('/auth/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify({ username, email, password, password_confirmation })
            })
            .then(res => {
                if (res.status === 419) {
                    showAlert('Sesi keamanan diperbarui. Memuat ulang...', false);
                    setTimeout(() => window.location.reload(), 700);
                    return null;
                }
                return res.json();
            })
            .then(data => {
                if (!data) return;
                if (data.success) {
                    showAlert(data.message, true);
                    setTimeout(() => window.location.reload(), 600);
                } else {
                    const msg = data.errors ? Object.values(data.errors).flat().join(', ') : (data.message || 'Gagal membuat akun.');
                    showAlert(msg, false);
                }
            })
            .catch(err => showAlert('Terjadi kesalahan jaringan.', false));
        });
    }

    // AJAX Profile Update Handler (Supports Avatar Image Upload & Unique Username)
    if (profileForm) {
        profileForm.addEventListener('submit', (e) => {
            e.preventDefault();
            soundFx.playClick();
            
            const formData = new FormData();
            const username = document.getElementById('profileUsername')?.value || document.getElementById('profileName')?.value;
            const email = document.getElementById('profileEmail')?.value;
            const password = document.getElementById('profilePassword')?.value;
            const password_confirmation = document.getElementById('profilePasswordConfirmation')?.value;
            const avatarFile = document.getElementById('profileAvatar')?.files[0];

            if (username) formData.append('username', username);
            if (email) formData.append('email', email);
            if (password) formData.append('password', password);
            if (password_confirmation) formData.append('password_confirmation', password_confirmation);
            if (avatarFile) formData.append('avatar', avatarFile);

            fetch('/auth/profile/update', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: formData
            })
            .then(res => {
                if (res.status === 419) {
                    showAlert('Sesi keamanan diperbarui. Memuat ulang...', false);
                    setTimeout(() => window.location.reload(), 700);
                    return null;
                }
                return res.json();
            })
            .then(data => {
                if (!data) return;
                if (data.success) {
                    showAlert(data.message, true);
                    setTimeout(() => window.location.reload(), 700);
                } else {
                    const msg = data.errors ? Object.values(data.errors).flat().join(', ') : (data.message || 'Gagal memperbarui profil.');
                    showAlert(msg, false);
                }
            })
            .catch(err => showAlert('Terjadi kesalahan jaringan.', false));
        });
    }

    // AJAX Logout Handler
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            soundFx.playClick();
            fetch('/auth/logout', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, true);
                    setTimeout(() => window.location.reload(), 500);
                }
            })
            .catch(err => showAlert('Gagal keluar.', false));
        });
    }

    // Statistics SPA Drawer Handlers
    const openStatsBtn = document.getElementById('openStatsBtn');
    const drawerStatsBtn = document.getElementById('drawerStatsBtn');
    const statisticsDrawerBackdrop = document.getElementById('statisticsDrawerBackdrop');
    const statisticsDrawerPanel = document.getElementById('statisticsDrawerPanel');
    const closeStatisticsDrawerBtn = document.getElementById('closeStatisticsDrawerBtn');

    const statTotalSessions = document.getElementById('statTotalSessions');
    const statAccuracy = document.getElementById('statAccuracy');
    const statAvgDuration = document.getElementById('statAvgDuration');
    const statWrongAndHints = document.getElementById('statWrongAndHints');
    const statHistoryTableBody = document.getElementById('statHistoryTableBody');

    function openStatisticsDrawer() {
        if (statisticsDrawerBackdrop && statisticsDrawerPanel) {
            soundFx.playClick();
            closeAccountDrawer(); // Close account drawer if open

            statisticsDrawerBackdrop.classList.remove('opacity-0', 'pointer-events-none');
            statisticsDrawerBackdrop.classList.add('opacity-100', 'pointer-events-auto');
            statisticsDrawerPanel.classList.remove('translate-x-full');
            statisticsDrawerPanel.classList.add('translate-x-0');

            fetchAndRenderStatistics();
        }
    }

    function closeStatisticsDrawer() {
        if (statisticsDrawerBackdrop && statisticsDrawerPanel) {
            statisticsDrawerBackdrop.classList.add('opacity-0', 'pointer-events-none');
            statisticsDrawerBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
            statisticsDrawerPanel.classList.add('translate-x-full');
            statisticsDrawerPanel.classList.remove('translate-x-0');
        }
    }

    if (openStatsBtn) openStatsBtn.addEventListener('click', openStatisticsDrawer);
    if (drawerStatsBtn) drawerStatsBtn.addEventListener('click', openStatisticsDrawer);
    if (closeStatisticsDrawerBtn) closeStatisticsDrawerBtn.addEventListener('click', closeStatisticsDrawer);
    if (statisticsDrawerBackdrop) {
        statisticsDrawerBackdrop.addEventListener('click', (e) => {
            if (e.target === statisticsDrawerBackdrop) closeStatisticsDrawer();
        });
    }

    const toggleMoreHistoryBtn = document.getElementById('toggleMoreHistoryBtn');
    if (toggleMoreHistoryBtn) {
        toggleMoreHistoryBtn.addEventListener('click', () => {
            soundFx.playClick();
            const extraRows = document.querySelectorAll('.stat-extra-row');
            const toggleMoreHistoryText = document.getElementById('toggleMoreHistoryText');
            const toggleMoreHistoryIcon = document.getElementById('toggleMoreHistoryIcon');
            if (extraRows.length === 0) return;

            const isCurrentlyHidden = extraRows[0].classList.contains('hidden');
            extraRows.forEach(row => {
                if (isCurrentlyHidden) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });

            if (toggleMoreHistoryText) {
                toggleMoreHistoryText.textContent = isCurrentlyHidden 
                    ? 'Sembunyikan Riwayat Extra' 
                    : 'Tampilkan Riwayat Terakhir';
            }
            if (toggleMoreHistoryIcon) {
                toggleMoreHistoryIcon.setAttribute('data-lucide', isCurrentlyHidden ? 'chevron-up' : 'chevron-down');
            }
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }
        });
    }

    function fetchAndRenderStatistics() {
        fetch('/api/statistics')
            .then(res => res.json())
            .then(res => {
                if (!res.success) return;
                const d = res.data;

                const statAvgScore = document.getElementById('statAvgScore');
                const statTotalScore = document.getElementById('statTotalScore');
                if (statTotalSessions) statTotalSessions.textContent = `${d.totalSessions} Soal`;
                if (statAccuracy) statAccuracy.textContent = `${d.accuracy}%`;
                if (statAvgDuration) statAvgDuration.textContent = `${d.avgDurationSeconds}s`;
                if (statWrongAndHints) statWrongAndHints.textContent = `${d.totalHints} kali`;
                if (statAvgScore) statAvgScore.textContent = `${d.avgScore ?? 100}`;
                if (statTotalScore) statTotalScore.textContent = `${d.totalScore ?? 0} Poin`;

                // Update History Title based on limit & user status
                const statHistoryTitleText = document.getElementById('statHistoryTitleText');
                if (statHistoryTitleText) {
                    const titleText = d.isGuest ? 'Riwayat 3 Soal Terakhir' : 'Riwayat Soal Terakhir';
                    statHistoryTitleText.textContent = titleText;
                }

                const toggleMoreHistoryContainer = document.getElementById('toggleMoreHistoryContainer');
                const toggleMoreHistoryText = document.getElementById('toggleMoreHistoryText');
                const toggleMoreHistoryIcon = document.getElementById('toggleMoreHistoryIcon');

                // Render History Table (8 columns: No, Soal, Hasil, Nilai Diperoleh, Langkah, Bantuan, Durasi, Waktu)
                if (statHistoryTableBody) {
                    if (d.recentSessions.length === 0) {
                        statHistoryTableBody.innerHTML = `<tr><td colspan="8" class="py-4 text-center text-slate-400 font-sans">Belum ada riwayat. Selesaikan 1 soal!</td></tr>`;
                        if (toggleMoreHistoryContainer) toggleMoreHistoryContainer.classList.add('hidden');
                    } else {
                        statHistoryTableBody.innerHTML = d.recentSessions.map((s, idx) => {
                            const isExtraRow = !d.isGuest && idx >= 10;
                            const scoreVal = s.score ?? 100;
                            const scoreBadgeClass = scoreVal >= 80 
                                ? 'bg-emerald-50 text-emerald-600 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-400 dark:border-emerald-800/60' 
                                : (scoreVal >= 60 
                                    ? 'bg-amber-50 text-amber-600 border-amber-200 dark:bg-amber-950/60 dark:text-amber-400 dark:border-amber-800/60' 
                                    : 'bg-rose-50 text-rose-600 border-rose-200 dark:bg-rose-950/60 dark:text-rose-400 dark:border-rose-800/60');
                            return `
                                <tr class="${isExtraRow ? 'stat-extra-row hidden' : ''} hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                                    <td class="py-2.5 px-3 text-slate-400 font-bold text-[10px]">${idx + 1}</td>
                                    <td class="py-2.5 px-3 font-bold text-indigo-600 dark:text-indigo-400">${s.dividend} ÷ ${s.divisor}</td>
                                    <td class="py-2.5 px-3 font-bold text-slate-700 dark:text-slate-200">= ${s.quotient}</td>
                                    <td class="py-2.5 px-3 font-sans">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-xs font-extrabold border ${scoreBadgeClass}">
                                            ⭐ ${scoreVal}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-600 dark:text-slate-300">${s.total_steps} langkah</td>
                                    <td class="py-2.5 px-3 text-amber-600 dark:text-amber-400 font-bold">${s.hints_used ?? 0} kali</td>
                                    <td class="py-2.5 px-3 text-slate-500 font-mono">${s.duration_seconds}s</td>
                                    <td class="py-2.5 px-3 text-right text-slate-400 font-sans text-[10px]" title="${s.time_ago || ''}">${s.formatted_date || s.time_ago || '-'}</td>
                                </tr>
                            `;
                        }).join('');

                        // Tombol tampilkan riwayat terakhir ada jika user sudah mengerjakan > 10 kali
                        const hasExtra = !d.isGuest && d.recentSessions.length > 10;
                        if (toggleMoreHistoryContainer) {
                            if (hasExtra) {
                                toggleMoreHistoryContainer.classList.remove('hidden');
                                if (toggleMoreHistoryText) toggleMoreHistoryText.textContent = 'Tampilkan Riwayat Terakhir';
                                if (toggleMoreHistoryIcon) toggleMoreHistoryIcon.setAttribute('data-lucide', 'chevron-down');
                                if (window.lucide && typeof window.lucide.createIcons === 'function') {
                                    window.lucide.createIcons();
                                }
                            } else {
                                toggleMoreHistoryContainer.classList.add('hidden');
                            }
                        }
                    }
                }
            })
            .catch(err => console.error('Error fetching statistics:', err));
    }

    window.refreshMath2Stats = fetchAndRenderStatistics;

    setMobileView('control');
    startNewProblem();

    // Auto-open statistics drawer if URL contains stats parameter
    if (window.location.search.includes('stats') || window.location.search.includes('statistic')) {
        setTimeout(() => {
            openStatisticsDrawer();
        }, 100);
    }

    // Global Keyboard Shortcuts Listener
    document.addEventListener('keydown', (e) => {
        // 1. Victory Overlay Notification Dismissal (Enter or Esc)
        if (visualizer && visualizer.victoryOverlay && !visualizer.victoryOverlay.classList.contains('hidden')) {
            const isRecentShow = visualizer.victoryShowTimestamp && (Date.now() - visualizer.victoryShowTimestamp < 500);
            if ((e.key === 'Enter' || e.key === 'Escape' || e.key === 'Esc') && !isRecentShow) {
                e.preventDefault();
                visualizer.hideVictory();
                return;
            }
        }

        // 2. ESC Key -> Close any active Drawer
        if (e.key === 'Escape' || e.key === 'Esc') {
            if (statisticsDrawerBackdrop && !statisticsDrawerBackdrop.classList.contains('pointer-events-none')) {
                closeStatisticsDrawer();
                return;
            }
            if (accountDrawerBackdrop && !accountDrawerBackdrop.classList.contains('pointer-events-none')) {
                closeAccountDrawer();
                return;
            }
        }

        const activeEl = document.activeElement;
        const isAuthInput = activeEl && activeEl.closest('#accountDrawerPanel');
        const hasModifier = e.ctrlKey || e.metaKey || e.altKey;

        // Skip single-key app shortcuts if modifier key (Ctrl/Cmd/Alt) is pressed OR typing in Auth modal inputs
        if (hasModifier || isAuthInput) return;

        // --- Global Single-Key Shortcuts (Uninterrupted by Multiplier Input) ---

        // 'R' or 'r' -> Trigger Random Problem
        if (e.key === 'r' || e.key === 'R') {
            const btn = randomBtn || randomPresetBtn;
            if (btn) {
                e.preventDefault();
                btn.click();
                return;
            }
        }

        // 'H' or 'h' -> Click Hint Button
        if (e.key === 'h' || e.key === 'H') {
            if (hintBtn && interactiveStepBox && !interactiveStepBox.classList.contains('hidden')) {
                e.preventDefault();
                hintBtn.click();
                return;
            }
        }

        // 'S' or 's' -> Toggle Statistics SPA Drawer
        if (e.key === 's' || e.key === 'S') {
            e.preventDefault();
            if (statisticsDrawerBackdrop && !statisticsDrawerBackdrop.classList.contains('pointer-events-none')) {
                closeStatisticsDrawer();
            } else {
                openStatisticsDrawer();
            }
            return;
        }

        // 'M' or 'm' -> Toggle BGM Music
        if (e.key === 'm' || e.key === 'M') {
            e.preventDefault();
            toggleBgmFn();
            return;
        }

        // Numbers 0-9 -> Auto-focus & type into userMultiplierInput if in interactive mode (when focused outside)
        const isOtherInput = activeEl && activeEl !== userMultiplierInput && (
            activeEl.tagName === 'INPUT' || 
            activeEl.tagName === 'TEXTAREA' || 
            activeEl.isContentEditable
        );

        if (/^[0-9]$/.test(e.key) && !isOtherInput) {
            if (interactiveStepBox && !interactiveStepBox.classList.contains('hidden') && userMultiplierInput && !userMultiplierInput.disabled) {
                if (activeEl !== userMultiplierInput) {
                    e.preventDefault();
                    userMultiplierInput.focus();
                    userMultiplierInput.value = (userMultiplierInput.value || '') + e.key;
                    triggerInputChange();
                }
            }
        }
    });
}
