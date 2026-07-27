import { DivisionEngine } from '../../resources/js/math2/engine.js';

let passed = 0;
let failed = 0;

function assert(condition, message) {
    if (condition) {
        console.log(`  ✓ ${message}`);
        passed++;
    } else {
        console.error(`  ⨯ FAIL: ${message}`);
        failed++;
    }
}

function assertEqual(actual, expected, message) {
    if (actual === expected) {
        console.log(`  ✓ ${message}`);
        passed++;
    } else {
        console.error(`  ⨯ FAIL: ${message} (Expected: ${expected}, Got: ${actual})`);
        failed++;
    }
}

console.log('\n===== RUNNING FRONTEND & UI/UX JAVASCRIPT TEST SUITE =====\n');

// -------------------------------------------------------------
// 1. Division Engine Tests
// -------------------------------------------------------------
console.log('▶ Testing DivisionEngine Core Math Logic:');

const engine1 = new DivisionEngine(24, 2);
assertEqual(engine1.dividend, 24, 'Dividend set correctly to 24');
assertEqual(engine1.divisor, 2, 'Divisor set correctly to 2');

const fullSol1 = engine1.generateFullSolution();
assertEqual(fullSol1.totalQuotient, 12, 'Full solution 24 ÷ 2 = 12 total quotient');
assertEqual(fullSol1.steps.length, 2, 'Full solution 24 ÷ 2 takes 2 steps');
assertEqual(fullSol1.remainder, 0, 'Full solution remainder is 0');

// Step Execution & Validations
const step1 = engine1.executeStep(10);
assert(step1.success, 'Executing step with multiplier 10 succeeds');
assertEqual(engine1.currentRemainder, 4, 'Remainder after 24 - (2*10) is 4');
assert(!step1.isFinished, 'Session is not finished after step 1');

const invalidStep = engine1.executeStep(5); // 2 * 5 = 10 > 4
assert(!invalidStep.success, 'Executing step exceeding remainder fails with error');

const invalidStepZero = engine1.executeStep(0);
assert(!invalidStepZero.success, 'Executing step with 0 multiplier fails');

const step2 = engine1.executeStep(2);
assert(step2.success, 'Executing step with multiplier 2 succeeds');
assert(step2.isFinished, 'Session is marked finished when remainder reaches 0');
assertEqual(step2.totalQuotient, 12, 'Total quotient equals 12');

// Hint Generation & Score Calculation
const engineHint = new DivisionEngine(100, 4);
const hintMsg = engineHint.getHint();
assert(hintMsg.includes('Coba gunakan pengali'), 'Hint message generates valid multiplier suggestion');

const engineSingle = new DivisionEngine(20, 4);
engineSingle.executeStep(5);
const scoreFull = engineSingle.calculateScore(0, 6);
assertEqual(scoreFull, 100, 'Score is 100 if completed in optimal 1 step <= 15s without hints');

const scoreOverTime = engineSingle.calculateScore(0, 26);
assertEqual(scoreOverTime, 98, 'Score is 98 if duration is 26s (gentle learning-friendly decay)');

// -------------------------------------------------------------
// 2. DOM Visualizer & UI Component Tests (Simulated DOM)
// -------------------------------------------------------------
console.log('\n▶ Testing Visualizer & UI Component State Machine:');

class MockClassList {
    constructor(...initial) {
        this.classes = new Set(initial);
    }
    add(...names) {
        names.forEach(n => this.classes.add(n));
    }
    remove(...names) {
        names.forEach(n => this.classes.delete(n));
    }
    contains(name) {
        return this.classes.has(name);
    }
}

class MockElement {
    constructor(id, tagName = 'div') {
        this.id = id;
        this.tagName = tagName;
        this.classList = new MockClassList('hidden', 'pointer-events-none');
        this.children = [];
        this.innerHTML = '';
        this.textContent = '';
        this.style = {};
        this.clientWidth = 1024;
        this.clientHeight = 768;
        this.getContext = () => new Proxy({}, {
            get: (target, prop) => () => {}
        });
    }

    appendChild(child) {
        this.children.push(child);
        return child;
    }

    removeChild(child) {
        const idx = this.children.indexOf(child);
        if (idx >= 0) this.children.splice(idx, 1);
        return child;
    }

    contains(node) {
        return true;
    }

    remove() {
        this.isRemoved = true;
    }
}

// Setup global mock DOM environment
const elements = {
    victoryOverlay: new MockElement('victoryOverlay'),
    summaryEq: new MockElement('summaryEq'),
    boardDividend: new MockElement('boardDividend'),
    boardDivisor: new MockElement('boardDivisor'),
    interactiveStepsList: new MockElement('interactiveStepsList'),
    explanationList: new MockElement('explanationList'),
};

const mockBody = new MockElement('body');
const mockDocElement = new MockElement('documentElement');

global.document = {
    body: mockBody,
    documentElement: mockDocElement,
    getElementById: (id) => elements[id] || null,
    createElement: (tag) => {
        const el = new MockElement('', tag);
        let _id = '';
        Object.defineProperty(el, 'id', {
            get() { return _id; },
            set(v) { _id = v; if (v) elements[v] = el; }
        });
        return el;
    },
    querySelector: () => null,
};
global.window = {
    innerWidth: 1024,
    innerHeight: 768,
    requestAnimationFrame: (cb) => cb(),
    setTimeout: (cb, ms) => cb(),
    addEventListener: () => {},
    removeEventListener: () => {},
};
global.addEventListener = global.window.addEventListener;
global.removeEventListener = global.window.removeEventListener;
global.requestAnimationFrame = global.window.requestAnimationFrame;
global.setTimeout = global.window.setTimeout;

// Import Visualizer & test UI interactions
import('../../resources/js/math2/visualizer.js').then(module => {
    const Visualizer = module.DivisionVisualizer;
    const viz = new Visualizer();

    // Test Victory Modal UI Toggling
    viz.showVictory(24, 2, 12);
    assert(!elements.victoryOverlay.classList.contains('hidden'), 'showVictory removes "hidden" class from victoryOverlay');
    assert(elements.victoryOverlay.classList.contains('pointer-events-auto'), 'showVictory adds "pointer-events-auto" class for UI clickability');
    assert(!elements.victoryOverlay.classList.contains('pointer-events-none'), 'showVictory removes "pointer-events-none" class');

    viz.hideVictory();
    assert(elements.victoryOverlay.classList.contains('hidden'), 'hideVictory adds "hidden" class');
    assert(elements.victoryOverlay.classList.contains('pointer-events-none'), 'hideVictory restores "pointer-events-none" class');

    // Test Toast Notification UI Rendering
    window.showMath2Toast('🎉 Test Toast UI Notification Success', 'success');
    const toastContainer = elements['math2ToastContainer'] || document.body.children[0];
    assert(toastContainer !== undefined, 'showMath2Toast creates floating Toast Container in DOM');
    assert(toastContainer.children.length > 0, 'Toast notification element appended to container');

    // Test Toast Notification Error State
    window.showMath2Toast('⚠️ Test Toast UI Notification Error', 'error');
    assertEqual(toastContainer.children.length, 3, 'Toast notification handles multiple stacked alerts');

    console.log('\n===== FRONTEND & UI/UX TEST RESULT =====');
    console.log(`Passed: ${passed} | Failed: ${failed}`);

    if (failed > 0) {
        process.exit(1);
    } else {
        process.exit(0);
    }
}).catch(err => {
    console.error('Error importing visualizer:', err);
    process.exit(1);
});
