


    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="style.css" />
        <title>Tunisair | Login</title>
        <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
        <!-- Toaster -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap');


            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Montserrat', sans-serif;
            }

            body,
            input {
                font-family: 'Montserrat', sans-serif;
            }

            .container {
                position: relative;
                width: 100%;
                background-color: #fff;
                min-height: 100vh;
                overflow: hidden;
            }
            .input-fields-container {
                display: flex;
                justify-content: space-between;
            }


            .forms-container {
                position: absolute;
                width: 100%;
                height: 100%;
                top: 0;
                left: 0;
            }

            .signin-signup {
                position: absolute;
                top: 50%;
                transform: translate(-50%, -50%);
                left: 75%;
                width: 50%;
                transition: 1s 0.7s ease-in-out;
                display: grid;
                grid-template-columns: 1fr;
                z-index: 5;
            }

            form {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                padding: 0rem 5rem;
                transition: all 0.2s 0.7s;
                overflow: hidden;
                grid-column: 1 / 2;
                grid-row: 1 / 2;
            }

            form.sign-up-form {
                opacity: 0;
                z-index: 1;
            }

            form.sign-in-form {
                z-index: 2;
            }

            .title {
                font-size: 2.2rem;
                color: #444;
                margin-bottom: 10px;
            }

            .input-field {
                max-width: 380px;
                width: 100%;
                background-color: #f0f0f0;
                height: 55px;
                border-radius: 5px;
                display: grid;
                grid-template-columns: 15% 85%;
                padding: 0 0.4rem;
                position: relative;
                margin-left: 10px;
                margin-top: 10px;
            }

            .input-field i {
                text-align: center;
                line-height: 55px;
                color: #acacac;
                transition: 0.5s;
                font-size: 1.1rem;
            }

            .input-field input {
                background: none;
                outline: none;
                border: none;
                line-height: 1;
                font-weight: 600;
                font-size: 1.1rem;
                color: #333;
            }

            .input-field input::placeholder {
                color: #aaa;
                font-weight: 500;
            }

            .social-text {
                padding: 0.7rem 0;
                font-size: 1rem;
            }

            .social-media {
                display: flex;
                justify-content: center;
            }

            .social-icon {
                height: 46px;
                width: 46px;
                display: flex;
                justify-content: center;
                align-items: center;
                margin: 0 0.45rem;
                color: #333;
                border-radius: 50%;
                border: 1px solid #333;
                text-decoration: none;
                font-size: 1.1rem;
                transition: 0.3s;
            }

            .social-icon:hover {
                color: #ec1c2c;
                border-color: #ec1c2c;
            }

            .btn {
                width: 150px;
                background-color: #ec1c2c;
                border: none;
                outline: none;
                height: 49px;
                border-radius: 4px;
                color: #fff;
                text-transform: uppercase;
                font-weight: 600;
                margin: 10px 0;
                cursor: pointer;
                transition: 0.5s;
            }

            .btn:hover {
                background-color: #ec1c2c;
            }
            .panels-container {
                position: absolute;
                height: 100%;
                width: 100%;
                top: 0;
                left: 0;
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .container:before {
                content: "";
                position: absolute;
                height: 2000px;
                width: 2000px;
                top: -10%;
                right: 48%;
                transform: translateY(-50%);
                background-image: linear-gradient(-45deg, #ec1c2c 0%, #ec1c2c 100%);
                transition: 1.8s ease-in-out;
                border-radius: 50%;
                z-index: 6;
            }

            .image {
                width: 100%;
                transition: transform 1.1s ease-in-out;
                transition-delay: 0.4s;
            }

            .panel {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
                justify-content: space-around;
                text-align: center;
                z-index: 6;
            }

            .left-panel {
                pointer-events: all;
                padding: 3rem 17% 2rem 12%;
            }

            .right-panel {
                pointer-events: none;
                padding: 3rem 12% 2rem 17%;
            }

            .panel .content {
                color: #fff;
                transition: transform 0.9s ease-in-out;
                transition-delay: 0.6s;
            }

            .panel h3 {
                font-weight: 600;
                line-height: 1;
                font-size: 1.5rem;
            }

            .panel p {
                font-size: 0.95rem;
                padding: 0.7rem 0;
            }

            .btn.transparent {
                margin: 0;
                background: none;
                border: 2px solid #fff;
                width: 130px;
                height: 41px;
                font-weight: 600;
                font-size: 0.8rem;
            }

            .right-panel .image,
            .right-panel .content {
                transform: translateX(800px);
            }

            /* ANIMATION */

            .container.sign-up-mode:before {
                transform: translate(100%, -50%);
                right: 52%;
            }

            .container.sign-up-mode .left-panel .image,
            .container.sign-up-mode .left-panel .content {
                transform: translateX(-800px);
            }

            .container.sign-up-mode .signin-signup {
                left: 25%;
            }

            .container.sign-up-mode form.sign-up-form {
                opacity: 1;
                z-index: 2;
            }

            .container.sign-up-mode form.sign-in-form {
                opacity: 0;
                z-index: 1;
            }

            .container.sign-up-mode .right-panel .image,
            .container.sign-up-mode .right-panel .content {
                transform: translateX(0%);
            }

            .container.sign-up-mode .left-panel {
                pointer-events: none;
            }

            .container.sign-up-mode .right-panel {
                pointer-events: all;
            }

            @media (max-width: 870px) {
                .container {
                    min-height: 800px;
                    height: 100vh;
                }
                .signin-signup {
                    width: 100%;
                    top: 95%;
                    transform: translate(-50%, -100%);
                    transition: 1s 0.8s ease-in-out;
                }

                .signin-signup,
                .container.sign-up-mode .signin-signup {
                    left: 50%;
                }

                .panels-container {
                    grid-template-columns: 1fr;
                    grid-template-rows: 1fr 2fr 1fr;
                }

                .panel {
                    flex-direction: row;
                    justify-content: space-around;
                    align-items: center;
                    padding: 2.5rem 8%;
                    grid-column: 1 / 2;
                }

                .right-panel {
                    grid-row: 3 / 4;
                }

                .left-panel {
                    grid-row: 1 / 2;
                }

                .image {
                    width: 200px;
                    transition: transform 0.9s ease-in-out;
                    transition-delay: 0.6s;
                }

                .panel .content {
                    padding-right: 15%;
                    transition: transform 0.9s ease-in-out;
                    transition-delay: 0.8s;
                }

                .panel h3 {
                    font-size: 1.2rem;
                }

                .panel p {
                    font-size: 0.7rem;
                    padding: 0.5rem 0;
                }

                .btn.transparent {
                    width: 110px;
                    height: 35px;
                    font-size: 0.7rem;
                }

                .container:before {
                    width: 1500px;
                    height: 1500px;
                    transform: translateX(-50%);
                    left: 30%;
                    bottom: 68%;
                    right: initial;
                    top: initial;
                    transition: 2s ease-in-out;
                }

                .container.sign-up-mode:before {
                    transform: translate(-50%, 100%);
                    bottom: 32%;
                    right: initial;
                }

                .container.sign-up-mode .left-panel .image,
                .container.sign-up-mode .left-panel .content {
                    transform: translateY(-300px);
                }

                .container.sign-up-mode .right-panel .image,
                .container.sign-up-mode .right-panel .content {
                    transform: translateY(0px);
                }

                .right-panel .image,
                .right-panel .content {
                    transform: translateY(300px);
                }

                .container.sign-up-mode .signin-signup {
                    top: 5%;
                    transform: translate(-50%, 0);
                }
            }

            @media (max-width: 570px) {
                form {
                    padding: 0 1.5rem;
                }

                .image {
                    display: none;
                }
                .panel .content {
                    padding: 0.5rem 1rem;
                }
                .container {
                    padding: 1.5rem;
                }

                .container:before {
                    bottom: 72%;
                    left: 50%;
                }

                .container.sign-up-mode:before {
                    bottom: 28%;
                    left: 50%;
                }
            }


            .remember {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            /* CSS pour la section "Remember Me" et "Forgot Password?" */

            .flex-sb-c {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
            }

            .checkbox-container {
                display: block;
                position: relative;
                padding-left: 30px;
                cursor: pointer;
                font-size: 16px;
            }

            .checkbox-container input {
                position: absolute;
                opacity: 0;
                cursor: pointer;
            }

            .checkmark {
                position: absolute;
                top: 0;
                left: 0;
                height: 20px;
                width: 20px;
                background-color: #ccc;
            }

            .forget-space {
                margin-right: 60px; /* Ajustez la marge selon vos besoins */
            }

            .checkbox-container:hover input ~ .checkmark {
                background-color: #f43140;
            }

            .checkbox-container input:checked ~ .checkmark {
                background-color: #f43140;
            }

            .checkmark:after {
                content: "";
                position: absolute;
                display: none;
            }

            .checkbox-container input:checked ~ .checkmark:after {
                display: block;
            }

            .checkbox-container .checkmark:after {
                left: 6px;
                top: 2px;
                width: 5px;
                height: 10px;
                border: solid white;
                border-width: 0 2px 2px 0;
                transform: rotate(45deg);
            }

            .forgot-password-link {
                text-decoration: none;
                color: #f43140;
                font-size: 16px;
            }

            .forgot-password-link:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>

    @if ($errors->has('name'))
        <script>
            toastr.options = {
                "progressBar" : true,
                "closeButton" : true,
            }
            toastr.error("  {{ $errors->first('email') }}", {timeOut:5000})
        </script>
    @endif
    @if ($errors->has('email'))
        <script>
            toastr.options = {
                "progressBar" : true,
                "closeButton" : true,
            }
            toastr.error("  {{ $errors->first('email') }}", {timeOut:5000})
        </script>
    @endif

    @if ($errors->has('password'))
        <script>
            toastr.options = {
                "progressBar" : true,
                "closeButton" : true,
            }
            toastr.error("  {{ $errors->first('password') }}", {timeOut:5000})
        </script>
    @endif
    @if ($errors->has('password_confirmation'))
    @endif
    @if (session('status'))
        <script>
            toastr.options = {
                "progressBar" : true,
                "closeButton" : true,
            }
            toastr.warning("{{ session('status') }}", {timeOut:5000})
        </script>
    @endif
    <div class="container">
        <div class="forms-container">
            <div class="signin-signup">
                <form  class="sign-in-form" method="POST" action="{{ route('login') }}">
                    @csrf
                    <img src="{{ asset('assets/logo/logo.svg') }}" alt="logo"  style="width: 200px; ">


                    <div class="input-field">
                        <i class="fas fa-user"></i>
                        <input type="email" class="{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" placeholder="Adresse email" required/>
                    </div>
                    <div class="input-field">
                        <i class="fas fa-lock"></i>
                        <input type="password" class="{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" placeholder="Mot de passe" required />
                    </div>
                    <input type="submit" value="Se connexion" class="btn solid" />
                    <div class="flex-sb-c w-full p-b-30">

                        <span class="forget-space"></span>
                        <a class="forgot-password-link" href="{{ route('password.request') }}">Mot de passe oublié?</a>
                    </div>

                </form>
                <form class="sign-up-form" action="{{ route('register') }}" method="post" id="myForm">
                    @csrf
                    <img src="{{ asset('assets/logo/logo.svg') }}" alt="logo" style="width: 200px;">
                    <h2 class="title">S'inscrire</h2>
                    <div class="input-fields-container">
                        <div class="input-field">
                            <i class="fas fa-user"></i>
                            <input type="text" name="name" class="{{ $errors->has('name') ? ' is-invalid' : '' }}" placeholder="Nom de organisme" required />
                        </div>

                        <div class="input-field">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" class="{{ $errors->has('email') ? ' is-invalid' : '' }}" placeholder="Adresse email" required/>
                        </div>
                    </div>

                    <div class="input-fields-container">
                        <div class="input-field">
                            <i class="fas fa-mobile"></i>
                            <input type="tel" pattern="[0-9]{8}" name="phone" class="{{ $errors->has('phone') ? ' is-invalid' : '' }}" placeholder="Téléphone" required/>
                        </div>

                        <div class="input-field">
                            <i class="fas fa-phone"></i>
                            <input type="tel" pattern="[0-9]{8}" name="fix" class="{{ $errors->has('fix') ? ' is-invalid' : '' }}" placeholder="Fix" required/>
                        </div>
                    </div>

                    <div class="input-fields-container">
                        <div class="input-field">
                            <i class="fas fa-indent"></i>
                            <input type="text" name="matricule" class="{{ $errors->has('matricule') ? ' is-invalid' : '' }}" placeholder="Matricule fiscale" required/>
                        </div>

                        <div class="input-field">
                            <i class="fas fa-location-arrow"></i>
                            <input type="text" name="address" class="{{ $errors->has('address') ? ' is-invalid' : '' }}" placeholder="Adresse" required />
                        </div>
                    </div>

                    <div class="input-fields-container">
                        <div class="input-field">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" class="{{ $errors->has('password') ? ' is-invalid' : '' }}" placeholder="Mot de passe" required/>
                        </div>
                        <div class="input-field">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password_confirmation" class="{{ $errors->has('password_confirmation') ? ' is-invalid' : '' }}" placeholder="Confirmer le mot de passe" required/>
                        </div>
                    </div>

                    <input type="submit" value="S'inscrire" class="btn solid" />
                </form>

            </div>
        </div>

        <div class="panels-container">
            <div class="panel left-panel">
                <div class="content">
                    <h3>Bienvenu</h3>
                    <h3>Votre satisfaction est notre priorité</h3>



                </div>
                <style>
                    .image {
                        position: relative;
                        animation: moveRight 5s infinite; /* 5s pour la durée de l'animation, infinite pour la répétition infinie */
                    }

                    @keyframes moveRight {
                        0% {
                            left: 0; /* Départ de la gauche */
                        }
                        100% {
                            left: 50%; /* Déplacement complet vers la droite */
                        }
                    }

                </style>
                <img  src="https://www.tunisair.com/sites/default/files/inline-images/avion.png" class="image" alt="" />
            </div>
            <div class="panel right-panel">
                <div class="content">
                    <h3>Un de nous ?</h3>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum
                        laboriosam ad deleniti.
                    </p>
                    <button class="btn transparent" id="sign-in-btn">
                        Se connexion
                    </button>
                </div>
                <img src="https://i.ibb.co/nP8H853/Mobile-login-rafiki.png"  class="image" alt="" />
            </div>
        </div>
    </div>

    <script>
        const sign_in_btn = document.querySelector("#sign-in-btn");
        const sign_up_btn = document.querySelector("#sign-up-btn");
        const container = document.querySelector(".container");

        sign_up_btn.addEventListener("click", () => {
            container.classList.add("sign-up-mode");
        });

        sign_in_btn.addEventListener("click", () => {
            container.classList.remove("sign-up-mode");
        });
    </script>

    </body>

    </html>









