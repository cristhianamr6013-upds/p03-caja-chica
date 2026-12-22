@extends('layouts.app')

@section('content')
@php
    $totalIngresos = $totalInicial + $totalAsignaciones;
    $pctGasto = $totalIngresos > 0 ? min(100, round(($totalGastos / $totalIngresos) * 100, 1)) : 0;
    $pctDisponible = $totalIngresos > 0 ? max(0, round(($saldoConsolidado / $totalIngresos) * 100, 1)) : 0;

    $saldosById = $saldos->keyBy('caja_id');

    $countAlerta = 0;
    $countIgualdad = 0;
    $countOptimo = 0;
    $countSinUmbral = 0;

    $chartLabels = [];
    $chartSaldos = [];
    $chartMinimos = [];
    $chartColors = [];

    foreach ($saldos as $s) {
        $saldoVal = round((float) $s->saldo_actual, 2);
        $minVal = is_null($s->monto_minimo) ? null : round((float) $s->monto_minimo, 2);

        $chartLabels[] = $s->nombre;
        $chartSaldos[] = $saldoVal;
        $chartMinimos[] = $minVal;

        if (is_null($minVal)) {
            $countSinUmbral++;
            $chartColors[] = 'rgba(99, 102, 241, 0.88)'; // Índigo: sin umbral NULL
        } elseif ($saldoVal < $minVal) {
            $countAlerta++;
            $chartColors[] = 'rgba(225, 29, 72, 0.88)'; // Rojo carmesí: alerta estricta
        } elseif ($saldoVal == $minVal) {
            $countIgualdad++;
            $chartColors[] = 'rgba(217, 119, 6, 0.88)'; // Ámbar: igualdad
        } else {
            $countOptimo++;
            $chartColors[] = 'rgba(5, 150, 105, 0.88)'; // Esmeralda: óptimo
        }
    }

    $catLabels = $gastosPorCategoria->keys()->values()->all();
    $catValues = $gastosPorCategoria->values()->all();
    $openFondoTab = $errors->has('nombre') || $errors->has('monto_inicial');
@endphp

<!-- HERO BANNER -->
<section id="resumen" class="hero-banner p-4 mb-4">
    <div class="row align-items-center g-3 position-relative" style="z-index: 1;">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge rounded-pill glass-pill px-3 py-1 fw-semibold">
                    <i class="bi bi-compass me-1"></i>Pregunta Base · P-03
                </span>
                @if($countAlerta > 0)
                    <span class="badge rounded-pill bg-danger px-3 py-1">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $countAlerta }} en alerta
                    </span>
                @else
                    <span class="badge rounded-pill bg-success px-3 py-1">
                        <i class="bi bi-check-circle-fill me-1"></i>Todo cubierto
                    </span>
                @endif
                <span class="badge rounded-pill bg-warning text-dark px-2 py-1">{{ $countIgualdad }} igualdad</span>
                <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1">{{ $countOptimo }} óptimo</span>
                <span class="badge rounded-pill bg-info-subtle text-dark px-2 py-1">{{ $countSinUmbral }} sin umbral</span>
            </div>
            <h2 class="fw-bold mb-1 fs-3">¿Qué fondos debo reponer HOY para no detener los pagos?</h2>
            <p class="mb-0 text-white-50 small">
                Monitoreo operativo de caja chica con cálculo derivado (<strong class="text-white">Σ asignaciones − Σ gastos</strong>), alertas estrictas y control de concurrencia.
            </p>
        </div>

        <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2 no-print">
            <button type="button" onclick="activarTabOperacion('gasto')" class="btn btn-light text-danger fw-semibold rounded-pill px-3 shadow-sm">
                <i class="bi bi-dash-circle-fill me-1"></i>Registrar Gasto
            </button>
            <button type="button" onclick="activarTabOperacion('asig')" class="btn glass-pill fw-semibold rounded-pill px-3">
                <i class="bi bi-plus-circle-fill me-1"></i>Asignar Dinero
            </button>
        </div>
    </div>
</section>

