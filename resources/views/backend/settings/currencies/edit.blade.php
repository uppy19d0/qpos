@extends('backend.master')

@section('title', 'Actualizar Moneda')

@section('content')
<div class="card">
  <div class="card-body">
    <form action="{{ route('backend.admin.currencies.update', $currency->id) }}" method="post" class="accountForm"
      enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="card-body">
        <div class="row">
          <div class="mb-3 col-md-6">
            <label for="name" class="form-label">
              Nombre
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Ingresa el nombre" name="name"
              value="{{ old('name', $currency->name) }}" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="code" class="form-label">
              Código
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Ingresa el código corto" name="code"
              value="{{ old('code', $currency->code) }}" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="symbol" class="form-label">
              Símbolo
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Ingresa el símbolo" name="symbol"
              value="{{ old('symbol', $currency->symbol) }}" required>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <button type="submit" class="btn bg-gradient-primary">Actualizar</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('script')
<script src="{{ asset('js/image-field.js') }}"></script>
@endpush