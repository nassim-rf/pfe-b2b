@extends('layouts.app_agent')
@section('content')
    <!-- right content -->
    @if(session('msg'))
        <script>
            $(document).ready(function(){
                toastr.options = {
                    "positionClass": "toast-bottom-left",
                };

                @if(session('msg'))
                toastr.success('{{ session('msg') }}');
                @endif
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            $(document).ready(function(){
                toastr.options = {
                    "positionClass": "toast-bottom-left",
                };

                @if(session('error'))
                toastr.warning('{{ session('error') }}');
                @endif
            });
        </script>
    @endif
    <div id="content">
        <div class="midde_cont">
            <div class="container-fluid">
                <div class="row column_title">
                    <div class="col-md-12">
                        <div class="page_title">
                       <h2>Informations de profil</h2>
                        </div>
                    </div>
                </div>
                <!-- row -->
                <div class="row column1">
                    <div class="col-md-12">
                        <div class="white_shd full margin_bottom_30">
                            <div class="full graph_head">
                                <div class="heading1 margin_0">
                                    <h2>Profil</h2>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="white_shd full margin_bottom_30">
                                    <div class="full inner_elements">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="tab_style2">
                                                    <div class="tabbar padding_infor_info">
                                                        <nav>
                                                            <div class="nav nav-tabs" id="nav-tab1" role="tablist">
                                                                <a class="nav-item nav-link active" id="nav-home-tab2" data-toggle="tab" href="#nav-home_s2" role="tab" aria-controls="nav-home_s2" aria-selected="true">Edit Profile</a>
                                                                <a class="nav-item nav-link" id="nav-profile-tab2" data-toggle="tab" href="#nav-profile_s2" role="tab" aria-controls="nav-profile_s2" aria-selected="false">Edit mot de passe</a>
                                                            </div>
                                                        </nav>
                                                        <div class="tab-content" id="nav-tabContent_2">
                                                            <div class="tab-pane fade show active" id="nav-home_s2" role="tabpanel" aria-labelledby="nav-home-tab">
                                                                <div class="row">
                                                                    <!-- table section -->
                                                                    <div class="col-md-12">
                                                                        <div class="white_shd full margin_bottom_30">
                                                                            <form action="{{ url("agent/profile/update") }}" method="post" enctype="multipart/form-data">
                                                                                @csrf
                                                                                <div class="form-group">
                                                                                    <label for="name">Nom</label>
                                                                                    <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name }}" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="mat_fiscale">Matricule fiscale</label>
                                                                                    <input type="text" class="form-control" id="mat_fiscale" name="mat_fiscale" value="{{ Auth::user()->mat_fiscale }}" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="email">Email</label>
                                                                                    <input type="email" class="form-control" id="email" name="email" value="{{ Auth::user()->email }}" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="phone">Téléphone</label>
                                                                                    <input type="tel" pattern="[0-9]{8}" class="form-control" id="phone" name="phone" value="{{ Auth::user()->phone }}" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="fix">Fix</label>
                                                                                    <input type="tel" pattern="[0-9]{8}" class="form-control" id="fix" name="fix" value="{{ Auth::user()->fix }}" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="address">Adresse</label>
                                                                                    <input type="text" class="form-control" id="address" name="address" value="{{ Auth::user()->address }}" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="profile_image">Image de profil</label>
                                                                                    <input type="file" class="form-control" id="profile_image" name="picture">
                                                                                </div>
                                                                                <button type="submit"  class="btn btn-success">Mettre à jour</button>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="tab-pane fade" id="nav-profile_s2" role="tabpanel" aria-labelledby="nav-profile-tab">
                                                                <div class="row">
                                                                    <!-- table section -->
                                                                    <div class="col-md-12">
                                                                        <div class="white_shd full margin_bottom_30">
                                                                            <form action="{{ url('agent/password/update') }}" method="post">
                                                                                @csrf
                                                                                <div class="form-group">
                                                                                    <label for="current_password">Mot de passe actuel</label>
                                                                                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="new_password">Nouveau mot de passe</label>
                                                                                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="new_password_confirmation">Confirmer le nouveau mot de passe</label>
                                                                                    <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                                                                                </div>
                                                                                <button type="submit" class="btn btn-success">Changer le mot de passe</button>
                                                                            </form>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- footer -->
            <div class="container-fluid">
                <div class="footer">
                    <p>Copyright © 2024 Designed by Tunisair. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>
@endsection


