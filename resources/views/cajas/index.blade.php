@extends('layouts.app')

@section('content')
<!-- H8: Resumen de fondos a reponer hoy -->
<div class="row mb-4">
    <div class="col-md-4 mb-2">
        <div class="card shadow-sm border-danger">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1">Fondos a Reponer Hoy (H8)</h6>
                <h3 class="fw-bold text-danger mb-0">{{ $resumen['cantidad_fondos'] }}</h3>
                <small class="text-muted">Fondos con saldo menor al mínimo</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="card shadow-sm border-primary">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1">Total a Reponer Hoy</h6>
                <h3 class="fw-bold text-primary mb-0">Bs. {{ number_format($resumen['total_reponer'], 2) }}</h3>
                <small class="text-muted">Suma de brechas activas</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="card shadow-sm border-warning">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1">Fondo Más Urgente</h6>
                @if($resumen['mayor_brecha'])
                    <h5 class="fw-bold text-dark mb-0">{{ $resumen['mayor_brecha']->nombre }}</h5>
                    <small class="text-danger fw-bold">
                        Brecha: Bs. {{ number_format($resumen['mayor_brecha']->brecha, 2) }}
                    </small>
                @else
                    <h5 class="fw-bold text-success mb-0">Sin urgencias</h5>
                    <small class="text-muted">Todos los fondos cubiertos</small>
                @endif
            </div>
        </div>
    </div>
