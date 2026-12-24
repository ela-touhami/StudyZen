@extends('layouts.app')
@section('title', 'Stress Analysis')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('ia.chatbot') }}" style="color:#6b7280; text-decoration:none;">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h2 style="font-weight:700; margin:0;">😰 Stress Analysis</h2>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card p-4">
            <h6 style="font-weight:600; margin-bottom:15px;">
                How are you feeling?
            </h6>

            <div class="mb-3">
                <textarea id="description"
                          class="form-control"
                          rows="5"
                          placeholder="Describe how you feel... ex: I'm very stressed about my Java exam tomorrow, I haven't finished revising..."></textarea>
            </div>

            <button onclick="analyserStress()"
                    class="btn btn-primary w-100"
                    id="analyzeBtn">
                <i class="fas fa-brain me-2"></i> Analyze & Get Advice
            </button>
        </div>
    </div>

    <div class="col-md-7">
        {{-- Résultat --}}
        <div class="card p-4" id="resultCard" style="display:none;">
            <h6 style="font-weight:600; margin-bottom:15px;">
                🤖 AI Analysis
            </h6>
            <div id="stressContent"
                 style="line-height:1.8; font-size:14px; color:#374151;">
            </div>
        </div>

        {{-- Loading --}}
        <div class="card p-4 text-center" id="loadingCard" style="display:none;">
            <div class="spinner-border text-primary mb-3" role="status"></div>
            <p style="color:#6b7280;">Analyzing your stress level...</p>
        </div>

        {{-- Empty --}}
        <div class="card p-4 text-center" id="emptyCard">
            <div style="font-size:60px;">🧘</div>
            <h5 class="mt-3" style="color:#6b7280;">
                Describe how you feel and get personalized advice
            </h5>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    async function analyserStress() {
        const description = document.getElementById('description').value.trim();

        if (!description) {
            alert('Please describe how you feel!');
            return;
        }

        document.getElementById('emptyCard').style.display = 'none';
        document.getElementById('resultCard').style.display = 'none';
        document.getElementById('loadingCard').style.display = 'block';
        document.getElementById('analyzeBtn').disabled = true;

        try {
            const response = await fetch('{{ route("ia.analyser") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ description })
            });

            const data = await response.json();
            document.getElementById('loadingCard').style.display = 'none';

            if (data.success) {
                const formatted = data.response
                    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                    .replace(/\n/g, '<br>');

                document.getElementById('stressContent').innerHTML = formatted;
                document.getElementById('resultCard').style.display = 'block';
            }

        } catch (error) {
            document.getElementById('loadingCard').style.display = 'none';
            document.getElementById('emptyCard').style.display = 'block';
            alert('Error. Please try again.');
        }

        document.getElementById('analyzeBtn').disabled = false;
    }
</script>
@endsection