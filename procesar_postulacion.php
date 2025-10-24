<?php
// CONFIGURACIÓN BASE DE DATOS
$db_host = "localhost";
$db_user = "root";
$db_pass = "192.ronf.19205";
$db_name = "bd_amespyg";

// CREAR CARPETA UPLOADS SI NO EXISTE
$upload_dir = __DIR__ . "/uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// CONEXIÓN BASE DE DATOS
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// SANITIZAR DATOS
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$edad = $_POST['edad'];
$nivel = $_POST['nivel'];

// FUNCIÓN PARA SUBIR ARCHIVOS
function subirArchivo($campo, $upload_dir) {
    if (isset($_FILES[$campo]) && $_FILES[$campo]['error'] == 0) {
        $nombre_archivo = time() . "_" . basename($_FILES[$campo]['name']);
        $ruta_destino = $upload_dir . $nombre_archivo;
        if (move_uploaded_file($_FILES[$campo]['tmp_name'], $ruta_destino)) {
            return "uploads/" . $nombre_archivo;
        }
    }
    return null;
}

// SUBIR ARCHIVOS
$carta = subirArchivo('carta', $upload_dir);
$estudios = subirArchivo('estudios', $upload_dir);
$ingresos = subirArchivo('ingresos', $upload_dir);
$recomendacion = subirArchivo('recomendacion', $upload_dir);

// GUARDAR EN BASE DE DATOS
$stmt = $conn->prepare("INSERT INTO postulaciones_florida (nombre, email, telefono, edad, nivel, carta, estudios, ingresos, recomendacion, fecha) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("sssssssss", $nombre, $email, $telefono, $edad, $nivel, $carta, $estudios, $ingresos, $recomendacion);
$stmt->execute();

// ENVIAR CORREO CON PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // CONFIGURACIÓN SMTP GMAIL
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'mendozasolisronier027@gmail.com'; // Tu correo
    $mail->Password   = 'ntec kqhs snss hxoj'; // Contraseña de aplicación
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // REMITENTE Y DESTINATARIO
    $mail->setFrom('mendozasolisronier027@gmail.com', 'Programa de Becas');
    $mail->addAddress('mendozasolisronier027@gmail.com'); // Recibirás el correo tú mismo

    // Adjuntar archivos si existen
    if ($carta) $mail->addAttachment($carta);
    if ($estudios) $mail->addAttachment($estudios);
    if ($ingresos) $mail->addAttachment($ingresos);
    if ($recomendacion) $mail->addAttachment($recomendacion);

    // Contenido del correo
    $mail->isHTML(true);
    $mail->Subject = "Nueva postulación de $nombre";
    $mail->Body = "
        <h2>Detalles de la postulación</h2>
        <p><b>Nombre:</b> $nombre</p>
        <p><b>Email:</b> $email</p>
        <p><b>Teléfono:</b> $telefono</p>
        <p><b>Edad:</b> $edad</p>
        <p><b>Nivel:</b> $nivel</p>
    ";

    $mail->send();

    echo "<script>
        alert('Postulación enviada correctamente.');
        window.location.href='pbecas.html';
    </script>";

} catch (Exception $e) {
    echo "Error al enviar el correo: {$mail->ErrorInfo}";
}

$conn->close();
?>
