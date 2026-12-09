@extends('layouts.app_agent')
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
                        <h2>Gérer les organisateurs</h2>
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
                                                <a class="nav-item nav-link" id="nav-add-tab2" data-toggle="tab" href="#nav-add_s2" role="tab" aria-controls="nav-add_s2" aria-selected="false">Ajouter Organisateur</a>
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
                                                                    <h2>Organisateur Active</h2>
                                                                </div>
                                                            </div>
                                                            <div class="table_section padding_infor_info">
                                                                <div class="table-responsive-sm">
                                                                    <table class="table table-bordered table-hover">
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Nom</th>
                                                                            <th>Email</th>
                                                                            <th>Télephone</th>
                                                                            <th>Addresse</th>
                                                                            <th>Status</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @if(is_array($commercialsActive) && count($commercialsActive) > 0)
                                                                            <tr>
                                                                                <td colspan="8">Aucune donnée disponible</td>
                                                                            </tr>
                                                                        @else
                                                                            @foreach($commercialsActive as $item)
                                                                                <tr>
                                                                                    <td>{{$item->name}}</td>
                                                                                    <td>{{$item->email}}</td>
                                                                                    <td>{{$item->phone}}</td>
                                                                                    <td>{{$item->address}}</td>
                                                                                    <td>
                                                                                        @if($item->status == 0)
                                                                                            <div class="badge badge-success">Active</div>
                                                                                        @elseif($item->status == 1)
                                                                                            <div class="badge badge-warning">En attent</div>
                                                                                        @elseif($item->status == 2)
                                                                                            <div class="badge badge-danger">Réfusée</div>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td>
                                                                                        <a href="{{url('agent/organisateur/edit',$item->id)}}" class="btn btn-info" style="color: white"> <i class="fa fa-pencil"></i> </a>
                                                                                        <a href="{{url('agent/organisateur/delete',$item->id)}}" class="btn btn-danger" style="color: white" onclick="return confirm('Are you sure you want to delete this agent?')"> <i class="fa fa-trash"></i> </a>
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
                                                                    <h2>organisateur En attent</h2>
                                                                </div>
                                                            </div>
                                                            <div class="table_section padding_infor_info">
                                                                <div class="table-responsive-sm">
                                                                    <table class="table table-bordered table-hover">
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Nom</th>
                                                                            <th>Email</th>
                                                                            <th>Télephone</th>
                                                                            <th>Addresse</th>
                                                                            <th>Status</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @if(!empty($commercialsPending) && $commercialsPending->isEmpty())
                                                                            <tr>
                                                                                <td colspan="8">Aucune donnée disponible</td>
                                                                            </tr>
                                                                        @else
                                                                            @foreach($commercialsPending as $item)
                                                                                <tr>
                                                                                    <td>{{$item->name}}</td>
                                                                                    <td>{{$item->email}}</td>
                                                                                    <td>{{$item->phone}}</td>
                                                                                    <td>{{$item->address}}</td>
                                                                                    <td>
                                                                                        @if($item->status == 0)
                                                                                            <div class="badge badge-success">Active</div>
                                                                                        @elseif($item->status == 1)
                                                                                            <div class="badge badge-warning">En attent</div>
                                                                                        @elseif($item->status == 2)
                                                                                            <div class="badge badge-danger">Réfusée</div>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td>
                                                                                        <a href="{{url('agent/organisateur/edit',$item->id)}}" class="btn btn-info" style="color: white"> <i class="fa fa-pencil"></i> </a>
                                                                                        <a href="{{url('agent/organisateur/delete',$item->id)}}" class="btn btn-danger" style="color: white" onclick="return confirm('Are you sure you want to delete this organisateur?')"> <i class="fa fa-trash"></i> </a>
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
                                                                    <h2>Commercial Réfusée</h2>
                                                                </div>
                                                            </div>
                                                            <div class="table_section padding_infor_info">
                                                                <div class="table-responsive-sm">
                                                                    <table class="table table-bordered table-hover">
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Nom</th>
                                                                            <th>Email</th>
                                                                            <th>Télephone</th>
                                                                            <th>Addresse</th>
                                                                            <th>Status</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @if(is_array($commercialsBanned) && count($commercialsBanned) > 0)
                                                                            <tr>
                                                                                <td colspan="8">Aucune donnée disponible</td>
                                                                            </tr>
                                                                        @else
                                                                        <tr>
                                                                            @foreach($commercialsBanned as $item)
                                                                                <td>{{$item->name}}</td>
                                                                                <td>{{$item->email}}</td>
                                                                                <td>{{$item->phone}}</td>
                                                                                <td>{{$item->address}}</td>
                                                                                <td>
                                                                                    @if($item->status == 0)
                                                                                        <div class="badge badge-success">Active</div>
                                                                                    @endif
                                                                                    @if($item->status == 1)
                                                                                        <div  class="badge badge-warning">En attent</div>
                                                                                    @endif
                                                                                    @if($item->status == 2)
                                                                                        <div class="badge badge-danger">Réfusée</div>
                                                                                    @endif

                                                                                </td>
                                                                                <td>
                                                                                    <a href="{{url('agent/organisateur/edit',$item->id)}}" class="btn btn-info" style="color: white"> <i class="fa fa-pencil"></i> </a>
                                                                                    <a href="{{url('agent/organisateur/delete',$item->id)}}" class="btn btn-danger" style="color: white" onclick="return confirm('Are you sure you want to delete this agent?')"> <i class="fa fa-trash"></i> </a>
                                                                                </td>

                                                                            @endforeach
                                                                            @endif
                                                                        </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="nav-add_s2" role="tabpanel" aria-labelledby="nav-add-tab">
                                                <form method="post" action="{{url('agent/organisateur/add')}}">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Nom</label>
                                                            <input type="text" class="form-control" name="name" id="exampleInputEmail1" aria-describedby="emailHelp" required>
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


