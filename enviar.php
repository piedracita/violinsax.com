<?php
$to_email  = "info@violinsaxfusion.com";
$site_name = "Violin & Sax Fusion";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /index.php#contacto");
    exit;
}

if (!empty($_POST['website'])) {
    header("Location: /index.php?status=sent#contacto");
    exit;
}

function clean_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function clean_header($data) {
    return trim(str_replace(["\r", "\n"], '', $data));
}

$lang_post = $_POST['lang'] ?? 'es';
if (!in_array($lang_post, ['es', 'en', 'ca'], true)) {
    $lang_post = 'es';
}

$copy = [
    'es' => [
        'title' => 'Solicitud de Contacto',
        'err_pre' => 'Revisa los datos',
        'err_h2' => 'No se ha podido <span>enviar</span>',
        'err_name' => 'El nombre es obligatorio.',
        'err_email' => 'Introduce un correo electrónico válido.',
        'err_date' => 'La fecha del evento es obligatoria.',
        'err_city' => 'La ciudad o lugar es obligatoria.',
        'err_back' => 'Volver al formulario',
        'ok_pre' => 'Mensaje enviado',
        'ok_h2' => '¡Gracias, <span>%s</span>!',
        'ok_p' => 'Hemos recibido tu consulta para el <strong>%s</strong> en <strong>%s</strong>. Te responderemos lo antes posible.',
        'home' => 'Volver al inicio',
        'wa' => 'Escribir por WhatsApp',
        'fb_pre' => 'Aviso de envío',
        'fb_h2' => 'Consulta <span>registrada</span>',
        'fb_p' => 'El servidor no ha podido despachar el correo automáticamente en este momento. Si lo deseas, puedes enviarnos tu consulta directamente por WhatsApp o correo.',
        'fb_wa' => 'Enviar por WhatsApp',
        'fb_mail' => 'Abrir correo',
        'home_url' => '/index.php',
    ],
    'en' => [
        'title' => 'Contact Request',
        'err_pre' => 'Check your details',
        'err_h2' => 'Could not <span>send</span>',
        'err_name' => 'Name is required.',
        'err_email' => 'Please enter a valid email address.',
        'err_date' => 'Event date is required.',
        'err_city' => 'City or venue is required.',
        'err_back' => 'Back to form',
        'ok_pre' => 'Message sent',
        'ok_h2' => 'Thank you, <span>%s</span>!',
        'ok_p' => 'We received your inquiry for <strong>%s</strong> in <strong>%s</strong>. We will get back to you as soon as possible.',
        'home' => 'Back to home',
        'wa' => 'Message on WhatsApp',
        'fb_pre' => 'Sending notice',
        'fb_h2' => 'Inquiry <span>noted</span>',
        'fb_p' => 'The server could not dispatch the email automatically right now. You can reach us directly via WhatsApp or email.',
        'fb_wa' => 'Send via WhatsApp',
        'fb_mail' => 'Open email',
        'home_url' => '/en/index.php',
    ],
    'ca' => [
        'title' => 'Sol·licitud de Contacte',
        'err_pre' => 'Revisa les dades',
        'err_h2' => 'No s\'ha pogut <span>enviar</span>',
        'err_name' => 'El nom és obligatori.',
        'err_email' => 'Introdueix un correu electrònic vàlid.',
        'err_date' => 'La data de l\'esdeveniment és obligatòria.',
        'err_city' => 'La ciutat o lloc és obligatori.',
        'err_back' => 'Tornar al formulari',
        'ok_pre' => 'Missatge enviat',
        'ok_h2' => 'Gràcies, <span>%s</span>!',
        'ok_p' => 'Hem rebut la teva consulta per al <strong>%s</strong> a <strong>%s</strong>. Et respondrem al més aviat possible.',
        'home' => 'Tornar a l\'inici',
        'wa' => 'Escriure per WhatsApp',
        'fb_pre' => 'Avís d\'enviament',
        'fb_h2' => 'Consulta <span>enregistrada</span>',
        'fb_p' => 'El servidor no ha pogut enviar el correu automàticament en aquest moment. Si vols, pots contactar-nos directament per WhatsApp o correu.',
        'fb_wa' => 'Enviar per WhatsApp',
        'fb_mail' => 'Obrir correu',
        'home_url' => '/ca/index.php',
    ],
];

