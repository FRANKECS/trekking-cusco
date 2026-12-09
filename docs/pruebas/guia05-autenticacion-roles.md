# Pruebas de autenticación y roles (Guía 05)

Fecha: 03/12/2026 · Responsable: Frank Candia Sánchez

| Caso | Acción | Resultado | Observación |
|------|--------|-----------|-------------|
| CP01 | Ingresar como admin (`admin@trekkingcusco.pe`) con contraseña `password` | OK | Muestra rol Administrador y botón Salir |
| CP02 | Contraseña equivocada | OK | «Correo o contraseña incorrectos.» y conserva el correo |
| CP03 | Correo que no existe | OK | Mismo mensaje genérico del CP02 |
| CP04 | Enviar el formulario vacío | OK | Muestra errores de campo obligatorio |
| CP05 | Seis intentos fallidos seguidos | OK | Responde 429 Too Many Requests |
| CP06 | Sin sesión, abrir `/clientes` | OK | Redirige a `/login` y, al ingresar, vuelve a `/clientes` |
| CP07 | Con sesión, abrir `/login` | OK | Redirige a `/` (inicio) |
| CP08 | Pulsar Salir y luego abrir `/clientes` | OK | Pide iniciar sesión otra vez |
| CP09 | Atención (`atencion@trekkingcusco.pe`): registrar un cliente | OK | Se registra con aviso verde |
| CP10 | Atención: abrir `/personal-almacen` y `/usuarios` | OK | 403 Acceso denegado en ambas |
| CP11 | Atención: ficha de cliente | OK | Ve botón Editar, no ve botón Eliminar |
| CP12 | Almacén (`mateo@trekkingcusco.pe`): abrir `/clientes` y una ficha | OK | Lectura sin Registrar, Editar ni Eliminar |
| CP13 | Almacén: escribir `/clientes/create` | OK | 403 Acceso denegado |
| CP14 | Admin: eliminar un cliente sin alquileres | OK | Se elimina con aviso verde |
| CP15 | Admin: crear usuario con clave de 3 caracteres | OK | «La contraseña debe tener al menos 8 caracteres.» |
| CP16 | Admin: crear usuario y entrar con él | OK | Ingresa y ve solo lo permitido por su rol |
| CP17 | Admin: editar un usuario sin escribir clave | OK | Conserva la contraseña anterior |
| CP18 | Admin: cambiar su propio rol o eliminarse | OK | Error «No puedes…» / sin botón Eliminar |
| CP19 | `route:list -v --path=clientes` | OK | Muestra `RolMiddleware` con los roles de la matriz |