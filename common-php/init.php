<?php
// Idioma per defecte: castellà ('es')
if (!isset($lang)) {
    $lang = 'es';
}

// Dades de contacte (edita-les aquí)
$phone_whatsapp = '34625171701'; // Sense el '+' ni espais
$email_contact  = 'info@violinsaxfusion.com';

switch ($lang) {
    case 'en':
        $wa_text = "Hi! I saw the Violin & Sax Fusion website and I'd like to check availability and rates for an event.\n📅 Date: \n📍 Location: \n🎉 Event type: \n🎻 Format (Duo, Violin, Sax, DJ+Sax/Violin): ";
        $mail_subject = "Booking inquiry - Violin & Sax Fusion";
        break;
    case 'ca':
        $wa_text = "Hola! He vist la web de Violin & Sax Fusion i m'agradaria consultar disponibilitat i pressupost per a un esdeveniment.\n📅 Data: \n📍 Lloc: \n🎉 Tipus d'esdeveniment: \n🎻 Formació (Duo, Violí, Saxo, DJ+Saxo/Violí): ";
        $mail_subject = "Consulta de disponibilitat - Violin & Sax Fusion";
        break;
    default: // 'es'
        $wa_text = "¡Hola! He visto la web de Violin & Sax Fusion y me gustaría consultar disponibilidad y presupuesto para un evento.\n📅 Fecha: \n📍 Lugar / Población: \n🎉 Tipo de evento: \n🎻 Formación (Dúo, Violín, Saxo, DJ+Saxo/Violín): ";
        $mail_subject = "Consulta de disponibilidad - Violin & Sax Fusion";
        break;
}

$wa_url     = "https://wa.me/{$phone_whatsapp}?text=" . rawurlencode($wa_text);
$mailto_url = "mailto:{$email_contact}?subject=" . rawurlencode($mail_subject);
?>