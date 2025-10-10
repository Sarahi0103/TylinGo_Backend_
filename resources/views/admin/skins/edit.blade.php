@extends('layouts.admin')

@section('title', 'Editar Skin - TylingoShop')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-4xl font-bold tech-title mb-2">EDITAR SKIN</h1>
        <p class="text-blue-300 uppercase tracking-wider text-sm">Modificar datos del skin</p>
    </div>
    <a href="{{ route('admin.skins.index') }}" class="btn-primary-theme px-6 py-3 rounded-lg flex items-center space-x-2">
        <i data-feather="arrow-left" class="w-5 h-5"></i>
        <span>VOLVER</span>
    </a>
</div>

<div class="glass-card max-w-4xl">
    @include('admin.skins.form', ['action' => route('admin.skins.update', $skin), 'method' => 'PUT', 'skin' => $skin])
</div>
@endsection
