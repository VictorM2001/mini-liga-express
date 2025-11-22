# DECISIONES
Este documento resume las decisiones técnicas, trade-offs y próximos pasos del proyecto de la Prueba Técnica PHP.

## 1. Arquitectura General
- El proyecto se dividió en tres carpetas principales:

- **backend/** → API REST construida en Laravel
- **web/** → Cliente web (Angular)
- **mobile/** → App móvil (Ionic)

Esta estructura permite:
- Independencia de despliegue y evolución por separado.
- Facilitar la evaluación del proyecto
- Permitir que los clientes evolucionen de manera independiente
- Reutilización parcial de lógica en la app móvil y web

## 2. Backend (Laravel)

### Decisiones principales
- Se usó **Laravel** por su rapidez para crear APIs limpias con Eloquent.
- Se crearon modelos para equipos, partidos y clasificación.
- Se utilizaron controladores REST estándar.
- Se expusieron rutas siguiendo convenciones REST (`/teams`, `/matches`, `/standings`).
- Se habilitaron CORS para permitir acceso desde web y mobile.

### Trade-offs
- No se implementó autenticación por simplicidad.
- Validaciones mínimas para focos en lógica de negocio y endpoints.
- Faltan pruebas unitarias completas, solo se dejaron pruebas de endpoints principales.

## 3. Web (Angular)

### Decisiones
- Web enfocada en mostrar partidos, crear registros y editar.

### Trade-offs
- Estilo base simple para cumplir con la entrega.
- No se implementaron loaders ni toasts avanzados por tiempos.

## 4. Mobile (Ionic)

### Decisiones
- Se usó Ionic Capacitor para poder exportar a Android/iOS sin cambiar arquitectura.
- Arquitectura de Tabs para una navegación clara.
- Tab #1: Lista de partidos  
- Tab #2: Edición del marcador  
- Tab #3: Clasificación

### Trade-offs
- UI mínima.
- Sin almacenamiento offline.

## 6. Próximos pasos

- Implementar autenticación JWT.
- Agregar validaciones exhaustivas en backend.
- Crear pruebas unitarias (PHPUnit) para controladores y servicios.
- Agregar paginación a listados.
- Mejorar diseño UI (web y mobile).
- Implementar internacionalización.
- Añadir docker-compose para entorno fácil de levantar.
- Ampliar la documentación OpenAPI con ejemplos reales.
