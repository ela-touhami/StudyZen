@extends('layouts.admin')
@section('title', 'Gestion des examens')
@section('page-title', '📅 Gestion des examens')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1e293b;">Liste des examens</h4>
        <p class="text-muted mb-0" style="font-size:13px;">
            {{ $examens->count() }} examen(s) planifié(s)
        </p>
    </div>
    <button class="btn btn-primary fw-semibold"
            data-bs-toggle="modal" data-bs-target="#modalAjouter">
        <i class="fas fa-plus me-2"></i> Ajouter un examen
    </button>
</div>

{{-- Table --}}
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-calendar-alt me-2" style="color:#2563EB;"></i> Examens planifiés</h5>
        <span class="badge-admin-active">{{ $examens->count() }} au total</span>
    </div>

    @if($examens->isEmpty())
        <div class="admin-card-body text-center py-5">
            <div style="width:70px;height:70px;background:#eff6ff;border-radius:50%;
                        display:flex;align-items:center;justify-content:center;
                        margin:0 auto 16px;font-size:28px;color:#2563EB;">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h6 class="fw-bold">Aucun examen</h6>
            <p class="text-muted" style="font-size:14px;">Aucun examen planifié pour l'instant.</p>
        </div>
    @else
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Titre</th>
                    <th>Matière</th>
                    <th>Étudiant</th>
                    <th>Date</th>
                    <th>Jours restants</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($examens as $index => $examen)
                @php
                    $jours = now()->diffInDays($examen->date_examen, false);
                    if ($jours <= 0) {
                        $badgeClass = 'badge-admin-danger';
                        $badgeText  = "Aujourd'hui !";
                    } elseif ($jours <= 5) {
                        $badgeClass = 'badge-admin-danger';
                        $badgeText  = $jours . ' jours';
                    } elseif ($jours <= 10) {
                        $badgeClass = '';
                        $badgeText  = $jours . ' jours';
                        $badgeStyle = 'background:#fff7ed;color:#ea580c;border:1px solid #fed7aa;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;';
                    } else {
                        $badgeClass = 'badge-admin-active';
                        $badgeText  = $jours . ' jours';
                    }
                @endphp
                <tr>
                    <td class="text-muted" style="font-size:13px;">{{ $index + 1 }}</td>

                    <td>
                        <div class="fw-semibold" style="font-size:14px;color:#1e293b;">
                            {{ $examen->titre }}
                        </div>
                    </td>

                    <td>
                        <span class="badge rounded-pill px-3 py-2"
                              style="background:{{ $examen->matiere->couleur ?? '#2563EB' }}20;
                                     color:{{ $examen->matiere->couleur ?? '#2563EB' }};
                                     font-size:12px;font-weight:600;">
                            {{ $examen->matiere->nom }}
                        </span>
                    </td>

                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;
                                        background:linear-gradient(135deg,#2563EB,#27AE60);
                                        border-radius:50%;display:flex;align-items:center;
                                        justify-content:center;color:white;font-weight:700;
                                        font-size:12px;flex-shrink:0;">
                                {{ strtoupper(substr($examen->user->name ?? '?', 0, 1)) }}
                            </div>
                            <span style="font-size:13px;color:#475569;">
                                {{ $examen->user->name ?? 'N/A' }}
                            </span>
                        </div>
                    </td>

                    <td>
                        <div style="font-size:13px;color:#475569;">
                            {{ $examen->date_examen->format('d M Y') }}
                        </div>
                    </td>

                    <td>
                        @if(isset($badgeStyle))
                            <span style="{{ $badgeStyle }}">{{ $badgeText }}</span>
                        @else
                            <span class="{{ $badgeClass }}">{{ $badgeText }}</span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-warning text-white fw-semibold"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditer{{ $examen->id }}">
                                <i class="fas fa-pencil-alt me-1"></i> Éditer
                            </button>
                            <form method="POST"
                                  action="{{ route('admin.examens.destroy', $examen->id) }}"
                                  onsubmit="return confirm('Supprimer cet examen ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger fw-semibold">
                                    <i class="fas fa-trash-alt me-1"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Modal Éditer --}}
                <div class="modal fade" id="modalEditer{{ $examen->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold">
                                    <i class="fas fa-pencil-alt me-2 text-warning"></i>
                                    Modifier l'examen
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('admin.examens.update', $examen->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-body pt-3">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                                            Titre de l'examen
                                        </label>
                                        <input type="text" name="titre"
                                               value="{{ $examen->titre }}"
                                               class="form-control rounded-3" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                                            Matière
                                        </label>
                                        <select name="matiere_id" class="form-select rounded-3" required>
                                            @foreach($matieres as $matiere)
                                                <option value="{{ $matiere->id }}"
                                                        {{ $examen->matiere_id == $matiere->id ? 'selected' : '' }}>
                                                    {{ $matiere->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                                            Date de l'examen
                                        </label>
                                        <input type="date" name="date_examen"
                                               value="{{ $examen->date_examen->format('Y-m-d') }}"
                                               class="form-control rounded-3" required>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-light rounded-3"
                                            data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-warning text-white fw-semibold rounded-3">
                                        <i class="fas fa-save me-1"></i> Enregistrer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Modal Ajouter --}}
<div class="modal fade" id="modalAjouter" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-calendar-plus me-2 text-primary"></i>
                    Ajouter un examen
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.examens.store') }}">
                @csrf
                <div class="modal-body pt-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                            Titre de l'examen
                        </label>
                        <input type="text" name="titre"
                               class="form-control rounded-3"
                               placeholder="ex: Examen Final Java" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                            Matière
                        </label>
                        <select name="matiere_id" class="form-select rounded-3" required>
                            <option value="">Sélectionner une matière</option>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                            Étudiant
                        </label>
                        <select name="user_id" class="form-select rounded-3" required>
                            <option value="">Sélectionner un étudiant</option>
                            @foreach(App\Models\User::where('role','etudiant')->get() as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                            Date de l'examen
                        </label>
                        <input type="date" name="date_examen"
                               class="form-control rounded-3" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3"
                            data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary fw-semibold rounded-3">
                        <i class="fas fa-plus me-1"></i> Créer l'examen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection