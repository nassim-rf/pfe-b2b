@extends('layouts.app_agent')
@section('content')
    <!-- right content -->
    <div id="content">
        <!-- dashboard inner -->
        <div class="midde_cont">
            <div class="container-fluid">
                <div class="row column_title">
                    <div class="col-md-12">
                        <div class="page_title">
                            <h2>Les Offres</h2>
                        </div>
                    </div>
                </div>
                <!-- row -->
                <div class="row column1">
                    <div class="col-md-12">
                        <div class="white_shd full margin_bottom_30">
                            <div class="full graph_head">
                                <div class="heading1 margin_0">
                                    <h2>Les Offres</h2>
                                </div>
                            </div>
                            <div class="full price_table padding_infor_info">
                                <div class="row">
                                    <!-- column price -->
                                    @if($abonnements->isEmpty())
                                        <div class="alert alert-warning" role="alert">
                                            Aucun abonnement n'est disponible pour le moment.
                                        </div>
                                    @else
                                        @foreach($abonnements as $abonnement)
                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="table_price full">
                                                    <div class="inner_table_price">
                                                        <div class="price_table_head yellow_bg">
                                                            <h2>{{$abonnement->title}}</h2>
                                                        </div>
                                                        <div class="price_table_inner">
                                                            <div class="cont_table_price_blog">
                                                                <p class="yellow_color">{{$abonnement->price}} TND <span class="price_no"></span>/{{$abonnement->month}} Mois</p>
                                                            </div>
                                                            <div class="cont_table_price">
                                                                <textarea rows="7" class="form-control" style="border: none;background: transparent;" readonly>{{$abonnement->description}}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="price_table_bottom">
                                                            <div class="center"><a class="main_bt" href="#">Acheter</a></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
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
        <!-- end dashboard inner -->
    </div>
@endsection


