<?php $lang = 'es'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "common-php/head.html"; ?>
    <title>Contacto y Reservas | Violin &amp; Sax Fusion</title>
    <meta name="description" content="Consulta disponibilidad y pide presupuesto para tu boda, terraza, fiesta privada o evento corporativo con Violin &amp; Sax Fusion en Barcelona, Sitges, Girona, Tarragona y Madrid.">
    <link rel="canonical" href="https://www.violinsax.com/contacto.php">
    <link rel="alternate" hreflang="es" href="https://www.violinsax.com/contacto.php" />
    <link rel="alternate" hreflang="ca" href="https://www.violinsax.com/ca/contacto.php" />
    <link rel="alternate" hreflang="en" href="https://www.violinsax.com/en/contacto.php" />
</head>
<body>

    <!-- NAVBAR-->
    <?php include "common-php/navbar/es.html"; ?>
    <!-- /NAVBAR-->

    <!-- /CONTACT FORM -->
    <?php include "common-php/contact-form/es.html"; ?>
    <!-- /CONTACT FORM -->

    <section class="section">
        <div class="container">
            <div class="grid-3">
                <div class="service-box">
                    <i class="fab fa-whatsapp"></i>
                    <h3>WhatsApp Directo</h3>
                    <p>Respuesta rápida para dudas concretas y comprobación inmediata de fecha.</p>
                    <a href="<?php echo $wa_url; ?>" target="_blank" rel="noopener" class="card-link">Abrir chat &rarr;</a>
                </div>
                <div class="service-box">
                    <i class="fas fa-envelope"></i>
                    <h3>Correo Electrónico</h3>
                    <p>Envíanos el dossier, horarios o necesidades técnicas de tu evento.</p>
                    <a href="<?php echo $mailto_url; ?>" class="card-link">info@violinsaxfusion.com &rarr;</a>
                </div>
                <div class="service-box">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Zonas de Actuación</h3>
                    <p>Barcelona, Sitges, Girona y Costa Brava, Tarragona y Madrid. Equipo de sonido propio y autónomo.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <?php include "common-php/footer/es.html"; ?>
    <!-- /FOOTER -->

    <?php include "common-php/whatsapp-float.php"; ?>

</body>
</html>