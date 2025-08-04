@extends('backend.master')

@section('title', 'Crear Moneda')

@section('content')
<div class="card">
  <div class="card-body">
    <form action="{{ route('backend.admin.currencies.store') }}" method="post" class="accountForm"
      enctype="multipart/form-data">
      @csrf
      <div class="card-body">
        <div class="row">
          <div class="mb-3 col-md-6">
            <label for="name" class="form-label">
              Nombre
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Ingresa el nombre" name="name"
              value="{{ old('name') }}" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="code" class="form-label">
              Código
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Ingresa el código corto" name="code"
              value="{{ old('code') }}" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="symbol" class="form-label">
              Símbolo
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Ingresa el símbolo" name="symbol"
              value="{{ old('symbol') }}" required>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <button type="submit" class="btn bg-gradient-primary">Crear</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('style')
@endpush

@push('script')
<script src="{{ asset('js/image-field.js') }}"></script>
@endpush
