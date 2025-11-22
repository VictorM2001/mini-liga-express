# ⚽ MiniLiga Express Backend (Laravel API)
 
Este repositorio contiene la solución completa a la Prueba Técnica PHP **MiniLiga Express**, implementada con una arquitectura dividida en **backend (Laravel)**, **web (Angular)** y **mobile (Ionic)**.
El objetivo fue construir una API REST que gestione equipos, partidos y una clasificación automática según los resultados.

# Tecnologías utilizadas en el Backend
- PHP
- Laravel
- Composer
- SQLite
- Eloquent ORM
- CORS habilitado

# **Objetivo del proyecto**

Proveer una API funcional para:
- Registrar equipos
- Registrar resultados de partidos
- Consultar la clasificación (standings) de la liga

La API es consumida por:
- Una aplicación web (Angular)
- Una aplicación móvil (Ionic + Capacitor)

# Estructura principal del backend

![alt text](image.png)

# Requerimientos

- Xampp version 8.2.12 para obtener y agregar al path PHP version 8.2.12
- Composer version 2.8.12
- Laravel version 12.37.0 (Instalado por defecto en el proyecto), verificar en proyecto sino instalarlo
# Nota:
- Cumplir con todos los requerimiemntos para levantar corretamente el servidor del backend

# Instalación y ejecusion
- Clonar el repositorio Git
- Abrir carpeta clonada y entrar al proyecto backend con: cd backend
- instalar dependencias con: **composer install**
- ejecutar las migraciones para la base de datos con: **php artisan migrate --seed**
- Verificar si se cumple con los requerimientos para levantar el proyecto y si no estan deben instalarse
- Leventar backend con: php artisan serve

# Endpoints implementados
| Método | Ruta                 | Descripción                           |
| ------ | -------------------- | --------------------------------------|
| GET    | /teams               | Lista equipos                         |
| POST   | /teams               | Crea un equipo                        |
| GET    | /standings           | Lista la clasificacion de los equipos |
| GET    | /matches             | Lista partidos                        |
| POST   | /matches/{id}/result | Guarda el resultado de un partido     |

# Interaccion con el backend (API)
- Ir en el navegador a http://127.0.0.1:8000/api/teams para ver la lista de los equipos
- Ir en el navegador a http://127.0.0.1:8000/api/matches para ver la lista de los partidos
- Ir en el navegador a http://127.0.0.1:8000/api/standings para ver la clasificacion de los equipos
- Ir a postman ejecutar POST http://127.0.0.1:8000/api/teams para crear un equipo desde api
  y agregar en Body: {"name": "America"}, este es un ejemplo el id del un partido puede ser 1 o 2 de los ya establecidos segun la prueba tecnica.
- Ir a postman ejecutar POST http://127.0.0.1:8000/api/matches/1/result para guarda el resultado de un partido
  y agregar en Body: { "home_score": 5, "away_score": 3 }, este es un ejemplo el resultado se puede elegir.

# Nota ejecutar este comando en la raíz del backend para reiniciar la base de datos automaticamente:
- Ejecutar: php artisan migrate:fresh --seed
