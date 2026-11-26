# Pruebas unitarias del módulo Clientes (Guía 03)

Fecha: 26/11/2026 · Responsable: Frank Candia Sánchez

| Caso | Acción | Resultado esperado | Obtenido |
|------|--------|--------------------|----------|
| CP01 | Abrir `/clientes` | Muestra 10 clientes paginados con «Siguiente »» | OK |
| CP02 | Buscar un documento existente | Muestra únicamente al cliente con ese documento | OK |
| CP03 | Buscar parte de un apellido en minúsculas | Filtra coincidencias sin importar mayúsculas (`ilike`) | OK |
| CP04 | Con búsqueda activa, ir a la página 2 | La URL conserva `?buscar=` (`withQueryString`) | OK |
| CP05 | Guardar el formulario vacío | Muestra errores en español bajo cada campo obligatorio | OK |
| CP06 | Ingresar documento menor a 6 caracteres | Muestra mensaje de longitud mínima y conserva datos | OK |
| CP07 | Ingresar documento de un cliente existente | «Ya existe un cliente registrado con este documento.» | OK |
| CP08 | Fecha de nacimiento de un menor de 18 años | «El cliente debe ser mayor de 18 años para alquilar equipos.» | OK |
| CP09 | Ingresar correo con formato inválido | «Ingrese un correo electrónico válido.» | OK |
| CP10 | Registrar un cliente válido | Redirige a su ficha con aviso verde | OK |
| CP11 | Editar solo el teléfono del cliente | Guarda sin error de documento duplicado; aviso verde | OK |
| CP12 | Editar usando el documento de otro cliente | «Ya existe un cliente registrado con este documento.» | OK |
| CP13 | Eliminar un cliente con alquileres | Aviso rojo; el cliente no se elimina | OK |
| CP14 | Eliminar el cliente sin alquileres del CP10 | Aviso verde; cliente eliminado del listado | OK |
| CP15 | Abrir `/clientes/99999` | Muestra página 404 Not Found | OK |