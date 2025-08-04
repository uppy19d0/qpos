@extends('backend.master')

@section('title', 'Transacciones Venta #'.$order->id)

@section('content')
<div class="card">
  <div class="card-body p-2 p-md-4 pt-0">
    <div class="row g-4">
      <div class="col-md-12">
        <div class="card-body table-responsive p-0" id="table_data">
          <table id="datatables" class="table table-hover">
            <thead>
              <tr>
                <th data-orderable="false">#</th>
                <th>ID Transacción</th>
                <th>Monto {{ currency()->symbol ?? '' }}</th>
                <th>Pagado por</th>
                <th>Fecha</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @forelse($order->transactions as $index => $transaction)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>#{{ $transaction->id }}</td>
                <td>{{ number_format($transaction->amount, 2, '.', ',') }}</td>
                <td>{{ $transaction->paid_by }}</td>
                <td>{{ $transaction->created_at->format('d M Y, h:i A') }}</td>
                <td>
                  <a class="btn btn-success btn-sm" href="{{ route('backend.admin.collectionInvoice', $transaction->id) }}">Factura</a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center">No se encontraron transacciones.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
@endpush