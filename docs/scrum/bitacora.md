# Bitácora de Impedimentos, Decisiones y Retrospectiva

| Fecha | Incidencia / Hallazgo | Causa | Acción tomada | Estado |
| :--- | :--- | :--- | :--- | :--- |
| 21/12/2026 | Definición inicial de `cajas.nombre` | La tarjeta H1 en Trello exigía explícitamente nombre único | Validación en `CajaService::registrarFondo` y `CajaController::store` (`26f0ee2`) | Resuelto |
| 22/12/2026 | Formulario H3 desalineado en `index.blade.php` | Bloque HTML de H3 fuera de la columna izquierda y columna H5 desfasada | Reorganización de la vista y rediseño en pestañas Bootstrap 5 (`055ec04`) | Resuelto |
| 22/12/2026 | `monto_minimo` con `default(0)` impedía probar RN-05 | No existía forma de representar fondos sin umbral (`NULL`) | Migración a `nullable()->default(null)` y filtro `IS NOT NULL` en `v_alertas_caja` (`20102c0`) | Resuelto |
| 22/12/2026 | Dataset inicial no coincidía con el enunciado P-03 | Se sembraron cajas genéricas en lugar de Fondos A, B y C | Se alineó `DatabaseSeeder` a Fondo A (120/200), Fondo B (200/200) y Fondo C (500/NULL) con `monto_inicial = 0` | Resuelto |
| 22/12/2026 | `curl error 56` en `docker compose build` | Corte SSL descargando `laravel/pint` (paquete de desarrollo) | Se reordenó `Dockerfile` para caché de Composer y se añadió `--no-dev` | Resuelto |

## Retrospectiva breve
* **Qué funcionó bien:** Trabajar por historia con commits atómicos, aislar las reglas en `app/Services/` y usar el puerto `3307` en Docker para evitar choques con XAMPP.
* **Qué mejorar:** Aplicar restricciones `UNIQUE` y `CHECK` desde la migración inicial y alinear el Dataset Dorado desde el primer seeder.