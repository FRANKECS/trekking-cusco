# Pruebas unitarias del módulo Personal de Almacén (Guía 04)

Fecha: 03/12/2026 · Responsable: Frank Candia Sánchez

| Caso | Acción | Resultado esperado | Obtenido |
|------|--------|--------------------|----------|
| CP01 | Abrir `/personal-almacen` | Lista solo trabajadores activos por defecto, paginados | OK |
| CP02 | Filtrar por turno «Mañana» y estado «Todos» | Muestra activos e inactivos únicamente del turno Mañana | OK |
| CP03 | Buscar por código de empleado o DNI | Filtra coincidencias exactas/parciales y conserva filtros en paginación | OK |
| CP04 | Guardar formulario vacío | Muestra errores en español bajo cada campo obligatorio | OK |
| CP05 | Ingresar DNI de 7 dígitos o con letras | «El DNI debe tener exactamente 8 dígitos.» | OK |
| CP06 | Ingresar DNI o código de empleado duplicado | Muestra mensaje de unicidad y conserva datos | OK |
| CP07 | Registrar trabajador sin cuenta vinculada (`user_id` vacío) | Guarda correctamente y muestra «Sin cuenta» | OK |
| CP08 | Vincular cuenta de usuario con rol `almacen` disponible | Vincula la cuenta y ya no aparece disponible para otros trabajadores | OK |
| CP09 | Editar turno del trabajador sin cambiar DNI ni código | Guarda sin falso positivo de duplicidad | OK |
| CP10 | Intentar desactivar trabajador con alquileres `activo`s | Aviso rojo; no cambia de estado | OK |
| CP11 | Desactivar trabajador sin alquileres activos | Aviso verde; badge cambia a «Inactivo» | OK |
| CP12 | Reactivar trabajador inactivo | Aviso verde; badge cambia a «Activo» | OK |