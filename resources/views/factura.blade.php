@extends('layouts.app')

@section('title', 'Formulario de Factura')

@section('content')
    <h1 class="mb-4">Formulario Factura</h1>

    <form action="{{url('/factura')}}" method="POST" class="card p-4 shadow-sm">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre del Cliente:</label>
            <input type="text" name="cliente" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre del Producto:</label>
            <input type="text" name="producto" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cantidad:</label>
            <input type="number" name="cantidad" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio Unitario ($):</label>
            <input type="number" step="0.01" name="precio" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">IVA (%):</label>
            <input type="number" step="0.01" name="iva" class="form-control" placeholder="Opcional (por defecto 15%)">
        </div>

        <button type="submit" class="btn bton-primary">Calcular</button>
    </form>

    @if(isset($res))
        <h2>Resultado</h2>
        <p><strong>Cliente:</strong> {{$res['cliente']}}</p>
        <p><strong>Product:</strong> {{$res['producto']}}</p>
        <p><strong>Cantidad:</strong> {{$res['cantidad']}}</p>
        <p><strong>Precio Unitario:</strong> {{$res['precio']}}</p>
        <p><strong>Subtotal:</strong> {{$res['subtotal']}}</p>
        <p><strong>IVA:</strong> {{$res['valorIva']}}</p>
        <p><strong>Total a pagar:</strong> {{$res['total']}}</p>
    @endif

@endsection