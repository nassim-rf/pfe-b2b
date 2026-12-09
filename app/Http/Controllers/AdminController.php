<?php

namespace App\Http\Controllers;

use App\Mail\createAccount;
use App\Mail\reclamationMail;
use App\Mail\statusAccount;
use App\Models\Abonnement;
use App\Models\Contract;
use App\Models\Mouvement;
use App\Models\reclamation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function index()
    {
        $countAgent = User::where('role','agent')->count();
        $countCommercial = User::where('role','commercial')->count();
        $countOrganisateur = User::where('role','organisateur')->count();
        $countReclamation = reclamation::count();

        return view('admin.index',compact('countReclamation','countCommercial','countAgent','countOrganisateur'));
    }

    public  function showAgentList()
    {
        $agentsActive = User::where('role','agent')
            ->where('status',0)->latest()->get();
        $agentsPending = User::where('role','agent')
            ->where('status',1)->latest()->get();
        $agentsBanned = User::where('role','agent')
            ->where('status',2)->latest()->get();
        return view('admin.user.agent.list',compact('agentsActive','agentsPending','agentsBanned'));
    }

    public function handleAddAgent(Request $request){
        $user = new User();
        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            return back()->with('error', 'This account already exists.');
        } else {
            $password = $this->generateRandomPassword();
            $user->name = $request->name;
            $user->mat_fiscale = $request->mat_fiscale;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->fix = $request->fix;
            $user->address = $request->address;
            $user->password = Hash::make($password);

            // Assuming you have implemented the generateRandomPassword() function
            Mail::to($request->email)->send(new createAccount($password));

            $user->save();
            return back()->with('msg', 'Account created successfully.');
        }
    }
    private function generateRandomPassword() {
        return \Illuminate\Support\Str::random(10); // Generate a random password with 10 characters
    }
    public function handleDeleteAgent($id)
    {
        $agent = User::find($id)->delete();
        return back()->with('msg','agent deleted with success.');
    }
    public  function handleEditAgent($id)
    {
        $agent = User::find($id);
        return view('admin.user.agent.edit',compact('agent'));
    }

    public function handleUpdateAgent(Request $request, $id)
    {
        $agent = User::findOrFail($id); // Assuming your model is named 'User'
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'mat_fiscale' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$agent->id,
            'address' => 'required|string|max:255',
            'fix' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'status' => 'required|in:0,1,2', // Validate the status field
        ]);

        // Update the agent's information
        $agent->name = $validatedData['name'];
        $agent->mat_fiscale = $validatedData['mat_fiscale'];
        $agent->email = $validatedData['email'];
        $agent->address = $validatedData['address'];
        $agent->fix = $validatedData['fix'];
        $agent->phone = $validatedData['phone'];
        $agent->status = $validatedData['status']; // Update the status field
        // Save the changes to the database
        $agent->update();
        Mail::to($request->email)->send(new statusAccount($agent));
        // Redirect back with a success message
        return back()->with('msg', 'Agent information updated successfully.');
    }
    public function showReclamation()
    {
        $reclamations = reclamation::latest()->get();
        return view('admin.reclamation.list',compact('reclamations'));
    }
    public function handleUpdateReclamation(Request $request, $id)
    {
        $data = Reclamation::findOrFail($id);
        $data->status = $request->status;
        $data->update();
        // Send email notification to the agent
        Mail::to($data->user->email)->send(new reclamationMail($data));
        return back()->with('msg','Change status');
    }
    public  function showAbonnement()
    {
        $abonnements = Abonnement::all();
        return view('admin.abonnement.list',compact('abonnements'));
    }
    public function handleAddAbonnement(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'month' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        // Create a new subscription plan using the validated data
        $subscription = new Abonnement();
        $subscription->title = $validatedData['title'];
        $subscription->price = $validatedData['price'];
        $subscription->month = $validatedData['month'];
        $subscription->description = $validatedData['description'];

        // Save the subscription plan to the database
        $subscription->save();

        // Optionally, you can return a response to indicate success
        return redirect()->back()->with('msg', 'Subscription plan added successfully.');
    }
    public function handleDeleteAbonnement($id)
    {
        $data = Abonnement::find($id)->delete();
        return back()->with('msg','abonnement deleted with success.');
    }
    public function handleUpdateAbonnement(Request $request ,$id)
    {
        // Find the subscription by ID
        $abonnement = Abonnement::findOrFail($id);

        // Update the subscription attributes individually
        $abonnement->title = $request->title;
        $abonnement->price = $request->price;
        $abonnement->month = $request->month;
        $abonnement->description = $request->description;

        // Save the updated subscription
        $abonnement->update();

        // Redirect back with a success message
        return redirect()->back()->with('msg', 'Subscription updated successfully.');
    }
    public  function showCommercialList()
    {
        $commercialsActive = User::where('role','commercial')
            ->where('status',0)->latest()->get();
        $commercialsPending = User::where('role','commercial')
            ->where('status',1)->latest()->get();
        $commercialsBanned = User::where('role','commercial')
            ->where('status',2)->latest()->get();
        return view('admin.user.commercial.list',compact('commercialsActive','commercialsPending','commercialsBanned'));
    }
    public function handleAddCommercial(Request $request){
        $user = new User();
        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            return back()->with('error', 'This account already exists.');
        } else {
            $password = $this->generateRandomPassword();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->role = "commercial";
            $user->password = Hash::make($password);

            // Assuming you have implemented the generateRandomPassword() function
            Mail::to($request->email)->send(new createAccount($password));

            $user->save();
            return back()->with('msg', 'Account created successfully.');
        }
    }
    public function handleDeleteCommercial($id)
    {
        $agent = User::find($id)->delete();
        return back()->with('msg','agent deleted with success.');
    }
    public  function handleEditCommercial($id)
    {
        $commercial = User::find($id);
        return view('admin.user.commercial.edit',compact('commercial'));
    }
    public function handleUpdateCommercial(Request $request, $id)
    {
        $agent = User::findOrFail($id); // Assuming your model is named 'User'
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$agent->id,
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'status' => 'required|in:0,1,2', // Validate the status field
        ]);

        // Update the agent's information
        $agent->name = $validatedData['name'];
        $agent->email = $validatedData['email'];
        $agent->address = $validatedData['address'];
        $agent->phone = $validatedData['phone'];
        $agent->status = $validatedData['status']; // Update the status field
        // Save the changes to the database
        $agent->update();
        Mail::to($request->email)->send(new statusAccount($agent));
        // Redirect back with a success message
        return back()->with('msg', 'Commercial information updated successfully.');
    }
    public function showAdminProfile()
    {
        return view('admin.profile');
    }
    public function handleUpdateProfile(Request $request) {
        $user = Auth::user(); // Récupérer l'utilisateur actuellement authentifié

        // Valider les données du formulaire
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'picture' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Mettre à jour les attributs de l'utilisateur avec les données du formulaire
        $user->name = $request->name;
        $user->email = $request->email;
        // Gérer le téléchargement de la nouvelle image de profil, si elle est fournie
        if ($request->hasFile('picture')) {
            $image = $request->file('picture');
            $imageName = $image->getClientOriginalName(); // Obtenir le nom d'origine du fichier
            $image->move('uploads/admin/profile', $imageName); // Déplacer le fichier vers le dossier de destination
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
        return view('admin.contract',compact('agents','contracts'));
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

    public function showListMouvement()
    {
        $datas = Mouvement::latest()->paginate(5);
        return view('admin.mouvement', compact('datas'));
    }


}