$t = $copy[$lang_post];

$nombre    = clean_input($_POST['nombre'] ?? '');
$email_raw = clean_header($_POST['email'] ?? '');
$fecha     = clean_input($_POST['fecha'] ?? '');
$ciudad    = clean_input($_POST['ciudad'] ?? '');
$formacion = clean_input($_POST['formacion'] ?? '');
$mensaje   = clean_input($_POST['mensaje'] ?? '');

$errors = [];
if ($nombre === '') $errors[] = $t['err_name'];
if ($email_raw === '' || !filter_var($email_raw, FILTER_VALIDATE_EMAIL)) $errors[] = $t['err_email'];
if ($fecha === '') $errors[] = $t['err_date'];
if ($ciudad === '') $errors[] = $t['err_city'];

$mail_sent = false;
if (empty($errors)) {
    $subject = "Nueva consulta web [{$lang_post}] - {$site_name} ({$ciudad})";
    $body  = "Has recibido una nueva solicitud desde la web de {$site_name}:\n\n";
    $body .= "Idioma: {$lang_post}\n";
    $body .= "Nombre: {$nombre}\n";
    $body .= "Email: {$email_raw}\n";
    $body .= "Fecha del evento: {$fecha}\n";
    $body .= "Ciudad / Lugar: {$ciudad}\n";
    $body .= "Formación: {$formacion}\n";
    $body .= "--------------------------------------------------\n";
    $body .= "Mensaje:\n" . ($mensaje !== '' ? $mensaje : "(Sin mensaje adicional)") . "\n";

    $from_domain = "noreply@violinsaxfusion.com";
    $headers  = "From: {$site_name} <{$from_domain}>\r\n";
    $headers .= "Reply-To: {$nombre} <{$email_raw}>\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    $mail_sent = @mail($to_email, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
}

$lang = $lang_post;
$nav_file = $lang === 'es' ? 'navbar-es.html' : ($lang === 'en' ? 'navbar-en.html' : 'navbar-ca.html');
$foot_file = $lang === 'es' ? 'footer-es.html' : ($lang === 'en' ? 'footer-en.html' : 'footer-ca.html');
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/head.html"; ?>
    <title><?php echo $t['title']; ?> | <?php echo $site_name; ?></title>
    <meta name="robots" content="noindex, nofollow">
</head>
<body>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/{$nav_file}"; ?>

    <section class="section">
        <div class="container contact-wrapper" style="text-align: center;">
            <?php if (!empty($errors)): ?>
                <span class="pre-title"><?php echo $t['err_pre']; ?></span>
                <h2><?php echo $t['err_h2']; ?></h2>
                <ul style="list-style: none; margin: 20px 0; color: var(--text-muted);">
                    <?php foreach ($errors as $error): ?>
                        <li>• <?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="javascript:history.back()" class="btn-primary"><?php echo $t['err_back']; ?></a>

            <?php elseif ($mail_sent): ?>
                <span class="pre-title"><?php echo $t['ok_pre']; ?></span>
                <h2><?php printf($t['ok_h2'], $nombre); ?></h2>
                <p style="color: var(--text-muted); margin: 18px 0 28px;">
                    <?php printf($t['ok_p'], $fecha, $ciudad); ?>
                </p>
                <div class="hero-buttons" style="justify-content: center;">
                    <a href="<?php echo $t['home_url']; ?>" class="btn-primary"><?php echo $t['home']; ?></a>
                    <a href="<?php echo $wa_url; ?>" target="_blank" rel="noopener" class="btn-outline"><?php echo $t['wa']; ?></a>
                </div>

            <?php else: ?>
                <span class="pre-title"><?php echo $t['fb_pre']; ?></span>
                <h2><?php echo $t['fb_h2']; ?></h2>
                <p style="color: var(--text-muted); margin: 18px 0 28px;">
                    <?php echo $t['fb_p']; ?>
                </p>
                <div class="hero-buttons" style="justify-content: center;">
                    <a href="<?php echo $wa_url; ?>" target="_blank" rel="noopener" class="btn-primary"><?php echo $t['fb_wa']; ?></a>
                    <a href="<?php echo $mailto_url; ?>" class="btn-outline"><?php echo $t['fb_mail']; ?></a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/{$foot_file}"; ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/whatsapp-float.php"; ?>

</body>
</html>