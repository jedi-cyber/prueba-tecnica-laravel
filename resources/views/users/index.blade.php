@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Lista de Usuarios</h5>
        </div>
        <div class="card-body">
            <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Nuevo Usuario</a>

            <!-- Tabla de usuarios con DataTables -->
            <table id="users-table" class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>user_id</th>
                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Celular</th>
                        <th>Edad</th>
                        <th>País</th>
                        <th>Estado</th>
                        <th>Ciudad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
    // Inicializar DataTables con configuración para servidor
    $(function() {
        $('#users-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("users.data") }}',
            columns: [
                { data: 'id', name: 'id' },
                { data: 'user_id', name: 'user_id' },
                { data: 'cedula', name: 'cedula' },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'celular', name: 'celular' },
                { data: 'edad', name: 'edad', searchable: false },
                { data: 'pais', name: 'pais' },
                { data: 'estado', name: 'estado' },
                { data: 'ciudad', name: 'ciudad' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50]
        });
    });
</script>
@endpush