<?php
    $destinatario = $_POST['amigo'];
    $asunto = $_POST['nombre'] . " te recomienda este sitio";

    $cuerpo = '
    <html>
    <head>
        <title>Recomendacion</title>
    </head>
    <body>
        <h1>Te recomiendan un sitio!</h1>
        <p>' . $_POST['nombre'] . ' penso que te podria interesar este sitio.</p>
        <p>Visitalo en: <a href="http://www.ejemplo.com">www.ejemplo.com</a></p>
    </body>
    </html>
    ';

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
    $headers .= "From: " . $_POST['email'] . "\r\n";

    if (mail($destinatario, $asunto, $cuerpo, $headers)) {
        echo "La recomendacion fue enviada a tu amigo.";
    } else {
        echo "No se pudo enviar la recomendacion.";
    }
?>