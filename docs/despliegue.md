# Despliegue
## Local
En PowerShell, desde la raíz, ejecuta `.\scripts\start.ps1`. Abre http://localhost:8080.

La cuenta local de ejemplo es demo@casacuenta.test y la contraseña es demo-casacuenta. El volumen household-data conserva los datos entre reinicios. `docker compose down` conserva el volumen.

## Render y Neon
1. Publica el repositorio en un proveedor Git compatible con Render.
2. Crea un proyecto PostgreSQL en Neon y conserva su cadena de conexión.
3. En Render crea un Blueprint desde el repositorio y selecciona el plan Free.
4. Cuando Render solicite DB_URL, introduce la cadena de conexión de Neon.
5. El contenedor ejecuta las migraciones al iniciar. La demo local no se carga en producción.

El Blueprint utiliza un servicio web gratuito y una base externa. Render puede dormir por inactividad. Neon tiene cuotas mensuales y de almacenamiento que debes revisar en su panel.

Consulta https://render.com/docs/free y https://neon.com/docs/introduction/plans para conocer los límites vigentes.
