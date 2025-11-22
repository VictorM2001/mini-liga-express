# ⚽ MiniLiga Express Frontend Web (Angular)
Aplicación web desarrollada en Angular standalone components para gestionar una mini liga de fútbol.
Permite administrar equipos y visualizar la clasificación en tiempo real consumiendo un backend construido en Laravel.

# Tecnologías utilizadas en la Web
- Angular
- node.js
- TypeScript
- HTML

# Pestañas principales
1. Pestaña de Equipos (alta + listado)
- Alta de nuevos equipos.
- Listado completo de equipos existentes.

2. Pestaña Clasificación
- Consulta de la tabla de posiciones.
- Datos obtenidos desde el backend vía endpoint /api/standings.

# Arquitectura moderna
- Angular CLI version 20.3.8 
- Standalone Components
- Diseño responsive con SCSS
- Comunicación con API REST

# Estructura del proyecto Frontend Web (Angular)

![alt text](image.png)

# Requerimientos
- Node.js version 20.19.5 (solo para levantar Angular)
- Angular CLI version 20.3.8 - para instalar usar: npm install -g @angular/cli
- Backend Laravel ejecutándose en: http://127.0.0.1:8000 (configurable desde environment.ts)

# Instalación y ejecusion
- Abrir carpeta clonada y entrar al proyecto web con: cd web
- instalar dependencias con: **npm install**
- Verificar si se cumple con los requerimientos para levantar el proyecto y si no estan deben instalarse
- Leventar web con: npm start
- La aplicación estará disponible en: http://localhost:4200
- Nota: No levantar web y mobile al mismo tiempo para no ocasionar conflictos de puertos

# Interaccion con la web
1. Pestaña de Equipos (alta + listado)
- Ruta: http://localhost:4200/teams
# Permite:
- Agregar un nuevo equipo (formulario)
- Mostrar listado en una tabla con ID y nombre
- Refrescar automáticamente al añadir un equipo

2. Pestaña Clasificación
- Ruta: http://localhost:4200/standings
# Muestra:
- Tabla de posiciones generada por el backend
- Equipos ordenados por puntos
