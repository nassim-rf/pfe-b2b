<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/404', function () {
    return view('404');
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::group(['prefix'=>'admin', 'middleware'=>['isAdmin','auth']], function(){
    Route::get('index', [\App\Http\Controllers\AdminController::class,'index'])->name('admin.index');
    Route::get('agent/list', [\App\Http\Controllers\AdminController::class,'showAgentList'])->name('admin.showAgentList');
    Route::post('agent/add', [\App\Http\Controllers\AdminController::class,'handleAddAgent'])->name('admin.handleAddAgent');
    Route::get('agent/edit/{id}', [\App\Http\Controllers\AdminController::class,'handleEditAgent'])->name('admin.handleAddAgent');
    Route::put('agent/update/{id}', [\App\Http\Controllers\AdminController::class,'handleUpdateAgent'])->name('admin.handleAddAgent');
    Route::get('agent/delete/{id}', [\App\Http\Controllers\AdminController::class,'handleDeleteAgent'])->name('admin.handleDeleteAgent');

    Route::get('commercial/list', [\App\Http\Controllers\AdminController::class,'showCommercialList'])->name('admin.showCommercialList');
    Route::post('commercial/add', [\App\Http\Controllers\AdminController::class,'handleAddCommercial'])->name('admin.handleAddCommercial');
    Route::get('commercial/edit/{id}', [\App\Http\Controllers\AdminController::class,'handleEditCommercial'])->name('admin.handleEditCommercial');
    Route::put('commercial/update/{id}', [\App\Http\Controllers\AdminController::class,'handleUpdateCommercial'])->name('admin.handleUpdateCommercial');
    Route::get('commercial/delete/{id}', [\App\Http\Controllers\AdminController::class,'handleDeleteCommercial'])->name('admin.handleDeleteCommercial');

    Route::get('reclamation/list', [\App\Http\Controllers\AdminController::class,'showReclamation'])->name('admin.showReclamation');
    Route::put('reclamation/update/{id}', [\App\Http\Controllers\AdminController::class,'handleUpdateReclamation'])->name('admin.handleUpdateReclamation');

    Route::get('abonnement/list', [\App\Http\Controllers\AdminController::class,'showAbonnement'])->name('admin.showAbonnement');
    Route::post('abonnement/add', [\App\Http\Controllers\AdminController::class,'handleAddAbonnement'])->name('admin.handleAddAbonnement');
    Route::get('abonnement/delete/{id}', [\App\Http\Controllers\AdminController::class,'handleDeleteAbonnement'])->name('admin.handleDeleteAbonnement');
    Route::put('abonnement/update/{id}', [\App\Http\Controllers\AdminController::class,'handleUpdateAbonnement'])->name('admin.handleUpdateAbonnement');

    Route::get('contract/list', [\App\Http\Controllers\AdminController::class,'showContract'])->name('admin.showContract');
    Route::post('contract/add', [\App\Http\Controllers\AdminController::class,'handleAddContract'])->name('admin.handleAddContract');
    Route::get('contract/delete/{id}', [\App\Http\Controllers\AdminController::class,'handleDeleteContract'])->name('admin.handleDeleteContract');
    Route::get('contract/download/{document}', [\App\Http\Controllers\AdminController::class,'download'])->name('admin.download');

    Route::get('mouvement/list', [\App\Http\Controllers\AdminController::class,'showListMouvement'])->name('admin.showListMouvement');


    Route::get('profile', [\App\Http\Controllers\AdminController::class,'showAdminProfile'])->name('admin.showAgentProfile');
    Route::post('profile/update', [\App\Http\Controllers\AdminController::class, 'handleUpdateProfile'])->name('admin.handleUpdateProfile');
    Route::post('password/update', [\App\Http\Controllers\AdminController::class, 'changePassword'])->name('admin.changePassword');
});

