@extends('layouts.app')

@section('title', 'Study Timer - Pomodoro Technique for Focus | UtilityKit')
@section('meta_description', 'Pomodoro timer for studying. 25-minute focus sessions with 5-minute breaks. Track your study sessions and improve productivity.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Student Tools', 'url' => url('/student-tools')],
        ['label' => 'Study Timer']
    ]" />
    
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">⏱️ Study Timer (Pomodoro)</h1>
        <p class="text-lg text-gray-600 dark:text-slate-400">
            Boost your focus with the Pomodoro Technique. 25 minutes of focused work, 5 minutes of rest.
        </p>
    </div>
    
    <!-- Timer Display -->
    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:bg-slate-800 border-2 border-indigo-300 dark:border-indigo-700 rounded-lg p-8 mb-8 text-center">
        <div id="sessionType" class="text-xl font-semibold text-gray-700 dark:text-slate-300 mb-4">
            Focus Session
        </div>
        <div id="timerDisplay" class="text-8xl font-bold text-indigo-600 dark:text-indigo-400 mb-6 font-mono">
            25:00
        </div>
        <div class="flex justify-center gap-4 mb-4">
            <button id="startBtn" onclick="startTimer()" 
                    class="px-8 py-3 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all shadow-md">
                ▶ Start
            </button>
            <button id="pauseBtn" onclick="pauseTimer()" disabled
                    class="px-8 py-3 bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 text-white font-semibold rounded-lg transition-all shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
                ⏸ Pause
            </button>
            <button id="resetBtn" onclick="resetTimer()"
                    class="px-8 py-3 bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white font-semibold rounded-lg transition-all shadow-md">
                ⏹ Reset
            </button>
        </div>
        <div id="sessionInfo" class="text-sm text-gray-600 dark:text-slate-400">
            Session 1 of 4
        </div>
    </div>
    
    <!-- Timer Settings -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Timer Settings</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Focus Duration (minutes)
                </label>
                <input type="number" id="focusDuration" value="25" min="1" max="60"
                       onchange="updateSettings()"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Short Break (minutes)
                </label>
                <input type="number" id="shortBreak" value="5" min="1" max="30"
                       onchange="updateSettings()"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                    Long Break (minutes)
                </label>
                <input type="number" id="longBreak" value="15" min="1" max="60"
                       onchange="updateSettings()"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-dark-border rounded-lg bg-white dark:bg-slate-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>
        <div class="mt-4 flex items-center gap-2">
            <input type="checkbox" id="autoStart" class="w-4 h-4 text-indigo-600 rounded">
            <label for="autoStart" class="text-sm text-gray-700 dark:text-slate-300">
                Auto-start next session
            </label>
        </div>
    </div>
    
    <!-- Session Statistics -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Today's Progress</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg">
                <div id="completedSessions" class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Completed</div>
            </div>
            <div class="text-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                <div id="totalFocusTime" class="text-3xl font-bold text-green-600 dark:text-green-400">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Minutes</div>
            </div>
            <div class="text-center p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                <div id="currentStreak" class="text-3xl font-bold text-purple-600 dark:text-purple-400">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Streak</div>
            </div>
            <div class="text-center p-4 bg-orange-50 dark:bg-orange-900/20 rounded-lg">
                <div id="totalBreaks" class="text-3xl font-bold text-orange-600 dark:text-orange-400">0</div>
                <div class="text-sm text-gray-600 dark:text-slate-400 mt-1">Breaks</div>
            </div>
        </div>
    </div>
    
    <!-- How to Use Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">How to Use</h2>
        <ol class="space-y-3 text-gray-700 dark:text-slate-300">
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                <span>Adjust timer settings if needed (default: 25min focus, 5min break)</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                <span>Click "Start" to begin your first focus session</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                <span>Focus completely on your task until the timer rings</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                <span>Take a 5-minute break after each focus session</span>
            </li>
            <li class="flex gap-3">
                <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                <span>After 4 focus sessions, take a longer 15-minute break</span>
            </li>
        </ol>
    </div>
    
    <!-- FAQ Section -->
    <div class="bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg shadow-sm p-6 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
        <div class="space-y-4" x-data="{ openFaq: null }">
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 1 ? null : 1" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What is the Pomodoro Technique?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 1" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The Pomodoro Technique is a time management method that uses 25-minute focused work intervals (pomodoros) separated by short breaks. After 4 pomodoros, you take a longer break. This helps maintain focus and prevents burnout.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 2 ? null : 2" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Can I change the timer duration?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 2" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Yes! While 25/5/15 minutes is the classic Pomodoro timing, you can adjust all durations in the settings. Some people prefer 50/10 minute sessions, or 15/3 for shorter tasks.
                </div>
            </div>
            <div class="border-b border-gray-200 dark:border-dark-border pb-4">
                <button @click="openFaq = openFaq === 3 ? null : 3" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">What should I do during breaks?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 3" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    Stand up, stretch, grab water, or do light exercise. Avoid screens and work-related activities. The goal is to rest your mind and body before the next focus session.
                </div>
            </div>
            <div class="pb-4">
                <button @click="openFaq = openFaq === 4 ? null : 4" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium text-gray-900 dark:text-white">Does this work if I close the browser?</span>
                    <svg class="w-5 h-5 text-gray-500 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openFaq === 4" x-collapse class="mt-2 text-gray-600 dark:text-slate-400 text-sm">
                    The timer will stop if you close the browser tab. Keep the tab open during your study sessions. Your session statistics are saved in your browser's local storage.
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Tools -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Related Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-tool-card 
                title="CGPA Calculator"
                description="Calculate your CGPA"
                icon="📊"
                href="{{ url('/student-tools/cgpa-calculator') }}"
            />
            <x-tool-card 
                title="Attendance Calculator"
                description="Track your attendance"
                icon="✅"
                href="{{ url('/student-tools/attendance-calculator') }}"
            />
            <x-tool-card 
                title="Days Calculator"
                description="Days between dates"
                icon="📅"
                href="{{ url('/student-tools/days-calculator') }}"
            />
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let timeLeft = 25 * 60; // 25 minutes in seconds
let totalTime = 25 * 60;
let timerInterval = null;
let isRunning = false;
let sessionCount = 0;
let currentSession = 1;
let isBreak = false;

