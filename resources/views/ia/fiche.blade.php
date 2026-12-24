@extends('layouts.app')
@section('title', 'Study Sheet Generator')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('ia.chatbot') }}" style="color:#6b7280; text-decoration:none;">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h2 style="font-weight:700; margin:0;">📝 Study Sheet Generator</h2>
</div>

<div class="row g-4">
    {{-- Formulaire --}}
    <div class="col-md-5">
        <div class="card p-4">
            <h6 style="font-weight:600; margin-bottom:20px;">
                Generate a study sheet
            </h6>

            <div class="mb-3">
                <label class="form-label fw-semibold">Subject</label>
                <input type="text"
                       id="matiere"
                       class="form-control"
                       placeholder="ex: Java Programming">
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Topic</label>
                <input type="text"
                       id="sujet"
                       class="form-control"
                       placeholder="ex: Collections and Lists">
            </div>

            <button onclick="genererFiche()"
                    class="btn btn-primary w-100"
                    id="generateBtn">
                <i class="fas fa-magic me-2"></i> Generate Sheet
            </button>
        </div>
    </div>

    {{-- Résultat --}}
    <div class="col-md-7">
        <div class="card p-4" id="resultCard" style="display:none;">
            <div class="d-flex justify-content-between mb-3">
                <h6 style="font-weight:600;" id="ficheTitle"></h6>
                <button onclick="window.print()"
                        class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-print me-1"></i> Print
                </button>
            </div>
            <div id="ficheContent"
                 style="line-height:1.8; font-size:14px; color:#374151;">
            </div>
        </div>

        {{-- Loading --}}
        <div class="card p-4 text-center" id="loadingCard" style="display:none;">
            <div class="spinner-border text-primary mb-3" role="status"></div>
            <p style="color:#6b7280;">Generating your study sheet...</p>
        </div>

        {{-- Empty state --}}
        <div class="card p-4 text-center" id="emptyCard">
            <div style="font-size:60px;">📝</div>
            <h5 class="mt-3" style="color:#6b7280;">
                Fill in the form to generate your study sheet
            </h5>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    async function genererFiche() {
        const matiere = document.getElementById('matiere').value.trim();
        const sujet = document.getElementById('sujet').value.trim();

        if (!matiere || !sujet) {
            alert('Please fill in all fields!');
            return;
        }

        // Show loading
        document.getElementById('emptyCard').style.display = 'none';
        document.getElementById('resultCard').style.display = 'none';
        document.getElementById('loadingCard').style.display = 'block';
        document.getElementById('generateBtn').disabled = true;

        try {
            const response = await fetch('{{ route("ia.generer") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ matiere, sujet })
            });

            const data = await response.json();

            document.getElementById('loadingCard').style.display = 'none';

            if (data.success) {
                document.getElementById('ficheTitle').textContent =
                    `📚 ${data.matiere} — ${data.sujet}`;

                const formatted = data.response
                    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                    .replace(/\n/g, '<br>');

                document.getElementById('ficheContent').innerHTML = formatted;
                document.getElementById('resultCard').style.display = 'block';
            }

        } catch (error) {
            document.getElementById('loadingCard').style.display = 'none';
            document.getElementById('emptyCard').style.display = 'block';
            alert('Error generating sheet. Please try again.');
        }

        document.getElementById('generateBtn').disabled = false;
    }
</script>
@endsection