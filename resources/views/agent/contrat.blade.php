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
    <!-- Inclure la bibliothèque Select2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <div id="content">
        <div class="midde_cont">
            <div class="container-fluid">
                <div class="row column_title">
                    <div class="col-md-12">
                        <div class="page_title">
                            <h2>Consulter les contrats</h2>
                        </div>
                    </div>
                </div>
                <!-- row -->
                <div class="row column1">
                    <div class="col-md-12">
                        <div class="white_shd full margin_bottom_30">
                            <div class="full graph_head">
                                <div class="heading1 margin_0">
                                    <h2>Contrats</h2>
                                </div>

                            </div>
                            <div class="full price_table padding_infor_info">
                                <div class="row">
                                    <!-- column contact -->
                                    @foreach($contracts as $contract)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 profile_details margin_bottom_30">
                                            <div class="contact_blog">
                                                <h4 class="brief">Contract Information</h4>
                                                <div class="contact_inner">
                                                    <div class="left">
                                                        <h4>Agent: {{$contract->user->name}}</h4>

                                                        <ul class="list-unstyled">
                                                            <li style="font-size: 12px;"><i class="fa fa-calendar"></i> Date de début: {{ $contract->date_d }}</li>
                                                            <li style="font-size: 12px;"><i class="fa fa-calendar"></i> Date de fin: {{ $contract->date_f }}</li>
                                                        </ul>
                                                    </div>
                                                    <div class="right">
                                                        <div class="profile_contacts">

                                                            @if($contract->user->picture != "")
                                                                <img class="img-responsive" src="{{ asset('uploads/agent/profile/'. $contract->user->picture) }}" alt="#" />
                                                            @else
                                                                <img class="img-responsive" src="{{ asset('assets/logo/placeholder.jpg') }}" alt="#" />
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="right">
                                                        <div class="profile_contacts">
                                                            <!-- You can place an image or icon here if needed -->
                                                        </div>
                                                    </div>
                                                    <div class="bottom_list">
                                                        <div class="right_button">
                                                            @if($contract->document)
                                                                <a href="{{ url('agent/contract/download', $contract->document) }}" class="btn btn-secondary"><i class="fa fa-file-pdf-o"></i> Téléchager</a>
                                                            @else
                                                                No document attached
                                                            @endif
                                                            <!-- You can add buttons or actions here if needed -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <!-- end column contact blog -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->
                </div>
                <!-- footer -->
                <div class="container-fluid">
                    <div class="footer">
                        <p>Copyright © 2024 Designed by Tunisair. All rights reserved.<br><br>
                        </p>
                    </div>
                </div>
            </div>
            <!-- end dashboard inner -->
        </div>
    </div>


    <!-- Inclure jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Inclure la bibliothèque Select2 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <!-- Script jQuery pour activer Select2 -->
    <script>
        $(".js-example-placeholder-single").select2({
            placeholder: "{{ __('Choisir Agent') }}",
            allowClear: true
        });

    </script>
@endsection
