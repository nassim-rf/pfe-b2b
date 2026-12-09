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
                        <h2>edit un commercial</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="white_shd full margin_bottom_30">
                    <div class="full inner_elements">
                        <div class="row m-4">
                            <div class="col-md-12">
                                <div class="tab_style2">
                                    <form method="post" action="{{url('admin/commercial/update',$commercial->id)}}">
                                        @csrf
                                        @method('put')
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Nom</label>
                                                <input type="text" class="form-control" name="name" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{ $commercial->name }}" required>
                                            </div>


                                            <div class="col-md-6 mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Email</label>
                                                <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{ $commercial->email }}" required>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="exampleInputPassword1" class="form-label">Addresse</label>
                                                <input type="text" class="form-control" name="address" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{ $commercial->address }}" required>
                                            </div>


                                            <div class="col-md-6 mb-3">
                                                <label for="exampleInputPassword1" class="form-label">Téléphone</label>
                                                <input type="tel" pattern="[0-9]{8}" class="form-control" name="phone" id="exampleInputPassword1" value="{{ $commercial->phone }}" required >
                                            </div>
                                            <div class="col-md-12">
                                                <label for="exampleInputPassword1" class="form-label">Status</label>
                                                <select name="status" class="form-control">
                                                    <option value="0" {{ $commercial->status == 0 ? 'selected' : '' }}>Active</option>
                                                    <option value="1" {{ $commercial->status == 1 ? 'selected' : '' }}>En attent</option>
                                                    <option value="2" {{ $commercial->status == 2 ? 'selected' : '' }}>Réfusée</option>
                                                </select>
                                            </div>

                                        </div>
                                        <div class="col-md-12 mt-3">
                                            <button style="background: #ff5722;color: white;" type="submit" class="btn  text-center">Modifier</button>
                                        </div>
                                    </form>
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


