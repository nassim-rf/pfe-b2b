@extends('layouts.app_agent')
@section('content')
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
        <div class="midde_cont">
            <div class="container-fluid">
                <div class="row column_title">
                    <div class="col-md-12">
                        <div class="page_title">
                            <h2>Réclamations</h2>
                        </div>
                    </div>
                </div>
                <!-- row -->
                <div class="row column1">
                    <div class="col-md-12">
                        <div class="white_shd full margin_bottom_30">
                            <div class="full graph_head">
                                <div class="heading1 margin_0">
                                    <h2>Mes Réclamations</h2>
                                </div>
                                <div class="heading1 margin_0" style="float: right;">
                                    <button  data-toggle="modal" data-target="#myModalAdd" class="btn" style="background: #f43140;color: white">Ajouter <i class="fa fa-plus"></i></button>
                                </div>
                            </div>
                            <div class="full price_table padding_infor_info">
                                <div class="row">
                                    <!-- column price -->
                                    @if($reclamations->isEmpty())
                                        <div class="alert alert-warning" role="alert">
                                            Aucun reclamation n'est disponible pour le moment.
                                        </div>
                                    @else
                                        <div class="row m-1 justify-content-center">
                                        @foreach($reclamations as $item)
                                            <div class="col-md-12">
                                                <div class="card border-dark mb-3">
                                                    <div class="card-header bg-transparent border-dark">

                                                        @if($item->status == "0")
                                                            <div class="badge badge-warning">En attente</div>
                                                        @endif

                                                        @if($item->status == "1")
                                                            <div class="badge badge-danger">refuseé</div>
                                                        @endif

                                                        @if($item->status == "2")
                                                            <div class="badge badge-success">accepteé</div>
                                                        @endif

                                                        <div class="right" style="float: right">
                                                            @if($item->status == "1")
                                                                <a data-toggle="modal" data-target="#myModalShowCause{{$item->id}}" class="btn btn-secondary"> <i class="fa fa-comment text-white"></i> </a>
                                                            @endif
                                                        </div>
                                                    </div>


                                                    <div class="card-body text-success">
                                                        <h5 class="card-title">{{$item->title}}</h5>
                                                        <p class="card-text">{{$item->description}}</p>
                                                    </div>
                                                    <div class="card-footer bg-transparent border-dark">Date de création : {{$item->created_at->format("d-m-y")}}</div>
                                                </div>
                                            </div>
                                                <div class="modal fade" id="myModalEdit{{$item->id}}">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">Edit Réclamation</h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <!-- Modal body -->
                                                            <form method="post" action="{{url('agent/reclamation/update',$item->id)}}">
                                                                @csrf
                                                                @method('put')
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <label>Title</label>
                                                                            <input type="text" class="form-control" name="title" value="{{$item->title}}">
                                                                        </div>
                                                                    </div>

                                                                    <div class="row mt-3">
                                                                        <div class="col-md-12">
                                                                            <label>Description</label>
                                                                            <textarea class="form-control" name="description">{{$item->description}}</textarea>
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


                                                <div class="modal fade" id="myModalShowCause{{$item->id}}">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">Show Reason for refusal</h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <textarea class="form-control" rows="3" readonly>{{$item->cause}}</textarea>
                                                            </div>
                                                            <!-- Modal footer -->
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Fermer</button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>


                                        @endforeach
                                        </div>
                                    @endif
                                    <!-- end column price -->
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

    <div class="modal fade" id="myModalAdd">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Envoyer Reclamation</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <form method="post" action="{{url('agent/reclamation/add')}}">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <label>Title</label>
                                <input type="text" class="form-control" name="title">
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


