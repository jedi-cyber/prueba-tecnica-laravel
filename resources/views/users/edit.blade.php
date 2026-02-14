@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Editar Usuario</h5>
        </div>
        <!-- Formulario de edición de usuario -->
        <div class="card-body">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Identificador (user_id)</label>
                        <input type="number" name="user_id" class="form-control @error('user_id') is-invalid @enderror"
                               value="{{ old('user_id', $user->user_id) }}" required>
                        @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Cédula</label>
                        <input type="text" class="form-control" value="{{ $user->cedula }}" readonly disabled>
                        <small class="text-muted">La cédula no se puede modificar.</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Nombre</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               maxlength="100" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" readonly disabled>
                        <small class="text-muted">El email no se puede modificar.</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Nueva contraseña (dejar en blanco para no cambiar)</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Confirmar nueva contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Celular (opcional)</label>
                        <input type="text" name="celular" class="form-control @error('celular') is-invalid @enderror"
                               maxlength="10" value="{{ old('celular', $user->celular) }}">
                        @error('celular') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                               value="{{ old('fecha_nacimiento', $user->fecha_nacimiento->format('Y-m-d')) }}" required>
                        @error('fecha_nacimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <h5 class="mt-3">Ubicación</h5>
                <hr>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>País</label>
                        <select id="pais" class="form-control" required>
                            <option value="">Seleccione país</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ $country->id == ($user->city->state->country_id ?? '') ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Estado</label>
                        <select id="estado" name="estado_id" class="form-control" required>
                            <option value="">Seleccione estado</option>
                            @foreach($states as $state)
                                <option value="{{ $state->id }}" {{ $state->id == ($user->city->state_id ?? '') ? 'selected' : '' }}>
                                    {{ $state->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Ciudad</label>
                        <select id="ciudad" name="city_id" class="form-control @error('city_id') is-invalid @enderror" required>
                            <option value="">Seleccione ciudad</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}" {{ $city->id == $user->city_id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('city_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-warning">Actualizar</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Funciones para cargar estados y ciudades dinámicamente
    $(document).ready(function() {
        $('#pais').change(function() {
            var paisId = $(this).val();
            if(paisId) {
                $.get('/estados/' + paisId, function(data) {
                    $('#estado').empty().append('<option value="">Seleccione estado</option>');
                    $.each(data, function(key, value) {
                        $('#estado').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                    });
                    $('#ciudad').empty().append('<option value="">Seleccione ciudad</option>');
                });
            } else {
                $('#estado').empty().append('<option value="">Seleccione estado</option>');
                $('#ciudad').empty().append('<option value="">Seleccione ciudad</option>');
            }
        });

        $('#estado').change(function() {
            var estadoId = $(this).val();
            if(estadoId) {
                $.get('/ciudades/' + estadoId, function(data) {
                    $('#ciudad').empty().append('<option value="">Seleccione ciudad</option>');
                    $.each(data, function(key, value) {
                        $('#ciudad').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                    });
                });
            } else {
                $('#ciudad').empty().append('<option value="">Seleccione ciudad</option>');
            }
        });
    });
</script>
@endpush
@endsection