# Asadero Juan Montalvo

Aplicación web para un restaurante (asadero): los clientes ven el menú, arman su carrito y hacen pedidos; el administrador gestiona los platos, los usuarios y el estado de cada pedido.

Proyecto académico desarrollado en equipo (Grupo 6).

## Funcionalidades

**Clientes**
- Registro e inicio de sesión
- Menú de platos con categorías, descripción, precio y foto
- Carrito de compras: agregar, quitar y vaciar
- Confirmación del pedido y seguimiento de su estado
- Cancelación de pedidos

**Administrador**
- Panel de administración
- Gestión de platos: crear, editar, listar y eliminar (con imagen)
- Gestión de pedidos y cambio de estado: Pendiente → Preparando → Listo → Entregado / Cancelado
- Listado de usuarios registrados

## Tecnologías

- PHP 8 con arquitectura **MVC** y patrón **Repository**
- MySQL / MariaDB
- Bootstrap 5, HTML, CSS y JavaScript
- Contraseñas protegidas con `password_hash` / `password_verify` y consultas preparadas

## Estructura

```
Config/       Conexión a la base de datos
Controller/   Acciones (actualizar estado de pedido, eliminar plato)
Model/        Lógica de cada operación (login, registro, carrito, checkout...)
Repository/   Acceso a datos (usuarios, platos, pedidos)
View/         Pantallas para cliente y administrador
assets/       Estilos y scripts
database/     Script de creación de la base de datos
```

## Cómo ejecutarlo

1. Instala [XAMPP](https://www.apachefriends.org/) (Apache + MySQL).
2. Copia la carpeta del proyecto en `htdocs`.
3. Importa `database/schema.sql` desde phpMyAdmin.
4. Si tu MySQL no usa la configuración por defecto, define las variables de `.env.example` (`DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`) en tu servidor.
5. Abre `http://localhost/asadero-juan-montalvo/` en el navegador.

Para tener un administrador, registra un usuario y cambia su `rol` a `admin` en la tabla `usuarios`.

## Nota

Copia preparada para portafolio. Los datos de conexión se leen de variables de entorno y no se incluyen credenciales ni datos reales.
