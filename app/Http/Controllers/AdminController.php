<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Matiere;
use App\Models\Examen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $totalStudents = User::where('role', 'etudiant')->count();
        $totalMatieres = Matiere::count();
        $totalExamens  = Examen::count();
        $recentUsers   = User::where('role', 'etudiant')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalStudents', 'totalMatieres', 'totalExamens', 'recentUsers'
        ));
    }

    public function users()
    {
        $users = User::where('role', 'etudiant')->latest()->get();
        return view('admin.users', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'etudiant',
        ]);

        return redirect()->route('admin.users')->with('success', 'Étudiant créé avec succès !');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'Étudiant modifié avec succès !');
    }
    public function examens()
{
    $examens  = Examen::with(['matiere', 'user'])->orderBy('date_examen', 'asc')->get();
    $matieres = Matiere::all();
    return view('admin.examens', compact('examens', 'matieres'));
}

public function examensStore(Request $request)
{
    $request->validate([
        'titre'       => 'required|string|max:255',
        'date_examen' => 'required|date',
        'matiere_id'  => 'required|exists:matieres,id',
        'user_id'     => 'required|exists:users,id',
    ]);

    Examen::create($request->only('titre', 'date_examen', 'matiere_id', 'user_id'));

    return redirect()->route('admin.examens')->with('success', 'Examen créé avec succès !');
}

public function examensUpdate(Request $request, $id)
{
    $request->validate([
        'titre'       => 'required|string|max:255',
        'date_examen' => 'required|date',
        'matiere_id'  => 'required|exists:matieres,id',
    ]);

    Examen::findOrFail($id)->update($request->only('titre', 'date_examen', 'matiere_id'));

    return redirect()->route('admin.examens')->with('success', 'Examen modifié avec succès !');
}

public function examensDestroy($id)
{
    Examen::findOrFail($id)->delete();
    return redirect()->route('admin.examens')->with('success', 'Examen supprimé avec succès !');
}

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.users')->with('success', 'Étudiant supprimé avec succès !');
    }
}