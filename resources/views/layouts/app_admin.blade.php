<!DOCTYPE html>
<html lang="en">
<head>
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
    <title>Tunisair</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- site icon -->
    <link rel="icon" href="{{ asset('assets/logo/logo.svg') }}" type="image/png" />
    <!-- bootstrap css -->
    <link rel="stylesheet" href="{{ asset('assets/backoffice/css/bootstrap.min.css') }}" />
    <!-- site css -->
    <link rel="stylesheet" href="{{ asset('assets/backoffice/style.css') }}" />
    <!-- responsive css -->
    <link rel="stylesheet" href="{{ asset('assets/backoffice/css/responsive.css') }}" />
    <!-- color css -->
    <link rel="stylesheet" href="{{ asset('assets/backoffice/css/colors.css') }}" />
    <!-- select bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/backoffice/css/bootstrap-select.css') }}" />
    <!-- scrollbar css -->
    <link rel="stylesheet" href="{{ asset('assets/backoffice/css/perfect-scrollbar.css') }}" />
    <!-- custom css -->
    <link rel="stylesheet" href="{{ asset('assets/backoffice/css/custom.css') }}" />

    <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    <!-- Toaster -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>


<body class="dashboard dashboard_1">
    <div class="full_container">
        <div class="inner_container">
            <!-- topbar -->
            <div class="topbar">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <div class="full">
                        <button type="button" id="sidebarCollapse" class="sidebar_toggle"><i class="fa fa-bars"></i></button>
                        <div class="logo_section">
                            <a href="{{url("admin/index")}}"><img class="img-responsive" src="{{ asset('assets/logo/logo.svg') }}" alt="#" /></a>
                        </div>
                        <div class="right_topbar">
                            <div class="icon_info">
                                <ul>
                                    @php
                                        $notificationCount = \App\Models\reclamation::where('status',0)->count();
                                    @endphp
                                    @if($notificationCount > 0)
                                        <li>
                                            <a class="dropdown-toggle" data-toggle="dropdown">
                                                <i class="fa fa-bell-o"></i><span class="badge">{{$notificationCount}}</span>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a  class="dropdown-item" href="{{url('admin/reclamation/list')}}" style="color: black;font-size: 12px;">il y {{$notificationCount}} réclamations en attente</a>
                                            </div>
                                        </li>
                                        @else
                                        <li>
                                            <a class="dropdown-toggle" data-toggle="dropdown">
                                                <i class="fa fa-bell-o"></i>
                                            </a>
                                        </li>
                                    @endif


                                </ul>
                                <ul class="user_profile_dd">
                                    <li>
                                        <a class="dropdown-toggle" data-toggle="dropdown">
                                            @if(Auth::user()->picture)
                                                <img class="img-responsive rounded-circle" style="height: 37px;width: 37px;" src="{{ asset('uploads/admin/profile/'. Auth::user()->picture) }}" alt="#" />
                                            @else
                                                <!-- Placeholder image ou texte alternatif si l'utilisateur n'a pas de photo de profil -->
                                                <img src="{{ asset('assets/logo/placeholder.jpg') }}" style="border-radius: 50px;" alt="Image de profil">
                                            @endif
                                            <span class="name_user">{{Auth::user()->name}}</span>
                                        </a>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{url('admin/profile')}}">Mon Profil</a>
                                            <a class="dropdown-item" href="{{ route('logout') }}"   onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">
                                                <span>Log Out</span>
                                                <i class="fa fa-sign-out"></i>
                                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                    @csrf
                                                </form>
                                            </a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
            <!-- end topbar -->
    <!-- Sidebar  -->
            <nav id="sidebar">
                <div class="sidebar_blog_1">
                    <div class="sidebar-header">
                        <div class="logo_section">
                            <a href="{{url("admin/index")}}"><img class="logo_icon img-responsive" src="{{ asset('assets/logo/logo.svg') }}" alt="#" /></a>
                        </div>
                    </div>
                    <div class="sidebar_user_info">
                        <div class="icon_setting"></div>
                        <div class="user_profle_side">
                            @if(Auth::user()->picture)
                                <div class="user_img"><img class="img-responsive" style="height: 70px;width: 70px;" src="{{ asset('uploads/admin/profile/'. Auth::user()->picture) }}"  alt="#" /></div>
                            @else
                                <!-- Placeholder image ou texte alternatif si l'utilisateur n'a pas de photo de profil -->
                                <img src="{{ asset('assets/logo/placeholder.jpg') }}" style="border-radius: 50px; width: 30%; height: 30%;" alt="Image de profil">
                            @endif
                            <div class="user_info">
                                <h6>{{Auth::user()->name}}</h6>
                                <p><span class="online_animation"></span> En ligne</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sidebar_blog_2">
                    <h4>Administrateur</h4>
                    <ul class="list-unstyled components">
                        <li><a href="{{url('admin/index')}}"><i class="fa fa-dashboard yellow_color"></i> <span>Dashboard</span></a></li>
                        <li>
                            <a href="#apps" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-users green_color"></i> <span>Utilisateur</span></a>
                            <ul class="collapse list-unstyled" id="apps">
                                <li><a href="{{url('admin/agent/list')}}">> <span>Agent</span></a></li>
                                <li><a href="{{url('admin/commercial/list')}}">> <span>Commercial</span></a></li>
                            </ul>
                        </li>
                        <li><a href="{{url('admin/reclamation/list')}}"><i class="fa fa-file yellow_color"></i> <span>Réclamations</span></a></li>
                        <li><a href="{{url('admin/contract/list')}}"><i class="fa fa-link yellow_color"></i> <span>Contrat</span></a></li>
                        <li><a href="{{url('admin/mouvement/list')}}"><i class="fa fa-history yellow_color"></i> <span>Mouvement</span></a></li>
                    </ul>
                </div>
            </nav>
            <!-- end sidebar -->
            @yield('content')
        </div>
    </div>

<!-- jQuery -->
<script src="{{ asset('assets/backoffice/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/bootstrap.min.js') }}"></script>
<!-- wow animation -->
<script src="{{ asset('assets/backoffice/js/animate.js') }}"></script>
<!-- select country -->
<script src="{{ asset('assets/backoffice/js/bootstrap-select.js') }}"></script>
<!-- owl carousel -->
<script src="{{ asset('assets/backoffice/js/owl.carousel.js') }}"></script>
<!-- chart js -->
<script src="{{ asset('assets/backoffice/js/Chart.min.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/Chart.bundle.min.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/utils.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/analyser.js') }}"></script>
<!-- nice scrollbar -->
<script src="{{ asset('assets/backoffice/js/perfect-scrollbar.min.js') }}"></script>
<script>
    var ps = new PerfectScrollbar('#sidebar');
</script>
<!-- custom js -->
<script src="{{ asset('assets/backoffice/js/custom.js') }}"></script>
<script src="{{ asset('assets/backoffice/js/chart_custom_style1.js') }}"></script>

</body>
</html>
