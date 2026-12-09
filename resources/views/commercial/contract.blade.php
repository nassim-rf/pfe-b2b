@extends('layouts.app_commercial')
@section('content')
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
    <!-- Inclure la bibliothèque Select2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <div id="content">
        <div class="midde_cont">
            <div class="container-fluid">
                <div class="row column_title">
                    <div class="col-md-12">
                        <div class="page_title">
                            <h2>Gérer les contrats</h2>
                        </div>
                    </div>
                </div>
                <!-- row -->
                <div class="row column1">
                    <div class="col-md-12">
                        <div class="white_shd full margin_bottom_30">
                            <div class="full graph_head">
                                <div class="heading1 margin_0">
                                    <h2>Contrats</h2>
                                </div>
                                <div class="heading1 margin_0" style="float: right;">
                                    <button  data-toggle="modal" data-target="#myModalAdd" class="btn" style="background: #f43140;color: white">Ajouter <i class="fa fa-plus"></i></button>
                                </div>
                            </div>
                            <div class="full price_table padding_infor_info">
                                <div class="row">
                                    <!-- column contact -->
                                    @foreach($contracts as $contract)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 profile_details margin_bottom_30">
                                            <div class="contact_blog">
                                                <h4 class="brief">Contract Information</h4>
                                                <div class="contact_inner">
                                                    <div class="left">
                                                        <h4>Agent: {{$contract->user->name}}</h4>

                                                        <ul class="list-unstyled">
                                                            <li style="font-size: 12px;"><i class="fa fa-calendar"></i> Date de début: {{ $contract->date_d }}</li>
                                                            <li style="font-size: 12px;"><i class="fa fa-calendar"></i> Date de fin: {{ $contract->date_f }}</li>
                                                        </ul>
                                                    </div>
                                                    <div class="right">
                                                        <div class="profile_contacts">

                                                            @if($contract->user->picture == "")
                                                                <img class="img-responsive" src="{{ asset('uploads/admin/profile/'. $contract->user->picture) }}" alt="#" />
                                                            @else
                                                                <img class="img-responsive" src="{{ asset('assets/logo/placeholder.jpg') }}" alt="#" />
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="right">
                                                        <div class="profile_contacts">
                                                            <!-- You can place an image or icon here if needed -->
                                                        </div>
                                                    </div>
                                                    <div class="bottom_list">
                                                        <div class="left_rating">
                                                            <a  href="{{url('commercial/contract/delete',$contract->id)}}" onclick="return confirm('Are you sure you want to delete this contract?')" type="button" class="btn btn-danger btn-xs"> <i class="fa fa-trash-o"></i>
                                                            </a>
                                                        </div>
                                                        <div class="right_button">
                                                            @if($contract->document)
                                                                <a href="{{ url('commercial/contract/download', $contract->document) }}" class="btn btn-secondary"><i class="fa fa-file-pdf-o"></i> téléchager</a>
                                                            @else
                                                                No document attached
                                                            @endif
                                                            <!-- You can add buttons or actions here if needed -->
                                                            <button type="button" data-toggle="modal" data-target="#myModal{{$contract->id}}" class="btn btn-primary btn-xs">
                                                                <i class="fa fa-eye"></i> View Détail
                                                            </button>
                                                            <div class="modal fade" id="myModal{{$contract->id}}">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <!-- Modal Header -->
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">Détail Agent</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                        <!-- Modal body -->
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <label>Nom de organisme</label>
                                                                                    <input type="text" class="form-control" value="{{$contract->user->name}}" readonly>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <label>email</label>
                                                                                    <input type="text"  class="form-control" value="{{$contract->user->email}}" readonly>
                                                                                </div>
                                                                            </div>

                                                                            <div class="row mt-3">
                                                                                <div class="col-md-6">
                                                                                    <label>Téléphone</label>
                                                                                    <input type="text" class="form-control" value="{{$contract->user->phone}}" readonly>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <label>Fix</label>
                                                                                    <input type="text"  class="form-control" value="{{$contract->user->fix}}" readonly>
                                                                                </div>
                                                                            </div>

                                                                            <div class="row mt-3">
                                                                                <div class="col-md-6">
                                                                                    <label>Address</label>
                                                                                    <input type="text" class="form-control" value="{{$contract->user->address}}" readonly>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <label>Matricule fiscale</label>
                                                                                    <input type="text"  class="form-control" value="{{$contract->user->mat_fiscale}}" readonly>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <!-- Modal footer -->
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <!-- end column contact blog -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->
                </div>
                <!-- footer -->
                <div class="container-fluid">
                    <div class="footer">
                        <p>Copyright © 2024 Designed by Tunisair. All rights reserved.<br><br>
                        </p>
                    </div>
                </div>
            </div>
            <!-- end dashboard inner -->
        </div>
    </div>

    <div class="modal fade" id="myModalAdd">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Ajouter Contrat</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <form method="post" action="{{url('commercial/contract/add')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Agent</label> <br>
                                <style>
                                    .select2-container--default .select2-selection--single {
                                        width: 220px; /* Ajustez la valeur en pixels selon vos besoins */
                                    }
                                </style>
                                    <select class="js-example-placeholder-single js-states form-control select2"
                                            id="departement" name="agent_id">
                                        <option></option>
                                       @foreach($agents as $agent)
                                           <option value="{{$agent->id}}">{{$agent->mat_fiscale}}</option>
                                       @endforeach
                                    </select>
                            </div>
                            <div class="col-md-6">
                                <label for="doc">Document</label>
                                <input type="file" class="form-control" name="document" id="doc">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label>Date de debut</label>
                                <input type="date" class="form-control" name="date_d">
                            </div>

                            <div class="col-md-6">
                                <label>Date Fin</label>
                                <input type="date" class="form-control" name="date_f">
                            </div>
                        </div>
                    </div>
                    <!-- Modal footer -->
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" >Ajouter</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Inclure jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Inclure la bibliothèque Select2 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <!-- Script jQuery pour activer Select2 -->
    <script>
        $(".js-example-placeholder-single").select2({
            placeholder: "{{ __('Choisir Agent') }}",
            allowClear: true
        });

    </script>
@endsection
