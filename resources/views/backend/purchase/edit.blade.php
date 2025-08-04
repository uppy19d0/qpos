@extends('backend.master')

@section('title', 'Editar Cliente'')

@section('content')
<div class="card">
  <div class="card-body">
    <form action="{{ route('backend.admin.customers.update',$customer->id) }}" method="post" class="accountForm"
      enctype="multipart/form-data">
      @method('PUT')
      @csrf
      <div class="card-body row">
        <div class="mb-3 col-md-6">
          <label for="title" class="form-label">
            Nombre
            <span class="text-danger">*</span>
          </label>
          <input type="text" class="form-control" placeholder="Ingrese el nombre" name="name"
            value="{{ $customer->name }}" required>
        </div>
        <div class="mb-3 col-md-6">
          <label for="title" class="form-label">
          Teléfono
            <span class="text-danger">*</span>
          </label>
          <input type="text" class="form-control" placeholder="Ingrese el teléfono" name="phone"
            value="{{ $customer->phone }}" required>
        </div>
        <div class="mb-3 col-md-6">
          <label for="title" class="form-label">
          Dirección
          </label>
          <input type="text" class="form-control" placeholder="Ingrese la dirección" name="address"
            value="{{ $customer->address }}">
        </div>
      </div>
      <!-- /.card-body -->
      <button type="submit" class="btn btn-block bg-gradient-primary">Actualizar</button>
    </form>
  </div>
</div>
@endsection
@push('script')
<script>
</script>
@endpush