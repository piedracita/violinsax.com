<?php $lang = 'en'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/head.html"; ?>
    <title>Violin &amp; Sax Fusion | Violin &amp; Saxophone Duo for Weddings &amp; Events</title>
    <meta name="description" content="Book Violin &amp; Sax Fusion (Diana and Arnald SAXONARA) for live duo performances, solo violinist, solo saxophonist, or DJ with sax/violin across Barcelona, Sitges, Girona, Tarragona, and Madrid.">
    <link rel="canonical" href="https://www.violinsax.com/en/">
    <link rel="alternate" hreflang="es" href="https://www.violinsax.com/" />
    <link rel="alternate" hreflang="ca" href="https://www.violinsax.com/ca/" />
    <link rel="alternate" hreflang="en" href="https://www.violinsax.com/en/" />
</head>
<body>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/navbar-en.html"; ?>

    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <span class="pre-title">Diana (Violin) &amp; Arnald SAXONARA (Sax)</span>
            <h1>Violin &amp; Sax <span>Fusion</span></h1>
            <p class="hero-subtitle">Sophisticated, high-energy live music for weddings, terraces, private parties, and corporate events in Barcelona, Sitges, Girona, Tarragona, and Madrid.</p>
            <div class="hero-buttons">
                <a href="#contacto" class="btn-primary">Check Availability</a>
                <a href="#videos" class="btn-outline">Watch Videos</a>
            </div>
        </div>
    </section>

    <section id="formaciones" class="section bg-dark-alt">
        <div class="container">
            <div class="section-header">
                <span class="pre-title">Tailored to your event</span>
                <h2>Our <span>Lineups</span></h2>
                <p>Book the full duo or choose the solo or DJ pairing that fits the pace of your celebration.</p>
            </div>

            <div class="grid-4">
                <article class="card" id="duo">
                    <div class="card-icon"><i class="fas fa-music"></i></div>
                    <h3>Violin &amp; Sax Duo</h3>
                    <p>Melodic violin elegance paired with live saxophone energy. Ideal for cocktail hours, sunset sets, and parties.</p>
                    <a href="#contacto" class="card-link">Book Duo &rarr;</a>
                </article>

                <article class="card">
                    <div class="card-icon"><i class="fas fa-heart"></i></div>
                    <h3>Solo Violinist (Diana)</h3>
                    <p>Classical and electric violin for romantic ceremonies, bridal entrances, intimate dinners, and emotional moments.</p>
                    <a href=" /en/wedding-violin.php" class="card-link">Learn more &rarr;</a>
                </article>

                <article class="card">
                    <div class="card-icon"><i class="fas fa-compact-disc"></i></div>
                    <h3>Saxophonist (Arnald SAXONARA)</h3>
                    <p>From refined jazz for receptions to commercial house and current hits to pack the dance floor.</p>
                    <a href=" /en/saxophonist-events.php" class="card-link">Learn more &rarr;</a>
                </article>

                <article class="card">
                    <div class="card-icon"><i class="fas fa-headphones"></i></div>
                    <h3>DJ + Violin / DJ + Sax</h3>
                    <p>High-impact live show alongside DJs for private villa parties, weddings, and beach clubs.</p>
                    <a href=" /en/dj-sax-violin.php" class="card-link">Learn more &rarr;</a>
                </article>
            </div>
        </div>
    </section>

    <section id="servicios" class="section">
        <div class="container">
            <div class="section-header">
                <span class="pre-title">Experiences</span>
                <h2>Event <span>Services</span></h2>
            </div>

            <div class="grid-3">
                <div class="service-box">
                    <i class="fas fa-ring"></i>
                    <h3>Weddings &amp; Ceremonies</h3>
                    <p>Custom musical direction for ceremony, cocktail hour, dinner, and evening party with a tailored repertoire.</p>
                </div>
                <div class="service-box">
                    <i class="fas fa-sun"></i>
                    <h3>Terraces &amp; Rooftops</h3>
                    <p>Chill-out, deep house, and acoustic pop vibes for luxury hotels, beach clubs, and sunsets.</p>
                </div>
                <div class="service-box">
                    <i class="fas fa-briefcase"></i>
                    <h3>Corporate Events</h3>
                    <p>Conferences, gala dinners, brand launches, and networking with compact, self-contained sound gear.</p>
                </div>
                <div class="service-box">
                    <i class="fas fa-glass-cheers"></i>
                    <h3>Private Parties</h3>
                    <p>Birthdays, anniversaries, and destination celebrations in villas across Sitges, Costa Brava, and beyond.</p>
                </div>
                <div class="service-box">
                    <i class="fas fa-wine-glass-alt"></i>
                    <h3>Jazz Events (Sax)</h3>
                    <p>Jazz standards, bossa nova, and soul played by Arnald SAXONARA for an upscale setting.</p>
                </div>
                <div class="service-box">
                    <i class="fas fa-feather-alt"></i>
                    <h3>Romantic (Violin)</h3>
                    <p>Soundtracks, instrumental pop, and timeless classics with Diana's expressive violin sound.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- VIDEOS MAIN -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/videos/main-en.html"; ?>
    <!-- /VIDEOS MAIN -->

    <!-- GALLERIES MAIN -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/galleries/main-en.html"; ?>
    <!-- /GALLERIES MAIN -->

    <!-- ABOUT -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/about/en.html"; ?>
    <!-- /ABOUT -->



    <section id="contacto" class="section">
        <div class="container contact-wrapper">
            <div class="section-header">
                <span class="pre-title">Contact</span>
                <h2>Book Your <span>Date</span></h2>
                <p>Share your event details and we will send a tailored quote with no obligation.</p>
            </div>

            <form action="/enviar.php" method="POST" class="contact-form">
                <input type="hidden" name="lang" value="en">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Name *</label>
                        <input type="text" id="nombre" name="nombre" required placeholder="Your name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required placeholder="you@email.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="fecha">Event date *</label>
                        <input type="date" id="fecha" name="fecha" required>
                    </div>
                    <div class="form-group">
                        <label for="ciudad">City / Venue *</label>
                        <input type="text" id="ciudad" name="ciudad" required placeholder="e.g. Barcelona, Sitges, Girona...">
                    </div>
                </div>

                <div class="form-group">
                    <label for="formacion">Preferred lineup</label>
                    <select id="formacion" name="formacion">
                        <option value="Duo Violin & Sax">Violin &amp; Sax Duo</option>
                        <option value="Solo Violin">Solo Violinist (Diana)</option>
                        <option value="Solo Saxo">Solo Saxophonist (Arnald SAXONARA)</option>
                        <option value="DJ + Saxo">DJ + Sax</option>
                        <option value="DJ + Violin">DJ + Violin</option>
                        <option value="Asesoramiento">Not sure yet, recommend an option</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="mensaje">Tell us more details</label>
                    <textarea id="mensaje" name="mensaje" rows="4" placeholder="Event type, approximate timing, musical style..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Send Inquiry</button>
                    <p class="alt-contact">Or write directly to <a href="<?php echo $mailto_url; ?>">info@violinsax.com</a></p>
                </div>
            </form>
        </div>
    </section>

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/footer-en.html"; ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/common-php/whatsapp-float.php"; ?>

</body>
</html>