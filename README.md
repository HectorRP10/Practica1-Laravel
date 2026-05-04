# Práctica 1 Laravel

## 1. Crear y ejecutar el proyecto
Con el siguiente comando se crea el proyecto y todas sus dependencias.
```bash
composer create-project laravel/laravel Practica1Laravel
```
Una vez creado el proyecto, se puede ejecutar con el siguiente comando:
```bash
cd Practica1Laravel
php artisan serve
```

## 2 Crear la base de datos
Para crear la base de datos debemos ejecutar una query en mysql. 

CREATE DATABASE practica1laravel;


## 3 Crear la tabla alumnos con migrations
Con el siguiente comando se crea la migración para crear la tabla alumnos:
```bash
php artisan make:migration create_alumnos_table
```
Por otra parte, se debe ejecutar la migración para crear la tabla en la base de datos:
```bash
php artisan migrate
```

## 4 Crear el modelo
Es necesario crear el modelo Alumno para poder crear los datos en la tabla alumnos. Para ello, ejecutamos el siguiente comando: 
```bash
php artisan make:model Alumno
```

## 5 Crear el seeder
Para poder insertar datos de forma masiva en la tabla alumnos, es necesario crear un seeder. Para ello, ejecutamos el siguiente comando: 
```bash
php artisan make:seeder AlumnoSeeder
```
Una vez creado el seeder, indicamos el seeder que queremos ejecutar y lo ejecutamos.
```bash
php artisan db:seed --class=AlumnoSeeder
```

## 6 Crear el controlador
Para poder hacer las operaciones CRUD en la tabla alumnos, es necesario crear un controlador. Para ello, ejecutamos el siguiente comando: 
```bash
php artisan make:controller AlumnoController
```

## 7 Crear el middleware
Para poder validar el id de los alumnos, es necesario crear un middleware. Para ello, ejecutamos el siguiente comando: 
```bash
php artisan make:middleware ValidarId
``` 
