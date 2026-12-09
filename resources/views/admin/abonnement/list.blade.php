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
                        <h2>Gérer Abonnements</h2>
                    </div>
                </div>
            </div>
            <div class="row column1">
                <div class="col-md-12">
                    <div class="white_shd full margin_bottom_30">
                        <div class="full graph_head">
                            <div class="heading1 margin_0">
                                <h2>Abonnements</h2>
                            </div>
                            <div class="heading1 margin_0" style="float: right;">
                                <button  data-toggle="modal" data-target="#myModalAdd" class="btn" style="background: #f43140;color: white">Ajouter <i class="fa fa-plus"></i></button>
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
                                                <th>Prix</th>
                                                <th>Mois</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>

                                                @if($abonnements->isEmpty())
                                                    <tr>
                                                        <td colspan="8">Aucun abonnement n'est disponible pour le moment.</td>
                                                    </tr>
                                                @else
                                                    @foreach($abonnements as $item)
                                                        <tr>
                                                            <td>{{$item->id}}</td>
                                                            <td>{{$item->title}}</td>
                                                            <td><a>{{$item->description}}</a></td>
                                                            <td>{{$item->price}} TND</td>
                                                            <td>{{$item->month}} Mois</td>
                                                            <td>
                                                                <a  class="btn btn-info" data-toggle="modal" data-target="#myModalEdit{{$item->id}}" style="color: white"> <i class="fa fa-pencil"></i> </a>
                                                                <a href="{{url('admin/abonnement/delete',$item->id)}}" class="btn btn-danger" style="color: white" onclick="return confirm('Are you sure you want to delete this abonnement?')"> <i class="fa fa-trash"></i> </a>
                                                            </td>
                                                            <div class="modal fade" id="myModalEdit{{$item->id}}">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <!-- Modal Header -->
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">Edit Abonnement</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                        <!-- Modal body -->
                                                                        <form method="post" action="{{url('admin/abonnement/update',$item->id)}}">
                                                                            @csrf
                                                                            @method('put')
                                                                            <div class="modal-body">
                                                                                <div class="col-md-12">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <label>Title</label>
                                                                                            <input type="text" class="form-control" name="title" value="{{ $item->title }}">
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="row mt-3">
                                                                                        <div class="col-md-6">
                                                                                            <label>Prix</label>
                                                                                            <input type="number" class="form-control" name="price" value="{{ $item->price }}">
                                                                                        </div>

                                                                                        <div class="col-md-6">
                                                                                            <label>Mois</label>
                                                                                            <input type="number" class="form-control" name="month" value="{{ $item->month }}">
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="row mt-3">
                                                                                        <div class="col-md-12">
                                                                                            <label>Description</label>
                                                                                            <textarea class="form-control" name="description">{{ $item->description }}</textarea>
                                                                                        </div>
                                                                                    </div>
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
                <!-- end row -->
            </div>
        </div>
    </div>

    <div class="modal fade" id="myModalAdd">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Ajouter Abonnement</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <form method="post" action="{{url('admin/abonnement/add')}}">
                    @csrf
                    <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Title</label>
                                    <input type="text" class="form-control" name="title">
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Prix</label>
                                    <input type="number" class="form-control" name="price">
                                </div>

                                <div class="col-md-6">
                                    <label>Mois</label>
                                    <input type="number" class="form-control" name="month">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description"></textarea>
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
@endsection


