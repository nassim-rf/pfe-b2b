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
                            <h2>Dashboard</h2>
                        </div>
                    </div>
                </div>
                <div class="row column1">
                    <div class="col-md-6 col-lg-4">
                        <div class="full counter_section margin_bottom_30">
                            <div class="couter_icon">
                                <div>
                                    <i class="fa fa-user yellow_color"></i>
                                </div>
                            </div>
                            <div class="counter_no">
                                <div>
                                    <p class="total_no">{{$countOrganisateurActive}}</p>
                                    <p class="head_couter">Organisateur Actif</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="full counter_section margin_bottom_30">
                            <div class="couter_icon">
                                <div>
                                    <i class="fa fa-clock-o blue1_color"></i>
                                </div>
                            </div>
                            <div class="counter_no">
                                <div>
                                    <p class="total_no">{{ $countOrganisateurPending }}</p>
                                    <p class="head_couter">Organisateur En attente</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="full counter_section margin_bottom_30">
                            <div class="couter_icon">
                                <div>
                                    <i class="fa fa-file green_color"></i>
                                </div>
                            </div>
                            <div class="counter_no">
                                <div>
                                    <p class="total_no">{{$countReclamation}}</p>
                                    <p class="head_couter">Réclamation</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
            <!-- footer -->
            <div class="container-fluid" style="margin-top: 300px;">
                <div class="footer">
                    <p>Copyright © 2024 Designed by Tunisair. All rights reserved.<br><br>
                    </p>
                </div>
            </div>
        </div>
        <!-- end dashboard inner -->
    </div>
@endsection


