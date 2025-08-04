@extends('backend.master')

@section('title', 'Actualizar Proveedor')

@section('content')
<div class="card">
  <div class="card-body">
    <form action="{{ route('backend.admin.suppliers.update', $supplier->id) }}" method="post" class="accountForm"
      enctype="multipart/form-data">
      @method('PUT')
      @csrf
      <div class="card-body">
        <div class="row">
          <div class="mb-3 col-md-6">
            <label for="name" class="form-label">
              Nombre
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Ingrese el nombre" name="name"
              value="{{ $supplier->name }}" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="phone" class="form-label">
              Teléfono
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Ingrese el teléfono" name="phone"
              value="{{ $supplier->phone }}" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="address" class="form-label">
              Dirección
            </label>
            <input type="text" class="form-control" placeholder="Ingrese la dirección" name="address"
              value="{{ $supplier->address }}">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <button type="submit" class="btn bg-gradient-primary">Actualizar</button>
          </div>
        </div>
      </div>
      <!-- /.card-body -->
    </form>
  </div>
</div>
@endsection

@push('script')
<script>
</script>
@endpush