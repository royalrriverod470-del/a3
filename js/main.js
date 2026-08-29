/* MidnightMeal - Concept C Interactive JavaScript */
document.addEventListener('DOMContentLoaded', () => {
  // Mobile Navigation Toggle
  const mobileToggle = document.querySelector('.mobile-toggle');
  const navLinks = document.querySelector('.nav-links');

  if (mobileToggle && navLinks) {
    mobileToggle.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
  }

  // Navbar Scroll Effect
  const navbar = document.querySelector('.midnight-nav');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      navbar?.classList.add('scrolled');
    } else {
      navbar?.classList.remove('scrolled');
    }
  });

  // Active Link Tracking
  const currentPath = window.location.pathname.split('/').pop() || 'index.php';
  const navAnchors = document.querySelectorAll('.nav-links a');
  
  navAnchors.forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPath || (currentPath === '' && href === 'index.php')) {
      link.classList.add('active');
    } else {
      link.classList.remove('active');
    }
  });

  // Interactive Midnight Tasting & Wine Pairing Matrix (Concept C Feature)
  const tastingBtns = document.querySelectorAll('.tasting-tab-btn');
  const tastingDisplay = document.getElementById('tasting-matrix-display');

  const tastingData = {
    "wagyu7course": {
      "name": "7-Course Chef Midnight Omakase Tasting Menu",
      "metric": "11:30 PM Seating • A5 BMS 12 Japanese Wagyu Ribeye",
      "notes": "Features charcoal-seared Miyazaki A5 Wagyu, shaved Black Périgord Truffle, and warm bone marrow reduction served under moonlight glass canopy.",
      "ideal": "Standard on Main Lounge Nocturnal Dining Reservations"
    },
    "champagnepairing": {
      "name": "Vintage Champagne & Grand Cru Sommelier Pairing",
      "metric": "Dom Pérignon 2012 • Krug Grande Cuvée Vintage Selection",
      "notes": "Rare vintage champagnes and aged Bordeaux vintages hand-selected by our Sommelier to elevate rich late-night caviar and wagyu flavors.",
      "ideal": "Curated Vintage Pairing for Executive Night Tastings"
    },
    "artisanalcocktails": {
      "name": "Smoked Moonlight Bourbon & Truffle Infused Cocktails",
      "metric": "23-Karat Gold Leaf • Smoked Hickory & Black Truffle Bitters",
      "notes": "Craft cocktails hand-stirred at our moonlit speakeasy bar using single-barrel Kentucky bourbons, botanical gins, and artisanal infusions.",
      "ideal": "Late-Night Lounge Speakeasy Cocktail Experience"
    },
    "privatecheftable": {
      "name": "Exclusive Chef Table & Private Speakeasy Vault (Until 3 AM)",
      "metric": "Up to 12 Guests • Custom Nocturnal Tasting Menu",
      "notes": "Private dining behind heavy velvet curtains with direct open-flame kitchen views and dedicated sommelier concierge service until 3:00 AM.",
      "ideal": "Private Corporate & Celebrity Midnight Celebrations"
    }
  };

  if (tastingBtns.length > 0 && tastingDisplay) {
    tastingBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        tastingBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        const key = this.getAttribute('data-tasting');
        const data = tastingData[key] || tastingData["wagyu7course"];

        tastingDisplay.innerHTML = `
          <div style="background: var(--bg-surface); padding: 2rem; border-radius: 16px; border: 1px solid var(--border-gold); margin-top: 1.5rem;">
            <span style="display: inline-block; padding: 0.25rem 0.75rem; background: var(--accent-gold); color: #070A12; font-size: 0.75rem; font-weight: 800; border-radius: 20px; text-transform: uppercase; margin-bottom: 0.75rem;">${data.metric}</span>
            <h3 style="font-size: 1.5rem; color: var(--text-lunar); margin-bottom: 0.5rem;">${data.name}</h3>
            <p style="color: var(--accent-gold); font-weight: 800; font-size: 1.1rem; margin-bottom: 0.75rem;">🍷 Speakeasy Culinary Specification: ${data.ideal}</p>
            <p style="color: var(--text-muted); font-size: 0.95rem;">${data.notes}</p>
          </div>
        `;
      });
    });
  }
});
