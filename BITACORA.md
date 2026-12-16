# Bitácora de decisiones de diseño: SIGEL v2

**Estudiante:** Allan. **Curso:** ISW-613, Programación en Ambiente Web I. **Docente:** Bladimir Arroyo Blanco.
**Modalidad:** individual, autorizada por el docente.

Esta bitácora documenta las decisiones tomadas al migrar SIGEL del Proyecto 1 (PHP puro con MySQL) a Laravel 12 con el patrón MVC. Cada decisión indica el problema, las alternativas consideradas, lo que se decidió y el motivo.

## 1. Plataforma y correspondencia de capas

**Problema.** Elegir la plataforma para migrar el Proyecto 1 sin cambiar el motor de base de datos.

**Alternativas.** Symfony, Django (MTV), Express (Node.js) y Laravel.

**Decisión.** Laravel 12 sobre PHP 8.2 y MySQL.

**Motivo.** El Proyecto 1 ya usaba PHP y MySQL, así que el entorno de instalación (XAMPP) no cambia. Laravel incluye enrutamiento, Eloquent, migraciones, validación, middleware y colas, que son los componentes que pide el enunciado.

**Correspondencia de capas.** El modelo está en `app/Models`, la vista en `resources/views` y el controlador en `app/Http/Controllers`. Además se agregó la capa de servicios en `app/Services`, donde viven las reglas de negocio.

## 2. Punto de partida

**Problema.** Partir del código del Proyecto 1 sin trasladar scripts procedurales a los controladores.

**Alternativas.** Copiar los archivos PHP y adaptarlos, o reescribir cada funcionalidad con las herramientas del framework.

**Decisión.** Reescribir cada funcionalidad con el framework. Cada pieza artesanal del Proyecto 1 se reemplazó por su equivalente (tabla de la sección 5.1 del enunciado).

**Motivo.** El enunciado prohíbe trasladar los scripts procedurales. Reescribir permitió aplicar la separación de capas desde el inicio.

## 3. Autenticación y equivalencia con el mecanismo manual

**Problema.** El enunciado pide usar la autenticación de la plataforma y explicar su equivalencia con el mecanismo que se construyó a mano en el Proyecto 1.

**Alternativas.** Usar un kit de inicio (Breeze), usar el sistema de sesiones de Laravel sin cambios, o mantener la autenticación manual del Proyecto 1.

**Decisión.** Usar el sistema de sesiones de Laravel (`SESSION_DRIVER=database`) y reproducir la cookie "Recordarme" del Proyecto 1 con `AuthService`. No se usó un kit de inicio.

**Equivalencias.**

| Proyecto 1 (manual) | Proyecto 2 (Laravel) |
| --- | --- |
| Sesión guardada por PHP | Tabla `sessions` de Laravel, con expiración por inactividad |
| Cookie "Recordarme" con selector y validador | Cookie `sigel_remember` con selector y validador, guardada en `auth_tokens` |
| Validador guardado como hash SHA-256 | Igual; `AuthService::recordar` lo genera |
| Rotación del token al restaurar la sesión | `AuthService::restaurarRecordarme` borra y rota el token |
| Bloqueo tras 10 intentos fallidos, por 15 minutos | Igual, dentro de una transacción con `lockForUpdate` |
| Cierre de sesión que invalida la sesión | `logout` invalida la sesión y regenera el token CSRF |
| Verificación de rol en cada página | Middleware `rol:admin` y `rol:operador` en los grupos de rutas |

**Motivo.** Sin kit de inicio, cada pieza del sistema de autenticación se puede explicar y modificar, como exige el enunciado. El mecanismo de "Recordarme" se mantuvo porque el Proyecto 1 ya lo había probado.

## 4. Nombres de tablas, columnas y estados

**Problema.** Elegir el idioma de los nombres de la base de datos.

**Alternativas.** Todo en español (como el Proyecto 1), todo en inglés, o mixto.

**Decisión.** Nombres de tablas y columnas en inglés (`users`, `loans`, `loan_items`, `equipment`, `deleted_at`). Los valores de estado se mantienen en español (`disponible`, `mantenimiento`, `baja`, `solicitado`, `aprobado`, `entregado`, `devuelto`, `cancelado`).

