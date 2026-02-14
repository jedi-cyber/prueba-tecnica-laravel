@extends('layouts.app')

@section('title', 'Nuevo Email')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Crear Nuevo Email</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('emails.store') }}">
                @csrf

                <div class="mb-3">
                    <label>Asunto</label>
                    <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                           value="{{ old('subject') }}" required>
                    @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label>Destinatario</label>
                    <input type="email" name="recipient" class="form-control @error('recipient') is-invalid @enderror"
                           value="{{ old('recipient') }}" required>
                    @error('recipient') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label>Cuerpo del mensaje</label>
                    <textarea name="body" class="form-control @error('body') is-invalid @enderror"
                              rows="5" required>{{ old('body') }}</textarea>
                    @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-success">Enviar</button>
                    <a href="{{ route('emails.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection