<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Política de Cookies</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>

<?php include '../vistas/header.html'; ?>
<?php include '../vistas/menu.html'; ?>

<?php
    session_start();
    if (isset($_SESSION["sesion_actual"]) && $_SESSION["sesion_actual"] === 'admin') {
        include '../vistas/menu_admin.html';
    }
?>

<div style="display:flex; flex-direction:column; align-items:center; font-size:45px;">
    <p>Política de Cookies</p>
</div>

<div style="background-color:white; display:flex; flex-direction:column; margin:50px; padding:20px;">

    <h2>¿Qué son las cookies?</h2>
    <p>
        Las cookies son pequeños archivos de texto que se almacenan en el dispositivo del usuario
        cuando visita un sitio web. Estas permiten que el sitio recuerde información sobre la navegación
        del usuario con el objetivo de facilitar su experiencia, mejorar el funcionamiento del sitio,
        analizar patrones de uso y, en algunos casos, mostrar contenidos personalizados. Las cookies no
        almacenan información sensible ni permiten identificar personalmente al usuario sin su consentimiento.
    </p>

    <h2>Responsable del sitio web</h2>
    <p>
        El responsable del tratamiento de los datos obtenidos a través de las cookies es Nómada Travel,
        accesible desde el dominio nomadatravel.com. El uso de cookies se realiza conforme a lo establecido
        en la normativa vigente en materia de protección de datos personales y servicios de la sociedad
        de la información, garantizando en todo momento la privacidad del usuario.
    </p>

    <h2>Tipos de cookies utilizadas</h2>
    <p>
        Este sitio web utiliza cookies técnicas necesarias para el correcto funcionamiento de la página,
        cookies de personalización que permiten recordar determinadas preferencias del usuario, y cookies
        analíticas que ayudan a comprender cómo los usuarios interactúan con el sitio web mediante la
        recopilación de información de forma anónima y agregada.
    </p>

    <h2>Cookies de terceros</h2>
    <p>
        Nómada Travel utiliza servicios de terceros que pueden instalar cookies en el dispositivo del
        usuario. En particular, este sitio emplea Google Analytics para la medición y análisis de la
        navegación de los usuarios. Estas cookies son gestionadas por terceros y están sujetas a sus
        propias políticas de cookies y privacidad, ajenas al control de Nómada Travel.
    </p>

    <h2>Finalidad del uso de cookies</h2>
    <p>
        Las cookies utilizadas en este sitio web tienen como finalidad garantizar el correcto
        funcionamiento de la página, mejorar la experiencia de navegación del usuario, realizar
        análisis estadísticos del tráfico web y detectar posibles mejoras en los contenidos y servicios
        ofrecidos. En ningún caso se utilizan cookies con fines publicitarios sin el consentimiento
        explícito del usuario.
    </p>

    <h2>Consentimiento</h2>
    <p>
        Al acceder a este sitio web, el usuario ha sido informado sobre el uso de cookies y puede
        aceptarlas, configurarlas o rechazarlas a través del sistema de gestión habilitado. El
        consentimiento otorgado podrá ser retirado en cualquier momento mediante la configuración
        del navegador o del panel de cookies del sitio.
    </p>

    <h2>Configuración y desactivación de cookies</h2>
    <p>
        El usuario puede permitir, bloquear o eliminar las cookies instaladas en su dispositivo
        mediante la configuración de las opciones del navegador que utilice. La desactivación de
        determinadas cookies puede afectar al correcto funcionamiento del sitio web o limitar
        algunas de sus funcionalidades.
    </p>

    <h2>Actualizaciones de la política de cookies</h2>
    <p>
        Nómada Travel se reserva el derecho a modificar la presente Política de Cookies para adaptarla
        a cambios legislativos, técnicos o a modificaciones en los servicios ofrecidos. Se recomienda
        al usuario revisar periódicamente esta política para estar informado sobre cómo y para qué
        se utilizan las cookies.
    </p>

</div>

<?php include '../vistas/footer.html'; ?>

</body>
</html>
