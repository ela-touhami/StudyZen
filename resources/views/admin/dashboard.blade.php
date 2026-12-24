@extends('layouts.admin')
@section('title', 'Tableau de bord Admin')
@section('page-title', '🛡️ Tableau de bord Admin')

@section('content')

{{-- Stats Grid --}}
<div class="row g-4 mb-4">

    {{-- Total Students --}}
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-label">Étudiants inscrits</div>
                <div class="stat-icon" style="background: rgba(99,102,241,0.15); color: #818cf8;">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalStudents }}</div>
            <div style="margin-top:10px; font-size:12px; color: rgba(255,255,255,0.3);">
                <i class="fas fa-arrow-up" style="color:#22c55e; margin-right:4px;"></i>
                Utilisateurs actifs
            </div>
        </div>
    </div>

    {{-- Total Subjects --}}
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-label">Total Matières</div>
                <div class="stat-icon" style="background: rgba(34,197,94,0.15); color: #22c55e;">
                    <i class="fas fa-book"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalMatieres }}</div>
            <div style="margin-top:10px; font-size:12px; color: rgba(255,255,255,0.3);">
                <i class="fas fa-layer-group" style="color:#22c55e; margin-right:4px;"></i>
                Matières créées
            </div>
        </div>
    </div>

    {{-- Total Exams --}}
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-label">Total Examens</div>
                <div class="stat-icon" style="background: rgba(230,57,70,0.15); color: #e63946;">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalExamens }}</div>
            <div style="margin-top:10px; font-size:12px; color: rgba(255,255,255,0.3);">
                <i class="fas fa-clock" style="color:#e63946; margin-right:4px;"></i>
                Examens planifiés
            </div>
        </div>
    </div>

</div>

{{-- Recent Students --}}
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-user-graduate me-2" style="color:#818cf8;"></i> Derniers étudiants inscrits</h5>
        <a href="{{ route('admin.users') }}"
           style="font-size:13px; font-weight:600; color:#818cf8; text-decoration:none; padding: 6px 14px;
                  background: rgba(99,102,241,0.12); border: 1px solid rgba(99,102,241,0.25); border-radius: 8px;
                  transition: all 0.2s;"
           onmouseover="this.style.background='rgba(99,102,241,0.25)'"
           onmouseout="this.style.background='rgba(99,102,241,0.12)'">
            Voir tous <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Email</th>
                    <th>Inscrit</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentUsers as $user)
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div style="
                                width:36px; height:36px;
                                background: linear-gradient(135deg, #6366f1, #818cf8);
                                border-radius: 50%;
                                display: flex; align-items: center; justify-content: center;
                                color: white; font-weight: 700; font-size: 14px;
                                flex-shrink:0;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span style="font-weight:600; color:#ffffff;">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->created_at->diffForHumans() }}</td>
                    <td><span class="badge-admin-active">Actif</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; color:rgba(255,255,255,0.3); padding:30px;">
                        <i class="fas fa-users" style="font-size:24px; margin-bottom:8px; display:block;"></i>
                        Aucun étudiant pour l'instant
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection