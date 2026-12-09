<?php

namespace App\Http\Controllers;

use App\Mail\createAccount;
use App\Mail\statusAccount;
use App\Models\Abonnement;
use App\Models\Contract;
use App\Models\Mouvement;
use App\Models\reclamation;
use App\Models\User;
use Illuminate\Http\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AgentController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // Get the authenticated user

        // Check if agent_id is null
        if ($user->agent_id === null) {
            // Handle the case where agent_id is null
            // For example, you can provide a default value or display a message
            $countOrganisateurActive = 0;
            $countOrganisateurPending = 0;
        } else {
            // If agent_id is not null, proceed with the query
            $countOrganisateurActive = User::where('role', 'organisateur')
                ->where('status', 0)
                ->where('agent_id', $user->agent_id)
                ->count();

            $countOrganisateurPending = User::where('role', 'organisateur')
                ->where('status', 1)
                ->where('agent_id', $user->agent_id)
                ->count();
        }

        $countReclamation = Reclamation::where('user_id', $user->id)->count();

        return view('agent.index', compact('countOrganisateurActive', 'countOrganisateurPending', 'countReclamation'));
    }

    public function download($document){
        return response()->download(public_path('uploads/contract/'.$document));
    }


    public function showContract()
    {
        $text = "le agent consulté le contrat";
        $data = new Mouvement();
        $data->user_id = Auth::id();
        $data->text = $text;
        $data->save();

        $contracts = Contract::where('user_id',Auth::id())->get();
        return view('agent.contrat',compact('contracts'));
    }
    public function showOffres()
    {
        $abonnements = Abonnement::all();
        return view('agent.pricing',compact('abonnements'));
    }
    public function showReclamation()
    {
        $text = "le agent consulté le reclamation";
        $data = new Mouvement();
        $data->user_id = Auth::id();
        $data->text = $text;
        $data->save();

        $reclamations = Reclamation::latest()->get();
        return view('agent.reclamation',compact('reclamations'));
    }
    public function handleAddReclamation(Request $request)
    {
        $text = "le agent a été ajouté un reclamation";
        $data = new Mouvement();
        $data->user_id = Auth::id();
        $data->text = $text;
        $data->save();
        $reclamations = new Reclamation();
        $reclamations->title = $request->title;
        $reclamations->description = $request->description;
        $reclamations->user_id = Auth::user()->id;
        $reclamations->save();
        return back()->with('msg',"reclamation a ete envoyer avec success");
    }

    public function showAgentProfile()
    {
        $text = "le agent consulté le profil";
        $data = new Mouvement();
        $data->user_id = Auth::id();
        $data->text = $text;
        $data->save();
        return view('agent.profile');
    }
    public function handleUpdateProfile(Request $request) {
        $text = "le agent modifier le profil";
        $data = new Mouvement();
        $data->user_id = Auth::id();
        $data->text = $text;
        $data->save();
        $user = Auth::user(); // Récupérer l'utilisateur actuellement authentifié

        // Valider les données du formulaire
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'mat_fiscale' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'required|string|max:255',
            'fix' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'picture' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Mettre à jour les attributs de l'utilisateur avec les données du formulaire
        $user->name = $request->name;
        $user->mat_fiscale = $request->mat_fiscale;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->fix = $request->fix;
        $user->address = $request->address;
        // Gérer le téléchargement de la nouvelle image de profil, si elle est fournie
        if ($request->hasFile('picture')) {
            $image = $request->file('picture');
            $imageName = $image->getClientOriginalName(); // Obtenir le nom d'origine du fichier
            $image->move('uploads/agent/profile', $imageName); // Déplacer le fichier vers le dossier de destination
            $user->picture = $imageName; // Enregistrer le nom de l'image dans la base de données
        }



        // Sauvegarder les modifications de l'utilisateur
        $user->save();

        // Rediriger avec un message de succès
        return redirect()->back()->with('msg', 'Profil mis à jour avec succès.');
    }
    public function changePassword(Request $request) {
        $text = "le agent été chnagé le mot de passe";
        $data = new Mouvement();
        $data->user_id = Auth::id();
        $data->text = $text;
        $data->save();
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


    public function showOrganisateurList()
    {
        $user = Auth::user(); // Get the authenticated user
        // Check if agent_id is null

            // If agent_id is not null, proceed with the queries
            $text = "le agent consulté les organisateurs";
            $data = new Mouvement();
            $data->user_id = $user->id;
            $data->text = $text;
            $data->save();

            $commercialsActive = User::where('role', 'organisateur')
                ->where('agent_id', $user->id)
                ->where('status', 0)
                ->latest()
                ->get();


            $commercialsPending = User::where('role', 'organisateur')
                ->where('agent_id', $user->id)
                ->where('status', 1)
                ->latest()
                ->get();

            $commercialsBanned = User::where('role', 'organisateur')
                ->where('agent_id', $user->id)
                ->where('status', 2)
                ->latest()
                ->get();


        return view('admin.user.organisateur.list', compact('commercialsActive', 'commercialsPending', 'commercialsBanned'));
    }

    private function generateRandomPassword() {
        return \Illuminate\Support\Str::random(10); // Generate a random password with 10 characters
    }
    public function handleAddOrganisateur(Request $request){
        $text = "le agent été ajouté un organisateur";
        $data = new Mouvement();
        $data->user_id = Auth::id();
        $data->text = $text;
        $data->save();

        $user = new User();
        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            return back()->with('error', 'This account already exists.');
        } else {
            $password = $this->generateRandomPassword();
            $user->name = $request->name;
            $user->agent_id = Auth::user()->id;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->role = "organisateur";
            $user->password = Hash::make($password);

            // Assuming you have implemented the generateRandomPassword() function
            Mail::to($request->email)->send(new createAccount($password));

            $user->save();
            return back()->with('msg', 'Account created successfully.');
        }
    }
    public function handleDeleteOrganisateur($id)
    {
        $text = "le agent a été supprimer le organisateur";
        $data = new Mouvement();
        $data->user_id = Auth::id();
        $data->text = $text;
        $data->save();
        $organisateur = User::find($id)->delete();
        return back()->with('msg','organisateur deleted with success.');
    }
    public  function handleEditOrganisateur($id)
    {

        $organisateur = User::find($id);
        return view('admin.user.organisateur.edit',compact('organisateur'));
    }
    public function handleUpdateOrganisateur(Request $request, $id)
    {


        // Update the agent's information
        $agent = User::findOrFail($id); // Assuming your model is named 'User'
        $agent->name = $request->name;
        $agent->email = $request->email;
        $agent->address =$request->address;
        $agent->phone = $request->phone;
        $agent->status = $request->status; // Update the status field

        // Save the changes to the database
        $agent->save();

        // Log the update action
        $text = "le agent a été modifier le organisateur";
        $data = new Mouvement();
        $data->user_id = Auth::id();
        $data->text = $text;
        $data->save();

        // Send email
        Mail::to($request->email)->send(new statusAccount($agent));

        // Redirect back with a success message
        return back()->with('msg', 'organisateur information updated successfully.');
    }

}
