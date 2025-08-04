@extends('backend.master')
@section('title', 'Factura_Cobro_'.$transaction->id)
@section('content')
<div class="card">
  <div class="card-body">
    <!-- Contenido principal -->
    <section class="invoice">
      <!-- Encabezado -->
      <div class="row mb-4">
        <div class="col-4">
          <h2 class="page-header">
            <img src="{{ assetImage(readconfig('site_logo')) }}" height="40" width="40" alt="Logo"
              class="brand-image img-circle elevation-3" style="opacity: .8">
            {{ readConfig('site_name') }}
          </h2>
        </div>
        <div class="col-4">
          <h4 class="page-header">Factura de Cobro</h4>
        </div>
        <div class="col-4">
          <small class="float-right text-small">Fecha: {{ date('d/m/Y') }}</small>
        </div>
      </div>

      <!-- Información -->
      <div class="row invoice-info mb-2">
        <div class="col-sm-5 invoice-col">
          @if(readConfig('is_show_customer_invoice'))
          Para
          <address>
            <strong>Nombre: {{ $order->customer->name ?? "N/A" }}</strong><br>
            Dirección: {{ $order->customer->address ?? "N/A" }}<br>
            Teléfono: {{ $order->customer->phone ?? "N/A" }}<br>
          </address>
          @endif
        </div>

        <div class="col-sm-4 invoice-col">
          De
          <address>
            @if(readConfig('is_show_site_invoice'))<strong>Nombre: {{ readConfig('site_name') }}</strong><br>@endif
            @if(readConfig('is_show_address_invoice'))Dirección: {{ readConfig('contact_address') }}<br>@endif
            @if(readConfig('is_show_phone_invoice'))Teléfono: {{ readConfig('contact_phone') }}<br>@endif
            @if(readConfig('is_show_email_invoice'))Email: {{ readConfig('contact_email') }}<br>@endif
          </address>
        </div>

        <div class="col-sm-3 invoice-col">
          Información <br>
          ID Factura: #{{ $transaction->id }}<br>
          ID Venta: #{{ $order->id }}<br>
          Fecha Venta: {{ date('d/m/Y', strtotime($order->created_at)) }}<br>
          Fecha Cobro: {{ date('d/m/Y', strtotime($transaction->created_at)) }}<br>
        </div>
      </div>

      <!-- Detalle de productos -->
      <div class="row">
        <div class="col-12 table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio {{ currency()->symbol ?? '' }}</th>
                <th>Subtotal {{ currency()->symbol ?? '' }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($order->products as $item)
              <tr>
                <td>{{ $loop->index + 1 }}</td>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }} {{ optional($item->product->unit)->short_name }}</td>
                <td>
                  {{ $item->discounted_price }}
                  @if ($item->price > $item->discounted_price)
                  <br><del>{{ $item->price }}</del>
                  @endif
                </td>
                <td>{{ number_format($item->total, 2, '.', ',') }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <!-- Notas y resumen -->
      <div class="row">
        <div class="col-6">
          <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
            @if(readConfig('is_show_note_invoice'))
              {{ readConfig('note_to_customer_invoice') }}
            @endif
          </p>
        </div>

        <div class="col-6">
          <div class="table-responsive">
            <table class="table">
              <tr>
                <th style="width:50%">Subtotal:</th>
                <td class="text-right">{{ currency()->symbol.' '.number_format($order->sub_total, 2, '.', ',') }}</td>
              </tr>
              <tr>
                <th>Descuento:</th>
                <td class="text-right">{{ currency()->symbol.' '.number_format($order->discount, 2, '.', ',') }}</td>
              </tr>
              <tr>
                <th>Total:</th>
                <td class="text-right">{{ currency()->symbol.' '.number_format($order->total, 2, '.', ',') }}</td>
              </tr>
              <tr>
                <th>Pagado previamente:</th>
                <td class="text-right">{{ currency()->symbol.' '.number_format($order->paid - $collection_amount, 2, '.', ',') }}</td>
              </tr>
              <tr>
                <th>Monto cobrado:</th>
                <td class="text-right">{{ currency()->symbol.' '.number_format($collection_amount, 2, '.', ',') }}</td>
              </tr>
              <tr>
                <th>Pendiente:</th>
                <td class="text-right">{{ currency()->symbol.' '.number_format($order->due, 2, '.', ',') }}</td>
              </tr>
            </table>
          </div>
        </div>
      </div>

      <!-- Botón imprimir -->
      <div class="row no-print">
        <div class="col-12">
          <button type="button" onclick="window.print()" class="btn btn-success float-right">
            <i class="fas fa-print"></i> Imprimir
          </button>
        </div>
      </div>
    </section>
  </div>
</div>
@endsection

@push('style')
<style>
  .invoice {
    border: none !important;
  }
</style>
@endpush

@push('script')
<script>
  window.addEventListener("load", window.print());
</script>
@endpush