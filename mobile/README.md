# ⚽ MiniLiga Express App Mobile (Ionic)
Aplicación móvil desarrollada en Ionic para gestionar una mini liga de fútbol.
Permite administrar equipos, partidos, reportes y clasificación.Consume un backend (API) construido en Laravel.

# Tecnologías utilizadas en la App Mobile
- Ionic Framework
- TypeScript
- node.js
- Capacitor
- HTML

# Pestañas principales
- Pestañas Equipos (Lista de próximos partidos): Lista equipos, partidos pendientes, navegación hacia reportes.
- Pestañas Reportes (Registrar resultado POST al backend): Formulario dinámico según el partido seleccionado.
- Pestañas Clasificación (Pestaña Extra): Tabla de posiciones que se actualiza automáticamente.

# Estructura del proyecto App Mobile (Ionic)

![alt text](image.png)

# Requerimientos
- Node.js version 20.19.5 (solo para levantar Ionic)
- Ionic CLI version 7.2.1 - para instalar usar: npm install -g @ionic/cli
- Capacitor version 7.0.3 - para instalar usar: npm install @capacitor/core @capacitor/cli
- Backend Laravel ejecutándose en: http://127.0.0.1:8000 (configurable desde environment.ts)

# Instalación y ejecusion
- Abrir carpeta clonada y entrar al proyecto mobile con: cd mobile
- instalar dependencias con: **npm install**
- Verificar si se cumple con los requerimientos para levantar el proyecto y si no estan deben instalarse
- Leventar App Mobile con: npm start
- La aplicación estará disponible en: http://localhost:4200
- Nota: No levantar web y mobile al mismo tiempo para no ocasionar conflictos de puertos

# Interaccion con la web
1. Pestaña de Equipos
- Ruta: http://localhost:4200/tabs/tab1
# Permite:
- Mostrar listado de partidos pendientes
- Navegación hacia reportes.

2. Pestañas Reportes
- Ruta: http://localhost:4200/tabs/tab2
# Permite:
- Agregar Reporte de partido (formulario) dinámico según el partido seleccionado

3. Pestaña Clasificación
- Ruta: http://localhost:4200/tabs/tab3
# Muestra:
- Tabla de posiciones generada por el backend que actualiza automáticamente.
