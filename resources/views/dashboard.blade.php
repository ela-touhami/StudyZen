@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- Stats Cards --}}
<div class="row g-4 mb-4">

    {{-- Total Progress --}}
    <div class="col-md-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span style="color:#6b7280; font-size:14px;">Total Progress</span>
                <i class="fas fa-chart-line" style="color:#2563EB;"></i>
            </div>
            <div style="position:relative; width:80px; height:80px; margin:0 auto;">
                <svg viewBox="0 0 36 36" style="width:80px; height:80px; transform:rotate(-90deg)">
                    <circle cx="18" cy="18" r="15.9"
                            fill="none" stroke="#f3f4f6" stroke-width="3"/>
                    <circle cx="18" cy="18" r="15.9"
                            fill="none" stroke="#2563EB" stroke-width="3"
                            stroke-dasharray="{{ $progressionGlobale }}, 100"
                            stroke-linecap="round"/>
                </svg>
                <div style="position:absolute; top:50%; left:50%;
                            transform:translate(-50%,-50%);
                            font-weight:700; font-size:16px;">
                    {{ $progressionGlobale }}%
                </div>
            </div>
        </div>
    </div>

    {{-- Hours Studied --}}
    <div class="col-md-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span style="color:#6b7280; font-size:14px;">Hours Studied</span>
                <i class="fas fa-clock" style="color:#27AE60;"></i>
            </div>
            <h2 style="font-weight:700; margin:0;">
                {{ $matieres->sum('heures_necessaires') }}h
            </h2>
            <small style="color:#6b7280;">Total planned</small>
        </div>
    </div>

    {{-- Sessions Done --}}
    <div class="col-md-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span style="color:#6b7280; font-size:14px;">Subjects</span>
                <i class="fas fa-book" style="color:#F39C12;"></i>
            </div>
            <h2 style="font-weight:700; margin:0;">
                {{ $matieres->count() }}
            </h2>
            <small style="color:#6b7280;">Total subjects</small>
        </div>
    </div>

    {{-- Next Exam --}}
    <div class="col-md-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span style="color:#6b7280; font-size:14px;">Next Exam</span>
                <i class="fas fa-calendar" style="color:#E74C3C;"></i>
            </div>
            <h2 style="font-weight:700; margin:0;">
                {{ $joursAvantExamen ?? '—' }}
            </h2>
            <small style="color:#6b7280;">Days left</small>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Subjects Progress --}}
    <div class="col-lg-7">
        <div class="card p-4">
            <h5 style="font-weight:600; margin-bottom:20px;">Subjects Progress</h5>
            @if($matieres->isEmpty())
                <div class="text-center py-4">
                    <p style="color:#6b7280;">No subjects yet!</p>
                    <a href="{{ route('matieres.create') }}" class="btn btn-primary btn-sm">
                        Add Subject
                    </a>
                </div>
            @else
                @foreach($matieres as $matiere)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-weight:500;">{{ $matiere->nom }}</span>
                        <span style="color:{{ $matiere->couleur }}; font-weight:600;">
                            {{ $matiere->progression }}%
                        </span>
                    </div>
                    <div style="background:#f3f4f6; border-radius:10px; height:8px;">
                        <div style="
                            width:{{ $matiere->progression }}%;
                            height:8px;
                            background:{{ $matiere->couleur }};
                            border-radius:10px;">
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Upcoming Exams --}}
    <div class="col-lg-5">
        <div class="card p-4">
            <h5 style="font-weight:600; margin-bottom:20px;">Upcoming Exams</h5>
            @if($examens->isEmpty())
                <div class="text-center py-4">
                    <p style="color:#6b7280;">No exams scheduled!</p>
                    <a href="{{ route('examens.create') }}" class="btn btn-primary btn-sm">
                        Add Exam
                    </a>
                </div>
            @else
                @foreach($examens as $examen)
                @php
                    $jours = now()->diffInDays($examen->date_examen, false);
                    $badgeClass = $jours <= 5 ? 'badge-urgent' : ($jours <= 10 ? 'badge-normal' : 'badge-calm');
                @endphp
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div style="font-weight:500;">{{ $examen->titre }}</div>
                        <small style="color:#6b7280;">{{ $examen->matiere->nom }}</small>
                    </div>
                    <span class="{{ $badgeClass }}">{{ $jours }} days left</span>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

@endsection