@extends('layouts.app')
@section('title', 'Add Exam')
@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('examens.index') }}" style="color:#6b7280; text-decoration:none;">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h2 style="font-weight:700; margin:0;">Add Exam</h2>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('examens.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Exam Title</label>
                <input type="text"
                       name="titre"
                       class="form-control @error('titre') is-invalid @enderror"
                       placeholder="ex: Java Final Exam"
                       value="{{ old('titre') }}">
                @error('titre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Subject</label>
                <select name="matiere_id"
                        class="form-select @error('matiere_id') is-invalid @enderror">
                    <option value="">Select subject</option>
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->id }}"
                                {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                            {{ $matiere->nom }}
                        </option>
                    @endforeach
                </select>
                @error('matiere_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Exam Date</label>
                <input type="date"
                       name="date_examen"
                       class="form-control @error('date_examen') is-invalid @enderror"
                       value="{{ old('date_examen') }}"
                       min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                @error('date_examen')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-plus me-2"></i> Add Exam
                </button>
                <a href="{{ route('examens.index') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection