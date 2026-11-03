# Hola Mundo con PHP, MySQL y Docker Compose

Aplicación web sencilla que muestra **¡Hola Mundo!** y se conecta a una base de datos MySQL. Docker Compose levanta dos servicios: la aplicación PHP con Apache y MySQL.

## Requisitos

- Docker Desktop instalado y ejecutándose.
- Git instalado (para publicar el proyecto en GitHub).

## Estructura

```text
hola-mundo-mysql-docker/
├── src/
│   └── index.php
├── Dockerfile
├── docker-compose.yml
├── .gitignore
└── README.md
```

## Ejecutar el proyecto

1. Abre una terminal en la carpeta del proyecto.
2. Construye la imagen y levanta los contenedores:

   ```bash
   docker compose up -d --build
   ```

3. Comprueba que ambos servicios estén activos:

   ```bash
   docker compose ps
   ```

4. Abre en el navegador:

   http://localhost:8080

La página debe mostrar **¡Hola Mundo!** y un mensaje que confirma la conexión con MySQL. Cada recarga registra una visita en la tabla `visitas`.

## Servicios y puertos

| Servicio | Función | Puerto |
|---|---|---|
| `app` | PHP 8.3 + Apache | `8080` en el equipo → `80` en el contenedor |
| `db` | MySQL 8.4 | `3307` en el equipo → `3306` en el contenedor |

La aplicación se conecta al host `db`, que es el nombre del servicio de MySQL dentro de la red de Docker Compose. No debe utilizar `localhost` para esa conexión.

## Verificar la base de datos

Ejecuta:

```bash
docker compose exec db mysql -uappuser -papppassword hola_mundo
```

Dentro de MySQL, consulta los registros:

```sql
SELECT * FROM visitas;
```

Para salir:

```sql
exit
```

## Detener los servicios

```bash
docker compose down
```

Para detenerlos y eliminar también los datos guardados en el volumen de MySQL:

```bash
docker compose down -v
```

**Nota:** las credenciales incluidas son únicamente para esta práctica local. No deben utilizarse en un entorno de producción.

## Publicar en GitHub

1. Crea un repositorio nuevo en https://github.com/new, por ejemplo `hola-mundo-mysql-docker`.
2. No marques la opción de agregar README, `.gitignore` ni licencia, porque ya están incluidos en este proyecto.
3. En la terminal, dentro de la carpeta del proyecto, ejecuta (sustituye `TU-USUARIO` por tu usuario de GitHub):

   ```bash
   git init
   git add .
   git commit -m "Aplicacion Hola Mundo con PHP, MySQL y Docker Compose"
   git branch -M main
   git remote add origin https://github.com/TU-USUARIO/hola-mundo-mysql-docker.git
   git push -u origin main
   ```

4. Copia la dirección del repositorio y publícala en la plataforma de la asignatura.
