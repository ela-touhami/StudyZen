@extends('layouts.app')
@section('title', 'Study Plan')
@section('content')

<h2 style="font-weight:700; margin-bottom:25px;">My Study Plan</h2>

{{-- Formulaire génération --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <h6 style="font-weight:600; margin-bottom:15px;">Generate Study Plan</h6>
        <form method="POST"
              action="{{ route('planning.generer') }}"
              class="d-flex gap-3 align-items-end">
            @csrf
            <div style="flex:1;">
                <label class="form-label">Hours Available Per Day</label>
                <input type="number"
                       name="heures_par_jour"
                       class="form-control"
                       min="1" max="12"
                       value="{{ $disponibilite->heures_par_jour ?? 4 }}">
            </div>
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-sync-alt me-2"></i> Generate Plan
            </button>
        </form>
    </div>
</div>

{{-- Tableau planning --}}
@if($plannings->isEmpty())
    <div class="card">
        <div class="card-body text-center py-5">
            <div style="font-size:60px;">🧠</div>
            <h5 class="mt-3" style="color:#6b7280;">No study plan yet!</h5>
            <p style="color:#9ca3af;">Enter your available hours and generate your plan</p>
        </div>
    </div>
@else
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead style="background:#f9fafb;">
                    <tr>
                        <th class="px-4 py-3">Day</th>
                        <th class="py-3">Subject</th>
                        <th class="py-3">Duration</th>
                        <th class="py-3">Priority</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plannings as $planning)
                    <tr>
                        <td class="px-4 py-3 fw-semibold">
                            {{ $planning->jour }}
                        </td>
                        <td class="py-3">
                            <span style="color:{{ $planning->matiere->couleur }}; font-weight:500;">
                                {{ $planning->matiere->nom }}
                            </span>
                        </td>
                        <td class="py-3" style="color:#6b7280;">
                            {{ $planning->duree }} hour(s)
                        </td>
                        <td class="py-3">
                            @if($planning->priorite == 'urgent')
                                <span class="badge-urgent">Urgent</span>
                            @elseif($planning->priorite == 'normal')
                                <span class="badge-normal">Normal</span>
                            @else
                                <span class="badge-calm">Calm</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@endsection