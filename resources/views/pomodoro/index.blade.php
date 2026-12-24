@extends('layouts.app')
@section('title', 'Pomodoro Timer')

@section('content')

<h2 style="font-weight:700; margin-bottom:25px;">
    ⏱️ Pomodoro Timer
</h2>

<div class="row g-4">

    {{-- ===== TIMER CARD ===== --}}
    <div class="col-lg-6">
        <div class="card p-4 text-center">

            {{-- Mode Tabs --}}
            <div class="d-flex gap-2 justify-content-center mb-4">
                <button class="mode-btn active" id="btn-work" onclick="setMode('work')">
                    🔴 Work (25 min)
                </button>
                <button class="mode-btn" id="btn-short" onclick="setMode('short')">
                    🟢 Short Break (5 min)
                </button>
                <button class="mode-btn" id="btn-long" onclick="setMode('long')">
                    🔵 Long Break (15 min)
                </button>
            </div>

            {{-- Subject Select --}}
            <div class="mb-4">
                <select id="matiere-select" class="form-select" style="max-width:250px; margin:0 auto;">
                    <option value="">📚 Select subject...</option>
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->nom }}" style="color:{{ $matiere->couleur }}">
                            {{ $matiere->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Timer Circle --}}
            <div style="position:relative; width:220px; height:220px; margin:0 auto 30px;">

                {{-- SVG Circle --}}
                <svg viewBox="0 0 220 220" style="width:220px; height:220px; transform:rotate(-90deg);">
                    {{-- Background circle --}}
                    <circle cx="110" cy="110" r="95"
                            fill="none" stroke="#F1F5F9" stroke-width="12"/>
                    {{-- Progress circle --}}
                    <circle id="progress-circle"
                            cx="110" cy="110" r="95"
                            fill="none" stroke="#2563EB" stroke-width="12"
                            stroke-linecap="round"
                            stroke-dasharray="597"
                            stroke-dashoffset="0"
                            style="transition: stroke-dashoffset 1s linear;"/>
                </svg>

                {{-- Timer Text --}}
                <div style="position:absolute; top:50%; left:50%;
                            transform:translate(-50%,-50%); text-align:center;">
                    <div id="timer-display"
                         style="font-size:52px; font-weight:800; color:#0F172A; line-height:1;">
                        25:00
                    </div>
                    <div id="mode-label"
                         style="font-size:14px; color:#94A3B8; margin-top:5px;">
                        Work Time
                    </div>
                    <div id="subject-label"
                         style="font-size:13px; color:#2563EB; font-weight:600; margin-top:3px;">
                        &nbsp;
                    </div>
                </div>
            </div>

            {{-- Session Counter --}}
            <div class="mb-4">
                <span style="color:#6b7280; font-size:14px;">
                    Session <strong id="session-count">1</strong> / 4
                </span>
                <div class="d-flex gap-2 justify-content-center mt-2">
                    @for($i = 1; $i <= 4; $i++)
                        <div class="session-dot" id="dot-{{ $i }}"
                             style="width:12px; height:12px; border-radius:50%;
                                    background:{{ $i == 1 ? '#2563EB' : '#E2E8F0' }};
                                    transition:background 0.3s;">
                        </div>
                    @endfor
                </div>
            </div>

            {{-- Control Buttons --}}
            <div class="d-flex gap-3 justify-content-center">
                <button onclick="resetTimer()"
                        style="width:50px; height:50px; border-radius:50%;
                               border:2px solid #E2E8F0; background:white;
                               color:#6b7280; font-size:18px; cursor:pointer;">
                    <i class="fas fa-undo"></i>
                </button>

                <button id="start-btn" onclick="toggleTimer()"
                        style="width:70px; height:70px; border-radius:50%;
                               border:none;
                               background:linear-gradient(135deg,#2563EB,#27AE60);
                               color:white; font-size:24px; cursor:pointer;
                               box-shadow:0 4px 15px rgba(37,99,235,0.4);">
                    <i class="fas fa-play" id="start-icon"></i>
                </button>

                <button onclick="skipSession()"
                        style="width:50px; height:50px; border-radius:50%;
                               border:2px solid #E2E8F0; background:white;
                               color:#6b7280; font-size:18px; cursor:pointer;">
                    <i class="fas fa-forward"></i>
                </button>
            </div>

        </div>
    </div>

    {{-- ===== INFO CARD ===== --}}
    <div class="col-lg-6">

        {{-- Stats --}}
        <div class="card p-4 mb-4">
            <h6 style="font-weight:600; margin-bottom:15px;">
                📊 Today's Stats
            </h6>
            <div class="row g-3">
                <div class="col-6">
                    <div style="background:#EFF6FF; border-radius:12px; padding:15px; text-align:center;">
                        <div id="completed-sessions"
                             style="font-size:32px; font-weight:800; color:#2563EB;">0</div>
                        <div style="font-size:13px; color:#6b7280;">Sessions Done</div>
                    </div>
                </div>
                <div class="col-6">
                    <div style="background:#F0FDF4; border-radius:12px; padding:15px; text-align:center;">
                        <div id="total-minutes"
                             style="font-size:32px; font-weight:800; color:#27AE60;">0</div>
                        <div style="font-size:13px; color:#6b7280;">Minutes Studied</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- How it works --}}
        <div class="card p-4 mb-4">
            <h6 style="font-weight:600; margin-bottom:15px;">
                💡 How Pomodoro Works
            </h6>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:36px; height:36px; background:#FEE2E2;
                                border-radius:8px; display:flex; align-items:center;
                                justify-content:center; font-size:16px; flex-shrink:0;">🔴</div>
                    <div>
                        <div style="font-weight:600; font-size:14px;">Work — 25 minutes</div>
                        <div style="color:#6b7280; font-size:13px;">Focus on your subject</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div style="width:36px; height:36px; background:#DCFCE7;
                                border-radius:8px; display:flex; align-items:center;
                                justify-content:center; font-size:16px; flex-shrink:0;">🟢</div>
                    <div>
                        <div style="font-weight:600; font-size:14px;">Short Break — 5 minutes</div>
                        <div style="color:#6b7280; font-size:13px;">Rest your brain</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div style="width:36px; height:36px; background:#DBEAFE;
                                border-radius:8px; display:flex; align-items:center;
                                justify-content:center; font-size:16px; flex-shrink:0;">🔵</div>
                    <div>
                        <div style="font-weight:600; font-size:14px;">Long Break — 15 minutes</div>
                        <div style="color:#6b7280; font-size:13px;">After 4 sessions</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tips --}}
        <div class="card p-4"
             style="background:linear-gradient(135deg,#EFF6FF,#F0FDF4); border:none;">
            <h6 style="font-weight:600; margin-bottom:10px;">🧘 Tips</h6>
            <ul style="color:#6b7280; font-size:14px; padding-left:18px; margin:0;">
                <li>Put your phone away during work sessions</li>
                <li>Take real breaks — don't study!</li>
                <li>Stay hydrated 💧</li>
                <li>After 4 sessions, take a longer break</li>
            </ul>
        </div>

    </div>
