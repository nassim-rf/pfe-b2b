@extends('layouts.app_admin')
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


    <!-- right content -->
    <div id="content">
        <div class="container-fluid">
            <div class="row column_title">
                <div class="col-md-12">
                    <div class="page_title">
                        <h2>Gérer les agents</h2>
                    </div>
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
                                                <a class="nav-item nav-link active" id="nav-home-tab2" data-toggle="tab" href="#nav-home_s2" role="tab" aria-controls="nav-home_s2" aria-selected="true">Active</a>
                                                <a class="nav-item nav-link" id="nav-profile-tab2" data-toggle="tab" href="#nav-profile_s2" role="tab" aria-controls="nav-profile_s2" aria-selected="false">En attent</a>
                                                <a class="nav-item nav-link" id="nav-contact-tab2" data-toggle="tab" href="#nav-contact_s2" role="tab" aria-controls="nav-contacts_s2" aria-selected="false">Réfusée</a>
                                                <a class="nav-item nav-link" id="nav-add-tab2" data-toggle="tab" href="#nav-add_s2" role="tab" aria-controls="nav-add_s2" aria-selected="false">Ajouter Agent</a>
                                            </div>
                                        </nav>
                                        <div class="tab-content" id="nav-tabContent_2">
                                            <div class="tab-pane fade show active" id="nav-home_s2" role="tabpanel" aria-labelledby="nav-home-tab">
                                                <div class="row">
                                                    <!-- table section -->
                                                    <div class="col-md-12">
                                                        <div class="white_shd full margin_bottom_30">
                                                            <div class="full graph_head">
                                                                <div class="heading1 margin_0">
                                                                    <h2>Agent Active</h2>
                                                                </div>
                                                            </div>
                                                            <div class="table_section padding_infor_info">
                                                                <div class="table-responsive-sm">
                                                                    <table class="table table-bordered table-hover">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Matricule fiscale</th>
                                                                                <th>Nom de organisme</th>
                                                                                <th>Email</th>
                                                                                <th>Télephone</th>
                                                                                <th>Fix</th>
                                                                                <th>Addresse</th>
                                                                                <th>Status</th>
                                                                                <th>Action</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @if($agentsActive->isEmpty())
                                                                            <tr>
                                                                                <td colspan="8">Aucune donnée disponible</td>
                                                                            </tr>
                                                                        @else
                                                                            @foreach($agentsActive as $agent)
                                                                                <tr>
                                                                                    <td>{{$agent->mat_fiscale}}</td>
                                                                                    <td>{{$agent->name}}</td>
                                                                                    <td>{{$agent->email}}</td>
                                                                                    <td>{{$agent->phone}}</td>
                                                                                    <td>{{$agent->fix}}</td>
                                                                                    <td>{{$agent->address}}</td>
                                                                                    <td>
                                                                                        @if($agent->status == 0)
                                                                                            <div class="badge badge-success">Active</div>
                                                                                        @elseif($agent->status == 1)
                                                                                            <div class="badge badge-warning">En attent</div>
                                                                                        @elseif($agent->status == 2)
                                                                                            <div class="badge badge-danger">Réfusée</div>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td>
                                                                                        <a href="{{url('admin/agent/edit',$agent->id)}}" class="btn btn-info" style="color: white"> <i class="fa fa-pencil"></i> </a>
                                                                                        <a href="{{url('admin/agent/delete',$agent->id)}}" class="btn btn-danger" style="color: white" onclick="return confirm('Are you sure you want to delete this agent?')"> <i class="fa fa-trash"></i> </a>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="nav-profile_s2" role="tabpanel" aria-labelledby="nav-profile-tab">
                                                <div class="row">
                                                    <!-- table section -->
                                                    <div class="col-md-12">
                                                        <div class="white_shd full margin_bottom_30">
                                                            <div class="full graph_head">
                                                                <div class="heading1 margin_0">
                                                                    <h2>Agent En attent</h2>
                                                                </div>
                                                            </div>
                                                            <div class="table_section padding_infor_info">
                                                                <div class="table-responsive-sm">
                                                                    <table class="table table-bordered table-hover">
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Matricule fiscale</th>
                                                                            <th>Nom de organisme</th>
                                                                            <th>Email</th>
                                                                            <th>Télephone</th>
                                                                            <th>Fix</th>
                                                                            <th>Addresse</th>
                                                                            <th>Status</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @if($agentsPending->isEmpty())
                                                                            <tr>
                                                                                <td colspan="8">Aucune donnée disponible</td>
                                                                            </tr>
                                                                        @else
                                                                            @foreach($agentsPending as $agent)
                                                                                <tr>
                                                                                    <td>{{$agent->mat_fiscale}}</td>
                                                                                    <td>{{$agent->name}}</td>
                                                                                    <td>{{$agent->email}}</td>
                                                                                    <td>{{$agent->phone}}</td>
                                                                                    <td>{{$agent->fix}}</td>
                                                                                    <td>{{$agent->address}}</td>
                                                                                    <td>
                                                                                        @if($agent->status == 0)
                                                                                            <div class="badge badge-success">Active</div>
                                                                                        @elseif($agent->status == 1)
                                                                                            <div class="badge badge-warning">En attent</div>
                                                                                        @elseif($agent->status == 2)
                                                                                            <div class="badge badge-danger">Réfusée</div>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td>
                                                                                        <a href="{{url('admin/agent/edit',$agent->id)}}" class="btn btn-info" style="color: white"> <i class="fa fa-pencil"></i> </a>
                                                                                        <a href="{{url('admin/agent/delete',$agent->id)}}" class="btn btn-danger" style="color: white" onclick="return confirm('Are you sure you want to delete this agent?')"> <i class="fa fa-trash"></i> </a>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="nav-contact_s2" role="tabpanel" aria-labelledby="nav-contact-tab">
                                                <div class="row">
                                                    <!-- table section -->
                                                    <div class="col-md-12">
                                                        <div class="white_shd full margin_bottom_30">
                                                            <div class="full graph_head">
                                                                <div class="heading1 margin_0">
                                                                    <h2>Agent Réfusée</h2>
                                                                </div>
                                                            </div>
                                                            <div class="table_section padding_infor_info">
                                                                <div class="table-responsive-sm">
                                                                    <table class="table table-bordered table-hover">
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Matricule fiscale</th>
                                                                            <th>Nom de organisme</th>
                                                                            <th>Email</th>
                                                                            <th>Télephone</th>
                                                                            <th>Fix</th>
                                                                            <th>Addresse</th>
                                                                            <th>Status</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @if($agentsBanned->isEmpty())
                                                                            <tr>
                                                                                <td colspan="8">Aucune donnée disponible</td>
                                                                            </tr>
                                                                        @else
                                                                        <tr>
                                                                            @foreach($agentsBanned as $agent)
                                                                                <td>{{$agent->mat_fiscale}}</td>
                                                                                <td>{{$agent->name}}</td>
                                                                                <td>{{$agent->email}}</td>
                                                                                <td>{{$agent->phone}}</td>
                                                                                <td>{{$agent->fix}}</td>
                                                                                <td>{{$agent->address}}</td>
                                                                                <td>
                                                                                    @if($agent->status == 0)
                                                                                        <div class="badge badge-success">Active</div>
                                                                                    @endif
                                                                                    @if($agent->status == 1)
                                                                                        <div  class="badge badge-warning">En attent</div>
                                                                                    @endif
                                                                                    @if($agent->status == 2)
                                                                                        <div class="badge badge-danger">Réfusée</div>
                                                                                    @endif

                                                                                </td>
                                                                                <td>
                                                                                    <a href="{{url('admin/agent/edit',$agent->id)}}" class="btn btn-info" style="color: white"> <i class="fa fa-pencil"></i> </a>
                                                                                    <a href="{{url('admin/agent/delete',$agent->id)}}" class="btn btn-danger" style="color: white" onclick="return confirm('Are you sure you want to delete this agent?')"> <i class="fa fa-trash"></i> </a>
                                                                                </td>

                                                                            @endforeach
                                                                        </tr>
                                                                        @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="nav-add_s2" role="tabpanel" aria-labelledby="nav-add-tab">
                                                <form method="post" action="{{url('admin/agent/add')}}">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Nom de organisme</label>
                                                            <input type="text" class="form-control" name="name" id="exampleInputEmail1" aria-describedby="emailHelp" required>
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label for="exampleInputPassword1" class="form-label">Matricule fiscale</label>
                                                            <input type="text" class="form-control" name="mat_fiscale" id="exampleInputPassword1" required>
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Email</label>
                                                            <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" required>
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label for="exampleInputPassword1" class="form-label">Addresse</label>
                                                            <input type="text" class="form-control" name="address" id="exampleInputPassword1" required>
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Fix</label>
                                                            <input type="tel" pattern="[0-9]{8}" class="form-control" name="fix" id="exampleInputEmail1" aria-describedby="emailHelp" required>
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label for="exampleInputPassword1" class="form-label">Téléphone</label>
                                                            <input type="tel" pattern="[0-9]{8}" class="form-control" name="phone" id="exampleInputPassword1" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <button style="background: #ff5722;color: white;" type="submit" class="btn  text-center">Envoyer</button>
                                                    </div>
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
            <!-- row -->

        </div>
    </div>
@endsection


