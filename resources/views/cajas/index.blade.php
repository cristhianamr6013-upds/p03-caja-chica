@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Formulario H1: Registrar fondo -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                Registrar Nuevo Fondo (H1)
            </div>
            <div class="card-body">
                <form action="{{ route('cajas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Fondo *</label>
                        <input type="text" name="nombre" id="nombre"
                               class="form-control @error('nombre') is-invalid @enderror"
                               value="{{ old('nombre') }}" placeholder="Ej. Caja Administración" required>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="monto_inicial" class="form-label">Monto Inicial (Bs.)</label>
                        <input type="number" step="0.01" min="0" name="monto_inicial" id="monto_inicial"
                               class="form-control @error('monto_inicial') is-invalid @enderror"
                               value="{{ old('monto_inicial', 0) }}">
                        @error('monto_inicial')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Guardar Fondo</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Listado de fondos -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">
                Fondos de Caja Chica Registrados
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Monto Inicial</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cajas as $caja)
                            <tr>
                                <td>{{ $caja->id }}</td>
                                <td>{{ $caja->nombre }}</td>
                                <td>Bs. {{ number_format($caja->monto_inicial, 2) }}</td>
                                <td>
                                    <span class="badge bg-success">{{ ucfirst($caja->estado) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">
                                    No hay fondos registrados todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection