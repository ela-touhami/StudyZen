@extends('layouts.app')
@section('title', 'Edit Subject')
@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('matieres.index') }}" style="color:#6b7280; text-decoration:none;">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h2 style="font-weight:700; margin:0;">Edit Subject</h2>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('matieres.update', $matiere->id) }}">
            @csrf
            @method('PUT')

            {{-- Nom --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Subject Name</label>
                <input type="text"
                       name="nom"
                       class="form-control"
                       value="{{ old('nom', $matiere->nom) }}">
            </div>

            {{-- Difficulté --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Difficulty Level</label>
                <select name="difficulte" class="form-select">
                    <option value="1" {{ $matiere->difficulte == 1 ? 'selected' : '' }}>⭐ Very Easy</option>
                    <option value="2" {{ $matiere->difficulte == 2 ? 'selected' : '' }}>⭐⭐ Easy</option>
                    <option value="3" {{ $matiere->difficulte == 3 ? 'selected' : '' }}>⭐⭐⭐ Medium</option>
                    <option value="4" {{ $matiere->difficulte == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ Hard</option>
                    <option value="5" {{ $matiere->difficulte == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ Very Hard</option>
                </select>
            </div>

            {{-- Heures --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Hours Needed</label>
                <input type="number"
                       name="heures_necessaires"
                       class="form-control"
                       value="{{ old('heures_necessaires', $matiere->heures_necessaires) }}">
            </div>

            {{-- Progression --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Progress: <span id="progressValue">{{ $matiere->progression }}</span>%
                </label>
                <input type="range"
                       name="progression"
                       class="form-range"
                       min="0" max="100"
                       value="{{ $matiere->progression }}"
                       oninput="document.getElementById('progressValue').textContent = this.value">
            </div>

            {{-- Couleur --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">Color</label>
                <div class="d-flex gap-2 flex-wrap">
                    @foreach(['#4A90D9', '#27AE60', '#E74C3C', '#F39C12', '#9B59B6', '#1ABC9C', '#E67E22', '#34495E'] as $color)
                        <input type="radio"
                               name="couleur"
                               value="{{ $color }}"
                               id="color_{{ $loop->index }}"
                               {{ $matiere->couleur == $color ? 'checked' : '' }}>
                        <label for="color_{{ $loop->index }}"
                               style="
                                width:35px; height:35px;
                                background:{{ $color }};
                                border-radius:50%;
                                cursor:pointer;
                                display:inline-block;
                                border: {{ $matiere->couleur == $color ? '3px solid #1a1a1a' : '3px solid transparent' }};
                               ">
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-2"></i> Save Changes
                </button>
                <a href="{{ route('matieres.index') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection