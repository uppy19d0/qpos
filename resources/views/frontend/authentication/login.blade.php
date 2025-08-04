<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Iniciar Sesión | {{ readConfig('site_name') }}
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
                <img src="{{ asset('assets/images/authentication/register.svg') }}" alt="imagen de inicio de sesión">
            </figure>
        </div>
        <div class="right-content">
            <form action="{{ route('login') }}" method="post" class="authentication-form px-lg-5 needs-validation" novalidate>
                @csrf
                <div class="authentication-form-header">
                    <a href="{{ route('frontend.home') }}" class="logo">
                        <img src="{{ assetImage(readconfig('site_logo')) }}" width="200px" alt="logo de la marca">
                    </a>
                    <h3 class="form-title">Iniciar Sesión</h3>
                    <p class="form-des">¡Bienvenido de nuevo! Accede a tu cuenta.</p>
                </div>

                <div class="authentication-form-content">
                    <div class="row g-4">
                        <!-- Email -->
                        <div class="col-sm-6 col-lg-12 col-xl-6">
                            <div class="form-group">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" id="email" placeholder="Ingresa tu correo"
                                    autocomplete="off" name="email" required>
                                <div class="invalid-feedback">
                                    Por favor, introduce un correo válido.
                                </div>
                            </div>
                        </div>

                        <!-- Contraseña -->
                        <div class="col-sm-6 col-lg-12 col-xl-6">
                            <div class="form-group">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" placeholder="Ingresa tu contraseña"
                                    autocomplete="off" name="password" required>
                                <div class="invalid-feedback">
                                    Por favor, introduce tu contraseña.
                                </div>
                                <div class="show-hide toggle-password" id="toggleIcon">
                                    <!-- iconos de ojo incluidos -->
                                </div>
                            </div>
                        </div>

                        <!-- Recordarme y olvidar contraseña -->
                        <div class="col-12">
                            <div class="single-row mb-2">
                                <div class="rememberbox d-flex justify-content-between">
                                    <div class="customcheck">
                                        <input type="checkbox" id="rememberMe" class="customcheck-box" name="remember_me" hidden>
                                        <label for="rememberMe" class="customcheck-label">Recuérdame</label>
                                    </div>
                                    <a href="{{ route('forget.password') }}" class="forget">¿Olvidaste tu contraseña?</a>
                                </div>
                            </div>
                        </div>

                        <!-- Botón de inicio de sesión -->
                        <div class="col-sm-6 col-lg-12 col-xl-6">
                            <div class="form-group">
                                <button type="submit" class="create-account-btn w-100">Iniciar Sesión</button>
                            </div>
                            <div class="form-group">
                                <br>
                                <p><b>Usuario:</b> demo@qtecsolution.net</p>
                                <p><b>Contraseña:</b> 87654321</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Registro -->
                <div class="authentication-form-footer">
                    <p>¿No tienes una cuenta? <a href="{{ route('signup') }}">Regístrate</a></p>
                </div>
            </form>
        </div>
    </section>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/tooltip/tooltip.js') }}"></script>
    <script src="{{ asset('assets/js/back-top/backToTop.js') }}"></script>
    <script src="{{ asset('assets/js/back-top/backtop.js') }}"></script>
    <script src="{{ asset('assets/js/copyright/copyright.js') }}"></script>
    <script src="{{ asset('assets/js/validation/validation.js') }}"></script>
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
