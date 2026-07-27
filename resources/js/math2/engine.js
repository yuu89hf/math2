/**
 * Division Engine Class (Math2 Core)
 */
export class DivisionEngine {
    constructor(dividend = 24, divisor = 2) {
        this.reset(dividend, divisor);
    }

    reset(dividend, divisor) {
        this.dividend = parseInt(dividend, 10);
        this.divisor = parseInt(divisor, 10);
        this.currentRemainder = this.dividend;
        this.steps = [];
        this.quotientParts = [];
        this.isFinished = false;
    }

    executeStep(multiplier) {
        multiplier = parseInt(multiplier, 10);

        if (isNaN(multiplier) || multiplier <= 0) {
            return {
                success: false,
                message: 'Pengali harus berupa angka bulat positif lebih dari 0!'
            };
        }

        const product = this.divisor * multiplier;

        if (product > this.currentRemainder) {
            return {
                success: false,
                message: `Hasil ${this.divisor} × ${multiplier} = ${product} melebihi sisa saat ini (${this.currentRemainder})!`
            };
        }

        const oldRemainder = this.currentRemainder;
        const newRemainder = oldRemainder - product;

        this.quotientParts.push(multiplier);
        this.currentRemainder = newRemainder;

        const stepObj = {
            stepIndex: this.steps.length + 1,
            multiplier,
            product,
            oldRemainder,
            newRemainder,
            explanation: `Perkalian: ${this.divisor} × ${multiplier} = ${product}. Pengurangan: ${oldRemainder} − ${product} = ${newRemainder}`
        };

        this.steps.push(stepObj);

        if (this.currentRemainder === 0) {
            this.isFinished = true;
        }

        return {
            success: true,
            step: stepObj,
            isFinished: this.isFinished,
            totalQuotient: this.getTotalQuotient()
        };
    }

    getTotalQuotient() {
        return this.quotientParts.reduce((acc, val) => acc + val, 0);
    }

    generateFullSolution() {
        const solutionEngine = new DivisionEngine(this.dividend, this.divisor);
        const generatedSteps = [];

        let rem = solutionEngine.dividend;
        let div = solutionEngine.divisor;

        while (rem >= div) {
            let multiplier = 1;
            let placePower = 1;

            while (div * placePower * 10 <= rem) {
                placePower *= 10;
            }

            const friendlyMultipliers = [10, 5, 4, 3, 2, 1].map(digit => digit * placePower);
            
            for (let candidate of friendlyMultipliers) {
                if (div * candidate <= rem) {
                    multiplier = candidate;
                    break;
                }
            }

            if (div * multiplier > rem) {
                for (let d = 9; d >= 1; d--) {
                    if (div * d <= rem) {
                        multiplier = d;
                        break;
                    }
                }
            }

            if (div * multiplier > rem) {
                break; // Cannot reduce remainder further
            }

            const stepRes = solutionEngine.executeStep(multiplier);
            if (!stepRes.success) {
                break;
            }

            generatedSteps.push(stepRes.step);
            rem = solutionEngine.currentRemainder;
        }

        return {
            totalQuotient: solutionEngine.getTotalQuotient(),
            steps: generatedSteps,
            remainder: solutionEngine.currentRemainder
        };
    }

    getHint() {
        if (this.isFinished) return 'Pembagian sudah selesai!';

        let rem = this.currentRemainder;
        let div = this.divisor;

        let placePower = 1;
        while (div * placePower * 10 <= rem) {
            placePower *= 10;
        }

        let suggestedMultiplier = 1;
        for (let d = 9; d >= 1; d--) {
            if (div * (d * placePower) <= rem) {
                suggestedMultiplier = d * placePower;
                break;
            }
        }

        return `Coba gunakan pengali ${suggestedMultiplier} (${div} × ${suggestedMultiplier} = ${div * suggestedMultiplier}).`;
    }

    calculateScore(hintsUsed = 0, durationSeconds = 0) {
        const actualSteps = this.steps.length || 1;
        let optimalSteps = 1;
        try {
            const fullSol = this.generateFullSolution();
            if (fullSol && fullSol.steps && fullSol.steps.length > 0) {
                optimalSteps = fullSol.steps.length;
            }
        } catch (e) {
            optimalSteps = 1;
        }

        // Formula Ramah Belajar (Pedagogical Non-Overkill Model):
        // 1. Base Score Penyelesaian Benar = 70 Poin
        let score = 70;

        // 2. Bonus Kemandirian / Tanpa Hint = Max 15 Poin (-3 per hint)
        const hintBonus = Math.max(0, 15 - (hintsUsed * 3));
        score += hintBonus;

        // 3. Bonus Waktu Santai (Target: 15s per langkah) = Max 15 Poin (-1 per 5s berlebih)
        const targetTime = optimalSteps * 15;
        if (durationSeconds <= targetTime) {
            score += 15;
        } else {
            const extraTime = durationSeconds - targetTime;
            const timePenalty = Math.min(10, Math.floor(extraTime / 5));
            score += Math.max(5, 15 - timePenalty);
        }

        // 4. Penalti Langkah Ekstra Ramah Belajar: Hanya -1 poin per langkah ekstra (Max penalti -5)
        const extraSteps = Math.max(0, actualSteps - optimalSteps);
        const stepPenalty = Math.min(5, extraSteps * 1);
        score -= stepPenalty;

        return Math.max(0, Math.min(100, Math.round(score)));
    }
}

export default DivisionEngine;
