<?php

namespace App\Http\Controllers;

use App\Mail\reclamationMail;
use App\Models\Contract;
use App\Models\reclamation;
use App\Models\Mouvement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CommercialController extends Controller
{

    public function showAgentList()
    {
        $agents = User::where('role','agent')->get();
        return view('commercial.agent',compact('agents'));
    }
    public function index()
    {
        $countAgent = User::where('role','agent')->count();
        $countContractFinish = Contract::where('date_f','>',now())->count();

        $countContractActif = Contract::where('date_f','<',now())->count();

        $countReclamation = reclamation::count();
        $agents = User::where('role','agent')->get();
        return view('commercial.index',compact('countReclamation','agents','countAgent','countContractFinish','countContractActif'));
    }

    public function showContract()
    {
        $agents = User::where('role','agent')->get();
        $contracts = Contract::latest()->get();
        return view('commercial.contract',compact('agents','contracts'));
    }

    public function handleAddContract(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'agent_id' => 'required', // Assuming agent_id is required
            'document' => 'required|file', // Assuming document is required and must be a file
            'date_d' => 'required|date', // Assuming date_d is required and must be a date
            'date_f' => 'required|date', // Assuming date_f is required and must be a date
        ]);


        $contract = new Contract();
        $contract->user_id = $validatedData['agent_id'];
        $contract->date_d = $validatedData['date_d'];
        $contract->date_f = $validatedData['date_f'];
        $contract->employer_id = Auth::id();
        if ($request->hasFile('document')) {
            $image = $request->file('document');
            $imageName = $image->getClientOriginalName(); // Obtenir le nom d'origine du fichier
            $image->move('uploads/contract', $imageName); // Déplacer le fichier vers le dossier de destination
            $contract->document = $imageName; // Enregistrer le nom de l'image dans la base de données
        }
        $contract->save();
        return back()->with('msg','contrat a été ajouter avec success');
    }
    public  function handleDeleteContract($id)
    {
        $data = Contract::find($id)->delete();
        return back()->with('msg','Contract delete with success');
    }

    public function download($document){
        return response()->download(public_path('uploads/contract/'.$document));
    }
    public function showReclamation()
    {
        $reclamations = reclamation::latest()->get();
        return view('commercial.reclamation.list',compact('reclamations'));
    }

    public function handleUpdateReclamation(Request $request, $id)
    {
        $data = Reclamation::findOrFail($id);
        $data->status = $request->status;
        $data->cause = $request->refuse_reason;
        $data->update();
        // Send email notification to the agent
        Mail::to($data->user->email)->send(new reclamationMail($data));
        return back()->with('msg','Change status');
    }

    public function showCommercialProfile()
    {
        return view('commercial.profile');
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
            $image->move('uploads/commercial/profile', $imageName); // Déplacer le fichier vers le dossier de destination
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

    public function showListMouvement()
    {
        $datas = Mouvement::latest()->paginate(5);
        return view('commercial.mouvement', compact('datas'));
    }


}
