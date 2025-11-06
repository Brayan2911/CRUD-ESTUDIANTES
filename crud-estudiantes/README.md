<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## FUNCIONAMIENTO DEL  CRUD


---

El CRUD que desarrollé en Laravel 12 permite administrar estudiantes y sus respectivas carreras dentro de una base de datos.
CRUD significa *Create, Read, Update y Delete*, que son las cuatro operaciones principales que se pueden realizar sobre los datos: crear, leer, actualizar y eliminar.

Primero, el proyecto está basado en el patrón **MVC**, lo que significa que se divide en tres partes:
el **modelo**, que maneja la base de datos;
el **controlador**, que contiene la lógica del programa;
y las **vistas**, que son las pantallas que el usuario ve.

En la parte del **modelo**, se crearon dos clases: una para los estudiantes y otra para las carreras.
El modelo de estudiantes tiene los campos nombre, correo, carrera y semestre, y está relacionado con el modelo de carreras, ya que cada estudiante pertenece a una carrera.
Esta relación se define con una función llamada *belongsTo*, mientras que en el modelo de carreras se usa *hasMany*, que indica que una carrera puede tener muchos estudiantes.

Después, con las **migraciones**, se crearon las tablas correspondientes en la base de datos.
La tabla de carreras solo guarda el nombre de cada carrera, y la tabla de estudiantes guarda el nombre, correo, id de la carrera y el semestre.
El campo *career_id* funciona como una llave foránea que conecta ambas tablas.

En las **rutas**, se usa la función *Route::resource*, que crea automáticamente todas las rutas necesarias para el CRUD:
una ruta para ver los registros, otra para crear, otra para guardar, editar, actualizar y eliminar.
Esto simplifica mucho el código y hace que todo funcione de manera organizada.

En el **controlador de estudiantes** se programó la lógica de cada acción.
Por ejemplo:
el método *index* muestra la lista de todos los estudiantes con sus carreras,
*create* muestra el formulario para registrar un nuevo estudiante,
*store* valida los datos del formulario y los guarda en la base de datos,
*edit* carga los datos de un estudiante para poder modificarlos,
*update* guarda los cambios realizados,
y *destroy* elimina un estudiante definitivamente.

También se aplican **validaciones** para asegurarse de que los campos estén completos y correctos.
Por ejemplo, que el correo no se repita, que el semestre sea un número del uno al doce, y que la carrera exista en la base de datos.
Si algo está mal, Laravel muestra los mensajes de error automáticamente en la vista.

En la parte de las **vistas**, se utilizó el motor Blade y el framework de estilos Tailwind CSS.
Se crearon tres vistas principales:
una para mostrar la lista de estudiantes,
otra para registrar nuevos,
y otra para editar los existentes.
Cada vista hereda de un archivo base llamado *app.blade.php*, donde se colocó la barra de navegación y los mensajes de éxito o error que aparecen cuando se realiza una acción.

El **funcionamiento general del CRUD** es muy sencillo:
al ingresar al sistema se muestra la lista de todos los estudiantes.
Desde ahí, se puede presionar el botón “Nuevo estudiante” para abrir el formulario de registro.
Cuando se llenan los datos y se guardan, Laravel los valida, los guarda en la base de datos y regresa al listado mostrando un mensaje que dice “Estudiante registrado correctamente”.
Si se quiere modificar un registro, se da clic en “Editar”, se cambian los datos y se guardan nuevamente.
Y si se desea eliminar un estudiante, se da clic en “Eliminar” y el sistema lo borra definitivamente mostrando un mensaje de confirmación.
