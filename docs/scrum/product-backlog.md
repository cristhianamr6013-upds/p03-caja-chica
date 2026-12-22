# Product Backlog y Trazabilidad — P-03 Caja Chica

**Estimación total:** 22 h (Sprint 1: 12 h · Sprint 2: 10 h)  
**Tablero Trello:** `SIS-0321 · P-03 Caja Chica - Mendoza`

| ID | Est. | Historia de usuario | Regla / Caso | Componentes y tablas | Commit | Estado |
| :--- | :---: | :--- | :--- | :--- | :--- | :--- |
| **H1** | 3h | Registrar fondo (nombre único) | Nombre único, `monto_inicial >= 0` | `Caja`, `CajaService::registrarFondo`, `CajaController::store`, `cajas` | `26f0ee2` | Hecho |
| **H2** | 2h | Registrar asignación de dinero | RN-03 (`monto > 0`), `FOR UPDATE` | `Movimiento`, `MovimientoService::registrarAsignacion`, `MovimientoController::storeAsignacion`, `movimientos` | `7f3c688` | Hecho |
| **H3** | 4h | Registrar gasto con regla de rechazo | RN-02 (no sobregiro), RN-03, `FOR UPDATE` | `MovimientoService::registrarGasto`, `MovimientoController::storeGasto`, `v_saldo_caja`, `movimientos` | `bc96e91` | Hecho |
| **H4** | 3h | Consultar saldo derivado (vista SQL) | RN-01 (no editable, `0` si sin eventos) | `CajaService::obtenerSaldosDerivados`, `v_saldo_caja`, `index.blade.php` | `762f7d1` | Hecho |
| **H5** | 2h | Configurar monto mínimo por fondo | `monto_minimo >= 0` o `NULL` | `CajaService::configurarMontoMinimo`, `CajaController::updateMontoMinimo`, `cajas.monto_minimo` | `5acb95b` | Hecho |
| **H6** | 3h | Consultar alertas con brecha estricta | RN-04 (`saldo < min`), RN-05 (excluye `NULL`) | `v_alertas_caja`, `CajaService::obtenerAlertasConBrecha`, `index.blade.php` | `53baf62` | Hecho |
| **H7** | 3h | Panel ordenado por brecha descendente | Orden `brecha DESC, nombre ASC` | `CajaService::obtenerAlertasConBrecha`, `index.blade.php` | `20102c0` | Hecho |
| **H8** | 2h | Resumen de fondos a reponer hoy | KPI cantidad, brecha total, mayor urgencia | `CajaService::obtenerResumenReposicion`, `index.blade.php` | `cc97390` | Hecho |

### Commits base, infraestructura y mejoras de dashboard
* `105a7c5` — `chore: inicializacion de proyecto Laravel y estructura MVC + Services`
* `f0c8765` — `feat(db): migraciones base y vista SQL v_saldo_caja`
* `d51815b` — `feat(models): modelos Eloquent y seeder inicial de usuario y categorias`
* `e497721` — `chore(docker): agregar Dockerfile, .dockerignore y docker-compose.yml`
* `4409076` — `feat(dashboard): agregar metricas consolidadas y gastos por categoria`
* `055ec04` — `style(ui): implementar dashboard ejecutivo con sidebar, graficos Chart.js y filtros`

### Evidencia de criterios de aceptación

#### H3 · Criterio 2 — Rechazo por saldo insuficiente
* **Dado** `Fondo A` con saldo `120.00 Bs`, **cuando** registro un gasto de `121.00 Bs`, **entonces** se rechaza sin insertar en `movimientos` y el saldo permanece en `120.00 Bs`.
* **Fecha de prueba:** 22/12/2026 · **Resultado:** confirmar tras reinicio al Dataset Dorado
* **Commit:** `bc96e91`

#### H6 · Criterio 2 — Alerta estricta y exclusión de `NULL`
* **Dado** el Dataset Dorado oficial (`Fondo A`: 120 / mín. 200, `Fondo B`: 200 / mín. 200, `Fondo C`: 500 / mín. `NULL`), **cuando** consulto `v_alertas_caja`, **entonces** solo aparece `Fondo A` con brecha `80.00 Bs`.
* **Fecha de prueba:** 22/12/2026 · **Resultado:** confirmar tras reinicio al Dataset Dorado
* **Commits:** `53baf62`, `20102c0`