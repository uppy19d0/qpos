<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        ¿Olvidaste tu Contraseña? | {{ readConfig('site_name') }}
    </title>
    <link rel="shortcut icon" href="{{ assetImage(readconfig('site_logo')) }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('assets/css/back-top/backToTop.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.min.css') }}">
</head>

<body>
    <x-simple-alert />

    <!-- INICIO DE RECUPERACIÓN -->
    <section class="authentications">
        <div class="left-content">
            <figure>
                <img src="{{ asset('assets/images/authentication/register.svg') }}" alt="imagen de recuperación">
            </figure>
        </div>
        <div class="right-content">
            <form action="{{ route('forget.password') }}" method="post"
                class="authentication-form px-lg-5 forgot-form needs-validation" novalidate>
                @csrf
                <div class="authentication-form-header">
                    <a href="{{ route('frontend.home') }}" class="logo">
                        <img src="{{ assetImage(readconfig('site_logo')) }}" width="200px" alt="logo de la marca">
                    </a>
                    <h3 class="form-title">¿Olvidaste tu Contraseña?</h3>
                    <p class="form-des">Por favor, introduce el correo electrónico con el que inicias sesión.</p>
                </div>

                <div class="authentication-form-content">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" id="email" placeholder="Introduce tu correo"
                                    autocomplete="off" name="email" required>
                                <div class="invalid-feedback">
                                    Introduce un correo electrónico válido.
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <button type="submit" class="create-account-btn w-100">Solicitar restablecimiento</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="authentication-form-footer">
                    <p>Volver a <a href="{{ route('login') }}">Iniciar sesión</a></p>
                </div>
            </form>
        </div>
    </section>
    <!-- FIN DE RECUPERACIÓN -->

    <!-- SCRIPTS -->
    <script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/tooltip/tooltip.js') }}"></script>
    <script src="{{ asset('assets/js/back-top/backToTop.js') }}"></script>
    <script src="{{ asset('assets/js/back-top/backtop.js') }}"></script>
    <script src="{{ asset('assets/js/copyright/copyright.js') }}"></script>
    <script src="{{ asset('assets/js/validation/validation.js') }}"></script>
</body>

</html>
