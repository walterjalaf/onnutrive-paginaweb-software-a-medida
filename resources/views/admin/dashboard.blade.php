@extends('layouts.admin')

@section('title', 'Panel de Administración')

@section('content')
    
<div class="panel">
    <h1 class="mb-4">Dashboard de Gestión</h1>

    {{-- SECCIÓN DE ACCIONES --}}
    <div class="row">
        {{-- ... tus 4 tarjetas de Gestión (Planes, Postres, etc.) no necesitan cambios ... --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body text-center d-flex flex-column">
                    <h5 class="card-title">Gestión de Planes</h5>
                    <p class="card-text">Crear, editar y eliminar los planes de alimentación.</p>
                    <a href="{{ route('admin.planes.index') }}" class="btn btn-lg btn-primary mt-auto">Administrar Planes</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body text-center d-flex flex-column">
                    <h5 class="card-title">Gestión de Postres</h5>
                    <p class="card-text">Añadir, editar y eliminar los postres.</p>
                    <a href="{{ route('admin.postres.index') }}" class="btn btn-lg btn-info mt-auto">Administrar Postres</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body text-center d-flex flex-column">
                    <h5 class="card-title">Gestión de Budines</h5>
                    <p class="card-text">Añadir, editar y eliminar los budines.</p>
                    <a href="{{ route('admin.budines.index') }}" class="btn btn-lg btn-warning mt-auto">Administrar Budines</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body text-center d-flex flex-column">
                    <h5 class="card-title">Gestión de Snacks</h5>
                    <p class="card-text">Añadir, editar y eliminar los snacks.</p>
                    <a href="{{ route('admin.snacks.index') }}" class="btn btn-lg btn-danger mt-auto">Administrar Snacks</a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
    