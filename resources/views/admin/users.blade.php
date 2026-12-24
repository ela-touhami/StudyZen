@extends('layouts.admin')
@section('title', 'Gestion des utilisateurs')
@section('page-title', '👥 Gestion des utilisateurs')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1e293b;">Liste des étudiants</h4>
        <p class="text-muted mb-0" style="font-size:13px;">
            {{ $users->count() }} étudiant(s) inscrit(s)
        </p>
    </div>
    <button class="btn btn-primary fw-semibold"
            data-bs-toggle="modal" data-bs-target="#modalAjouter">
        <i class="fas fa-plus me-2"></i> Ajouter un étudiant
    </button>
</div>

{{-- Table --}}
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-users me-2" style="color:#2563EB;"></i> Étudiants inscrits</h5>
        <span class="badge-admin-active">{{ $users->count() }} au total</span>
    </div>

    @if($users->isEmpty())
        <div class="admin-card-body text-center py-5">
            <div style="width:70px;height:70px;background:#eff6ff;border-radius:50%;
                        display:flex;align-items:center;justify-content:center;
                        margin:0 auto 16px;font-size:28px;color:#2563EB;">
                <i class="fas fa-users"></i>
            </div>
            <h6 class="fw-bold">Aucun étudiant</h6>
            <p class="text-muted" style="font-size:14px;">Aucun étudiant inscrit pour l'instant.</p>
        </div>
    @else
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Étudiant</th>
                    <th>Adresse email</th>
                    <th>Date d'inscription</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $index => $user)
                <tr>
                    <td class="text-muted" style="font-size:13px;">{{ $index + 1 }}</td>

                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;
                                        background:linear-gradient(135deg,#2563EB,#27AE60);
                                        border-radius:50%;display:flex;align-items:center;
                                        justify-content:center;color:white;font-weight:700;
                                        font-size:15px;flex-shrink:0;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:14px;color:#1e293b;">
                                    {{ $user->name }}
                                </div>
                                <div style="font-size:11px;color:#94a3b8;">Étudiant</div>
                            </div>
                        </div>
                    </td>

                    <td style="color:#475569;">{{ $user->email }}</td>

                    <td>
                        <div style="font-size:13px;color:#475569;">
                            {{ $user->created_at->format('d M Y') }}
                        </div>
                        <div style="font-size:11px;color:#94a3b8;">
                            {{ $user->created_at->diffForHumans() }}
                        </div>
                    </td>

                    <td>
                        <span class="badge-admin-active">
                            <i class="fas fa-circle" style="font-size:7px;margin-right:4px;"></i>
                            Actif
                        </span>
                    </td>

                    <td>
                        <div class="d-flex gap-2">
                            {{-- Bouton Éditer --}}
                            <button class="btn btn-sm btn-warning text-white fw-semibold"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditer{{ $user->id }}">
                                <i class="fas fa-pencil-alt me-1"></i> Éditer
                            </button>

                            {{-- Bouton Supprimer --}}
                            <form method="POST"
                                  action="{{ route('admin.users.destroy', $user->id) }}"
                                  onsubmit="return confirm('Supprimer cet étudiant ?')">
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
                <div class="modal fade" id="modalEditer{{ $user->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold">
                                    <i class="fas fa-pencil-alt me-2 text-warning"></i>
                                    Modifier l'étudiant
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-body pt-3">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                                            Nom complet
                                        </label>
                                        <input type="text" name="name"
                                               value="{{ $user->name }}"
                                               class="form-control rounded-3"
                                               required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                                            Adresse email
                                        </label>
                                        <input type="email" name="email"
                                               value="{{ $user->email }}"
                                               class="form-control rounded-3"
                                               required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                                            Nouveau mot de passe
                                            <span class="text-muted fw-normal">(laisser vide = inchangé)</span>
                                        </label>
                                        <input type="password" name="password"
                                               class="form-control rounded-3"
                                               placeholder="••••••••">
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
                    <i class="fas fa-user-plus me-2 text-primary"></i>
                    Ajouter un étudiant
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="modal-body pt-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                            Nom complet
                        </label>
                        <input type="text" name="name"
                               class="form-control rounded-3"
                               placeholder="ex: Ahmed Ben Ali"
                               required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                            Adresse email
                        </label>
                        <input type="email" name="email"
                               class="form-control rounded-3"
                               placeholder="ex: ahmed@email.com"
                               required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted" style="font-size:13px;">
                            Mot de passe
                        </label>
                        <input type="password" name="password"
                               class="form-control rounded-3"
                               placeholder="Minimum 6 caractères"
                               required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3"
                            data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary fw-semibold rounded-3">
                        <i class="fas fa-plus me-1"></i> Créer l'étudiant
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection