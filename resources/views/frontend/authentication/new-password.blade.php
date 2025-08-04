<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Nueva Contraseña | {{ readConfig('site_name') }}
    </title>
    <link rel="shortcut icon" href="{{ assetImage(readconfig('site_logo')) }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('assets/css/back-top/backToTop.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.min.css') }}">
</head>

<body>
    <x-simple-alert />

    <section class="authentications">
        <div class="left-content">
            <figure>
                <img src="{{ asset('assets/images/authentication/register.svg') }}" alt="imagen de registro">
            </figure>
        </div>
        <div class="right-content">
            <form action="{{ route('new.password') }}" method="post" class="authentication-form px-lg-5"
                id="resetPasswordForm needs-validation" novalidate>
                @csrf
                <div class="authentication-form-header">
                    <a href="{{ route('frontend.home') }}" class="logo">
                        <img src="{{ assetImage(readconfig('site_logo')) }}" width="200px" alt="logo de la marca">
                    </a>
                    <h3 class="form-title">Restablecer Contraseña</h3>
                    <p class="form-des">Por favor, introduce tu nueva contraseña.</p>
                </div>
                <div class="authentication-form-content">
                    <div class="row g-4">
                        <!-- Nueva contraseña -->
                        <div class="col-xl-8">
                            <div class="form-group">
                                <label for="password" class="form-label">Nueva Contraseña</label>
                                <input type="password" class="form-control" id="password" placeholder="Introduce tu nueva contraseña"
                                    autocomplete="off" name="password" required>
                                <div class="invalid-feedback" id="passwordValidationText">Introduce una contraseña</div>
                                <div class="show-hide toggle-password" id="toggleIcon">
                                    <!-- iconos de ojo -->
                                </div>
                            </div>
                        </div>

                        <!-- Confirmar contraseña -->
                        <div class="col-xl-8">
                            <div class="form-group">
                                <label for="confirmPassword" class="form-label">Confirmar Contraseña</label>
                                <input type="password" class="form-control" id="confirmPassword"
                                    placeholder="Confirma tu contraseña" autocomplete="off" name="password_confirmation"
                                    required>
                                <div class="invalid-feedback" id="confirmPasswordValidationText"></div>
                                <div class="show-hide toggle-password" id="toggleIcon">
                                    <!-- iconos de ojo -->
                                </div>
                            </div>
                        </div>

                        <!-- Botón de envío -->
                        <div class="col-xl-8">
                            <div class="form-group">
                                <button type="submit" class="create-account-btn w-100" onclick="validateForm()">
                                    Restablecer Contraseña
                                </button>
                            </div>
                        </div>

                        <!-- Enlace para volver -->
                        <div class="col-xl-8">
                            <div class="authentication-form-footer">
                                <p>Volver a <a href="{{ route('login') }}">Iniciar sesión</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- SCRIPTS -->
    <script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/tooltip/tooltip.js') }}"></script>
    <script src="{{ asset('assets/js/back-top/backToTop.js') }}"></script>
    <script src="{{ asset('assets/js/back-top/backtop.js') }}"></script>
    <script src="{{ asset('assets/js/copyright/copyright.js') }}"></script>
    <script>
        const passwordInputs = document.querySelectorAll('.form-control[type="password"]');
        const toggleIcons = document.querySelectorAll('.toggle-password');

        toggleIcons.forEach((toggleIcon, index) => {
            toggleIcon.addEventListener('click', () => {
                if (passwordInputs[index].type === 'password') {
                    passwordInputs[index].type = 'text';
                    toggleIcon.querySelector('.eye-icon').classList.add('d-none');
                    toggleIcon.querySelector('.eye-off').classList.remove('d-none');
                } else {
                    passwordInputs[index].type = 'password';
                    toggleIcon.querySelector('.eye-icon').classList.remove('d-none');
                    toggleIcon.querySelector('.eye-off').classList.add('d-none');
                }
            });
        });
    </script>
</body>

</html>
