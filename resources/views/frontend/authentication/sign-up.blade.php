<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Registrarse | {{ readConfig('site_name') }}
    </title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ assetImage(readconfig('site_logo')) }}" type="image/svg+xml">
    <!-- Estilos -->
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
            <form action="{{ route('signup') }}" method="post" class="authentication-form px-lg-5 needs-validation" novalidate>
                @csrf
                <div class="authentication-form-header">
                    <a href="{{ route('frontend.home') }}" class="logo">
                        <img src="{{ assetImage(readconfig('site_logo')) }}" width="200px" alt="logo de la marca">
                    </a>
                    <h3 class="form-title">Crear Cuenta</h3>
                    <p class="form-des">Regístrate ahora y comienza a explorar.</p>
                </div>

                <div class="authentication-form-content">
                    <div class="row g-4">
                        <!-- Nombre -->
                        <div class="col-sm-6 col-lg-12 col-xl-6">
                            <div class="form-group">
                                <label for="fullName" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="fullName" placeholder="Ingresa tu nombre completo"
                                    autocomplete="off" name="name" value="{{ old('name') }}" required>
                                <div class="invalid-feedback">
                                    Por favor, introduce tu nombre.
                                </div>
                            </div>
                        </div>

                        <!-- Correo electrónico -->
                        <div class="col-sm-6 col-lg-12 col-xl-6">
                            <div class="form-group">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" id="email" placeholder="Ingresa tu correo"
                                    autocomplete="off" name="email" value="{{ old('email') }}" required>
                                <div class="invalid-feedback">
                                    Introduce una dirección de correo válida.
                                </div>
                            </div>
                        </div>

                        <!-- Contraseña -->
                        <div class="col-sm-6 col-lg-12 col-xl-6">
                            <div class="form-group">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" placeholder="Ingresa tu contraseña"
                                    autocomplete="off" name="password" required>
                                <div class="show-hide toggle-password" id="toggleIcon">
                                    <!-- Íconos incluidos (no traducibles) -->
                                    <!-- Se mantienen tal cual -->
                                </div>
                                <div class="invalid-feedback">
                                    Por favor, introduce una contraseña.
                                </div>
                            </div>
                        </div>

                        <!-- Confirmar contraseña -->
                        <div class="col-sm-6 col-lg-12 col-xl-6">
                            <div class="form-group">
                                <label for="confirmPassword" class="form-label">Confirmar contraseña</label>
                                <input type="password" class="form-control" id="confirmPassword" placeholder="Confirma tu contraseña"
                                    autocomplete="off" name="password_confirmation" required>
                                <div class="show-hide toggle-password" id="toggleIcon">
                                    <!-- Íconos incluidos (no traducibles) -->
                                </div>
                                <div class="invalid-feedback">
                                    Por favor, confirma tu contraseña.
                                </div>
                            </div>
                        </div>

                        <!-- Aceptar términos -->
                        <div class="col-12">
                            <div class="single-row">
                                <div class="agreebox">
                                    <div class="customcheck">
                                        <input type="checkbox" id="agree" class="customcheck-box" name="remember" hidden required>
                                        <label for="agree" class="customcheck-label">Estoy de acuerdo con los <a href="#">Términos</a> y la <a href="#">Política de privacidad</a>.</label>
                                        <div class="invalid-feedback">
                                            Debes aceptar los términos y condiciones.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botón Crear cuenta -->
                        <div class="col-sm-6 col-lg-12 col-xl-6">
                            <div class="form-group">
                                <button type="submit" class="create-account-btn w-100">Crear cuenta</button>
                            </div>
                        </div>

                        <!-- Inicio con Google (comentado) -->
                        {{-- Aquí puedes traducir si decides activarlo --}}
                    </div>
                </div>

                <div class="authentication-form-footer">
                    <p>¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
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
