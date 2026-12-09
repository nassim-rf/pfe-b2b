@extends('layouts.app_commercial')
@section('content')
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
                                        <div class="tab-content" id="nav-tabContent_2">
                                            <div class="tab-pane fade show active" id="nav-home_s2" role="tabpanel" aria-labelledby="nav-home-tab">
                                                <div class="row">
                                                    <!-- table section -->
                                                    <div class="col-md-12">
                                                        <div class="white_shd full margin_bottom_30">
                                                            <div class="full graph_head">
                                                                <div class="heading1 margin_0">
                                                                    <h2>Consulter Agent</h2>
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

                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @if($agents->isEmpty())
                                                                            <tr>
                                                                                <td colspan="8">Aucune donnée disponible</td>
                                                                            </tr>
                                                                        @else
                                                                            @foreach($agents as $agent)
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
                                                                                            <div class="badge badge-warning">Pending</div>
                                                                                        @elseif($agent->status == 2)
                                                                                            <div class="badge badge-danger">Banned</div>
                                                                                        @endif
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
