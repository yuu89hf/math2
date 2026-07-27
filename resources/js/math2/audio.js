/**
 * Audio Synthesizer & BGM Controller Module (Math2)
 */
export class SoundEffects {
    constructor() {
        this.ctx = null;
        this.enabled = true;
    }

    initCtx() {
        if (!this.ctx) {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) {
                this.ctx = new AudioCtx();
            }
        }
        if (this.ctx && this.ctx.state === 'suspended') {
            this.ctx.resume();
        }
    }

    toggleSound() {
        this.enabled = !this.enabled;
        return this.enabled;
    }

    playClick() {
        if (!this.enabled) return;
        this.initCtx();
        if (!this.ctx) return;

        const osc = this.ctx.createOscillator();
        const gain = this.ctx.createGain();

        osc.type = 'sine';
        osc.frequency.setValueAtTime(400, this.ctx.currentTime);
        osc.frequency.exponentialRampToValueAtTime(800, this.ctx.currentTime + 0.05);

        gain.gain.setValueAtTime(0.15, this.ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.01, this.ctx.currentTime + 0.05);

        osc.connect(gain);
        gain.connect(this.ctx.destination);

        osc.start();
        osc.stop(this.ctx.currentTime + 0.05);
    }

    playStepSuccess() {
        if (!this.enabled) return;
        this.initCtx();
        if (!this.ctx) return;

        const now = this.ctx.currentTime;
        const osc = this.ctx.createOscillator();
        const gain = this.ctx.createGain();

        osc.type = 'triangle';
        osc.frequency.setValueAtTime(523.25, now);
        osc.frequency.setValueAtTime(659.25, now + 0.1);
        osc.frequency.setValueAtTime(783.99, now + 0.2);

        gain.gain.setValueAtTime(0.2, now);
        gain.gain.exponentialRampToValueAtTime(0.01, now + 0.35);

        osc.connect(gain);
        gain.connect(this.ctx.destination);

        osc.start();
        osc.stop(now + 0.35);
    }

    playError() {
        if (!this.enabled) return;
        this.initCtx();
        if (!this.ctx) return;

        const now = this.ctx.currentTime;
        const osc = this.ctx.createOscillator();
        const gain = this.ctx.createGain();

        osc.type = 'sawtooth';
        osc.frequency.setValueAtTime(220, now);
        osc.frequency.setValueAtTime(180, now + 0.1);

        gain.gain.setValueAtTime(0.2, now);
        gain.gain.exponentialRampToValueAtTime(0.01, now + 0.25);

        osc.connect(gain);
        gain.connect(this.ctx.destination);

        osc.start();
        osc.stop(now + 0.25);
    }

    playVictory() {
        if (!this.enabled) return;
        this.initCtx();
        if (!this.ctx) return;

        const notes = [523.25, 659.25, 783.99, 1046.50];
        notes.forEach((freq, i) => {
            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();
            const startTime = this.ctx.currentTime + (i * 0.12);

            osc.type = 'sine';
            osc.frequency.setValueAtTime(freq, startTime);

            gain.gain.setValueAtTime(0.25, startTime);
            gain.gain.exponentialRampToValueAtTime(0.001, startTime + 0.4);

            osc.connect(gain);
            gain.connect(this.ctx.destination);

            osc.start(startTime);
            osc.stop(startTime + 0.4);
        });
    }
}