<!-- KPIs RESUMEN EJECUTIVO (H8) -->
<section class="row g-3 mb-4">
    <!-- KPI 1: Fondos en Alerta -->
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-rose h-100">
            <div class="kpi-accent-bar"></div>
            <div class="card-body d-flex flex-column justify-content-between pt-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Fondos en Alerta (H8)</span>
                        <div class="display-6 fw-bold text-danger lh-1 mt-1">{{ $resumen['cantidad_fondos'] }}</div>
                    </div>
                    <span class="kpi-icon-box"><i class="bi bi-exclamation-triangle-fill"></i></span>
                </div>
                <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center small">
                    <span class="text-muted">De <strong>{{ $saldos->count() }}</strong> fondos activos</span>
                    @if($resumen['cantidad_fondos'] > 0)
                        <span class="badge bg-danger-subtle text-danger rounded-pill">REPONER HOY</span>
                    @else
                        <span class="badge bg-success-subtle text-success rounded-pill">AL DÍA</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- KPI 2: Brecha Total -->
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-amber h-100">
            <div class="kpi-accent-bar"></div>
            <div class="card-body d-flex flex-column justify-content-between pt-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Brecha Total a Reponer</span>
                        <div class="fs-2 fw-bold text-dark lh-1 mt-2">Bs. {{ number_format($resumen['total_reponer'], 2) }}</div>
                    </div>
                    <span class="kpi-icon-box"><i class="bi bi-cash-stack"></i></span>
                </div>
                <div class="mt-3 pt-2 border-top small">
                    @if($resumen['mayor_brecha'])
                        <span class="text-muted">Más urgente:</span>
                        <strong class="text-danger">{{ $resumen['mayor_brecha']->nombre }}</strong>
                        <span class="text-muted">(Bs. {{ number_format($resumen['mayor_brecha']->brecha, 2) }})</span>
                    @else
                        <span class="text-success fw-semibold"><i class="bi bi-check2-circle me-1"></i>Sin brechas activas</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- KPI 3: Saldo Consolidado -->
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-emerald h-100">
            <div class="kpi-accent-bar"></div>
            <div class="card-body d-flex flex-column justify-content-between pt-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Saldo Consolidado</span>
                        <div class="fs-2 fw-bold text-success lh-1 mt-2">Bs. {{ number_format($saldoConsolidado, 2) }}</div>
                    </div>
                    <span class="kpi-icon-box"><i class="bi bi-bank2"></i></span>
                </div>
                <div class="mt-3 pt-2 border-top">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Liquidez disponible</span>
                        <strong class="text-success">{{ $pctDisponible }}%</strong>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: {{ $pctDisponible }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI 4: Flujo Asignaciones vs Gastos -->
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-indigo h-100">
            <div class="kpi-accent-bar"></div>
            <div class="card-body d-flex flex-column justify-content-between pt-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Flujo Acumulado</span>
                        <div class="small fw-semibold text-success mt-2">
                            <i class="bi bi-arrow-up-right-circle me-1"></i>+ Bs. {{ number_format($totalIngresos, 2) }}
                        </div>
                        <div class="small fw-semibold text-danger">
                            <i class="bi bi-arrow-down-right-circle me-1"></i>- Bs. {{ number_format($totalGastos, 2) }}
                        </div>
                    </div>
                    <span class="kpi-icon-box"><i class="bi bi-arrow-left-right"></i></span>
                </div>
                <div class="mt-3 pt-2 border-top">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Ejecución en gastos</span>
                        <strong class="text-indigo" style="color: #4f46e5;">{{ $pctGasto }}%</strong>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-danger" style="width: {{ $pctGasto }}%"></div>
                        <div class="progress-bar bg-primary" style="width: {{ $pctDisponible }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECCIÓN GRÁFICOS -->
<section id="graficos" class="row g-4 mb-4">
    <!-- Gráfico 1: Saldo vs Mínimo -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Saldo Actual vs. Monto Mínimo por Fondo</h6>
                    <small class="text-muted">Color de barra según estado: rojo (alerta), ámbar (igualdad), esmeralda (óptimo), índigo (NULL)</small>
                </div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">Tiempo Real</span>
            </div>
            <div class="card-body">
                @if($saldos->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bar-chart fs-1 d-block mb-2 opacity-50"></i>
                        Crea un fondo para visualizar la comparativa.
                    </div>
                @else
                    <div style="height: 270px; position: relative;">
                        <canvas id="saldosChart"></canvas>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Gráfico 2: Gastos por Categoría -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart-fill text-danger me-2"></i>Distribución de Gastos</h6>
                    <small class="text-muted">Desglose acumulado por categoría</small>
                </div>
                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1">
                    Bs. {{ number_format($totalGastos, 2) }}
                </span>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                @if(empty($catLabels))
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-pie-chart fs-1 d-block mb-2 opacity-50"></i>
                        Sin gastos registrados todavía.
                    </div>
                @else
                    <div style="height: 260px; width: 100%; position: relative;">
                        <canvas id="categoriasChart"></canvas>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- SALUD VISUAL POR FONDO -->
<section id="salud-fondos" class="mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h5 class="fw-bold mb-0"><i class="bi bi-heart-pulse-fill text-danger me-2"></i>Salud Operativa por Fondo</h5>
            <small class="text-muted">Estado individual frente a su umbral mínimo y acción rápida de reposición</small>
        </div>
    </div>

    <div class="row g-3">
        @forelse($saldos as $s)
            @php
                $sv = round((float) $s->saldo_actual, 2);
                $mv = is_null($s->monto_minimo) ? null : round((float) $s->monto_minimo, 2);

                if (is_null($mv)) {
                    $estado = 'SIN UMBRAL';
                    $cardClass = 'fund-null';
                    $badgeClass = 'bg-primary-subtle text-primary';
                    $barClass = 'bg-primary';
                    $pct = 100;
                    $brecha = 0;
                    $nota = 'Excluido de alertas (RN-05: NULL)';
                } elseif ($sv < $mv) {
                    $estado = 'ALERTA';
                    $cardClass = 'fund-alerta';
                    $badgeClass = 'bg-danger text-white';
                    $barClass = 'bg-danger';
                    $pct = $mv > 0 ? max(0, min(100, round(($sv / $mv) * 100))) : 0;
                    $brecha = round($mv - $sv, 2);
                    $nota = 'Faltan Bs. ' . number_format($brecha, 2) . ' para cubrir el mínimo';
                } elseif ($sv == $mv) {
                    $estado = 'IGUALDAD';
                    $cardClass = 'fund-igualdad';
                    $badgeClass = 'bg-warning text-dark';
                    $barClass = 'bg-warning';
                    $pct = 100;
                    $brecha = 0;
                    $nota = 'En el límite exacto · Sin alerta (RN-04)';
                } else {
                    $estado = 'ÓPTIMO';
                    $cardClass = 'fund-optimo';
                    $badgeClass = 'bg-success text-white';
                    $barClass = 'bg-success';
                    $pct = 100;
                    $brecha = 0;
                    $nota = 'Colchón: + Bs. ' . number_format($sv - $mv, 2) . ' sobre el mínimo';
                }
            @endphp

            <div class="col-md-6 col-xl-4">
                <div class="card fund-card {{ $cardClass }} h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                                    @if($estado === 'ALERTA')
                                        <span class="pulse-dot"></span>
                                    @endif
                                    {{ $s->nombre }}
                                </h6>
                                <small class="text-muted">ID #{{ $s->caja_id }} · {{ ucfirst($s->estado) }}</small>
                            </div>
                            <span class="badge {{ $badgeClass }} rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                {{ $estado }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-baseline my-2">
                            <div>
                                <div class="text-muted" style="font-size: 0.72rem;">SALDO DERIVADO</div>
                                <div class="fs-4 fw-bold {{ $estado === 'ALERTA' ? 'text-danger' : 'text-dark' }}">
                                    Bs. {{ number_format($sv, 2) }}
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="text-muted" style="font-size: 0.72rem;">MÍNIMO</div>
                                <div class="fw-semibold text-secondary">
                                    {{ is_null($mv) ? 'NULL' : 'Bs. ' . number_format($mv, 2) }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Cobertura del umbral</span>
                                <strong>{{ is_null($mv) ? 'N/A' : $pct . '%' }}</strong>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 99px;">
                                <div class="progress-bar {{ $barClass }}" style="width: {{ $pct }}%; border-radius: 99px;"></div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top small">
                            <span class="{{ $estado === 'ALERTA' ? 'text-danger fw-semibold' : 'text-muted' }}">{{ $nota }}</span>
                            @if($estado === 'ALERTA')
                                <button type="button"
                                        class="btn btn-sm btn-danger rounded-pill px-2 py-0 no-print"
                                        style="font-size: 0.74rem;"
                                        onclick="precargarReposicion({{ $s->caja_id }}, {{ $brecha }}, @json($s->nombre))">
                                    Reponer
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-4 text-center text-muted">No hay fondos registrados todavía.</div>
            </div>
        @endforelse
    </div>
</section>

<!-- WORKSPACE PRINCIPAL: OPERACIONES + ALERTAS Y SALDOS -->
<section class="row g-4 mb-4">
    <!-- Columna Izquierda: Centro de Operaciones (H1, H2, H3) -->
    <div class="col-lg-4 no-print" id="centro-operaciones">
        <div class="card sticky-ops">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="fw-bold mb-2"><i class="bi bi-sliders2-vertical text-indigo me-2" style="color: #4f46e5;"></i>Centro de Operaciones</h6>
                <ul class="nav nav-pills nav-fill gap-2 ops-tabs" id="opsTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link tab-gasto {{ !$openFondoTab ? 'active' : '' }} py-2"
                                id="tab-gasto-btn" data-bs-toggle="pill" data-bs-target="#tab-gasto" type="button">
                            <i class="bi bi-dash-circle me-1"></i>Gasto
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link tab-asig py-2"
                                id="tab-asig-btn" data-bs-toggle="pill" data-bs-target="#tab-asig" type="button">
                            <i class="bi bi-plus-circle me-1"></i>Asignar
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link tab-fondo {{ $openFondoTab ? 'active' : '' }} py-2"
                                id="tab-fondo-btn" data-bs-toggle="pill" data-bs-target="#tab-fondo" type="button">
                            <i class="bi bi-folder-plus me-1"></i>Fondo
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content">
                    <!-- H3: Registrar Gasto -->
                    <div class="tab-pane fade {{ !$openFondoTab ? 'show active' : '' }}" id="tab-gasto">
                        <form action="{{ route('movimientos.gasto') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Fondo *</label>
                                <select name="caja_id" id="gasto_caja_id" class="form-select" required>
                                    <option value="">-- Seleccione fondo --</option>
                                    @foreach($cajas as $caja)
                                        @php $sInfo = $saldosById->get($caja->id); @endphp
                                        <option value="{{ $caja->id }}"
                                                data-saldo="{{ $sInfo ? (float) $sInfo->saldo_actual : 0 }}"
                                                data-minimo="{{ $sInfo && !is_null($sInfo->monto_minimo) ? (float) $sInfo->monto_minimo : '' }}"
                                                data-nombre="{{ $caja->nombre }}">
                                            {{ $caja->nombre }} (Bs. {{ number_format($sInfo ? (float) $sInfo->saldo_actual : 0, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="gastoPreview" class="alert alert-light border small py-2 px-3 d-none mb-3"></div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Categoría *</label>
                                <select name="categoria_id" class="form-select" required>
                                    <option value="">-- Seleccione categoría --</option>
                                    @foreach($categorias as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Monto del Gasto (Bs.) *</label>
                                <input type="number" step="0.01" min="0.01" name="monto" id="gasto_monto"
                                       class="form-control" placeholder="Ej. 50.00" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Concepto *</label>
                                <input type="text" name="concepto" class="form-control" placeholder="Ej. Compra de papelería" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">N° Comprobante (Opcional)</label>
                                <input type="text" name="comprobante" class="form-control" placeholder="Ej. FAC-105">
                            </div>
                            <button type="submit" class="btn btn-danger w-100 fw-semibold py-2 rounded-3">
                                <i class="bi bi-arrow-down-circle me-1"></i>Registrar Gasto (H3)
                            </button>
                            <div class="form-text text-center mt-2">
                                <i class="bi bi-shield-lock me-1"></i>Protegido con transacción <code>FOR UPDATE</code>
                            </div>
                        </form>
                    </div>

                    <!-- H2: Registrar Asignación -->
                    <div class="tab-pane fade" id="tab-asig">
                        <form action="{{ route('movimientos.asignacion') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Fondo *</label>
                                <select name="caja_id" id="asig_caja_id" class="form-select" required>
                                    <option value="">-- Seleccione fondo --</option>
                                    @foreach($cajas as $caja)
                                        @php $sInfo = $saldosById->get($caja->id); @endphp
                                        <option value="{{ $caja->id }}"
                                                data-saldo="{{ $sInfo ? (float) $sInfo->saldo_actual : 0 }}"
                                                data-nombre="{{ $caja->nombre }}">
                                            {{ $caja->nombre }} (Bs. {{ number_format($sInfo ? (float) $sInfo->saldo_actual : 0, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="asigPreview" class="alert alert-light border small py-2 px-3 d-none mb-3"></div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Monto a Asignar (Bs.) *</label>
                                <input type="number" step="0.01" min="0.01" name="monto" id="asig_monto"
                                       class="form-control" placeholder="Ej. 200.00" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Concepto *</label>
                                <input type="text" name="concepto" id="asig_concepto"
                                       class="form-control" placeholder="Ej. Reposición operativa" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">N° Comprobante (Opcional)</label>
                                <input type="text" name="comprobante" class="form-control" placeholder="Ej. ASG-010">
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-semibold py-2 rounded-3">
                                <i class="bi bi-arrow-up-circle me-1"></i>Registrar Asignación (H2)
                            </button>
                        </form>
                    </div>

                    <!-- H1: Registrar Fondo -->
                    <div class="tab-pane fade {{ $openFondoTab ? 'show active' : '' }}" id="tab-fondo">
                        <form action="{{ route('cajas.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nombre del Fondo (Único) *</label>
                                <input type="text" name="nombre"
                                       class="form-control @error('nombre') is-invalid @enderror"
                                       value="{{ old('nombre') }}" placeholder="Ej. Fondo D" required>
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Monto Inicial (Bs.)</label>
                                <input type="number" step="0.01" min="0" name="monto_inicial"
                                       class="form-control @error('monto_inicial') is-invalid @enderror"
                                       value="{{ old('monto_inicial', 0) }}">
                                @error('monto_inicial')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Recomendado: <code>0</code> para derivar todo desde asignaciones y gastos.</div>
                            </div>
                            <button type="submit" class="btn text-white w-100 fw-semibold py-2 rounded-3"
                                    style="background: linear-gradient(135deg, #4f46e5, #3730a3);">
                                <i class="bi bi-plus-lg me-1"></i>Crear Fondo (H1)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Columna Derecha: Alertas (H6/H7) + Saldos (H4/H5) -->
    <div class="col-lg-8">
        <!-- H6 / H7: Alertas ordenadas por brecha descendente -->
        <div class="card mb-4" id="alertas">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="fw-bold mb-0 text-danger">
                    <i class="bi bi-bell-fill me-2"></i>Panel de Alertas — Ordenado por Brecha Descendente (H6 / H7)
                </h6>
                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1">
                    saldo_actual &lt; monto_minimo
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Fondo</th>
                                <th class="text-end">Saldo Actual</th>
                                <th class="text-end">Mínimo</th>
                                <th class="text-end">Brecha</th>
                                <th class="text-end pe-3 no-print">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($alertas as $index => $alerta)
                                <tr style="background-color: #fff5f5;">
                                    <td class="ps-3">
                                        <span class="badge bg-danger rounded-pill">#{{ $index + 1 }}</span>
                                    </td>
                                    <td class="fw-bold text-dark">{{ $alerta->nombre }}</td>
                                    <td class="text-end text-secondary">Bs. {{ number_format($alerta->saldo_actual, 2) }}</td>
                                    <td class="text-end text-secondary">Bs. {{ number_format($alerta->monto_minimo, 2) }}</td>
                                    <td class="text-end fw-bold text-danger">Bs. {{ number_format($alerta->brecha, 2) }}</td>
                                    <td class="text-end pe-3 no-print">
                                        <button type="button"
                                                class="btn btn-sm btn-danger rounded-pill px-3"
                                                onclick="precargarReposicion({{ $alerta->caja_id }}, {{ round((float) $alerta->brecha, 2) }}, @json($alerta->nombre))">
                                            <i class="bi bi-arrow-repeat me-1"></i>Reponer
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-success fw-semibold">
                                        <i class="bi bi-check-circle-fill me-1 fs-5 align-middle"></i>
                                        Ningún fondo se encuentra por debajo de su monto mínimo operativo.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- H4 / H5: Saldos derivados y configuración de umbral -->
        <div class="card" id="saldos">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-table text-primary me-2"></i>Saldos Derivados y Configuración de Umbral (H4 / H5)</h6>
                <span class="badge bg-light text-secondary border rounded-pill px-3 py-1">
                    Vista SQL: <code>v_saldo_caja</code>
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Fondo</th>
                                <th>Estado</th>
                                <th class="text-end">Asignaciones</th>
                                <th class="text-end">Gastos</th>
                                <th class="text-end">Saldo Actual</th>
                                <th class="pe-3">Monto Mínimo (H5)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($saldos as $item)
                                @php
                                    $sv = round((float) $item->saldo_actual, 2);
                                    $mv = is_null($item->monto_minimo) ? null : round((float) $item->monto_minimo, 2);
                                @endphp
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold text-dark">{{ $item->nombre }}</div>
                                        @if((float) $item->monto_inicial > 0)
                                            <small class="text-muted">Inicial: Bs. {{ number_format($item->monto_inicial, 2) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if(is_null($mv))
                                            <span class="badge bg-primary-subtle text-primary rounded-pill">NULL</span>
                                        @elseif($sv < $mv)
                                            <span class="badge bg-danger rounded-pill">ALERTA</span>
                                        @elseif($sv == $mv)
                                            <span class="badge bg-warning text-dark rounded-pill">IGUALDAD</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success rounded-pill">ÓPTIMO</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-success fw-semibold">+ Bs. {{ number_format($item->total_reposiciones, 2) }}</td>
                                    <td class="text-end text-danger fw-semibold">- Bs. {{ number_format($item->total_egresos, 2) }}</td>
                                    <td class="text-end fw-bold fs-6 {{ !is_null($mv) && $sv < $mv ? 'text-danger' : 'text-primary' }}">
                                        Bs. {{ number_format($item->saldo_actual, 2) }}
                                    </td>
                                    <td class="pe-3">
                                        <form action="{{ route('cajas.monto_minimo', $item->caja_id) }}" method="POST" class="d-flex gap-1 align-items-center">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" step="0.01" min="0" name="monto_minimo"
                                                   value="{{ $item->monto_minimo }}"
                                                   placeholder="Sin umbral"
                                                   class="form-control form-control-sm" style="width: 100px;">
                                            <button type="submit" class="btn btn-sm btn-outline-primary" title="Guardar umbral">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary no-print"
                                                    title="Dejar en NULL (sin umbral)"
                                                    onclick="limpiarUmbral(this)">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No hay fondos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HISTORIAL DETALLADO DE MOVIMIENTOS CON FILTROS -->
<section id="movimientos" class="card mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <div class="row g-2 align-items-center">
            <div class="col-lg-4">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-secondary me-2"></i>Historial Detallado de Movimientos</h6>
                <small class="text-muted" id="movCount">Mostrando {{ $movimientos->count() }} registros recientes</small>
            </div>
            <div class="col-lg-8 d-flex flex-wrap justify-content-lg-end gap-2 no-print">
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-dark active mov-filter-btn" data-type="all">Todos</button>
                    <button type="button" class="btn btn-outline-success mov-filter-btn" data-type="reposicion">Asignaciones</button>
                    <button type="button" class="btn btn-outline-danger mov-filter-btn" data-type="egreso">Gastos</button>
                </div>
                <select id="movFondoFilter" class="form-select form-select-sm" style="width: auto; min-width: 140px;">
                    <option value="">Todos los fondos</option>
                    @foreach($cajas as $caja)
                        <option value="{{ strtolower($caja->nombre) }}">{{ $caja->nombre }}</option>
                    @endforeach
                </select>
                <div class="input-group input-group-sm" style="width: 210px;">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" id="movSearch" class="form-control" placeholder="Buscar concepto o recibo...">
                </div>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="movTable">
                <thead>
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Fecha</th>
                        <th>Fondo</th>
                        <th>Tipo</th>
                        <th>Categoría</th>
                        <th>Concepto</th>
                        <th>Comprobante</th>
                        <th class="text-end pe-3">Monto</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimientos as $mov)
                        <tr class="mov-row"
                            data-type="{{ $mov->tipo }}"
                            data-fondo="{{ strtolower($mov->caja->nombre) }}"
                            data-search="{{ strtolower($mov->concepto . ' ' . ($mov->comprobante ?? '') . ' ' . $mov->caja->nombre . ' ' . ($mov->categoria?->nombre ?? '')) }}">
                            <td class="ps-3 text-muted small">#{{ $mov->id }}</td>
                            <td class="small text-nowrap text-muted">
                                {{ \Carbon\Carbon::parse($mov->fecha ?? $mov->created_at)->format('d/m/Y H:i') }}
                            </td>
                            <td class="fw-semibold text-dark">{{ $mov->caja->nombre }}</td>
                            <td>
                                @if($mov->tipo === 'reposicion')
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">
                                        <i class="bi bi-arrow-up-short"></i>ASIGNACIÓN
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1">
                                        <i class="bi bi-arrow-down-short"></i>GASTO
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($mov->categoria)
                                    <span class="badge bg-light text-dark border">{{ $mov->categoria->nombre }}</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="small">{{ $mov->concepto }}</td>
                            <td>
                                @if($mov->comprobante)
                                    <span class="code-chip">{{ $mov->comprobante }}</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="text-end pe-3 fw-bold text-nowrap {{ $mov->tipo === 'reposicion' ? 'text-success' : 'text-danger' }}">
                                {{ $mov->tipo === 'reposicion' ? '+' : '-' }} Bs. {{ number_format($mov->monto, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Sin movimientos registrados.</td>
                        </tr>
                    @endforelse
                    <tr id="movNoMatch" class="d-none">
                        <td colspan="8" class="text-center py-4 text-muted">No hay movimientos que coincidan con el filtro aplicado.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- REFERENCIA TÉCNICA DE REGLAS DE NEGOCIO (Útil para sustentación) -->
<section id="reglas" class="card">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-shield-check text-success me-2"></i>Reglas de Negocio Implementadas (Trazabilidad)</h6>
    </div>
    <div class="card-body">
        <div class="row g-3 small">
            <div class="col-md-4 col-lg-2">
                <div class="p-2 rounded-3 bg-primary-subtle h-100">
                    <div class="fw-bold text-primary">H1 · Único</div>
                    <div class="text-dark">Nombres de fondo únicos (<code>UNIQUE</code> + validación).</div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="p-2 rounded-3 bg-success-subtle h-100">
                    <div class="fw-bold text-success">RN-01 · Derivado</div>
                    <div class="text-dark">Saldo no editable, calculado en <code>v_saldo_caja</code>.</div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="p-2 rounded-3 bg-danger-subtle h-100">
                    <div class="fw-bold text-danger">RN-02 · Rechazo</div>
                    <div class="text-dark">Gasto mayor al saldo se rechaza con <code>FOR UPDATE</code>.</div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="p-2 rounded-3 bg-info-subtle h-100">
                    <div class="fw-bold text-info-emphasis">RN-03 · Positivo</div>
                    <div class="text-dark">Asignaciones y gastos exigen montos &gt; 0.</div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="p-2 rounded-3 bg-warning-subtle h-100">
                    <div class="fw-bold text-warning-emphasis">RN-04 · Estricta</div>
                    <div class="text-dark">Alerta solo si <code>saldo &lt; mínimo</code> (igualdad no alerta).</div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="p-2 rounded-3 bg-light border h-100">
                    <div class="fw-bold text-secondary">RN-05 · NULL</div>
                    <div class="text-dark">Fondos sin mínimo (<code>NULL</code>) excluidos de alertas.</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // ---------- 1. Gráfico de Barras: Saldo Actual vs Monto Mínimo ----------
    const saldosCanvas = document.getElementById('saldosChart');
    if (saldosCanvas) {
        const labels = @json($chartLabels);
        const saldos = @json($chartSaldos);
        const minimos = @json($chartMinimos);
        const barColors = @json($chartColors);

        new Chart(saldosCanvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Saldo Actual (Bs.)',
                        data: saldos,
                        backgroundColor: barColors,
                        borderRadius: 8,
                        borderSkipped: false,
                        barPercentage: 0.72,
                        categoryPercentage: 0.65
                    },
                    {
                        label: 'Monto Mínimo (Bs.)',
                        data: minimos,
                        backgroundColor: 'rgba(99, 102, 241, 0.22)',
                        borderColor: 'rgba(79, 70, 229, 0.95)',
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                        barPercentage: 0.72,
                        categoryPercentage: 0.65
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { usePointStyle: true, boxWidth: 8, font: { weight: '600' } }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => {
                                if (ctx.parsed.y === null || ctx.parsed.y === undefined) {
                                    return ctx.dataset.label + ': Sin umbral (NULL)';
                                }
                                return ctx.dataset.label + ': Bs. ' + Number(ctx.parsed.y).toFixed(2);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148, 163, 184, 0.2)' },
                        ticks: { callback: val => 'Bs. ' + val }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { weight: '600' } }
                    }
                }
            }
        });
    }

    // ---------- 2. Gráfico de Dona: Gastos por Categoría ----------
    const catCanvas = document.getElementById('categoriasChart');
    if (catCanvas) {
        const catLabels = @json($catLabels);
        const catValues = @json($catValues);
        const palette = ['#e11d48', '#4f46e5', '#06b6d4', '#f59e0b', '#10b981', '#8b5cf6', '#ec4899'];

        new Chart(catCanvas, {
            type: 'doughnut',
            data: {
                labels: catLabels,
                datasets: [{
                    data: catValues,
                    backgroundColor: palette.slice(0, catLabels.length),
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 14, font: { size: 12, weight: '600' } }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                                return ` ${ctx.label}: Bs. ${Number(ctx.parsed).toFixed(2)} (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // ---------- 3. Activar pestañas y precargar reposición ----------
    function activarTabOperacion(tipo) {
        const btnId = tipo === 'asig' ? 'tab-asig-btn' : (tipo === 'fondo' ? 'tab-fondo-btn' : 'tab-gasto-btn');
        const btn = document.getElementById(btnId);
        if (btn) {
            bootstrap.Tab.getOrCreateInstance(btn).show();
        }
        document.getElementById('centro-operaciones')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function precargarReposicion(cajaId, brecha, nombreFondo) {
        activarTabOperacion('asig');
        const sel = document.getElementById('asig_caja_id');
        const monto = document.getElementById('asig_monto');
        const concepto = document.getElementById('asig_concepto');
        if (sel) sel.value = String(cajaId);
        if (monto) monto.value = Number(brecha).toFixed(2);
        if (concepto) concepto.value = 'Reposición de brecha - ' + nombreFondo;
        actualizarPreviewAsig();
    }

    function limpiarUmbral(btn) {
        const form = btn.closest('form');
        const input = form.querySelector('input[name="monto_minimo"]');
        if (input) input.value = '';
        form.submit();
    }

    // ---------- 4. Vista previa en vivo dentro de Gasto y Asignación ----------
    const gastoSel = document.getElementById('gasto_caja_id');
    const gastoMonto = document.getElementById('gasto_monto');
    const gastoPreview = document.getElementById('gastoPreview');

    function actualizarPreviewGasto() {
        const opt = gastoSel?.selectedOptions[0];
        if (!opt || !opt.value) {
            gastoPreview.classList.add('d-none');
            return;
        }
        const saldo = parseFloat(opt.dataset.saldo || '0');
        const minStr = opt.dataset.minimo;
        const monto = parseFloat(gastoMonto.value || '0');
        const nuevo = saldo - monto;

        gastoPreview.classList.remove('d-none', 'alert-light', 'alert-danger', 'alert-warning', 'alert-success');

        if (monto > saldo) {
            gastoPreview.classList.add('alert-danger');
            gastoPreview.innerHTML = `<i class="bi bi-x-octagon me-1"></i>Disponible: <strong>Bs. ${saldo.toFixed(2)}</strong>. Al enviar, el servidor rechazará este gasto (H3).`;
        } else if (minStr !== '' && nuevo < parseFloat(minStr)) {
            gastoPreview.classList.add('alert-warning');
            gastoPreview.innerHTML = `<i class="bi bi-exclamation-triangle me-1"></i>Saldo proyectado: <strong>Bs. ${nuevo.toFixed(2)}</strong> (quedaría bajo el mínimo de Bs. ${parseFloat(minStr).toFixed(2)}).`;
        } else {
            gastoPreview.classList.add('alert-success');
            gastoPreview.innerHTML = `<i class="bi bi-check-circle me-1"></i>Disponible: <strong>Bs. ${saldo.toFixed(2)}</strong> → Proyectado: <strong>Bs. ${nuevo.toFixed(2)}</strong>`;
        }
    }

    gastoSel?.addEventListener('change', actualizarPreviewGasto);
    gastoMonto?.addEventListener('input', actualizarPreviewGasto);

    const asigSel = document.getElementById('asig_caja_id');
    const asigMonto = document.getElementById('asig_monto');
    const asigPreview = document.getElementById('asigPreview');

    function actualizarPreviewAsig() {
        const opt = asigSel?.selectedOptions[0];
        if (!opt || !opt.value) {
            asigPreview.classList.add('d-none');
            return;
        }
        const saldo = parseFloat(opt.dataset.saldo || '0');
        const monto = parseFloat(asigMonto.value || '0');
        const nuevo = saldo + monto;
        asigPreview.classList.remove('d-none');
        asigPreview.innerHTML = `<i class="bi bi-arrow-up-circle text-success me-1"></i>Actual: <strong>Bs. ${saldo.toFixed(2)}</strong> → Nuevo saldo: <strong class="text-success">Bs. ${nuevo.toFixed(2)}</strong>`;
    }

    asigSel?.addEventListener('change', actualizarPreviewAsig);
    asigMonto?.addEventListener('input', actualizarPreviewAsig);

    // ---------- 5. Filtros en vivo del historial de movimientos ----------
    let filtroTipo = 'all';
    const movSearch = document.getElementById('movSearch');
    const movFondoFilter = document.getElementById('movFondoFilter');
    const movCount = document.getElementById('movCount');
    const movNoMatch = document.getElementById('movNoMatch');

    function aplicarFiltrosMov() {
        const query = (movSearch?.value || '').trim().toLowerCase();
        const fondo = (movFondoFilter?.value || '').trim().toLowerCase();
        const rows = document.querySelectorAll('.mov-row');
        let visibles = 0;

        rows.forEach(row => {
            const matchTipo = filtroTipo === 'all' || row.dataset.type === filtroTipo;
            const matchFondo = !fondo || row.dataset.fondo === fondo;
            const matchText = !query || row.dataset.search.includes(query);
            const show = matchTipo && matchFondo && matchText;
            row.classList.toggle('d-none', !show);
            if (show) visibles++;
        });

        if (movCount) movCount.textContent = `Mostrando ${visibles} de ${rows.length} movimientos`;
        if (movNoMatch) movNoMatch.classList.toggle('d-none', !(rows.length > 0 && visibles === 0));
    }

    document.querySelectorAll('.mov-filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.mov-filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filtroTipo = btn.dataset.type;
            aplicarFiltrosMov();
        });
    });

    movSearch?.addEventListener('input', aplicarFiltrosMov);
    movFondoFilter?.addEventListener('change', aplicarFiltrosMov);
</script>
@endpush