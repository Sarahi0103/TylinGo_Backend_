@extends('layouts.admin')

@section('title', 'Crear Skin - TylingoShop')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.skins.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-plus-circle"></i> Crear Nuevo Skin</h4>
            </div>
            <div class="card-body">
                @include('admin.skins.form', ['action' => route('admin.skins.store'), 'method' => 'POST', 'skin' => null])
            </div>
        </div>
    </div>
</div>
@endsection