export class BGMController {
    constructor(maxVolume = 0.3, fadeDurationMs = 600) {
        // Singleton Instance Check
        if (window.bgmPlayerInstance) {
            return window.bgmPlayerInstance;
        }

        this.audioEl = document.getElementById('bgmAudio');
        this.isPlaying = false;
        this.maxVolume = maxVolume;
        this.fadeDurationMs = fadeDurationMs;
        this.fadeAnimationId = null;
        this.fadeTimeoutId = null;

        if (this.audioEl) {
            this.audioEl.loop = true;
            this.audioEl.volume = 0; // Initialize volume at 0 for smooth fade-in

            // Restore continuous playback position
            const savedTime = sessionStorage.getItem('math2_bgm_time');
            if (savedTime && !isNaN(parseFloat(savedTime))) {
                this.audioEl.currentTime = parseFloat(savedTime);
            }

            this.audioEl.addEventListener('timeupdate', () => {
                if (this.audioEl.currentTime > 0) {
                    sessionStorage.setItem('math2_bgm_time', this.audioEl.currentTime);
                }
            });

            this.audioEl.addEventListener('ended', () => {
                if (this.isPlaying) {
                    this.audioEl.currentTime = 0;
                    this.play();
                }
            });
        }

        window.bgmPlayerInstance = this;
    }

    getAudioEl() {
        if (!this.audioEl) {
            this.audioEl = document.getElementById('bgmAudio');
        }
        return this.audioEl;
    }

    _cancelFade() {
        if (this.fadeAnimationId) {
            cancelAnimationFrame(this.fadeAnimationId);
            this.fadeAnimationId = null;
        }
        if (this.fadeTimeoutId) {
            clearTimeout(this.fadeTimeoutId);
            this.fadeTimeoutId = null;
        }
    }

    /**
     * Seamlessly fade in audio volume with a micro delay/gap.
     */
    fadeIn(duration = this.fadeDurationMs, startDelayMs = 150) {
        const el = this.getAudioEl();
        if (!el) return;

        this._cancelFade();
        this.isPlaying = true;

        this.fadeTimeoutId = setTimeout(() => {
            const playPromise = el.play();
            if (playPromise !== undefined) {
                playPromise.then(() => {
                    const startVolume = el.volume;
                    const startTime = performance.now();

                    const step = (now) => {
                        const elapsed = now - startTime;
                        const progress = Math.min(1, elapsed / duration);
                        
                        // Quad Ease In-Out algorithm for smooth volume ramping
                        const easeProgress = progress < 0.5 
                            ? 2 * progress * progress 
                            : 1 - Math.pow(-2 * progress + 2, 2) / 2;

                        el.volume = startVolume + (this.maxVolume - startVolume) * easeProgress;

                        if (progress < 1 && this.isPlaying) {
                            this.fadeAnimationId = requestAnimationFrame(step);
                        } else if (this.isPlaying) {
                            el.volume = this.maxVolume;
                        }
                    };

                    this.fadeAnimationId = requestAnimationFrame(step);
                }).catch(err => {
                    console.log('MP3 BGM play blocked or missing:', err);
                    this.isPlaying = false;
                });
            }
        }, startDelayMs);
    }

    /**
     * Seamlessly fade out audio volume before pausing.
     */
    fadeOut(duration = this.fadeDurationMs) {
        const el = this.getAudioEl();
        if (!el) return;

        this._cancelFade();
        this.isPlaying = false;

        const startVolume = el.volume;
        const startTime = performance.now();

        const step = (now) => {
            const elapsed = now - startTime;
            const progress = Math.min(1, elapsed / duration);
            
            // Quad Ease Out algorithm for smooth volume fading
            const easeProgress = 1 - Math.pow(1 - progress, 2);

            el.volume = Math.max(0, startVolume * (1 - easeProgress));

            if (progress < 1 && !this.isPlaying) {
                this.fadeAnimationId = requestAnimationFrame(step);
            } else if (!this.isPlaying) {
                el.volume = 0;
                el.pause();
            }
        };

        this.fadeAnimationId = requestAnimationFrame(step);
    }

    toggleBGM() {
        if (this.isPlaying) {
            this.fadeOut();
        } else {
            this.fadeIn();
        }

        const newState = this.isPlaying;
        localStorage.setItem('math2_bgm', newState ? 'on' : 'off');
        return newState;
    }

    play() {
        this.fadeIn(this.fadeDurationMs, 0);
    }

    pause() {
        this.fadeOut(this.fadeDurationMs);
    }
}
