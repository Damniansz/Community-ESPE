@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="text-center py-5">
    <div class="mb-5">
        <img src="{{ asset('storage/images/Logo.png') }}" alt="Logo Community ESPE" style="height: 120px; width: auto;" class="mb-3">
        <h1 class="display-4 fw-bold text-dark mt-3">Community ESPE</h1>
        <p class="lead text-muted">Participa en las votaciones institucionales de forma segura y transparente</p>
    </div>

    @guest
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <h3 class="mb-4">¡Bienvenido!</h3>
                        <p class="mb-4">Para participar en las votaciones, necesitas iniciar sesión con tu cuenta institucional.</p>
                        
                        <div class="d-grid gap-3 d-md-flex justify-content-md-center">
                            <a href="{{ route('login') }}" class="btn btn-lg px-5" style="background-color: #428765; color: white;">
                                <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-lg px-5" style="background-color: transparent; color: #428765; border: 2px solid #428765;">
                                <i class="bi bi-person-plus"></i> Registrarse
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Características -->
                <div class="row mt-5 text-start">
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-shield-check display-3 mb-3" style="color: #63a482;"></i>
                                <h5>Seguro</h5>
                                <p class="text-muted">Tus votos están protegidos y son confidenciales</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-speedometer2 display-3 mb-3" style="color: #428765;"></i>
                                <h5>Rápido</h5>
                                <p class="text-muted">Vota en segundos desde cualquier dispositivo</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-graph-up display-3 mb-3" style="color: #92c3a8;"></i>
                                <h5>Transparente</h5>
                                <p class="text-muted">Resultados en tiempo real después de votar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Usuario autenticado - redirigir a votaciones -->
        <script>window.location = "{{ route('votaciones.index') }}";</script>
    @endguest
</div>
@endsection