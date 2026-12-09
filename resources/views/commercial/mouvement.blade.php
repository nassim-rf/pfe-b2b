@extends('layouts.app_commercial')
@section('content')
    <!-- right content -->
    <div id="content">
        <div class="container-fluid">
            <div class="row column_title">
                <div class="col-md-12">
                    <div class="page_title">
                        <h2>Mouvements</h2>
                    </div>
                </div>
            </div>
            <div class="row column1">
                <div class="col-md-12">
                    <div class="white_shd full margin_bottom_30">
                        <div class="full graph_head">
                            <div class="heading1 margin_0">
                                <h2>Mouvements</h2>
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
                                                <th>Nom</th>
                                                <th style="width: 60%">Description</th>
                                                <th>Date</th>

                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($datas as $item)
                                                <tr>
                                                    <td>{{$item->id}}</td>
                                                    <td>{{$item->user->name}} <i data-toggle="modal" data-target="#myModal{{$item->id}}" style="cursor: pointer" class="fa fa-eye ml-3"></i></td>
                                                    <td><a>{{$item->text}}</a></td>
                                                    <td>{{$item->created_at}}</td>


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
                                                                            <input  type="tel" pattern="[0-9]{8}" class="form-control" value="{{$item->user->phone}}" readonly required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label>Fix</label>
                                                                            <input  type="tel" pattern="[0-9]{8}"  class="form-control" value="{{$item->user->fix}}" readonly required>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row mt-3">
                                                                        <div class="col-md-6">
                                                                            <label>Address</label>
                                                                            <input type="text" class="form-control" value="{{$item->user->address}}" readonly required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label>Matricule fiscale</label>
                                                                            <input type="text"  class="form-control" value="{{$item->user->mat_fiscale}}" readonly required >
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
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-6"> <!-- Adjust the column size as per your preference -->
                            <div class="text-center">
                                {{$datas->links()}}
                            </div>
                        </div>
                    </div>
                </div>


                <!-- end row -->
            </div>
        </div>
    </div>
@endsection
