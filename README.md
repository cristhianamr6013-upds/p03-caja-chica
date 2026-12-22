# P-03 · Caja Chica — Fondos y Gastos

Sistema web para la gestión operativa de fondos de caja chica, control de asignaciones (reposiciones), registro de gastos con regla de rechazo por saldo insuficiente, alertas estrictas de reposición y cálculo de saldos derivados mediante vistas SQL en MySQL 8.0. Todos los datos incluidos en el seeder son **ficticios** con fines académicos.

---

## 1. Datos Generales del Proyecto

| Campo | Detalle |
| :--- | :--- |
| **Nombre del proyecto** | P-03 · Caja Chica — Fondos y Gastos |
| **Código de proyecto** | `P-03` |
| **Asignatura** | SIS-0321 · Sistemas de Información II (UPDS) |
| **Estudiante** | Cristhian Antonio Mendoza Ramirez |
| **Docente** | Msc. Lic. Andrés Grover Albino Chambi |
| **Tipo** | Proyecto individual — Aprendizaje Basado en Proyectos (ABP) |
| **Caso de negocio** | Control de fondos fijos, gastos menores y priorización de reposiciones diarias |
| **Solución / Repositorio** | `p03-caja-chica` |
| **Arquitectura** | Monolito web en capas **MVC + Services** (Laravel) |
| **Backend** | PHP 8.3 · Laravel 12 |
| **Base de datos** | MySQL 8.0 (transacciones con `FOR UPDATE` y vistas SQL `v_saldo_caja`, `v_alertas_caja`) |
| **Acceso a datos** | Eloquent ORM + Query Builder (`DB::table`) |
| **Frontend** | Blade + Bootstrap 5.3 + Bootstrap Icons + Chart.js 4.4 |
| **Contenedores** | Docker y Docker Compose (`app`, `db`, `phpmyadmin`) |
| **Documentación y UML** | Markdown, fuentes `.puml` en `docs/models-uml/` y exportaciones en `docs/uml/` |

---

## 2. Objetivo General

Implementar un sistema web reproducible en contenedores Docker que permita administrar fondos de caja chica y movimientos de asignación y gasto sobre una base relacional MySQL, identificando en tiempo real qué fondos están por debajo de su monto mínimo operativo para priorizar su reposición.

---

## 3. Objetivos Específicos

1. Registrar fondos de caja chica garantizando nombres únicos y montos no negativos (**H1**).
2. Registrar asignaciones de dinero (reposiciones) y gastos (egresos) de forma transaccional con bloqueo pesimista `FOR UPDATE` (**H2, H3**).
3. Rechazar gastos que superen el saldo disponible sin alterar el estado ni registrar movimientos compensatorios (**H3 / RN-02**).
4. Derivar el saldo actual y las alertas estrictas exclusivamente mediante vistas SQL (`v_saldo_caja` y `v_alertas_caja`), sin columnas editables de saldo (**H4, H6 / RN-01, RN-04, RN-05**).
5. Permitir configurar el monto mínimo por fondo (incluyendo `NULL` para fondos sin umbral), priorizar alertas por brecha descendente y mostrar un resumen diario de reposición (**H5, H7, H8**).
6. Documentar trazabilidad Scrum (backlog, burndown, bitácora, revisión cruzada) y diagramas UML con fuentes versionadas.

---

## 4. Desarrollo por Capas y Componentes

* **`app/Models/`**: Entidades Eloquent `Caja`, `Categoria`, `Movimiento`, `Arqueo` y `User`.
* **`app/Services/`**: Núcleo de reglas de negocio y transacciones:
  * `CajaService`: alta con verificación de nombre único (H1), consulta a `v_saldo_caja` (H4), configuración de `monto_minimo` nullable (H5), consulta ordenada a `v_alertas_caja` (H6/H7) y resumen ejecutivo (H8).
  * `MovimientoService`: registro de asignaciones (H2) y gastos con bloqueo pesimista `lockForUpdate()` y regla de rechazo por saldo insuficiente (H3 / RN-02).
* **`app/Http/Controllers/`**: `CajaController` (dashboard, alta de fondo, actualización de umbral y agregación para gráficos) y `MovimientoController` (validación y delegación de asignaciones y gastos).
* **`resources/views/`**: `layouts/app.blade.php` (layout con sidebar corporativo e impresión) y `cajas/index.blade.php` (KPIs, gráficos Chart.js, tarjetas de salud por fondo, pestañas operativas, tablas y filtros en vivo).
* **`database/migrations/` y `database/seeders/`**: Esquema relacional (`cajas`, `categorias`, `movimientos`, `arqueos`), vistas SQL (`v_saldo_caja` y `v_alertas_caja`) y `DatabaseSeeder` con el Dataset Dorado oficial.
* **`Dockerfile`, `.dockerignore` y `docker-compose.yml`**: Orquestación reproducible con `app` (PHP 8.3 + Apache), `db` (MySQL 8.0) y `phpmyadmin`.
* **`docs/`**: Documentación Scrum (`docs/scrum/`), fuentes PlantUML (`docs/models-uml/`) y diagramas PNG (`docs/uml/`).

### Dónde vive cada regla de negocio

| Regla | Ubicación principal | Motivo arquitectónico |
| :--- | :--- | :--- |
| **Nombre único (H1)** | Validación Laravel + `CajaService` (+ `UNIQUE` en `cajas.nombre` si se aplica la migración de constraints) | Restricción de fila/columna sobre el maestro |
| **RN-01 (Saldo derivado)** | Vista SQL `v_saldo_caja` | No se almacena ni edita; se deriva de `monto_inicial + Σ asignaciones − Σ gastos` |
| **RN-02 (Saldo suficiente)** | `MovimientoService::registrarGasto` en `DB::transaction` con `lockForUpdate()` | Depende de múltiples filas y requiere control de concurrencia |
| **RN-03 (Monto > 0)** | Validación `gt:0` + `MovimientoService` (+ `CHECK` en BD si se aplica la migración de constraints) | Evita eventos neutros o negativos |
| **RN-04 (Alerta estricta)** | Vista SQL `v_alertas_caja` (`saldo_actual < monto_minimo`) | La igualdad exacta no genera alerta |
| **RN-05 (Exclusión de NULL)** | Vista SQL `v_alertas_caja` (`monto_minimo IS NOT NULL`) | Un fondo sin umbral definido no entra en alertas |

---

## 5. Arrancar el Proyecto (Reproducible con Docker)

### Requisitos previos
* Docker Desktop instalado y en ejecución.
* Puertos locales disponibles: `8000` (web), `8080` (phpMyAdmin) y `3307` (MySQL expuesto para evitar conflicto con XAMPP en `3306`).

### Pasos de instalación desde cero (estado dorado)

```bash
git clone [https://github.com/cristhianamr6013-upds/p03-caja-chica.git](https://github.com/cristhianamr6013-upds/p03-caja-chica.git)
cd p03-caja-chica

# 1. Reiniciar volumen (si existía) y levantar los 3 servicios
docker compose down -v
docker compose up -d --build

# 2. Ejecutar migraciones, vistas SQL y Dataset Dorado oficial
docker compose exec app php artisan migrate --seed