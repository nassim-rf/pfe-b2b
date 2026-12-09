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


    <!-- right content -->
    <div id="content">
        <div class="container-fluid">
            <div class="row column_title">
                <div class="col-md-12">
                    <div class="page_title">
                        <h2>Reclamations</h2>
                    </div>
                </div>
            </div>
            <div class="row column1">
                <div class="col-md-12">
                    <div class="white_shd full margin_bottom_30">
                        <div class="full graph_head">
                            <div class="heading1 margin_0">
                                <h2>Reclamations</h2>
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
                                                            <div class="badge badge-warning"> pending </div>
                                                        @endif

                                                        @if($item->status == 1)
                                                            <div class="badge badge-danger"> refuseé </div>
                                                        @endif

                                                        @if($item->status == 2)
                                                            <div class="badge badge-success"> accepteé </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($item->status == "0")
                                                            <a data-toggle="modal" data-target="#myModalEdit{{$item->id}}" class="btn btn-info"> <i class="fa fa-pencil text-white"></i> </a>
                                                        @endif

                                                        @if($item->status == "1")
                                                            <a data-toggle="modal" data-target="#myModalShowCause{{$item->id}}" class="btn btn-secondary"> <i class="fa fa-info-circle text-white"></i> </a>
                                                        @endif

                                                    </td>

                                                    <div class="modal fade" id="myModalEdit{{$item->id}}">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <!-- Modal Header -->
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">Edit reclamation</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <!-- Modal body -->
                                                                <form method="post" action="{{url('commercial/reclamation/update',$item->id)}}">
                                                                    @csrf
                                                                    @method('put')
                                                                    <div class="modal-body">
                                                                        <div class="col-md-12">
                                                                            <label for="exampleInputPassword1" class="form-label">Status</label>
                                                                            <select name="status" class="form-control status-select">
                                                                                <option value="1" {{ $item->status == 1 ? 'selected' : '' }}>Refusé</option>
                                                                                <option value="2" {{ $item->status == 2 ? 'selected' : '' }}>Accepted</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="collapse" id="refuseCollapse{{$item->id}}">
                                                                            <div class="col-md-12 mt-3">
                                                                                <label for="refuseReason{{$item->id}}" class="form-label">Reason for refusal</label>
                                                                                <textarea class="form-control" id="refuseReason{{$item->id}}" name="refuse_reason" rows="3">{{$item->cause}}</textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- Modal footer -->
                                                                    <div class="modal-footer">
                                                                        <button type="submit" class="btn btn-success">Update</button>
                                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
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
                                                                            <input type="text" class="form-control" value="{{$item->user->name}}" readonly>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label>email</label>
                                                                            <input type="text"  class="form-control" value="{{$item->user->email}}" readonly>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row mt-3">
                                                                        <div class="col-md-6">
                                                                            <label>Téléphone</label>
                                                                            <input type="text" class="form-control" value="{{$item->user->phone}}" readonly>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label>Fix</label>
                                                                            <input type="text"  class="form-control" value="{{$item->user->fix}}" readonly>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row mt-3">
                                                                        <div class="col-md-6">
                                                                            <label>Address</label>
                                                                            <input type="text" class="form-control" value="{{$item->user->address}}" readonly>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label>Matricule fiscale</label>
                                                                            <input type="text"  class="form-control" value="{{$item->user->mat_fiscale}}" readonly>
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
                                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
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

    <script>
        $(document).ready(function(){
            $('.status-select').change(function(){
                var selectedValue = $(this).val();
                var reclamationId = $(this).closest('.modal').attr('id').replace('myModalEdit', '');

                if(selectedValue == 1) { // If status is "Refusé"
                    $('#refuseCollapse'+reclamationId).collapse('show');
                } else {
                    $('#refuseCollapse'+reclamationId).collapse('hide');
                }
            });
        });
    </script>

@endsection