</div>
<div class="row">
    <!-- Columna izquierda: Formularios H1, H2 y H3 -->
    <div class="col-md-4 mb-4">
        <!-- Formulario H1: Registrar fondo -->
        <div class="card shadow-sm mb-4">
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

        <!-- Formulario H2: Registrar asignación de dinero -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white fw-bold">
                Asignar Dinero / Reposición (H2)
            </div>
            <div class="card-body">
                <form action="{{ route('movimientos.asignacion') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="caja_id" class="form-label">Fondo *</label>
                        <select name="caja_id" id="caja_id" class="form-select" required>
                            <option value="">-- Seleccione un fondo --</option>
                            @foreach($cajas as $caja)
                                <option value="{{ $caja->id }}">{{ $caja->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="monto" class="form-label">Monto a Asignar (Bs.) *</label>
                        <input type="number" step="0.01" min="0.01" name="monto" id="monto"
                               class="form-control" placeholder="Ej. 200.00" required>
                    </div>

                    <div class="mb-3">
                        <label for="concepto" class="form-label">Concepto *</label>
                        <input type="text" name="concepto" id="concepto"
                               class="form-control" placeholder="Ej. Reposición semanal" required>
                    </div>

                    <div class="mb-3">
                        <label for="comprobante" class="form-label">N° Comprobante (Opcional)</label>
                        <input type="text" name="comprobante" id="comprobante"
                               class="form-control" placeholder="Ej. COMP-001">
                    </div>

                    <button type="submit" class="btn btn-success w-100">Registrar Asignación</button>
                </form>
            </div>
        </div>

        <!-- Formulario H3: Registrar gasto con regla de rechazo -->
        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white fw-bold">
                Registrar Gasto / Egreso (H3)
            </div>
            <div class="card-body">
                <form action="{{ route('movimientos.gasto') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="gasto_caja_id" class="form-label">Fondo *</label>
                        <select name="caja_id" id="gasto_caja_id" class="form-select" required>
                            <option value="">-- Seleccione un fondo --</option>
                            @foreach($cajas as $caja)
                                <option value="{{ $caja->id }}">{{ $caja->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría *</label>
                        <select name="categoria_id" id="categoria_id" class="form-select" required>
                            <option value="">-- Seleccione categoría --</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="gasto_monto" class="form-label">Monto del Gasto (Bs.) *</label>
                        <input type="number" step="0.01" min="0.01" name="monto" id="gasto_monto"
                               class="form-control" placeholder="Ej. 50.00" required>
                    </div>

                    <div class="mb-3">
                        <label for="gasto_concepto" class="form-label">Concepto *</label>
                        <input type="text" name="concepto" id="gasto_concepto"
                               class="form-control" placeholder="Ej. Compra de hojas bond" required>
                    </div>

                    <div class="mb-3">
                        <label for="gasto_comprobante" class="form-label">N° Factura / Recibo (Opcional)</label>
                        <input type="text" name="comprobante" id="gasto_comprobante"
                               class="form-control" placeholder="Ej. FAC-123">
                    </div>

                    <button type="submit" class="btn btn-danger w-100">Registrar Gasto</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Columna derecha: Tablas -->
    <div class="col-md-8">
        <!-- H4 y H5: Consulta de Saldo Derivado y Monto Mínimo -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white fw-bold">
                Saldo Derivado por Fondo — Vista SQL (H4 / H5)
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Fondo</th>
                                <th class="text-end">Inicial</th>
                                <th class="text-end text-success">+ Asignaciones</th>
                                <th class="text-end text-danger">- Gastos</th>
                                <th class="text-end">Saldo Actual</th>
                                <th>Monto Mínimo (H5)</th>
                                <th class="text-center">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($saldos as $item)
                                <tr>
                                    <td class="fw-bold">{{ $item->nombre }}</td>
                                    <td class="text-end">Bs. {{ number_format($item->monto_inicial, 2) }}</td>
                                    <td class="text-end text-success">+ Bs. {{ number_format($item->total_reposiciones, 2) }}</td>
                                    <td class="text-end text-danger">- Bs. {{ number_format($item->total_egresos, 2) }}</td>
                                    <td class="text-end fw-bold fs-6 text-primary">
                                        Bs. {{ number_format($item->saldo_actual, 2) }}
                                    </td>
                                    <td>
                                        <form action="{{ route('cajas.monto_minimo', $item->caja_id) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" step="0.01" min="0" name="monto_minimo"
                                                   value="{{ $item->monto_minimo }}"
                                                   placeholder="Sin umbral"
                                                   class="form-control form-control-sm" style="width: 105px;">
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Guardar</button>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">{{ ucfirst($item->estado) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-3 text-muted">
                                        No hay fondos registrados todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- H6 y H7: Panel de Alertas ordenado por brecha descendente -->
        <div class="card shadow-sm mb-4 border-warning">
            <div class="card-header bg-warning text-dark fw-bold">
                Panel de Alertas — Ordenado por Brecha Descendente (H6 / H7)
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Fondo</th>
                                <th class="text-end">Saldo Actual</th>
                                <th class="text-end">Monto Mínimo</th>
                                <th class="text-end text-danger">Brecha (Faltante)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($alertas as $alerta)
                                <tr class="table-warning">
                                    <td class="fw-bold">{{ $alerta->nombre }}</td>
                                    <td class="text-end">Bs. {{ number_format($alerta->saldo_actual, 2) }}</td>
                                    <td class="text-end">Bs. {{ number_format($alerta->monto_minimo, 2) }}</td>
                                    <td class="text-end fw-bold text-danger">
                                        Bs. {{ number_format($alerta->brecha, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-success fw-bold">
                                        Todos los fondos están por encima o igual a su monto mínimo.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Últimos movimientos -->
        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white fw-bold">
                Últimos Movimientos Registrados
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Fondo</th>
                            <th>Tipo</th>
                            <th>Concepto</th>
                            <th>Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movimientos as $mov)
                            <tr>
                                <td>{{ $mov->caja->nombre }}</td>
                                <td>
                                    @if($mov->tipo === 'reposicion')
                                        <span class="badge bg-success">Asignación</span>
                                    @else
                                        <span class="badge bg-danger">Gasto</span>
                                    @endif
                                </td>
                                <td>{{ $mov->concepto }}</td>
                                <td class="fw-bold">Bs. {{ number_format($mov->monto, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Sin movimientos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection