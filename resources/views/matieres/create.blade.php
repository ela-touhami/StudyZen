@extends('layouts.app')
@section('title', 'Add Subject')
@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('matieres.index') }}" style="color:#6b7280; text-decoration:none;">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h2 style="font-weight:700; margin:0;">Add Subject</h2>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('matieres.store') }}">
            @csrf

            {{-- Nom --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Subject Name</label>
                <input type="text"
                       name="nom"
                       class="form-control @error('nom') is-invalid @enderror"
                       placeholder="ex: Java Programming"
                       value="{{ old('nom') }}">
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Difficulté --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Difficulty Level</label>
                <select name="difficulte"
                        class="form-select @error('difficulte') is-invalid @enderror">
                    <option value="">Select difficulty</option>
                    <option value="1" {{ old('difficulte') == 1 ? 'selected' : '' }}>⭐ Very Easy</option>
                    <option value="2" {{ old('difficulte') == 2 ? 'selected' : '' }}>⭐⭐ Easy</option>
                    <option value="3" {{ old('difficulte') == 3 ? 'selected' : '' }}>⭐⭐⭐ Medium</option>
                    <option value="4" {{ old('difficulte') == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ Hard</option>
                    <option value="5" {{ old('difficulte') == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ Very Hard</option>
                </select>
                @error('difficulte')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Heures --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Hours Needed</label>
                <input type="number"
                       name="heures_necessaires"
                       class="form-control @error('heures_necessaires') is-invalid @enderror"
                       placeholder="ex: 10"
                       min="1"
                       value="{{ old('heures_necessaires') }}">
                @error('heures_necessaires')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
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
                               {{ old('couleur') == $color ? 'checked' : '' }}
                               style="display:none;">
                        <label for="color_{{ $loop->index }}"
                               style="
                                width:35px; height:35px;
                                background:{{ $color }};
                                border-radius:50%;
                                cursor:pointer;
                                border:3px solid transparent;
                               "
                               onclick="selectColor('{{ $color }}', this)">
                        </label>
                    @endforeach
                </div>
                @error('couleur')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-plus me-2"></i> Add Subject
                </button>
                <a href="{{ route('matieres.index') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function selectColor(color, element) {
    // Reset all borders
    document.querySelectorAll('label[for^="color_"]').forEach(el => {
        el.style.border = '3px solid transparent';
    });
    // Highlight selected
    element.style.border = '3px solid #1a1a1a';
    // Set hidden input
    document.querySelector('input[name="couleur"]:checked').value = color;
}
</script>
@endsection