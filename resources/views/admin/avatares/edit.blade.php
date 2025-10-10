@extends('layouts.admin')

@section('title', 'Editar Avatar - TylingoShop')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.avatares.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-pencil"></i> Editar Avatar</h4>
            </div>
            <div class="card-body">
                @include('admin.avatares.form', ['action' => route('admin.avatares.update', $avatar), 'method' => 'PUT', 'avatar' => $avatar])
            </div>
        </div>
    </div>
</div>
@endsection
