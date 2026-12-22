<?php $lang = 'en'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/head.html"; ?>
    <title>Contact &amp; Bookings | Violin &amp; Sax Fusion</title>
    <meta name="description" content="Check availability and request a custom quote for your wedding, terrace, private party, or corporate event with Violin &amp; Sax Fusion in Barcelona, Sitges, Girona, Tarragona, and Madrid.">
    <link rel="canonical" href="https://www.violinsax.com/en/contacto.php">
    <link rel="alternate" hreflang="es" href="https://www.violinsax.com/contacto.php" />
    <link rel="alternate" hreflang="ca" href="https://www.violinsax.com/ca/contacto.php" />
    <link rel="alternate" hreflang="en" href="https://www.violinsax.com/en/contacto.php" />
</head>
<body>

    <!-- NAVBAR-->
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/navbar/en.html"; ?>
    <!-- /NAVBAR-->

    <!-- CONTACT FORM -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/contact-form/en.html"; ?>
    <!-- /CONTACT FORM -->

    <section class="section">
        <div class="container">
            <div class="grid-3">
                <div class="service-box">
                    <i class="fab fa-whatsapp"></i>
                    <h3>Direct WhatsApp</h3>
                    <p>Fast reply for quick questions and immediate date availability checks.</p>
                    <a href="<?php echo $wa_url; ?>" target="_blank" rel="noopener" class="card-link">Open chat &rarr;</a>
                </div>
                <div class="service-box">
                    <i class="fas fa-envelope"></i>
                    <h3>Email</h3>
                    <p>Send us your schedule, event brief, or technical requirements.</p>
                    <a href="<?php echo $mailto_url; ?>" class="card-link">info@violinsaxfusion.com &rarr;</a>
                </div>
                <div class="service-box">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Service Areas</h3>
                    <p>Barcelona, Sitges, Girona &amp; Costa Brava, Tarragona, and Madrid. Self-contained sound equipment included.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/footer/en.html"; ?>
    <!-- /FOOTER -->
     
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/whatsapp-float.php"; ?>

</body>
</html>