// Statistics
let completedSessions = parseInt(localStorage.getItem('completedSessions') || '0');
let totalFocusMinutes = parseInt(localStorage.getItem('totalFocusMinutes') || '0');
let currentStreak = parseInt(localStorage.getItem('currentStreak') || '0');
let totalBreaks = parseInt(localStorage.getItem('totalBreaks') || '0');

function updateDisplay() {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    document.getElementById('timerDisplay').textContent = 
        `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    
    // Update page title
    document.title = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')} - ${isBreak ? 'Break' : 'Focus'} | Study Timer`;
}

function updateSessionInfo() {
    const sessionType = isBreak ? 
        (currentSession % 4 === 0 ? 'Long Break' : 'Short Break') : 
        'Focus Session';
    document.getElementById('sessionType').textContent = sessionType;
    document.getElementById('sessionInfo').textContent = 
        isBreak ? 'Take a break!' : `Session ${currentSession} of 4`;
}

function startTimer() {
    if (isRunning) return;
    
    isRunning = true;
    document.getElementById('startBtn').disabled = true;
    document.getElementById('pauseBtn').disabled = false;
    
    timerInterval = setInterval(() => {
        timeLeft--;
        updateDisplay();
        
        if (timeLeft <= 0) {
            completeSession();
        }
    }, 1000);
}

function pauseTimer() {
    isRunning = false;
    clearInterval(timerInterval);
    document.getElementById('startBtn').disabled = false;
    document.getElementById('pauseBtn').disabled = true;
}

function resetTimer() {
    pauseTimer();
    const focusDuration = parseInt(document.getElementById('focusDuration').value);
    timeLeft = focusDuration * 60;
    totalTime = focusDuration * 60;
    isBreak = false;
    currentSession = 1;
    updateDisplay();
    updateSessionInfo();
    document.title = 'Study Timer - Pomodoro Technique | UtilityKit';
}

function completeSession() {
    pauseTimer();
    playSound();
    
    if (!isBreak) {
        // Focus session completed
        completedSessions++;
        totalFocusMinutes += Math.floor(totalTime / 60);
        currentStreak++;
        sessionCount++;
        
        // Save to localStorage
        localStorage.setItem('completedSessions', completedSessions);
        localStorage.setItem('totalFocusMinutes', totalFocusMinutes);
        localStorage.setItem('currentStreak', currentStreak);
        
        updateStats();
        
        // Start break
        isBreak = true;
        currentSession++;
        if (currentSession > 4) currentSession = 1;
        
        const breakDuration = sessionCount % 4 === 0 ? 
            parseInt(document.getElementById('longBreak').value) : 
            parseInt(document.getElementById('shortBreak').value);
        
        timeLeft = breakDuration * 60;
        totalTime = breakDuration * 60;
        
    } else {
        // Break completed
        totalBreaks++;
        localStorage.setItem('totalBreaks', totalBreaks);
        updateStats();
        
        // Start focus session
        isBreak = false;
        const focusDuration = parseInt(document.getElementById('focusDuration').value);
        timeLeft = focusDuration * 60;
        totalTime = focusDuration * 60;
    }
    
    updateDisplay();
    updateSessionInfo();
    
    // Auto-start if enabled
    if (document.getElementById('autoStart').checked) {
        setTimeout(() => startTimer(), 1000);
    }
}

function playSound() {
    // Create a simple beep sound
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();
    
    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);
    
    oscillator.frequency.value = 800;
    oscillator.type = 'sine';
    
    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
    
    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + 0.5);
}

function updateSettings() {
    if (!isRunning) {
        const focusDuration = parseInt(document.getElementById('focusDuration').value);
        timeLeft = focusDuration * 60;
        totalTime = focusDuration * 60;
        updateDisplay();
    }
}

function updateStats() {
    document.getElementById('completedSessions').textContent = completedSessions;
    document.getElementById('totalFocusTime').textContent = totalFocusMinutes;
    document.getElementById('currentStreak').textContent = currentStreak;
    document.getElementById('totalBreaks').textContent = totalBreaks;
}

// Initialize on load
window.addEventListener('load', () => {
    updateDisplay();
    updateSessionInfo();
    updateStats();
});

// Reset daily stats at midnight
const now = new Date();
const lastReset = localStorage.getItem('lastReset');
if (!lastReset || new Date(lastReset).getDate() !== now.getDate()) {
    localStorage.setItem('completedSessions', '0');
    localStorage.setItem('totalFocusMinutes', '0');
    localStorage.setItem('currentStreak', '0');
    localStorage.setItem('totalBreaks', '0');
    localStorage.setItem('lastReset', now.toISOString());
    completedSessions = 0;
    totalFocusMinutes = 0;
    currentStreak = 0;
    totalBreaks = 0;
}
</script>
@endpush