</div>

@endsection

@section('styles')
<style>
    .mode-btn {
        padding: 8px 14px;
        border-radius: 20px;
        border: 2px solid #E2E8F0;
        background: white;
        color: #6b7280;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }
    .mode-btn.active {
        border-color: #2563EB;
        background: #EFF6FF;
        color: #2563EB;
    }
    .mode-btn:hover { border-color: #2563EB; color: #2563EB; }
</style>
@endsection

@section('scripts')
<script>
    // ===== VARIABLES =====
    let timer = null;
    let timeLeft = 25 * 60;   // secondes
    let totalTime = 25 * 60;
    let isRunning = false;
    let currentMode = 'work';
    let sessionCount = 1;
    let completedSessions = 0;
    let totalMinutes = 0;

    const MODES = {
        work:  { time: 25 * 60, label: 'Work Time',   color: '#2563EB', stroke: '#2563EB' },
        short: { time:  5 * 60, label: 'Short Break', color: '#27AE60', stroke: '#27AE60' },
        long:  { time: 15 * 60, label: 'Long Break',  color: '#3B82F6', stroke: '#3B82F6' },
    };

    // ===== SET MODE =====
    function setMode(mode) {
        currentMode = mode;
        isRunning = false;
        clearInterval(timer);

        // Update UI
        document.querySelectorAll('.mode-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('btn-' + mode).classList.add('active');
        document.getElementById('start-icon').className = 'fas fa-play';

        // Set time
        timeLeft = MODES[mode].time;
        totalTime = MODES[mode].time;

        // Update display
        updateDisplay();
        document.getElementById('mode-label').textContent = MODES[mode].label;
        document.getElementById('progress-circle').style.stroke = MODES[mode].stroke;
        updateCircle();
    }

    // ===== TOGGLE TIMER =====
    function toggleTimer() {
        if (isRunning) {
            // Pause
            clearInterval(timer);
            isRunning = false;
            document.getElementById('start-icon').className = 'fas fa-play';
        } else {
            // Start
            isRunning = true;
            document.getElementById('start-icon').className = 'fas fa-pause';

            // Update subject label
            const sel = document.getElementById('matiere-select');
            const subject = sel.options[sel.selectedIndex].text;
            document.getElementById('subject-label').textContent =
                sel.value ? '📚 ' + subject : '';

            timer = setInterval(() => {
                timeLeft--;
                updateDisplay();
                updateCircle();

                if (timeLeft <= 0) {
                    clearInterval(timer);
                    isRunning = false;
                    onSessionComplete();
                }
            }, 1000);
        }
    }

    // ===== RESET =====
    function resetTimer() {
        clearInterval(timer);
        isRunning = false;
        timeLeft = totalTime;
        document.getElementById('start-icon').className = 'fas fa-play';
        updateDisplay();
        updateCircle();
    }

    // ===== SKIP =====
    function skipSession() {
        clearInterval(timer);
        isRunning = false;
        timeLeft = 0;
        onSessionComplete();
    }

    // ===== SESSION COMPLETE =====
    function onSessionComplete() {
        document.getElementById('start-icon').className = 'fas fa-play';

        if (currentMode === 'work') {
            // Count completed work session
            completedSessions++;
            totalMinutes += 25;
            document.getElementById('completed-sessions').textContent = completedSessions;
            document.getElementById('total-minutes').textContent = totalMinutes;

            // Update dots
            if (sessionCount <= 4) {
                const dot = document.getElementById('dot-' + sessionCount);
                if (dot) dot.style.background = '#27AE60';
            }

            // Notification
            playSound();
            alert('🎉 Work session done! Time for a break!');

            // Auto switch to break
            if (sessionCount % 4 === 0) {
                sessionCount = 1;
                // Reset dots
                for (let i = 1; i <= 4; i++) {
                    document.getElementById('dot-' + i).style.background = '#E2E8F0';
                }
                setMode('long');
            } else {
                sessionCount++;
                document.getElementById('session-count').textContent = sessionCount;
                setMode('short');
            }
        } else {
            // Break done → back to work
            playSound();
            alert('⏰ Break over! Time to work!');
            setMode('work');
        }
    }

    // ===== UPDATE DISPLAY =====
    function updateDisplay() {
        const mins = Math.floor(timeLeft / 60);
        const secs = timeLeft % 60;
        document.getElementById('timer-display').textContent =
            String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
    }

    // ===== UPDATE CIRCLE =====
    function updateCircle() {
        const circumference = 2 * Math.PI * 95; // r=95
        const progress = timeLeft / totalTime;
        const offset = circumference * (1 - progress);
        document.getElementById('progress-circle').style.strokeDasharray = circumference;
        document.getElementById('progress-circle').style.strokeDashoffset = offset;
    }

    // ===== SOUND =====
    function playSound() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            osc.connect(ctx.destination);
            osc.frequency.setValueAtTime(880, ctx.currentTime);
            osc.start();
            osc.stop(ctx.currentTime + 0.5);
        } catch(e) {}
    }

    // ===== INIT =====
    updateDisplay();
    updateCircle();
</script>
@endsection