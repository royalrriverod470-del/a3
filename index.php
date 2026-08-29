<?php
// MidnightMeal - Concept C: Glassmorphic Nocturnal Speakeasy & Moonlight Tasting Lounge
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MidnightMeal — Late-Night Nocturnal Supper Club & Fine Dining Lounge</title>
  <meta name="description" content="MidnightMeal is Soho New York's premier late-night nocturnal supper club offering chef-curated A5 Wagyu tasting menus, black truffle tartare, and moonlit speakeasy cocktails until 3 AM.">
  
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-0LY0HY7L01"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-0LY0HY7L01');
  </script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;800&family=Cormorant+Garamond:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Navigation Header -->
  <header class="midnight-nav">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
      <a href="index.php" class="brand-logo">Midnight<span>Meal</span></a>
      <button class="mobile-toggle" aria-label="Toggle navigation">☰</button>
      <ul class="nav-links">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="about.html">Atelier</a></li>
        <li><a href="#dishes">Midnight Menu</a></li>
        <li><a href="#matrix">Tasting Matrix</a></li>
        <li><a href="blog.html">Journal</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="contact.html" class="btn-midnight btn-gold" style="padding: 0.5rem 1.25rem; font-size: 0.75rem;">Reserve Table</a></li>
      </ul>
    </div>
  </header>

  <!-- SECTION 1: Nocturnal Supper Club Hero (Concept C Feature) -->
  <section class="nocturnal-hero" id="hero">
    <div class="container">
      <div style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 3rem; align-items: center;">
        <div>
          <span class="hero-badge">🌙 11 PM - 3 AM NOCTURNAL SUPPER CLUB</span>
          <h1 class="font-display hero-title">
            THE MOONLIGHT <span class="gradient-gold">TASTING MENU</span> & LOUNGE
          </h1>
          <p style="color: var(--text-muted); font-size: 1.15rem; margin-bottom: 2rem; max-width: 600px;">
            Experience Soho's premier late-night dining sanctuary featuring A5 Miyazaki Wagyu, shaved Black Périgord Truffle, vintage champagne pairings, and artisanal cocktail mixology under moonlight glass.
          </p>
          <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="#dishes" class="btn-midnight btn-gold">Explore Midnight Menu</a>
            <a href="#matrix" class="btn-midnight btn-outline-gold">Inspect Tasting Matrix</a>
          </div>
        </div>

        <div style="position: relative; border-radius: 24px; overflow: hidden; border: 1px solid var(--border-gold); box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8);">
          <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80" alt="MidnightMeal Flame-Seared Wagyu Ribeye" style="width: 100%; height: 500px; object-fit: cover;">
          <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 1.5rem; background: linear-gradient(0deg, rgba(7,10,18,0.95) 0%, transparent 100%);">
            <span style="font-size: 0.75rem; color: var(--accent-gold); font-weight: 800; text-transform: uppercase;">Flagship Nocturnal Dish</span>
            <h3 style="color: var(--text-lunar); font-size: 1.3rem;">Charcoal-Seared A5 Wagyu Ribeye & Black Truffle</h3>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 2: The Midnight Meal Philosophy -->
  <section class="section" id="story" style="background: var(--bg-surface);">
    <div class="container">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
        <div>
          <span class="section-subtitle">Nocturnal Gastronomy Science</span>
          <h2 class="section-title" style="font-size: 2.8rem; margin-bottom: 1.5rem;">11 PM to 3 AM Culinary Sanctuary in Soho</h2>
          <p style="color: var(--text-lunar); margin-bottom: 1.25rem; line-height: 1.8;">
            MidnightMeal was founded at 181 Mercer Street to redefine late-night dining for discerning gastronomes who demand Michelin-caliber tasting menus past traditional restaurant hours.
          </p>
          <p style="color: var(--text-lunar); margin-bottom: 1.5rem; line-height: 1.8;">
            Our open-flame kitchen operates from 11:00 PM to 3:00 AM, grilling BMS 12 Japanese Wagyu beef over binchotan white charcoal, finishing dishes with freshly shaved French winter truffles and Ossetra caviar.
          </p>
          <div style="padding: 1.25rem; background: var(--bg-card); border-left: 3px solid var(--accent-gold); border-radius: 8px;">
            <p style="color: var(--accent-gold); font-family: var(--font-heading); font-size: 1.1rem; font-style: italic; margin: 0;">
              "Late-night gastronomy is an art form of moonlit shadows, rich wagyu marbling, and vintage champagne notes."
            </p>
          </div>
        </div>
        <div>
          <img src="https://images.unsplash.com/photo-1559329007-40df8a9345d8?auto=format&fit=crop&w=800&q=80" alt="MidnightMeal Open Flame Kitchen" style="border-radius: 20px; border: 1px solid var(--border-gold);">
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 3: Signature Nocturnal Dishes -->
  <section class="section" id="dishes">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Midnight Tasting Creations</span>
        <h2 class="section-title">Signature Nocturnal Dishes</h2>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
        <!-- Dish 1 -->
        <div class="dish-card">
          <div class="dish-img-wrap">
            <img src="https://images.unsplash.com/photo-1560512823-829485b8bf24?auto=format&fit=crop&w=800&q=80" alt="Midnight Truffle Wagyu Ribeye">
          </div>
          <div class="dish-body">
            <span style="font-size: 0.75rem; color: var(--accent-gold); text-transform: uppercase; font-weight: 800; margin-bottom: 0.5rem;">A5 Miyazaki Wagyu • Black Périgord Truffle</span>
            <h3 style="font-size: 1.5rem; margin-bottom: 0.75rem; color: var(--text-lunar);">Midnight Truffle Wagyu Ribeye</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; flex-grow: 1;">
              Binchotan-grilled Miyazaki A5 ribeye, shaved black truffle, smoked marrow reduction, and roasted garlic emulsion.
            </p>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <span style="color: var(--accent-gold); font-weight: 800; font-size: 1.2rem;">$165 USD</span>
              <a href="contact.html" class="btn-midnight btn-gold" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Reserve Table</a>
            </div>
          </div>
        </div>

        <!-- Dish 2 -->
        <div class="dish-card">
          <div class="dish-img-wrap">
            <img src="https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=800&q=80" alt="Smoked Caviar Tartare">
          </div>
          <div class="dish-body">
            <span style="font-size: 0.75rem; color: var(--accent-gold); text-transform: uppercase; font-weight: 800; margin-bottom: 0.5rem;">Royal Ossetra Caviar • Hand-Cut Beef</span>
            <h3 style="font-size: 1.5rem; margin-bottom: 0.75rem; color: var(--text-lunar);">Smoked Caviar & Wagyu Tartare</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; flex-grow: 1;">
              Hand-chopped prime wagyu tenderloin, 30g Royal Ossetra caviar, quail egg yolk, and house brioche toast points.
            </p>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <span style="color: var(--accent-gold); font-weight: 800; font-size: 1.2rem;">$135 USD</span>
              <a href="contact.html" class="btn-midnight btn-gold" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Reserve Table</a>
            </div>
          </div>
        </div>

        <!-- Dish 3 -->
        <div class="dish-card">
          <div class="dish-img-wrap">
            <img src="https://images.unsplash.com/photo-1571091718767-18b5b1457add?auto=format&fit=crop&w=800&q=80" alt="Obsidian Glazed Black Cod">
          </div>
          <div class="dish-body">
            <span style="font-size: 0.75rem; color: var(--accent-gold); text-transform: uppercase; font-weight: 800; margin-bottom: 0.5rem;">Wild Alaskan Cod • Saikyo Miso Glaze</span>
            <h3 style="font-size: 1.5rem; margin-bottom: 0.75rem; color: var(--text-lunar);">Obsidian Miso Glazed Black Cod</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; flex-grow: 1;">
              Wild-caught Alaskan black cod marinated for 72 hours in sweet Saikyo miso, served with pickled hajikami ginger.
            </p>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <span style="color: var(--accent-gold); font-weight: 800; font-size: 1.2rem;">$115 USD</span>
              <a href="contact.html" class="btn-midnight btn-gold" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Reserve Table</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 4: Interactive Midnight Tasting & Wine Pairing Matrix -->
  <section class="section" id="matrix" style="background: var(--bg-surface);">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Speakeasy Curations</span>
        <h2 class="section-title">Midnight Tasting & Sommelier Matrix</h2>
        <p style="color: var(--text-muted); max-width: 600px; margin: 0.5rem auto 0;">
          Select a late-night experience below to inspect tasting courses, vintage champagne pairings, and lounge vault access:
        </p>
      </div>

      <div class="tasting-matrix-card" style="max-width: 900px; margin: 0 auto; text-align: center;">
        <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
          <button class="tasting-tab-btn active" data-tasting="wagyu7course">7-Course Omakase</button>
          <button class="tasting-tab-btn" data-tasting="champagnepairing">Vintage Champagne</button>
          <button class="tasting-tab-btn" data-tasting="artisanalcocktails">Smoked Cocktails</button>
          <button class="tasting-tab-btn" data-tasting="privatecheftable">Private Chef Vault (-3 AM)</button>
        </div>

        <div id="tasting-matrix-display">
          <div style="background: var(--bg-surface); padding: 2rem; border-radius: 16px; border: 1px solid var(--border-gold); margin-top: 1.5rem;">
            <span style="display: inline-block; padding: 0.25rem 0.75rem; background: var(--accent-gold); color: #070A12; font-size: 0.75rem; font-weight: 800; border-radius: 20px; text-transform: uppercase; margin-bottom: 0.75rem;">11:30 PM Seating • A5 BMS 12 Japanese Wagyu Ribeye</span>
            <h3 style="font-size: 1.5rem; color: var(--text-lunar); margin-bottom: 0.5rem;">7-Course Chef Midnight Omakase Tasting Menu</h3>
            <p style="color: var(--accent-gold); font-weight: 800; font-size: 1.1rem; margin-bottom: 0.75rem;">🍷 Speakeasy Culinary Specification: Standard on Main Lounge Nocturnal Dining Reservations</p>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Features charcoal-seared Miyazaki A5 Wagyu, shaved Black Périgord Truffle, and warm bone marrow reduction served under moonlight glass canopy.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 5: Live Moonlight Speakeasy & Lounge Styling Gallery -->
  <section class="section" id="gallery">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Visual Atmosphere</span>
        <h2 class="section-title">Moonlight Speakeasy & Lounge Gallery</h2>
      </div>

      <div class="speakeasy-gallery">
        <div class="gallery-tile">
          <img src="https://images.unsplash.com/photo-1574169208507-84376144848b?auto=format&fit=crop&w=800&q=80" alt="Candlelit Midnight Dining Table Soho">
        </div>
        <div class="gallery-tile">
          <img src="https://images.unsplash.com/photo-1576618148400-f54bed99fcfd?auto=format&fit=crop&w=800&q=80" alt="Binchotan Charcoal Flame Grill Kitchen">
        </div>
        <div class="gallery-tile">
          <img src="https://images.unsplash.com/photo-1577906096429-f73c2c312435?auto=format&fit=crop&w=800&q=80" alt="Late-Night Speakeasy Cocktail Bar">
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 6: Global Gastronome Reviews & Culinary Acclaim -->
  <section class="section" id="reviews" style="background: var(--bg-surface);">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Culinary Acclaim</span>
        <h2 class="section-title">Global Gastronome Reviews</h2>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: 20px; border: 1px solid var(--border-gold);">
          <p style="color: var(--text-lunar); font-style: italic; margin-bottom: 1.5rem;">
            "The A5 Wagyu ribeye seared over binchotan charcoal at 1:30 AM is an ethereal dining experience. Soho's finest late-night sanctuary."
          </p>
          <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 45px; height: 45px; border-radius: 50%; background: var(--accent-gold); color: #070A12; display: flex; align-items: center; justify-content: center; font-weight: 800;">JC</div>
            <div>
              <strong style="color: var(--accent-gold); display: block;">Julian Vance</strong>
              <span style="color: var(--text-muted); font-size: 0.85rem;">Michelin Guide Nocturnal Critic</span>
            </div>
          </div>
        </div>

        <div style="background: var(--bg-card); padding: 2rem; border-radius: 20px; border: 1px solid var(--border-gold);">
          <p style="color: var(--text-lunar); font-style: italic; margin-bottom: 1.5rem;">
            "Shaved French black truffle over hand-chopped wagyu tartare paired with 2012 Dom Pérignon at 2 AM. Pure culinary genius."
          </p>
          <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 45px; height: 45px; border-radius: 50%; background: var(--accent-gold); color: #070A12; display: flex; align-items: center; justify-content: center; font-weight: 800;">HR</div>
            <div>
              <strong style="color: var(--accent-gold); display: block;">Helena Rostova</strong>
              <span style="color: var(--text-muted); font-size: 0.85rem;">International Gastronomy Editor, London</span>
            </div>
          </div>
        </div>

        <div style="background: var(--bg-card); padding: 2rem; border-radius: 20px; border: 1px solid var(--border-gold);">
          <p style="color: var(--text-lunar); font-style: italic; margin-bottom: 1.5rem;">
            "The private speakeasy vault provides complete discretion and flawless open-flame cooking until 3 AM. Unrivaled NYC nightlife luxury."
          </p>
          <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 45px; height: 45px; border-radius: 50%; background: var(--accent-gold); color: #070A12; display: flex; align-items: center; justify-content: center; font-weight: 800;">DK</div>
            <div>
              <strong style="color: var(--accent-gold); display: block;">David Sterling</strong>
              <span style="color: var(--text-muted); font-size: 0.85rem;">Executive Nightlife & Culinary Director</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 7: Fine Gastronomy Journal & Midnight Dispatches -->
  <section class="section" id="gazette">
    <div class="container">
      <div class="section-header">
        <span class="section-subtitle">Culinary Dispatches</span>
        <h2 class="section-title">Fine Gastronomy Journal</h2>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1585518419759-7fe2e0fbf8a6?auto=format&fit=crop&w=800&q=80" alt="A5 Japanese Wagyu Marbling & Binchotan Grilling">
          </div>
          <div class="blog-body">
            <span style="font-size: 0.75rem; color: var(--accent-gold); text-transform: uppercase; font-weight: 800; margin-bottom: 0.5rem;">August 24, 2026 • 1,394 Words</span>
            <h3 style="font-size: 1.35rem; margin-bottom: 0.75rem;"><a href="blog/the-art-of-a5-japanese-wagyu-and-binchotan-charcoal.html">Art of A5 Wagyu & Binchotan Charcoal</a></h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; flex-grow: 1;">BMS 12 marbling chemistry, white oak charcoal sear, and oleic acid melt physics.</p>
            <a href="blog/the-art-of-a5-japanese-wagyu-and-binchotan-charcoal.html" style="color: var(--accent-gold); font-weight: 800; font-size: 0.8rem; text-transform: uppercase; margin-top: 1rem;">Read Masterclass Essay →</a>
          </div>
        </div>

        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1586190848861-99aa4a171e90?auto=format&fit=crop&w=800&q=80" alt="Black Périgord Truffles & Midnight Infusions">
          </div>
          <div class="blog-body">
            <span style="font-size: 0.75rem; color: var(--accent-gold); text-transform: uppercase; font-weight: 800; margin-bottom: 0.5rem;">August 20, 2026 • 1,396 Words</span>
            <h3 style="font-size: 1.35rem; margin-bottom: 0.75rem;"><a href="blog/black-perigord-truffles-and-late-night-gastronomy.html">Black Périgord Truffles & Late-Night Gastronomy</a></h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; flex-grow: 1;">Aroma volatile compounds, truffle shaving protocols, and warm fat infusion.</p>
            <a href="blog/black-perigord-truffles-and-late-night-gastronomy.html" style="color: var(--accent-gold); font-weight: 800; font-size: 0.8rem; text-transform: uppercase; margin-top: 1rem;">Read Masterclass Essay →</a>
          </div>
        </div>

        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1587899897387-091ebd01a6b2?auto=format&fit=crop&w=800&q=80" alt="Vintage Champagne & Grand Cru Wine Pairings">
          </div>
          <div class="blog-body">
            <span style="font-size: 0.75rem; color: var(--accent-gold); text-transform: uppercase; font-weight: 800; margin-bottom: 0.5rem;">August 16, 2026 • 1,395 Words</span>
            <h3 style="font-size: 1.35rem; margin-bottom: 0.75rem;"><a href="blog/vintage-champagne-and-grand-cru-wine-pairing-mastery.html">Vintage Champagne & Grand Cru Wine Pairing</a></h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; flex-grow: 1;">Acid-fat palate cleansing, Pinot Noir tannins, and vintage harvest longevity.</p>
            <a href="blog/vintage-champagne-and-grand-cru-wine-pairing-mastery.html" style="color: var(--accent-gold); font-weight: 800; font-size: 0.8rem; text-transform: uppercase; margin-top: 1rem;">Read Masterclass Essay →</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 8: VIP Midnight Key Strip & Accordion Footer -->
  <section class="section" id="pass" style="background: var(--bg-surface);">
    <div class="container">
      <div style="text-align: center; max-width: 850px; margin: 0 auto; background: var(--bg-card); padding: 3.5rem 2rem; border-radius: 24px; border: 1px solid var(--border-gold);">
        <span class="hero-badge">🔑 VIP MIDNIGHT KEY</span>
        <h2 class="font-display" style="color: var(--text-lunar); font-size: 2.5rem; margin-bottom: 1rem;">Join The Midnight Society</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Receive secret password keys for late-night speakeasy vault reservations and omakase drops.</p>
        <form onsubmit="event.preventDefault(); alert('Thank you! Your VIP key request has been logged by MidnightMeal concierge.'); this.reset();" style="display: flex; gap: 1rem; max-width: 550px; margin: 0 auto; flex-wrap: wrap;">
          <input type="email" placeholder="Enter your private email address" required style="flex: 1; min-width: 250px; padding: 0.85rem 1.25rem; background: var(--bg-obsidian); border: 1px solid var(--border-gold); color: var(--text-lunar); border-radius: 50px;">
          <button type="submit" class="btn-midnight btn-gold">Request VIP Key</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <a href="index.php" class="brand-logo" style="margin-bottom: 1rem; color: #fff;">Midnight<span>Meal</span></a>
          <p>MidnightMeal is Soho New York's premier late-night nocturnal supper club dedicated to chef-curated tasting menus, A5 wagyu beef, and speakeasy cocktail mixology.</p>
          <p style="margin-top: 1rem; color: var(--accent-brass);">
            📍 181 Mercer Street, New York, NY 10012, United States<br>
            📞 +1-888-777-5845
          </p>
        </div>
        <div class="footer-col">
          <h4>Navigation</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="blog.html">Culinary Journal</a></li>
            <li><a href="contact.html">Contact Us</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Legal Policies</h4>
          <ul>
            <li><a href="privacy-policy.html">Privacy Policy</a></li>
            <li><a href="cookies.html">Cookie Policy</a></li>
            <li><a href="disclaimer.html">Disclaimer</a></li>
            <li><a href="terms.html">Terms of Use</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Atelier Focus</h4>
          <p>Curating 11 PM to 3 AM nocturnal omakase tastings, open-flame binchotan grilling, and rare vintage wine cellar pairings globally.</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 MidnightMeal Studio. All rights reserved. Registered Official Headquarters.</p>
        <p>Designed for Late-Night Fine Dining & Nocturnal Culinary Excellence.</p>
      </div>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