Route::group(['prefix'=>'agent', 'middleware'=>['isAgent','auth']], function(){
    Route::get('index', [\App\Http\Controllers\AgentController::class,'index'])->name('agent.index');
    Route::get('contrat', [\App\Http\Controllers\AgentController::class,'showContract'])->name('agent.showContract');
    Route::get('profile', [\App\Http\Controllers\AgentController::class,'showAgentProfile'])->name('agent.showAgentProfile');
    Route::post('profile/update', [\App\Http\Controllers\AgentController::class, 'handleUpdateProfile'])->name('agent.handleUpdateProfile');
    Route::post('password/update', [\App\Http\Controllers\AgentController::class, 'changePassword'])->name('agent.changePassword');
    Route::get('offres', [\App\Http\Controllers\AgentController::class,'showOffres'])->name('agent.showOffres');
    Route::get('reclamation', [\App\Http\Controllers\AgentController::class,'showReclamation'])->name('agent.showReclamation');
    Route::post('reclamation/add', [\App\Http\Controllers\AgentController::class,'handleAddReclamation'])->name('agent.handleAddReclamation');
    //Route::put('reclamation/update/{id}', [\App\Http\Controllers\AgentController::class,'handleUpdateReclamation'])->name('agent.handleUpdateReclamation');

    Route::get('organisateur/list', [\App\Http\Controllers\AgentController::class,'showOrganisateurList'])->name('agent.showCommercialList');
    Route::post('organisateur/add', [\App\Http\Controllers\AgentController::class,'handleAddOrganisateur'])->name('agent.handleAddCommercial');
    Route::get('organisateur/edit/{id}', [\App\Http\Controllers\AgentController::class,'handleEditOrganisateur'])->name('agent.handleEditCommercial');
    Route::put('organisateur/update/{id}', [\App\Http\Controllers\AgentController::class,'handleUpdateOrganisateur'])->name('agent.handleUpdateCommercial');
    Route::get('organisateur/delete/{id}', [\App\Http\Controllers\AgentController::class,'handleDeleteOrganisateur'])->name('agent.handleDeleteCommercial');

    Route::get('contract/download/{document}', [\App\Http\Controllers\AgentController::class,'download'])->name('agent.download');

});

Route::group(['prefix'=>'commercial', 'middleware'=>['isCommercial','auth']], function(){
    Route::get('index', [\App\Http\Controllers\CommercialController::class,'index'])->name('commercial.index');
    Route::get('contrat', [\App\Http\Controllers\CommercialController::class,'showContract'])->name('commercial.showContract');
    Route::post('contract/add', [\App\Http\Controllers\CommercialController::class,'handleAddContract'])->name('commercial.handleAddContract');
    Route::get('contract/delete/{id}', [\App\Http\Controllers\CommercialController::class,'handleDeleteContract'])->name('commercial.handleDeleteContract');
    Route::get('contract/download/{document}', [\App\Http\Controllers\CommercialController::class,'download'])->name('commercial.download');
    Route::get('reclamation/list', [\App\Http\Controllers\CommercialController::class,'showReclamation'])->name('commercial.showReclamation');
    Route::put('reclamation/update/{id}', [\App\Http\Controllers\CommercialController::class,'handleUpdateReclamation'])->name('commercial.handleUpdateReclamation');
    Route::get('profile', [\App\Http\Controllers\CommercialController::class,'showCommercialProfile'])->name('commercial.showCommercialProfile');
    Route::post('profile/update', [\App\Http\Controllers\CommercialController::class, 'handleUpdateProfile'])->name('commercial.handleUpdateProfile');
    Route::post('password/update', [\App\Http\Controllers\CommercialController::class, 'changePassword'])->name('commercial.changePassword');
    Route::get('agent/list', [\App\Http\Controllers\CommercialController::class, 'showAgentList'])->name('commercial.showAgentList');
    Route::get('mouvement/list', [\App\Http\Controllers\CommercialController::class,'showListMouvement'])->name('commercial.showListMouvement');
});

Route::group(['prefix'=>'organisateur', 'middleware'=>['isOrganisation','auth']], function(){
    Route::get('index', [\App\Http\Controllers\OrganisationController::class,'index']);
    Route::get('contrat', [\App\Http\Controllers\OrganisationController::class,'showContract']);
    Route::get('reclamation', [\App\Http\Controllers\OrganisationController::class,'showReclamation']);
    Route::post('reclamation/add', [\App\Http\Controllers\OrganisationController::class,'handleAddReclamation']);
    Route::get('contract/download/{document}', [\App\Http\Controllers\OrganisationController::class,'download']);

    Route::get('profile', [\App\Http\Controllers\OrganisationController::class,'showOrganisateurProfile'])->name('organisateur.showAgentProfile');
    Route::post('profile/update', [\App\Http\Controllers\OrganisationController::class, 'handleUpdateProfile'])->name('organisateur.handleUpdateProfile');
    Route::post('password/update', [\App\Http\Controllers\OrganisationController::class, 'changePassword'])->name('organisateur.changePassword');

});
