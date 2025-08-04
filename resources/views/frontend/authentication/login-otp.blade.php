<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Verificar Código | {{ readConfig('site_name') }}
    </title>
    <link rel="shortcut icon" href="{{ assetImage(readconfig('site_logo')) }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('assets/css/back-top/backToTop.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.min.css') }}">
</head>

<body>
    <x-simple-alert />

    <!-- INICIO DE VERIFICACIÓN OTP -->
    <section class="authentications">
        <div class="left-content">
            <figure>
                <img src="{{ asset('assets/images/authentication/login.svg') }}" alt="imagen de verificación">
            </figure>
        </div>
        <div class="right-content">
            <form action="{{ route('login.otp') }}" method="post" class="authentication-form px-lg-5 forgot-form">
                @csrf
                <div class="authentication-form-header">
                    <a href="{{ route('frontend.home') }}" class="logo">
                        <img src="{{ assetImage(readconfig('site_logo')) }}" width="200px" alt="logo de la marca">
                    </a>
                    <h3 class="form-title">Verificación de Código</h3>
                    <p class="form-des">Por favor, introduce el código que te enviamos por correo electrónico.</p>
                </div>

                <div class="authentication-form-content">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="otp-container">
                                <input type="text" maxlength="1" name="number_1" required />
                                <input type="text" maxlength="1" name="number_2" required />
                                <input type="text" maxlength="1" name="number_3" required />
                                <input type="text" maxlength="1" name="number_4" required />
                                <input type="text" maxlength="1" name="number_5" required />
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <button type="submit" class="create-account-btn w-100">Continuar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="authentication-form-footer">
                    <p>¿No recibiste el correo? Haz clic para <a href="{{ route('resend.login.otp') }}">reenviar</a></p>
                    <p>Volver a <a href="{{ route('login') }}">Iniciar sesión</a></p>
                </div>
            </form>
        </div>
    </section>
    <!-- FIN DE VERIFICACIÓN OTP -->

    <script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/tooltip/tooltip.js') }}"></script>
    <script src="{{ asset('assets/js/back-top/backToTop.js') }}"></script>
    <script src="{{ asset('assets/js/back-top/backtop.js') }}"></script>
    <script src="{{ asset('assets/js/copyright/copyright.js') }}"></script>

    <script>
        const otpInputs = document.querySelectorAll('.otp-container input[type="text"]');

        otpInputs.forEach((input, index) => {
            input.addEventListener('input', (event) => {
                const inputLength = event.target.value.length;

                if (inputLength === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                } else if (inputLength === 0 && index > 0) {
                    otpInputs[index - 1].focus();
                }

                updateInputStyles();
            });

            input.addEventListener('keydown', (event) => {
                const key = event.keyCode || event.charCode;
                if (key === 8 && input.value.length === 0 && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });
        });

        function updateInputStyles() {
            otpInputs.forEach((input) => {
                input.classList.toggle('filled', input.value.length > 0);
            });
        }
    </script>

</body>

</html>
