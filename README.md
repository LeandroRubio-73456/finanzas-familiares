# CasaCuenta

Aplicación web para registrar ingresos y gastos familiares, consultar balances y organizar presupuestos mensuales entre integrantes de un hogar.

## Demo

[Probar CasaCuenta](https://casacuenta.onrender.com/)

## Funciones

- Cuentas personales y hogares con integrantes.
- Registro, edición y eliminación de movimientos.
- Resumen mensual de ingresos, gastos y balance.
- Distribución de gastos por categoría y período.
- Presupuesto por mes e historial filtrable.

## Tecnologías

Laravel 13, PHP 8.4, Blade, CSS, SQLite para desarrollo y PostgreSQL en Neon para despliegue en Render. Docker ejecuta la aplicación.

## Desarrollo local

Instala Docker con Compose. En PowerShell, desde la raíz del proyecto ejecuta

```sh
.\scripts\start.ps1
```

El script crea `.env` si no existe e inicia el contenedor. También puedes crear `.env` con `APP_KEY` y ejecutar

```sh
docker compose up --build -d
```

Abre http://localhost:8080. La cuenta local de demostración es `demo@casacuenta.test` y su contraseña es `demo-casacuenta`. Los datos se conservan en el volumen `household-data`. Para detener la aplicación usa `docker compose down`.

## Despliegue

[Guía de despliegue](docs/despliegue.md). El Blueprint utiliza Render Free y una base PostgreSQL externa en Neon.

## Decisiones técnicas

La aplicación se sirve desde Laravel para mantener una sola unidad de despliegue. Los importes se almacenan en centavos. Cada movimiento pertenece a un hogar y a un integrante.

La demo local usa datos ficticios. Para agregar un integrante, esa persona debe crear primero su cuenta y el responsable del hogar debe registrar su correo desde Mi hogar.

## Alcance

Se trabaja en USD. No hay conexión bancaria ni pagos. Para uso real se necesitan operación y copias de respaldo del servicio de base de datos.

## Contribuir

Las contribuciones son bienvenidas mediante pull requests a `main`.

1. Haz un fork del repositorio y clónalo en tu equipo.
2. Crea una rama para tu cambio, por ejemplo `feat/expense-filters` o `fix/monthly-balance`.
3. Levanta el proyecto con los pasos de Desarrollo local y realiza tus cambios.
4. Ejecuta las pruebas desde el contenedor con `docker compose exec app php artisan test`. Puedes aplicar el formato PHP con `docker compose exec app ./vendor/bin/pint`.
5. Haz commits pequeños y enfocados siguiendo Conventional Commits en inglés, por ejemplo `fix: correct monthly balance calculation`.
6. Abre una pull request hacia `main`. Escribe el título en inglés y describe qué cambió, por qué y cómo lo probaste. Si existe un issue relacionado, enlázalo.

### Convenciones

- Código, nombres de variables, tablas y rutas en inglés.
- README, documentación e interfaz en español de Ecuador, con tuteo.
- Comentarios en español cuando expliquen el motivo de una decisión.
- Separa refactorizaciones y funcionalidades en cambios independientes.
- No incluyas archivos `.env` ni credenciales en los commits.

La construcción del contenedor se ejecuta automáticamente en GitHub Actions para las pull requests y los cambios a `main`.

## Licencia

MIT. Consulta [LICENSE](LICENSE).
