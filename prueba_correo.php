<?php

require_once 'includes/enviar_correo.php';

$resultado = enviarCorreoCliente(

    'TU_GMAIL@gmail.com',

    'Prueba',

    'Prueba Naz Barber',

    '<h1>Correo de prueba</h1>
     <p>Si recibiste este correo entonces Gmail funciona correctamente.</p>'

);

echo $resultado
    ? 'Correo enviado correctamente'
    : 'Error al enviar correo';