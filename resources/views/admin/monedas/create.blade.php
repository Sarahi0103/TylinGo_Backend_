@extends('layouts.admin')

@section('title', 'Crear Moneda - TylingoShop')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.monedas.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-plus-circle"></i> Crear Nueva Moneda</h4>
            </div>
            <div class="card-body">
                @include('admin.monedas.form', ['action' => route('admin.monedas.store'), 'method' => 'POST', 'moneda' => null])
            </div>
        </div>
    </div>
</div>
@endsection
