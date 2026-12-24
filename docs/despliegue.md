# Despliegue
## Local
Crea un archivo .env con APP_KEY en formato base64 y 32 bytes aleatorios. Puedes generar la clave con el contenedor de Composer, ejecutando `php artisan key:generate --show` dentro del proyecto con dependencias instaladas. Después ejecuta `docker compose up --build -d`.

Abre http://localhost:8080. La cuenta de ejemplo local es demo@casacuenta.test y la contraseña es demo-casacuenta. El volumen household-data conserva los datos entre reinicios. `docker compose down` conserva el volumen.

## Render
El archivo render.yaml define una aplicación Docker y una base PostgreSQL persistente. Ambos servicios tienen costo. Revisa el precio vigente antes de crear el Blueprint en tu cuenta de Render.

Sube el repositorio a GitHub, crea un Blueprint desde ese repositorio y revisa los recursos que Render propone. Render genera APP_KEY y enlaza DB_URL con la base. El contenedor ejecuta las migraciones al iniciar. La demo local no se carga en producción.

La versión gratuita de PostgreSQL de Render caduca a los 30 días. El sistema de archivos de sus servicios web es efímero. Para datos reales, usa una base persistente y establece una política de copias de respaldo con tu proveedor.
