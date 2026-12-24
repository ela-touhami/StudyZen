@extends('layouts.app')
@section('title', 'Edit Exam')
@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('examens.index') }}" style="color:#6b7280; text-decoration:none;">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h2 style="font-weight:700; margin:0;">Edit Exam</h2>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('examens.update', $examen->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Exam Title</label>
                <input type="text"
                       name="titre"
                       class="form-control"
                       value="{{ old('titre', $examen->titre) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Subject</label>
                <select name="matiere_id" class="form-select">
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->id }}"
                                {{ $examen->matiere_id == $matiere->id ? 'selected' : '' }}>
                            {{ $matiere->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Exam Date</label>
                <input type="date"
                       name="date_examen"
                       class="form-control"
                       value="{{ old('date_examen', $examen->date_examen->format('Y-m-d')) }}">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-2"></i> Save Changes
                </button>
                <a href="{{ route('examens.index') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection