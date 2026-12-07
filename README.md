# BurgerZone · v1.0.0

Aplicación didáctica de **pedidos de hamburguesas** en PHP puro, MySQL y MVC. Permite consultar la carta, añadir productos al carrito, confirmar pedidos y consultar su estado. Un perfil administrador gestiona productos y el estado de los pedidos. No procesa pagos ni utiliza datos reales.

## Requisitos
- Apache + PHP **8.1 o superior** con extensiones `mysqli` y `mbstring`.
- MySQL 5.7+/8.x o MariaDB compatible; phpMyAdmin opcional.
- Navegador moderno y XAMPP (recomendado para laboratorio).

## Instalación en XAMPP
1. Extraer la carpeta `BurgerZone` en `C:/xampp/htdocs/BurgerZone` (Windows) o ubicación equivalente.
2. Iniciar **Apache** y **MySQL** desde XAMPP.
3. Abrir **phpMyAdmin** e importar `database/schema.sql`: crea `burgerzone_e3` y sus cuatro tablas, usuarios de demostración y nueve productos.
4. Crear `config/database.local.php`. Ajustar `host`, `port`, `database`, `username` y `password` a tu laboratorio.
5. Abrir `http://localhost/BurgerZone/` en el navegador.


## Usuarios de demostración (solo laboratorio)
- Cliente: `cliente@burgerzone.test` / `Demo1234!`
- Administrador: `admin@burgerzone.test` / `Demo1234!`


## Comprobación mínima
1. Abrir **Inicio** y **Carta**; deben mostrarse productos procedentes de MySQL.
2. Iniciar sesión con el cliente, añadir un producto y **confirmar pedido**.
3. Consultar **Mis pedidos** y comprobar el nuevo registro y el total.
4. Entrar con el administrador y actualizar el estado del pedido; cambiar la visibilidad de un producto.
5. Comprobar que un cliente no accede al panel de administración (respuesta 403).

## Arquitectura principal
- `index.php`: punto de entrada y tabla de rutas (`?route=...`).
- `app/Controllers/`: recibe acciones y coordina las operaciones.
- `app/Models/`: consultas y escritura de datos MySQL.
- `app/Views/`: interfaz PHP/HTML (plantilla y pantallas).
- `app/Core/Database.php`: clase `Database::connect()`, conexión `mysqli`.
- `config/database.example.php`: plantilla
- `database/schema.sql`: esquema y datos ficticios.
- `assets/`: CSS y JavaScript.

## Recursos de documentación
- README (este archivo) y CHANGELOG.
- [Guía técnica](documentos/02_GUIA_TECNICA_Rios.pdf): requisitos, arquitectura MVC, instalación, configuración de la BD, verificación e incidencias.
- [Guía de usuario](documentos/03_GUIA_USUARIO_Rios.pdf): tutoriales para clientes y administradores.
- [Dosier de evidencias Git](documentos/01_EVIDENCIAS_GIT_Rios.pdf): historial, ramas, fusión y etiqueta `e3-v1.0.0`.
- Versión documental vigente: etiqueta `e3-v1.1.0` (guías con capturas de la instalación en XAMPP). Primera versión: `e3-v1.0.0`.
- Autor: Jesús Nahuel Ríos.

## Seguridad y alcance
- Sesiones, hash de contraseñas, consultas preparadas, validación básica, control de roles y token CSRF.

