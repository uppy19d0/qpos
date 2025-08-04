@extends('backend.master')

@section('title', 'Actualizar Usuario')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.admin.user.edit', $user->id) }}" method="post" class="accountForm"
                enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="fullName" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="fullName" placeholder="Ingrese el nombre completo"
                                name="name" value="{{ $user->name }}" required>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="email" class="form-label">Correo Electrónico de Acceso</label>
                            <input type="text" class="form-control" id="email" placeholder="Correo electrónico"
                                name="email" value="{{ $user->email }}" required>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="confirmPassword" class="form-label">Rol y Permisos</label>
                            <select class="custom-select" name="role" required>
                                <option value="">-- Selecciona un rol ---</option>
                                @foreach ($roles as $role)
                                    <option {{ in_array($role->name, $user->getRoleNames()->toArray()) ? 'selected' : '' }}
                                        value="{{ $role->id }}">
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="password" class="form-label">Contraseña de Acceso</label>
                            <input type="password" class="form-control" id="password" placeholder="Ingrese la contraseña"
                                name="password" value="{{ $user->password }}" required>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="thumbnail">Imagen de Perfil</label>
                            <input type="file" class="form-control" name="profile_image"
                                onchange="previewThumbnail(this)">
                            <img class="img-fluid thumbnail-preview" src="{{ nullImg() }}" alt="imagen-previa">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-block bg-gradient-primary">Actualizar</button>
            </form>
        </div>
    </div>
@endsection
