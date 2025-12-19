@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <!-- Información del Usuario -->
        <div class="card mb-4">
            <div class="card-header text-white" style="background-color: #428765;">
                <h4 class="mb-0">
                    <i class="bi bi-person-circle"></i> Mi Perfil
                </h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 text-center">
                        <div class="mb-3">
                            <i class="bi bi-person-circle display-1" style="color: #428765;"></i>
                        </div>
                        @if(auth()->user()->isAdmin())
                            <span class="badge text-dark badge-role" style="background-color: #bdddc9;">
                                <i class="bi bi-shield-check"></i> Administrador
                            </span>
                        @else
                            <span class="badge badge-role" style="background-color: #92c3a8; color: white;">
                                <i class="bi bi-person"></i> Votante
                            </span>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <h5>{{ $user->name }}</h5>
                        <p class="text-muted mb-1">
                            <i class="bi bi-envelope"></i> {{ $user->email }}
                        </p>
                        <p class="text-muted mb-1">
                            <i class="bi bi-calendar-check"></i> 
                            Miembro desde: {{ $user->created_at->format('d/m/Y') }}
                        </p>
                        <p class="text-muted mb-0">
                            <i class="bi bi-hand-index"></i> 
                            Total de votos: {{ $user->votos->count() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Editar Información -->
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square"></i> Editar Información
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('perfil.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="bi bi-person"></i> Nombre Completo
                        </label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $user->name) }}" 
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> Correo Electrónico
                        </label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $user->email) }}" 
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn" style="background-color: #428765; color: white;">
                            <i class="bi bi-check-circle"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Cambiar Contraseña -->
        <div class="card">
            <div class="card-header" style="background-color: #bdddc9;">
                <h5 class="mb-0">
                    <i class="bi bi-key"></i> Cambiar Contraseña
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">
                            <i class="bi bi-lock"></i> Contraseña Actual
                        </label>
                        <input type="password" 
                               class="form-control @error('current_password') is-invalid @enderror" 
                               id="current_password" 
                               name="current_password" 
                               required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock-fill"></i> Nueva Contraseña
                        </label>
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">
                            <i class="bi bi-lock-fill"></i> Confirmar Nueva Contraseña
                        </label>
                        <input type="password" 
                               class="form-control" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn" style="background-color: #bdddc9; color: #204535;">
                            <i class="bi bi-key"></i> Actualizar Contraseña
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection