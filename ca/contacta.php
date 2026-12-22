<?php $lang = 'ca'; ?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/head.html"; ?>
    <title>Contacte i Reserves | Violin &amp; Sax Fusion</title>
    <meta name="description" content="Consulta disponibilitat i demana pressupost per a la teva boda, terrassa, festa privada o esdeveniment corporatiu amb Violin &amp; Sax Fusion a Barcelona, Sitges, Girona, Tarragona i Madrid.">
    <link rel="canonical" href="https://www.violinsax.com/ca/contacto.php">
    <link rel="alternate" hreflang="es" href="https://www.violinsax.com/contacto.php" />
    <link rel="alternate" hreflang="ca" href="https://www.violinsax.com/ca/contacto.php" />
    <link rel="alternate" hreflang="en" href="https://www.violinsax.com/en/contacto.php" />
</head>
<body>

    <!-- NAVBAR-->
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/navbar/ca.html"; ?>
    <!-- /NAVBAR-->
    
    <!-- CONTACT FORM -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/contact-form/ca.html"; ?>
    <!-- /CONTACT FORM -->

    <section class="section">
        <div class="container">
            <div class="grid-3">
                <div class="service-box">
                    <i class="fab fa-whatsapp"></i>
                    <h3>WhatsApp Directe</h3>
                    <p>Resposta ràpida per a dubtes concrets i comprovació immediata de data.</p>
                    <a href="<?php echo $wa_url; ?>" target="_blank" rel="noopener" class="card-link">Obrir xat &rarr;</a>
                </div>
                <div class="service-box">
                    <i class="fas fa-envelope"></i>
                    <h3>Correu Electrònic</h3>
                    <p>Envia'ns el dossier, horaris o necessitats tècniques del teu esdeveniment.</p>
                    <a href="<?php echo $mailto_url; ?>" class="card-link">info@violinsaxfusion.com &rarr;</a>
                </div>
                <div class="service-box">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Zones d'Actuació</h3>
                    <p>Barcelona, Sitges, Girona i Costa Brava, Tarragona i Madrid. Equip de so propi i autònom.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/footer/ca.html"; ?>
    <!-- /FOOTER -->

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/whatsapp-float.php"; ?>

</body>
</html>