**Motivo.** Las convenciones de Laravel usan inglés en los nombres técnicos. Los estados se conservan en español porque son los que el usuario ve en la interfaz, y así coinciden con las etiquetas de los reportes.

## 5. Borrado lógico

**Problema.** Implementar el borrado lógico de usuarios, categorías, equipos y proveedores.

**Alternativas.** Columna `eliminado_en` manual (como el Proyecto 1) o el trait `SoftDeletes` de Laravel.

**Decisión.** `SoftDeletes` con la columna `deleted_at`.

**Motivo.** El framework excluye los registros borrados en todas las consultas, lo que evita olvidarse de filtrarlos. Para ver los borrados se usa `withTrashed()`. Un usuario no puede eliminarse a sí mismo.

## 6. Ubicación de las reglas de negocio

**Problema.** Decidir en qué capa viven las reglas que involucran varias entidades: fechas, duración, traslape y transiciones de estado.

**Alternativas.** En el modelo, en el controlador o en un servicio.

**Decisión.** En servicios (`LoanService`, `CalendarioService`, `AuthService`). Los modelos solo tienen relaciones, casts y constantes. Los controladores reciben la petición, validan, llaman al servicio y redirigen.

**Motivo.** La sección 6.2 del enunciado pide controladores delgados y reglas centralizadas. Un servicio se puede llamar desde un controlador y desde una tarea programada, sin duplicar código.

**Consecuencia.** Los controladores solo reciben la petición, validan con clases de solicitud, delegan en servicios y responden. No contienen consultas con condiciones, reglas de negocio, manejo de archivos ni lectura de fechas.

## 7. Transiciones de estado y cancelación

**Problema.** Asegurar que cada cambio de estado de un préstamo tenga un solo lugar de validación.

**Decisión.** La constante `LoanService::TRANSICIONES` define qué estados pueden pasar a cuáles. La vista usa esa misma constante para mostrar solo las acciones permitidas. Cancelar borra el préstamo, como en el Proyecto 1. Devolver guarda la fecha de devolución en `loan_items`.

**Motivo.** Cumple la regla de la sección 6.2 de que cada transición existe en un único lugar.

**Consecuencia.** Al cancelar, el registro se pierde. La bitácora de auditoría con observadores de modelo, que todavía falta implementar, debe registrar esos cambios.

## 8. Traslape de fechas y concurrencia

**Problema.** Evitar que dos solicitudes simultáneas reserven el mismo equipo en fechas que se cruzan.

**Alternativas.** Validar sin bloqueo, bloquear en la aplicación o bloquear en la base de datos dentro de una transacción.

**Decisión.** Una transacción que bloquea los equipos con `lockForUpdate()` y revisa el traslape en `loans`. Dos préstamos se traslapan si el inicio de uno es anterior al fin del otro y el fin de uno es posterior al inicio del otro.

**Motivo.** Es la misma transacción con bloqueo de fila que usaba el Proyecto 1 (`FOR UPDATE`).

**Pendiente.** La comparación es estricta en los bordes, así que un préstamo de un solo día no detecta un préstamo que empieza ese mismo día. Hay que decidir si el día de devolución queda bloqueado para nuevas reservas.

## 9. Regla individual de anticipación

**Problema.** Definir la regla individual de la pareja. El estudiante trabaja solo, así que tiene una sola regla.

**Decisión.** La regla individual es el máximo de días de anticipación con que se puede reservar, que es 30 por defecto y se cambia en el botón "Configurar días" del administrador. La duración máxima de cada préstamo se mantiene por categoría, como en el Proyecto 1.

**Motivo.** Es la regla que el estudiante confirmó. Al estar en la configuración, el administrador puede cambiarla sin tocar el código.

**Limitación.** "Hoy" se calcula con la zona horaria del servidor (UTC), sin `APP_TIMEZONE`, porque el estudiante no quiso agregar esa configuración. Después de las 6 p. m. en Costa Rica, la regla puede contar un día más.

## 10. Calendario de disponibilidad

