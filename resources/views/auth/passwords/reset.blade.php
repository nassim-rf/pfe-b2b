




<html lang="en">
<head>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    <!-- Toaster -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <style>
        *, *:before, *:after {
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
        }

        body {
            font-family: 'Lato', sans-serif;
            background: linear-gradient(to top, #f4303f, #ec1c2c) fixed;
        }

        /***** For Smartphones *******/
        .container-center {
            position: absolute;
            left: 50%;
            width: 85%;
            height: auto;
            background-color: transparent;
            -webkit-transition: all 0.1s;
            transition: all 0.1s;
            bottom: 50%;
            -webkit-transform: translateX(-50%) translateY(50%);
            transform: translateX(-50%) translateY(50%);
        }

        h2, img {
            text-align: center;
            color: white;
            font-weight: 10;
            text-shadow: 0px 1px rgba(0, 0, 0, 0.3);
        }
        h4{
            text-align: center;
            color:black;
            font-size: 1.1em;
            font-family: times;
            font-style:normal;
            line-height: 130%;
            opacity: .6;
        }

        form {
            width: 100%;
            overflow: hidden;
            background-color: #FEFEFE;
            padding: 21px 13px;
            border-radius: 21px;
            -webkit-box-shadow: 0px 5px 34px rgba(0, 0, 0, 0.1);
            box-shadow: 0px 5px 34px rgba(0, 0, 0, 0.1);
        }

        formgroup {
            position: relative;
            width: 100%;
            display: block;
            margin: 1em 0;
            font-size: 1em;
        }
        formgroup input {
            width: 100%;
            border: none;
            border-bottom: 1px solid #888888;
            padding: 8px 0;
            font-size: inherit !important;
            margin-bottom: 13px;
            outline: none;
            opacity: 0.7;
            font-weight: 600;
        }
        formgroup input:focus {
            opacity: 1;
            border-bottom: 2px solid #ec1c2c;
            color: #fa3746;
        }
        formgroup label {
            position: absolute;
            font-size: 0.8em;
            top: -1em;
            left: 0;
            -webkit-transition: all 0.3s;
            transition: all 0.3s;
            opacity: 0.7;
            color: #888888;
            text-transform: uppercase;
        }
        formgroup span {
            position: absolute;
            top: -1em;
            left: -500px;
            opacity: 0;
            color: #333333;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.8em;
            -webkit-transition: all 0.3s;
            transition: all 0.3s;
        }
        formgroup input:focus + label {
            left: 500px;
            opacity: 0;
        }
        formgroup input:focus ~ span {
            left: 0;
            opacity: 1;
        }

        .forgot {
            display: block;
            width: 100%;
            text-align: center;
            font-size: 1em;
            font-weight: bold;
            margin-top: 21px;
            opacity: 0.8;
        }

        #login-btn {
            border: none;
            color: #FEFEFE;
            padding: 0.8em 0;
            font-size: 1em;
            font-weight: 300;
            width: 100%;
            border-radius: 55px;
            -webkit-box-shadow: 0px 3px 21px rgba(255, 0, 0, 0.7);
            box-shadow: 0px 3px 21px rgba(255, 0, 0, 0.7);
            background: -webkit-gradient(linear, left top, right top, from(#ec1c2c), to(#ec1c2c));
            background: linear-gradient(to right, #ec1c2c, #ec1c2c);
            background-size: 100%;
            text-shadow: 0px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .social {
            margin-top: 1.8em;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
        }
        .social button {
            width: 50%;
            margin: 0 8px;
            padding: 10px 0;
            font-size: 0.9em;
            border: none;
            border-radius: 34px;
            -webkit-box-shadow: 0px 1px 13px rgba(0, 0, 0, 0.2);
            box-shadow: 0px 1px 13px rgba(0, 0, 0, 0.2);
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .social #facebook {
            background: #1F4788;
            background: -webkit-gradient(linear, left top, right top, from(#4B77BE), to(#1F4788));
            background: linear-gradient(to right, #4B77BE, #1F4788);
            background-size: 100%;
        }
        .social #google {
            background: #FEFEFE;
            background: -webkit-gradient(linear, left top, right top, from(#FEFEFE), to(#f1f1f1));
            background: linear-gradient(to right, #FEFEFE, #f1f1f1);
            background-size: 100%;
            color: #F71442;
        }

        p {
            color: white;
            text-align: center;
        }
        p a {
            color: inherit;
            text-decoration: none;
            font-weight: bold;
        }

        /***** For Tablets *******/
        @media screen and (min-width: 480px) {
            .container-center {
                width: 70%;
            }

            #login-btn {
                padding: 0.8em 0;
                font-size: 1.2em;
            }
        }
        /***** For Desktop Monitors *******/
        @media screen and (min-width: 768px) {
            .container-center {
                width: 500px;
            }
        }

    </style>
</head>
<body>
<div class="container-center">
    <center>
        <img src="../../assets/images/logo.png" alt="logo" width="30%" >
    </center>
    <h2>AviSmart</h2>


    @if ($errors->has('email'))
        <script>
            toastr.options = {
                "progressBar" : true,
                "closeButton" : true,
            }
            toastr.error("  {{ $errors->first('email') }}", {timeOut:5000})
        </script>
    @endif

    @if (session('status'))
        <script>
            toastr.options = {
                "progressBar" : true,
                "closeButton" : true,
            }
            toastr.success("  {{ session('status') }}", {timeOut:5000})
        </script>
    @endif
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <h4>
            Reset password
        </h4>
        <formgroup>
            <input type="email" class="{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" placeholder="email"/>


            <div class="row mb-3">


                <div class="col-md-6">
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Nouveau mot de passe">

                </div>
            </div>

            <div class="row mb-3">


                <div class="col-md-6">
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="confirmation de mot de passe">
                </div>
            </div>
        </formgroup>
        <button type="submit" id="login-btn">Suivant</button>
    </form>

    <p>Vous souvenez-vous? <a href="/login">Se connecter</a></p>
</div>
</body>
</html>


