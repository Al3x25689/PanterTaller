# Inventario de Taller Automotriz

Proyecto final desarrollado en Laravel que permite gestionar productos y solicitudes dentro de un taller automotriz.

## Roles de Usuario

### Usuario Normal  
Cualquier correo **que no termine** en `@panter.com`.  
Puede:
- Ver productos  
- Crear solicitudes de repuestos  
- Ver **sus** solicitudes  

### Administrador (@panter.com)  
Cualquier usuario cuyo correo termine en:


Ejemplos:  
- `admin@panter.com`  
- `jefe@panter.com`

El administrador puede:
- Crear productos  
- Editar productos  
- Eliminar productos  
- Ver **todas** las solicitudes  
- Aceptar o rechazar solicitudes  
- Al aceptar una solicitud, el sistema descuenta automáticamente del stock

Este rol se identifica mediante:

```php
str_ends_with(auth()->user()->email, '@panter.com')
