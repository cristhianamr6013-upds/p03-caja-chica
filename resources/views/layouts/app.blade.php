<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P-03 · Caja Chica — Panel Ejecutivo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --cc-navy: #0f172a;
            --cc-navy-2: #1e293b;
            --cc-indigo: #4f46e5;
            --cc-cyan: #06b6d4;
            --cc-emerald: #059669;
            --cc-amber: #d97706;
            --cc-rose: #e11d48;
            --cc-bg: #f1f5f9;
            --sidebar-width: 255px;
        }

        html { scroll-behavior: smooth; }

        body {
            background-color: var(--cc-bg);
            background-image:
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.06) 0px, transparent 45%),
                radial-gradient(at 100% 0%, rgba(6, 182, 212, 0.07) 0px, transparent 45%);
            color: #1e293b;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
        }

        /* Sidebar */
        .app-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0b1120 0%, #0f172a 55%, #172554 100%);
            color: #cbd5e1;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.16);
        }

        .sidebar-brand {
            padding: 1.35rem 1.25rem;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.25rem;
            box-shadow: 0 6px 18px rgba(79, 70, 229, 0.4);
        }

        .sidebar-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #64748b;
            padding: 1rem 1.25rem 0.35rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.62rem 1rem;
            margin: 0.12rem 0.75rem;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.18s ease;
        }

        .sidebar-link i { font-size: 1.05rem; opacity: 0.85; }

        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, rgba(79, 70, 229, 0.85) 0%, rgba(6, 182, 212, 0.65) 100%);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(148, 163, 184, 0.14);
            font-size: 0.76rem;
            color: #94a3b8;
        }

        /* Main wrapper */
        .app-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .app-topbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        /* Cards & UI polish */
        .card {
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .hero-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 52%, #0d9488 100%);
            border-radius: 1.15rem;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18);
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -80px;
            width: 260px;
            height: 260px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.28) 0%, transparent 70%);
            pointer-events: none;
        }

        .glass-pill {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #fff;
            backdrop-filter: blur(6px);
        }

        .kpi-card {
            position: relative;
            overflow: hidden;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.09);
        }

        .kpi-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }

        .kpi-rose .kpi-icon-box { background: linear-gradient(135deg, #fb7185, #e11d48); color: #fff; box-shadow: 0 6px 14px rgba(225, 29, 72, 0.28); }
        .kpi-amber .kpi-icon-box { background: linear-gradient(135deg, #fbbf24, #d97706); color: #fff; box-shadow: 0 6px 14px rgba(217, 119, 6, 0.28); }
        .kpi-emerald .kpi-icon-box { background: linear-gradient(135deg, #34d399, #059669); color: #fff; box-shadow: 0 6px 14px rgba(5, 150, 105, 0.28); }
        .kpi-indigo .kpi-icon-box { background: linear-gradient(135deg, #818cf8, #4f46e5); color: #fff; box-shadow: 0 6px 14px rgba(79, 70, 229, 0.28); }

        .kpi-accent-bar { height: 4px; width: 100%; position: absolute; top: 0; left: 0; }
        .kpi-rose .kpi-accent-bar { background: linear-gradient(90deg, #fb7185, #e11d48); }
        .kpi-amber .kpi-accent-bar { background: linear-gradient(90deg, #fbbf24, #d97706); }
        .kpi-emerald .kpi-accent-bar { background: linear-gradient(90deg, #34d399, #059669); }
        .kpi-indigo .kpi-accent-bar { background: linear-gradient(90deg, #818cf8, #4f46e5); }

        .fund-card {
            border-top: 4px solid #cbd5e1;
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }
        .fund-card:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(15, 23, 42, 0.07); }
        .fund-alerta { border-top-color: #e11d48; background: linear-gradient(180deg, #fff1f2 0%, #ffffff 42%); }
        .fund-igualdad { border-top-color: #d97706; background: linear-gradient(180deg, #fffbeb 0%, #ffffff 42%); }
        .fund-optimo { border-top-color: #059669; background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 42%); }
        .fund-null { border-top-color: #6366f1; background: linear-gradient(180deg, #eef2ff 0%, #ffffff 42%); }

        .pulse-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #e11d48;
            box-shadow: 0 0 0 rgba(225, 29, 72, 0.7);
            animation: pulseRed 1.6s infinite;
        }

        @keyframes pulseRed {
            0% { box-shadow: 0 0 0 0 rgba(225, 29, 72, 0.65); }
            70% { box-shadow: 0 0 0 8px rgba(225, 29, 72, 0); }
            100% { box-shadow: 0 0 0 0 rgba(225, 29, 72, 0); }
        }

        /* Operation Tabs */
        .ops-tabs .nav-link {
            color: #475569;
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: 10px;
            background: #f1f5f9;
            transition: all 0.18s ease;
        }
        .ops-tabs .nav-link.tab-gasto.active { background: linear-gradient(135deg, #e11d48, #be123c); color: #fff; box-shadow: 0 4px 12px rgba(225, 29, 72, 0.3); }
        .ops-tabs .nav-link.tab-asig.active { background: linear-gradient(135deg, #059669, #047857); color: #fff; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3); }
        .ops-tabs .nav-link.tab-fondo.active { background: linear-gradient(135deg, #4f46e5, #3730a3); color: #fff; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }

        .table thead th {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        .code-chip {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.76rem;
            background: #f1f5f9;
            color: #334155;
            padding: 0.2rem 0.45rem;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .sticky-ops { position: sticky; top: 82px; }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            z-index: 1030;
        }

        @media (max-width: 991.98px) {
            .app-sidebar { transform: translateX(-100%); }
            .app-sidebar.show { transform: translateX(0); }
            .sidebar-backdrop.show { display: block; }
            .app-main { margin-left: 0; }
            .sticky-ops { position: static; }
        }

        @media print {
            .app-sidebar, .app-topbar, .no-print, .sidebar-backdrop { display: none !important; }
            .app-main { margin-left: 0 !important; }
            body { background: #fff !important; }
            .card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; break-inside: avoid; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="app-sidebar" id="appSidebar">
        <div class="sidebar-brand">
            <a href="{{ route('cajas.index') }}" class="text-decoration-none d-flex align-items-center gap-2.5">
                <span class="brand-icon me-2"><i class="bi bi-wallet2"></i></span>
                <div>
                    <div class="fw-bold text-white fs-6 lh-1">Caja Chica</div>
                    <small class="text-info fw-semibold" style="font-size: 0.72rem;">SIS-0321 · P-03</small>
                </div>
            </a>
        </div>

        <nav class="flex-grow-1 overflow-auto py-2">
            <div class="sidebar-section-label">Monitoreo</div>
            <a href="#resumen" class="sidebar-link active"><i class="bi bi-grid-1x2-fill"></i> Dashboard Resumen</a>
            <a href="#graficos" class="sidebar-link"><i class="bi bi-bar-chart-line-fill"></i> Analítica y Gráficos</a>
            <a href="#salud-fondos" class="sidebar-link"><i class="bi bi-heart-pulse-fill"></i> Salud de Fondos</a>

            <div class="sidebar-section-label">Control Financiero</div>
            <a href="#alertas" class="sidebar-link"><i class="bi bi-bell-fill"></i> Alertas y Brechas (H6–H7)</a>
            <a href="#saldos" class="sidebar-link"><i class="bi bi-table"></i> Saldos y Mínimos (H4–H5)</a>
            <a href="#centro-operaciones" class="sidebar-link"><i class="bi bi-sliders2"></i> Operaciones (H1–H3)</a>
            <a href="#movimientos" class="sidebar-link"><i class="bi bi-clock-history"></i> Historial Detallado</a>

            <div class="sidebar-section-label">Referencia</div>
            <a href="#reglas" class="sidebar-link"><i class="bi bi-shield-check"></i> Reglas de Negocio</a>
        </nav>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1" style="font-size:0.68rem;">
                    <i class="bi bi-database-check me-1"></i>MySQL · Vistas SQL
                </span>
            </div>
            <div class="fw-semibold text-white-50">Cristhian A. Mendoza R.</div>
            <div style="font-size: 0.68rem;">UPDS · Arquitectura MVC + Services</div>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Main Content -->
    <div class="app-main">
        <header class="app-topbar px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" id="sidebarToggle">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <div class="fw-bold text-dark lh-sm" style="font-size: 0.95rem;">Panel de Control · Fondos y Gastos</div>
                    <div class="text-muted d-none d-sm-block" style="font-size: 0.74rem;">
                        Saldos calculados en tiempo real desde <span class="code-chip py-0">v_saldo_caja</span> y <span class="code-chip py-0">v_alertas_caja</span>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi bi-calendar3 text-primary"></i>
                    {{ now()->format('d/m/Y') }}
                </span>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    <i class="bi bi-printer me-1"></i><span class="d-none d-sm-inline">Imprimir</span>
                </button>
            </div>
        </header>

        <main class="p-3 p-lg-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center mb-3" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center mb-3" role="alert">
                    <i class="bi bi-shield-exclamation fs-5 me-2"></i>
                    <div><strong>Operación rechazada:</strong> {{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-4 py-3 border-top bg-white text-muted small d-flex flex-wrap justify-content-between align-items-center gap-2 no-print">
            <span><strong>P-03 Caja Chica</strong> · Control transaccional con <span class="code-chip">FOR UPDATE</span></span>
            <span>Dataset oficial: Fondo A · Fondo B · Fondo C</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('sidebarToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        }

        if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
        if (backdrop) backdrop.addEventListener('click', toggleSidebar);

        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', () => {
                document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
                link.classList.add('active');
                if (window.innerWidth < 992) {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>