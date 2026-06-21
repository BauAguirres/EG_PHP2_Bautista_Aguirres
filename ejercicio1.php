<?php
$destinatario = "cliente@ejemplo.com";
$asunto = "Boletin de novedades";

$cuerpo = '
<html>
<head>
    <title>Novedades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                <h1 class="h4 mb-0">Mi Sitio Web</h1>
            </div>
            <div class="card-body">
                <h2 class="h5">Hola!</h2>
                <p>Gracias por suscribirte. Te vamos a estar enviando las ultimas <strong>novedades y promociones</strong> de nuestro sitio.</p>
                <p class="text-muted mb-0">Saludos.</p>
            </div>
            <div class="card-footer text-center text-muted">
                <small>Mi Sitio Web &copy; 2026</small>
            </div>
        </div>
    </div>
</body>
</html>
';

$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
$headers .= "From: Mi Sitio Web <info@misitio.com>\r\n";
$headers .= "Reply-To: info@misitio.com\r\n";

if (mail($destinatario, $asunto, $cuerpo, $headers)) {
    echo "El correo fue enviado correctamente.";
} else {
    echo "Hubo un error al enviar el correo.";
}
?>