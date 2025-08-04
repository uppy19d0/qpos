@extends('backend.master')
@section('title', 'Punto de Venta')
@section('content')
<div id="cart"></div>

@push('style')
<style>
    .products-card-container {
        max-height: 400px;
        /* Altura fija del contenedor */
        overflow-y: auto;
        /* Habilitar desplazamiento vertical */
        overflow-x: hidden;
        /* Ocultar desplazamiento horizontal */
        border: 1px solid #ddd;
        /* Borde opcional para visibilidad */
        padding: 10px;
        /* Añadir espacio interno */
    }

    .product-name {
        margin-bottom: 0;
        /* Eliminar margen inferior predeterminado */
        font-weight: bold;
        /* Texto en negrita */
        overflow: hidden;
        /* Ocultar desbordamiento */
        white-space: normal;
        /* Permitir ajuste de línea */
        text-overflow: ellipsis;
    }

    .product-details p {
        margin: 0;
        max-height: 3.6em;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .loading-more {
        text-align: center;
        /* Centrar texto */
        padding: 10px;
        /* Espaciado */
        font-weight: bold;
        /* Texto en negrita */
    }

    .responsive-table {
        height: 100%;
        overflow-y: scroll;
    }

    .qty {
        /* Oculta las flechas de los campos numéricos */
        -moz-appearance: textfield;
        /* Firefox */
        -webkit-appearance: none;
        /* Chrome/Safari */
        appearance: none;
        /* Estándar */
    }

    .qty::-webkit-inner-spin-button,
    .qty::-webkit-outer-spin-button {
        display: none;
        /* Oculta los botones de incremento */
    }
</style>
@endpush
@endsection