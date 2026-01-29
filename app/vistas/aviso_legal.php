<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aviso Legal</title>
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

<div style="display: flex; flex-direction: column; align-items: center; font-size: 45px;">
    <p>Aviso Legal</p>
</div>

<div style="background-color: white; display: flex; flex-direction: column; margin: 50px; padding: 15px;">

    <h2>¿Quién es el responsable de este sitio web?</h2>
    <p>
        En cumplimiento de lo dispuesto en el artículo 5 de la Ley Orgánica 15/1999, de Protección
        de Datos de Carácter Personal, así como en el Reglamento (UE) 2016/679 (RGPD), se informa
        a los usuarios de que el presente sitio web, accesible a través del dominio
        <strong>nomadatravel.com</strong> (en adelante, el Sitio Web), es titularidad de
        <strong>Javier Blasco</strong>, quien actúa como responsable del tratamiento de los datos
        personales que, en su caso, puedan ser facilitados por los usuarios.
        El responsable garantiza que no se recaban datos personales sin el conocimiento previo
        del usuario ni se ceden a terceros sin base legal que lo legitime.
    </p>

    <h2>Cumplimiento de la normativa de aplicación</h2>
    <p>
        El Sitio Web cumple con la legislación vigente en materia de protección de datos y servicios
        de la sociedad de la información, en particular con la Ley Orgánica 15/1999 de Protección
        de Datos de Carácter Personal, el Real Decreto 1720/2007 por el que se aprueba su reglamento
        de desarrollo, la Ley 34/2002 de Servicios de la Sociedad de la Información y del Comercio
        Electrónico (LSSI-CE), así como con el Reglamento General de Protección de Datos (RGPD).
        El responsable se compromete a adoptar las medidas necesarias para garantizar el cumplimiento
        de dicha normativa en todo momento.
    </p>

    <h2>Medidas de seguridad</h2>
    <p>
        El responsable del Sitio Web ha adoptado todas las medidas técnicas y organizativas necesarias
        para garantizar la seguridad e integridad de los datos personales tratados, evitando su pérdida,
        alteración, tratamiento o acceso no autorizado, de acuerdo con el estado de la tecnología,
        la naturaleza de los datos almacenados y los riesgos a los que están expuestos.
        Asimismo, se revisan periódicamente dichas medidas para asegurar su eficacia.
    </p>

    <h2>Enlaces externos</h2>
    <p>
        El Sitio Web puede contener enlaces a otros sitios web gestionados por terceros.
        El responsable no se hace responsable del contenido, políticas de privacidad o prácticas
        de dichos sitios externos, ya que no ejerce ningún control sobre los mismos.
        El acceso y uso de estos enlaces se realiza bajo la exclusiva responsabilidad del usuario,
        quien deberá revisar las condiciones legales correspondientes.
    </p>

    <h2>Obtención de información personal</h2>
    <p>
        Los datos personales que puedan ser recabados a través del Sitio Web serán los estrictamente
        necesarios para el cumplimiento de la finalidad indicada en cada caso, como pueden ser el
        nombre y la dirección de correo electrónico.
        Dichos datos serán tratados de forma confidencial y utilizados únicamente para atender
        solicitudes de información, consultas o servicios ofrecidos a través del Sitio Web.
    </p>

    <h2>Métodos de captación de información</h2>
    <p>
        La recogida de datos personales se realiza a través de formularios de contacto, el uso de
        cookies y tecnologías similares, así como mediante datos de navegación como la dirección IP.
        Esta información se utiliza con fines estadísticos, de seguridad y para mejorar la experiencia
        del usuario, respetando en todo momento la normativa vigente en materia de protección de datos.
    </p>

    <h2>Servicios ofrecidos por terceros</h2>
    <p>
        Para el correcto funcionamiento del Sitio Web se utilizan servicios prestados por terceros,
        los cuales pueden tener acceso a determinados datos de carácter técnico:
        <br><strongAlojamiento web:</strong> Gigas<br>
        <strong>Marketing y comunicaciones:</strong> Mailchimp<br>
        <strong>Analítica web:</strong> Google Analytics
        <br>
        Estos proveedores actúan conforme a sus propias políticas de privacidad y cumplen con la
        normativa aplicable en materia de protección de datos.
    </p>

    <h2>Exactitud de los datos</h2>
    <p>
        El usuario garantiza que los datos personales facilitados a través del Sitio Web son veraces,
        exactos y completos, comprometiéndose a comunicar cualquier modificación de los mismos.
        El responsable no será responsable de los daños o perjuicios derivados de la inexactitud
        o falsedad de los datos proporcionados por el usuario.
    </p>

    <h2>Derechos ARCO</h2>
    <p>
        De conformidad con la normativa vigente, el usuario puede ejercer en cualquier momento
        sus derechos de acceso, rectificación, cancelación y oposición (derechos ARCO),
        así como los derechos reconocidos por el RGPD, mediante el envío de una solicitud
        expresa junto con copia de un documento que acredite su identidad al correo electrónico
        <strong>info@pasonoroeste.com</strong>.
    </p>

    <h2>Aceptación y consentimiento</h2>
    <p>
        El uso del Sitio Web implica la aceptación plena y sin reservas del presente Aviso Legal.
        El usuario declara haber sido informado de las condiciones sobre protección de datos y
        acepta el tratamiento de los mismos conforme a las finalidades indicadas.
    </p>

    <h2>Modificaciones</h2>
    <p>
        El responsable del Sitio Web se reserva el derecho a modificar en cualquier momento el
        presente Aviso Legal con el fin de adaptarlo a novedades legislativas, jurisprudenciales
        o cambios en la actividad del Sitio Web.
        Las modificaciones serán publicadas debidamente y entrarán en vigor desde su publicación.
    </p>

    <h2>Correos comerciales</h2>
    <p>
        De acuerdo con la LSSI-CE, el Sitio Web no realiza prácticas de SPAM ni envía comunicaciones
        comerciales por vía electrónica sin el consentimiento previo y expreso del usuario.
        En caso de recibir comunicaciones comerciales, el usuario podrá solicitar su cancelación
        en cualquier momento.
    </p>

</div>

<?php include '../vistas/footer.html'; ?>

</body>
</html>
