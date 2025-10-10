@extends('layouts.admin')

@section('title', 'Editar Moneda - TylingoShop')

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
                <h4><i class="bi bi-pencil"></i> Editar Moneda</h4>
            </div>
            <div class="card-body">
                @include('admin.monedas.form', ['action' => route('admin.monedas.update', $moneda), 'method' => 'PUT', 'moneda' => $moneda])
            </div>
        </div>
    </div>
</div>
@endsection
