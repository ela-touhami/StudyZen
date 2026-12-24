@extends('layouts.app')

@section('title', 'My Exams')

@section('content')

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-1">My Exams</h2>
            <p class="text-muted mb-0">{{ $examens->count() }} exam(s) scheduled</p>
        </div>
        <a href="{{ route('examens.create') }}" class="btn btn-primary px-4 fw-semibold">
            <i class="fas fa-plus me-2"></i> Add Exam
        </a>
    </div>

    <div class="row g-4">

        <!-- Cards des examens -->
        <div class="col-lg-8">

            @if($examens->isEmpty())
                <div class="text-center py-5 border rounded-4 bg-light">
                    <div style="font-size:60px;">📅</div>
                    <h5 class="mt-3 text-muted">No exams yet!</h5>
                    <a href="{{ route('examens.create') }}" class="btn btn-primary mt-2">
                        Add Exam
                    </a>
                </div>

            @else
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    @foreach($examens as $examen)
                    @php
                        $jours = now()->diffInDays($examen->date_examen, false);

                        if ($jours <= 0) {
                            $badgeClass = 'bg-danger';
                            $badgeText  = 'Today!';
                            $barColor   = '#E74C3C';
                        } elseif ($jours <= 5) {
                            $badgeClass = 'bg-danger';
                            $badgeText  = $jours . ' days';
                            $barColor   = '#E74C3C';
                        } elseif ($jours <= 10) {
                            $badgeClass = 'bg-warning text-dark';
                            $badgeText  = $jours . ' days';
                            $barColor   = '#f59e0b';
                        } else {
                            $badgeClass = 'bg-success';
                            $badgeText  = $jours . ' days';
                            $barColor   = '#20c997';
                        }
                    @endphp

                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

                            <!-- Accent bar colorée selon urgence -->
                            <div style="height:5px; background:{{ $barColor }};"></div>

                            <div class="card-body d-flex flex-column p-4">

                                <!-- Subject badge + jours restants -->
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background:{{ $examen->matiere->couleur }}20;
                                                 color:{{ $examen->matiere->couleur }};
                                                 font-size:13px; font-weight:600;">
                                        {{ $examen->matiere->nom }}
                                    </span>
                                    <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2">
                                        {{ $badgeText }}
                                    </span>
                                </div>

                                <!-- Titre -->
                                <h5 class="fw-bold mb-3 text-capitalize">{{ $examen->titre }}</h5>

                                <!-- Date -->
                                <div class="d-flex align-items-center gap-2 mb-4 text-muted">
                                    <i class="fas fa-calendar-alt" style="color:{{ $barColor }};"></i>
                                    <span style="font-size:14px;">
                                        {{ $examen->date_examen->format('d M Y') }}
                                    </span>
                                </div>

                                <!-- Progress bar compte à rebours -->
                                @if($jours > 0)
                                <div class="mb-4">
                                    <small class="text-muted">Time remaining</small>
                                    <div class="progress rounded-pill mt-1" style="height:6px;">
                                        @php
                                            $percent = max(0, min(100, ($jours / 30) * 100));
                                        @endphp
                                        <div class="progress-bar"
                                             style="width:{{ $percent }}%; background:{{ $barColor }};">
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Actions -->
                                <div class="mt-auto pt-3 border-top d-flex gap-2">
                                    <a href="{{ route('examens.edit', $examen->id) }}"
                                       class="btn btn-warning text-white flex-fill fw-semibold btn-sm">
                                        ✏️ Éditer
                                    </a>
                                    <form method="POST"
                                          action="{{ route('examens.destroy', $examen->id) }}"
                                          class="flex-fill"
                                          onsubmit="return confirm('Delete this exam?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger w-100 fw-semibold btn-sm">
                                            🗑️ Supprimer
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Mini Calendrier -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-calendar me-2" style="color:#2563EB;"></i>
                        Calendar
                    </h6>
                    <div id="mini-calendar"></div>
                    <div class="mt-3 d-flex gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:10px; height:10px; background:#2563EB; border-radius:50%;"></div>
                            <small class="text-muted">Today</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:10px; height:10px; background:#E74C3C; border-radius:50%;"></div>
                            <small class="text-muted">Exam Day</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection