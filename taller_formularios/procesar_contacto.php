<?php

$nombre = isset($_POST['nombre_contacto']) ? htmlspecialchars($_POST['nombre_contacto']) : "Sin nombre";
$email = isset($_POST['email_contacto']) ? htmlspecialchars($_POST['email_contacto']) : "Sin email";
$mensaje = isset($_POST['mensaje_contacto']) ? htmlspecialchars($_POST['mensaje_contacto']) : "Sin mensaje";

echo "Gracias por tu mensaje, $nombre ($email). Lo procesaremos pronto.";
?>
