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
                        <h2>Réclamations</h2>
                    </div>
                </div>
            </div>
            <div class="row column1">
                <div class="col-md-12">
                    <div class="white_shd full margin_bottom_30">
                        <div class="full graph_head">
                            <div class="heading1 margin_0">
                                <h2>Réclamations</h2>
                            </div>
                        </div>
                        <div class="full price_table padding_infor_info">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="table-responsive-sm">
                                        <table class="table table-striped projects">
                                            <thead class="thead-dark">
                                            <tr>
                                                <th style="width: 2%">ID</th>
                                                <th>Title</th>
                                                <th style="width: 30%">Description</th>
                                                <th>Agent</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($reclamations as $item)
                                                    <tr>
                                                    <td>{{$item->id}}</td>
                                                    <td>{{$item->title}}</td>
                                                    <td><a>{{$item->description}}</a></td>
                                                    <td>{{$item->user->name}} <i data-toggle="modal" data-target="#myModal{{$item->id}}" style="cursor: pointer" class="fa fa-eye ml-3"></i></td>
                                                    <td>
                                                        @if($item->status == 0)
                                                            <div class="badge badge-warning"> En attent </div>
                                                        @endif

                                                        @if($item->status == 1)
                                                            <div class="badge badge-danger"> Refusée </div>
                                                        @endif

                                                        @if($item->status == 2)
                                                            <div class="badge badge-success"> Acceptée </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a data-toggle="modal" data-target="#myModalEdit{{$item->id}}" class="btn btn-info"> <i class="fa fa-pencil text-white"></i> </a>
                                                    </td>
                                                    <div class="modal fade" id="myModalEdit{{$item->id}}">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <!-- Modal Header -->
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">Modifier réclamation</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <!-- Modal body -->
                                                                <form method="post" action="{{url('admin/reclamation/update',$item->id)}}">
                                                                    @csrf
                                                                    @method('put')
                                                                    <div class="modal-body">
                                                                        <div class="col-md-12">
                                                                            <label for="exampleInputPassword1" class="form-label">Status</label>
                                                                            <select name="status" class="form-control">
                                                                                <option value="0" {{ $item->status == 0 ? 'selected' : '' }}>En attent</option>
                                                                                <option value="1" {{ $item->status == 1 ? 'selected' : '' }}>Réfusée</option>
                                                                                <option value="2" {{ $item->status == 2 ? 'selected' : '' }}>Acceptée</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <!-- Modal footer -->
                                                                    <div class="modal-footer">
                                                                        <button type="submit" class="btn btn-success" >Modifier</button>
                                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Fermer</button>
                                                                    </div>
                                                                </form>

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal fade" id="myModal{{$item->id}}">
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
                                                                            <input type="text" class="form-control" value="{{$item->user->name}}" readonly required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label>email</label>
                                                                            <input type="email"  class="form-control" value="{{$item->user->email}}" readonly required>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row mt-3">
                                                                        <div class="col-md-6">
                                                                            <label>Téléphone</label>
                                                                            <input type="tel" pattern="[0-9]{8}" class="form-control" value="{{$item->user->phone}}" readonly required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label>Fix</label>
                                                                            <input type="tel" pattern="[0-9]{8}"  class="form-control" value="{{$item->user->fix}}" readonly required>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row mt-3">
                                                                        <div class="col-md-6">
                                                                            <label>Address</label>
                                                                            <input type="text" class="form-control" value="{{$item->user->address}}" readonly required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label>Matricule fiscale</label>
                                                                            <input type="text"  class="form-control" value="{{$item->user->mat_fiscale}}" readonly required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- Modal footer -->
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Fermer</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
        </div>
    </div>
@endsection


