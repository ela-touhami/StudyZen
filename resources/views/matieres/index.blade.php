@extends('layouts.app')

@section('content')

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-1">Mes Matières</h2>
            <p class="text-muted mb-0">{{ $matieres->count() }} matière(s) enregistrée(s)</p>
        </div>
        <a href="{{ route('matieres.create') }}" class="btn btn-primary px-4 fw-semibold">
            + Ajouter
        </a>
    </div>

    <!-- Empty State -->
    @if($matieres->isEmpty())
        <div class="text-center py-5 border rounded-4 bg-light">
            <div style="font-size:60px;">📚</div>
            <p class="text-muted fs-5 mb-3 mt-2">Aucune matière ajoutée pour l'instant.</p>
            <a href="{{ route('matieres.create') }}" class="btn btn-primary px-4">
                + Ajouter une matière
            </a>
        </div>

    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($matieres as $m)
            <div class="col">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

                    <!-- Accent top bar -->
                    <div style="height:5px; background: linear-gradient(90deg, #0d6efd, #20c997);"></div>

                    <div class="card-body d-flex flex-column p-4">

                        <!-- Titre -->
                        <h5 class="card-title fw-bold text-capitalize mb-4">{{ $m->nom }}</h5>

                        <!-- Difficulté -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted fw-medium">Difficulté</small>
                                <span class="badge bg-primary rounded-pill">{{ $m->difficulte }}/5</span>
                            </div>
                            <div class="progress rounded-pill" style="height:6px;">
                                <div class="progress-bar bg-primary"
                                     style="width: {{ ($m->difficulte / 5) * 100 }}%">
                                </div>
                            </div>
                        </div>

                        <!-- Progression -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted fw-medium">Progression</small>
                                <span class="badge bg-success rounded-pill">{{ $m->progression }}%</span>
                            </div>
                            <div class="progress rounded-pill" style="height:8px;">
                                <div class="progress-bar bg-success"
                                     style="width: {{ $m->progression }}%">
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-auto pt-3 border-top d-flex gap-2">
                            <a href="{{ route('matieres.edit', $m->id) }}"
                               class="btn btn-warning text-white flex-fill fw-semibold btn-sm">
                                ✏️ Éditer
                            </a>
                            <form action="{{ route('matieres.destroy', $m->id) }}"
                                  method="POST" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger w-100 fw-semibold btn-sm"
                                        onclick="return confirm('Supprimer cette matière ?')">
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

@endsection