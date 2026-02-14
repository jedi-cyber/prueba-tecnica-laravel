@extends('layouts.app')

@section('title', 'Mis Emails')


@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Lista de Correos Electrónicos</h5>
        </div>
        <div class="card-body">
            <a href="{{ route('emails.create') }}" class="btn btn-success mb-3">Nuevo Email</a>
            
            <!-- Tabla para mostrar los emails -->
            <table id="emails-table" class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Asunto</th>
                        <th>Destinatario</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        @can('admin')
                        <th>Usuario</th>
                        @endcan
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
    // Inicializa DataTables con configuración para servidor
$(function() {
    $('#emails-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("emails.data") }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'subject', name: 'subject' },
            { data: 'recipient', name: 'recipient' },
            { data: 'status', name: 'status' },
            { data: 'created_at', name: 'created_at' },
            @can('admin')
            { data: 'user_name', name: 'user.name' }, // Asumiendo que envías el nombre del usuario
            @endcan
        ],
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50]
    });
});
</script>
@endpush