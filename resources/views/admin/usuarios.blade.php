@extends('layouts.admin')

@section('title', 'Panel de Administración de Usuarios')

@section('content')
    
<div class="panel">
    <h1 class="mb-4">Panel de Usuarios</h1>

    <div class="mb-4">
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">Crear Usuario</a>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Nombre de usuario</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                    <tr>
                        <td class="align-middle">{{ $user->name }}</td>
                        <td class="align-middle">{{ $user->usuario }}</td>
                        <td class="align-middle">{{ $user->email }}</td>
                        <td class="align-middle">{{ $user->rol == 'admin' ? 'Administrador' : 'Usuario' }}</td>
                        <td class="align-middle">
                            <a href="{{ route('admin.usuarios.edit', $user) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('admin.usuarios.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    {{-- Actualizamos el colspan para que coincida --}}
                    <tr><td colspan="5" class="text-center">No hay usuarios para mostrar. ¡Crea uno!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
