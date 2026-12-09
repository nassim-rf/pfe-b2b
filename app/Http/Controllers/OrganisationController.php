<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\reclamation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class OrganisationController extends Controller
{
    public function index()
    {
        $countReclamationAccept = reclamation::where('user_id',Auth::id())->where('status','2')->count();
        $countReclamationPending = reclamation::where('user_id',Auth::id())->where('status','0')->count();
        $countReclamationRefused = reclamation::where('user_id',Auth::id())->where('status','1')->count();
        return view('organisateur.index',compact('countReclamationAccept','countReclamationPending','countReclamationRefused'));
    }


    public function download($document){
        return response()->download(public_path('uploads/contract/'.$document));
    }


    public function showOrganisateurProfile()
    {
        return view('organisateur.profile');
    }
    public function handleUpdateProfile(Request $request) {
        $user = Auth::user(); // Récupérer l'utilisateur actuellement authentifié

        // Valider les données du formulaire
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'picture' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Mettre à jour les attributs de l'utilisateur avec les données du formulaire
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        // Gérer le téléchargement de la nouvelle image de profil, si elle est fournie
        if ($request->hasFile('picture')) {
            $image = $request->file('picture');
            $imageName = $image->getClientOriginalName(); // Obtenir le nom d'origine du fichier
            $image->move('uploads/organisateur/profile', $imageName); // Déplacer le fichier vers le dossier de destination
            $user->picture = $imageName; // Enregistrer le nom de l'image dans la base de données
        }

        // Sauvegarder les modifications de l'utilisateur
        $user->save();

        // Rediriger avec un message de succès
        return redirect()->back()->with('msg', 'Profil mis à jour avec succès.');
    }
    public function changePassword(Request $request) {
        // Valider les données du formulaire
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        // Récupérer l'utilisateur actuellement authentifié
        $user = Auth::user();

        // Vérifier si le mot de passe actuel est correct
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Le mot de passe actuel est incorrect.');
        }

        // Mettre à jour le mot de passe de l'utilisateur
        $user->password = Hash::make($request->new_password);
        $user->save();

        // Rediriger avec un message de succès
        return redirect()->back()->with('msg', 'Le mot de passe a été changé avec succès.');
    }


    public function showContract()
    {
        $agents = User::where('role','agent')->get();
        $contracts = Contract::latest()->get();
        return view('organisateur.contrat',compact('agents','contracts'));
    }


    public function showReclamation()
    {
        $reclamations = reclamation::latest()->get();
        return view('organisateur.reclamation',compact('reclamations'));
    }
    public function handleAddReclamation(Request $request)
    {
        $reclamations = new Reclamation();
        $reclamations->title = $request->title;
        $reclamations->description = $request->description;
        $reclamations->user_id = Auth::user()->id;
        $reclamations->save();
        return back()->with('msg',"reclamation a ete envoyer avec success");
    }






}
