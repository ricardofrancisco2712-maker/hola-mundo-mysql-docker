<?php
require_once __DIR__ . '/saludo.php';

$host = getenv('DB_HOST');
$db   = getenv('DB_NAME') ?: 'hola_mundo';
$user = getenv('DB_USER') ?: 'appuser';
$pass = getenv('DB_PASSWORD') ?: 'apppassword';

$mensaje = 'Hola Mundo';
$estado = '';

if (!$host) {
    $estado = 'Aplicación en producción (Render) desplegada con GitHub Actions. Sin base de datos configurada.';
} else try {
    // Reintenta la conexión porque MySQL puede tardar unos segundos al iniciar.
    $pdo = null;
    for ($intento = 1; $intento <= 10; $intento++) {
        try {
            $pdo = new PDO(
                "mysql:host=$host;dbname=$db;charset=utf8mb4",
                $user,
                $pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            break;
        } catch (PDOException $e) {
            if ($intento === 10) {
                throw $e;
            }
            sleep(2);
        }
    }

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS visitas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            mensaje VARCHAR(100) NOT NULL,
            fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    );

    $insertar = $pdo->prepare("INSERT INTO visitas (mensaje) VALUES (:mensaje)");
    $insertar->execute(['mensaje' => $mensaje]);

    $total = (int) $pdo->query("SELECT COUNT(*) FROM visitas")->fetchColumn();
    $estado = "Conexión exitosa con MySQL. Visitas registradas: $total";
} catch (PDOException $e) {
    http_response_code(500);
    $estado = 'No fue posible conectar con la base de datos: ' .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hola Mundo con Docker y MySQL</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f6fb; margin: 0;
               min-height: 100vh; display: grid; place-items: center; }
        main { background: white; padding: 2.5rem; border-radius: 14px;
               box-shadow: 0 8px 28px #1d35571a; max-width: 620px; text-align: center; }
        h1 { color: #174ea6; }
        p { color: #344054; line-height: 1.5; }
        .estado { margin-top: 1.5rem; padding: 1rem; background: #e8f5e9;
                  border-radius: 8px; color: #1b5e20; }
    </style>
</head>
<body>
<main>
    <h1><?= htmlspecialchars(obtenerSaludo(), ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Esta aplicación PHP se está ejecutando en un contenedor Docker.</p>
    <p>También está conectada a una base de datos MySQL en otro contenedor.</p>
    <div class="estado"><?= htmlspecialchars($estado, ENT_QUOTES, 'UTF-8') ?></div>
</main>
</body>
</html>
<?php
$host = getenv('DB_HOST');
$db   = getenv('DB_NAME') ?: 'hola_mundo';
$user = getenv('DB_USER') ?: 'appuser';
$pass = getenv('DB_PASSWORD') ?: 'apppassword';

$mensaje = 'Hola Mundo';
$estado = '';

if (!$host) {
    $estado = 'Aplicación en producción (Render) desplegada con GitHub Actions. Sin base de datos configurada.';
} else try {
    // Reintenta la conexión porque MySQL puede tardar unos segundos al iniciar.
    $pdo = null;
    for ($intento = 1; $intento <= 10; $intento++) {
        try {
            $pdo = new PDO(
                "mysql:host=$host;dbname=$db;charset=utf8mb4",
                $user,
                $pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            break;
        } catch (PDOException $e) {
            if ($intento === 10) {
                throw $e;
            }
            sleep(2);
        }
    }

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS visitas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            mensaje VARCHAR(100) NOT NULL,
            fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    );

    $insertar = $pdo->prepare("INSERT INTO visitas (mensaje) VALUES (:mensaje)");
    $insertar->execute(['mensaje' => $mensaje]);

    $total = (int) $pdo->query("SELECT COUNT(*) FROM visitas")->fetchColumn();
    $estado = "Conexión exitosa con MySQL. Visitas registradas: $total";
} catch (PDOException $e) {
    http_response_code(500);
    $estado = 'No fue posible conectar con la base de datos: ' .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hola Mundo con Docker y MySQL</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f6fb; margin: 0;
               min-height: 100vh; display: grid; place-items: center; }
        main { background: white; padding: 2.5rem; border-radius: 14px;
               box-shadow: 0 8px 28px #1d35571a; max-width: 620px; text-align: center; }
        h1 { color: #174ea6; }
        p { color: #344054; line-height: 1.5; }
        .estado { margin-top: 1.5rem; padding: 1rem; background: #e8f5e9;
                  border-radius: 8px; color: #1b5e20; }
    </style>
</head>
<body>
<main>
    <h1>¡Hola Mundo!</h1>
    <p>Esta aplicación PHP se está ejecutando en un contenedor Docker.</p>
    <p>También está conectada a una base de datos MySQL en otro contenedor.</p>
    <div class="estado"><?= htmlspecialchars($estado, ENT_QUOTES, 'UTF-8') ?></div>
</main>
</body>
</html><?php
$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME') ?: 'hola_mundo';
$user = getenv('DB_USER') ?: 'appuser';
$pass = getenv('DB_PASSWORD') ?: 'apppassword';

$mensaje = 'Hola Mundo';
$estado = '';

try {
    // Reintenta la conexión porque MySQL puede tardar unos segundos al iniciar.
    $pdo = null;
    for ($intento = 1; $intento <= 10; $intento++) {
        try {
            $pdo = new PDO(
                "mysql:host=$host;dbname=$db;charset=utf8mb4",
                $user,
                $pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            break;
        } catch (PDOException $e) {
            if ($intento === 10) {
                throw $e;
            }
            sleep(2);
        }
    }

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS visitas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            mensaje VARCHAR(100) NOT NULL,
            fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    );

    $insertar = $pdo->prepare("INSERT INTO visitas (mensaje) VALUES (:mensaje)");
    $insertar->execute(['mensaje' => $mensaje]);

    $total = (int) $pdo->query("SELECT COUNT(*) FROM visitas")->fetchColumn();
    $estado = "Conexión exitosa con MySQL. Visitas registradas: $total";
} catch (PDOException $e) {
    http_response_code(500);
    $estado = 'No fue posible conectar con la base de datos: ' .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hola Mundo con Docker y MySQL</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f6fb; margin: 0;
               min-height: 100vh; display: grid; place-items: center; }
        main { background: white; padding: 2.5rem; border-radius: 14px;
               box-shadow: 0 8px 28px #1d35571a; max-width: 620px; text-align: center; }
        h1 { color: #174ea6; }
        p { color: #344054; line-height: 1.5; }
        .estado { margin-top: 1.5rem; padding: 1rem; background: #e8f5e9;
                  border-radius: 8px; color: #1b5e20; }
    </style>
</head>
<body>
<main>
    <h1>¡Hola Mundo!</h1>
    <p>Esta aplicación PHP se está ejecutando en un contenedor Docker.</p>
    <p>También está conectada a una base de datos MySQL en otro contenedor.</p>
    <div class="estado"><?= htmlspecialchars($estado, ENT_QUOTES, 'UTF-8') ?></div>
</main>
</body>
</html>