**Problema.** Mostrar la disponibilidad de cada equipo por semana, sin poner consultas en las vistas.

**Decisión.** `CalendarioService` construye la matriz de estados (libre, ocupado, no disponible o fuera de rango). `CalendarioController` recibe la semana y el filtro de categoría por parámetros de consulta. La tabla está en un componente reutilizable, `<x-calendario-semana>`. Desde una celda libre, el operador va al formulario de préstamo con el equipo y la fecha ya cargados.

**Motivo.** Cumple la sección 5.3 y la regla de la sección 6.2 de que las vistas no contengan consultas.

## 11. Fotos de equipos

**Problema.** Guardar fotos sin exponer el directorio de archivos ni permitir subir código.

**Decisión.** Las fotos se guardan en el disco local de Laravel, fuera de `public/`, con un nombre generado. Se validan el tipo (`jpg`, `jpeg`, `png`, `webp`), el tamaño (2 MB) y la cantidad (5 por equipo). Se sirven con `X-Content-Type-Options: nosniff` y solo a usuarios autenticados.

**Motivo.** Cumple las secciones 5.1 y 6.3 sobre archivos.

## 12. Interfaz

**Problema.** Elegir la forma de cargar CSS y JavaScript.

**Alternativas.** Vite con Tailwind (la plantilla por defecto de Laravel), o Bootstrap por CDN con el CSS del Proyecto 1.

**Decisión.** Bootstrap 4.5.2 desde CDN y `styles.css` del Proyecto 1. Se eliminaron Vite, Tailwind y `package.json`.

**Motivo.** Mantiene el aspecto visual del Proyecto 1 y no necesita compilación ni Node.js.

## 13. Preferencias en cookie

**Problema.** Guardar la cantidad de filas por página que elige el usuario, con la validación que pide la sección 5.1 del enunciado.

**Alternativas.** Dejar el parámetro en la URL, guardar la preferencia en la sesión o guardarla en una cookie.

**Decisión.** Una cookie `sigel_preferencias` leída por el middleware `PreferenciasCookie`. Solo acepta los valores 5, 10, 25 y 50; cualquier otro se ignora y se usa 10. La cookie se crea cuando la URL trae `?por_pagina=` con un valor válido. Dura 30 días, es `HttpOnly` y usa `SameSite=Lax`. Laravel la cifra automáticamente.

**Motivo.** Es lo que pide la sección 5.1 (middleware que lee la cookie y la valida contra una lista blanca). Además, la preferencia se mantiene entre visitas sin depender de la URL.

**Consecuencia.** El listado de equipos toma la cantidad de filas del middleware y no de la URL directamente. La misma validación aplica a la URL y a la cookie.

## 14. Reportes

**Problema.** Decidir qué reportes implementar.

**Decisión.** Se implementan los dos reportes de la sección V.3 del enunciado:

- **Dispositivos de mayor uso:** cuenta las solicitudes de cada equipo en el rango de fechas, de mayor a menor.
- **Dispositivos reservados por usuario:** una fila por cada equipo reservado, con usuario, fechas y estado. El filtro de usuario es opcional.

Ambos tienen filtro de fechas, paginación, impresión y exportación a CSV con `fputcsv()` y BOM UTF-8. El reporte de préstamos devueltos del Proyecto 1 se quitó porque el Proyecto 1 solo pedía el reporte de equipos más prestados por rango de fechas.

**Resuelto.** La consulta, las fechas y la exportación CSV están en `ReporteService`. Las búsquedas de los listados son *scopes* de los modelos.

## 15. Proveedores

**Problema.** Decidir si los proveedores se relacionan con los equipos.

**Decisión.** Los proveedores se gestionan con un CRUD igual al de categorías: nombre, correo, teléfono, dirección y descripción, con borrado lógico. No se relacionan con los equipos.

**Motivo.** La sección V.3 del enunciado pide gestionar proveedores con información de contacto y general, sin pedir una relación con los equipos.

## 16. Módulo electivo

**Decisión.** El módulo electivo del Proyecto 1 se descartó por indicación del docente, así que no se implementa en este proyecto.
