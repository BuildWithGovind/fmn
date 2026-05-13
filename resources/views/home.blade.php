<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Testsupp · Buy Credits</title>
  <!-- Google Fonts for clean typography (Inter) -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(145deg, #f6f9fc 0%, #eef2f5 100%);
      font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, sans-serif;
      color: #1a2c3e;
      line-height: 1.4;
      padding: 2rem 1.5rem;
      min-height: 100vh;
    }

    /* main container – mimics the elegant card style of the reference */
    .credits-container {
      max-width: 1280px;
      margin: 0 auto;
      background: rgba(255,255,255,0.6);
      backdrop-filter: blur(2px);
      border-radius: 3rem;
      padding: 2rem 1.8rem 2.5rem 1.8rem;
      box-shadow: 0 25px 45px -12px rgba(0,0,0,0.12), 0 2px 6px rgba(0,0,0,0.02);
    }

    /* header area */
    .credits-header {
      text-align: center;
      margin-bottom: 3rem;
    }

    .credits-header h1 {
      font-size: 2.6rem;
      font-weight: 700;
      background: linear-gradient(135deg, #1f3b4c, #2b5c74);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      letter-spacing: -0.01em;
      margin-bottom: 0.5rem;
    }

    .credits-header .tagline {
      font-size: 1.1rem;
      color: #4a6272;
      font-weight: 500;
      border-bottom: 2px solid #cbdde6;
      display: inline-block;
      padding-bottom: 0.25rem;
    }

    /* price grid – responsive cards */
    .packages-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 1.8rem;
      margin: 2rem 0 2.5rem 0;
    }

    /* individual credit card */
    .credit-card {
      background: white;
      border-radius: 2rem;
      padding: 1.6rem 1.2rem 1.8rem 1.2rem;
      flex: 1 1 220px;
      min-width: 190px;
      transition: all 0.25s ease;
      cursor: pointer;
      border: 2px solid transparent;
      box-shadow: 0 12px 22px -10px rgba(0, 0, 0, 0.08);
      position: relative;
      text-align: center;
      backdrop-filter: blur(2px);
    }

    .credit-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 28px -12px rgba(0, 0, 0, 0.18);
      border-color: #cbe4f0;
    }

    /* selected state (active) */
    .credit-card.selected {
      border: 2px solid #1f8a4c;
      background: #fefef9;
      box-shadow: 0 20px 28px -12px rgba(31, 138, 76, 0.25);
      position: relative;
    }

    .credit-card.selected::after {
      content: "✓";
      position: absolute;
      top: 16px;
      right: 18px;
      font-size: 1.3rem;
      font-weight: 800;
      color: #1f8a4c;
      background: #e0f5e9;
      width: 28px;
      height: 28px;
      border-radius: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* badge "popular" & "best offer" */
    .badge {
      position: absolute;
      top: -12px;
      left: 50%;
      transform: translateX(-50%);
      background: #ffb347;
      background: linear-gradient(105deg, #ffaa33, #ff8c1a);
      color: white;
      font-size: 0.7rem;
      font-weight: 700;
      padding: 0.3rem 0.9rem;
      border-radius: 40px;
      letter-spacing: 0.3px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      white-space: nowrap;
    }

    .badge.best-offer {
      background: linear-gradient(105deg, #1f8a4c, #0f6a38);
    }

    /* credit amount */
    .credit-amount {
      font-size: 2.7rem;
      font-weight: 800;
      color: #1e2f3c;
      margin: 1rem 0 0.2rem;
      letter-spacing: -1px;
    }

    .credit-amount span {
      font-size: 1rem;
      font-weight: 500;
      letter-spacing: 0;
    }

    .test-hint {
      font-size: 0.85rem;
      background: #f0f4f7;
      display: inline-block;
      padding: 0.2rem 0.8rem;
      border-radius: 40px;
      color: #3e6b81;
      font-weight: 500;
      margin: 0.5rem 0 0.7rem;
    }

    /* price row */
    .price-row {
      margin: 0.75rem 0 0.5rem;
      display: flex;
      align-items: baseline;
      justify-content: center;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    .old-price {
      font-size: 0.9rem;
      color: #8ba0ae;
      text-decoration: line-through;
      font-weight: 500;
    }

    .new-price {
      font-size: 2rem;
      font-weight: 800;
      color: #1d6f3c;
    }

    .new-price small {
      font-size: 0.9rem;
      font-weight: 500;
    }

    .discount-badge {
      background: #eef3ec;
      border-radius: 30px;
      padding: 0.2rem 0.6rem;
      font-size: 0.75rem;
      font-weight: 700;
      color: #1f8a4c;
      display: inline-block;
      margin-top: 0.2rem;
    }

    /* plain price for no discount packages */
    .plain-price {
      font-size: 2rem;
      font-weight: 800;
      color: #2c5a73;
      margin: 0.5rem 0;
    }

    hr {
      margin: 1rem 0 0.5rem;
      border: none;
      border-top: 1px solid #e2edf2;
    }

    /* SELECTION FOOTER + STRIPE */
    .selection-panel {
      background: #ffffffdd;
      backdrop-filter: blur(8px);
      border-radius: 2rem;
      padding: 1.5rem 2rem;
      margin-top: 1rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 1.2rem;
      border: 1px solid rgba(203, 222, 230, 0.7);
    }

    .selected-info {
      display: flex;
      align-items: baseline;
      gap: 0.8rem;
      flex-wrap: wrap;
      font-weight: 500;
    }

    .selected-badge {
      background: #eaf6ef;
      padding: 0.4rem 1rem;
      border-radius: 60px;
      font-size: 0.85rem;
      color: #116b3a;
    }

    .price-total {
      font-size: 1.8rem;
      font-weight: 800;
      color: #1e3b2c;
    }

    .secure-payment {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      background: #f3f8fb;
      padding: 0.6rem 1.2rem;
      border-radius: 60px;
      font-size: 0.85rem;
      font-weight: 500;
      color: #2c5a6e;
    }

    .secure-payment svg {
      width: 20px;
      height: 20px;
    }

    .checkout-btn {
      background: #1f8a4c;
      border: none;
      padding: 0.9rem 2rem;
      border-radius: 3rem;
      font-weight: 700;
      font-size: 1rem;
      color: white;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      cursor: pointer;
      transition: 0.2s;
      box-shadow: 0 6px 14px rgba(31,138,76,0.3);
      font-family: inherit;
    }

    .checkout-btn:hover {
      background: #0f6f3e;
      transform: scale(0.98);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .checkout-btn:active {
      transform: scale(0.96);
    }

    /* cookie consent bar (exactly as described in the original site) */
    .cookie-consent {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: #1e2f3cee;
      backdrop-filter: blur(12px);
      color: white;
      padding: 1rem 2rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      z-index: 1000;
      font-size: 0.85rem;
      border-top: 1px solid #ffffff30;
      font-weight: 400;
    }

    .cookie-text {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    .cookie-link {
      color: #b9e0d0;
      text-decoration: underline;
      cursor: pointer;
      font-weight: 500;
    }

    .cookie-buttons {
      display: flex;
      gap: 0.8rem;
    }

    .cookie-btn {
      background: #ffffff20;
      border: none;
      padding: 0.4rem 1rem;
      border-radius: 50px;
      color: white;
      font-weight: 500;
      cursor: pointer;
      transition: 0.2s;
      font-family: inherit;
    }

    .cookie-btn.accept {
      background: #1f8a4c;
    }

    .cookie-btn:hover {
      background: #2c6e5c;
    }

    /* responsive */
    @media (max-width: 720px) {
      body {
        padding: 1rem;
      }
      .credits-container {
        padding: 1.5rem;
      }
      .packages-grid {
        gap: 1rem;
      }
      .credit-card {
        min-width: 160px;
        padding: 1.2rem 0.8rem;
      }
      .selection-panel {
        flex-direction: column;
        align-items: stretch;
        text-align: center;
      }
      .checkout-btn {
        justify-content: center;
      }
      .cookie-consent {
        flex-direction: column;
        align-items: stretch;
        text-align: center;
      }
    }

    @media (max-width: 500px) {
      .credit-amount {
        font-size: 2rem;
      }
      .new-price {
        font-size: 1.6rem;
      }
    }

    /* tooltip / micro */
    .credit-card input[type="radio"] {
      display: none;
    }

    footer {
      text-align: center;
      margin-top: 2rem;
      font-size: 0.7rem;
      color: #7c97a8;
    }
  </style>
</head>
<body>

<div class="credits-container">
  <div class="credits-header">
    <h1>Buy Credits</h1>
    <div class="tagline">Choose the package that best suits your needs</div>
  </div>

  <!-- Credit packages grid - fully interactive UI -->
  <div class="packages-grid" id="packagesGrid">
    <!-- Package 50 credits (no discount? on original it's 0.50€ and -10%? Actually original shows 0.50€ and -10%? Wait re-check: original line: "50 Credits ~5 tests 0.50€ -10%"? 
    The content: "50 Credits ~5 tests 0.50€ -10%" -> actually design shows 0.50€ with strike? Actually reference UI: It says 0.50€ and then below -10%? But better to map faithfully: original has 0.50€ without discount? but in the screenshot visual: "0.50€ -10%" means original price 0.55? But we can show 0.50€ as final price, 10% off from 0.56€. I'll implement matching interactive and genuine design: 
    50 credits: price 0.50€ (no discount shown or optional, but the reference includes -10%? Actually we see pattern: 50 Credits → 0.50€ and -10%? I need to respect given data: 0.50€ and mentions -10%? reading: "50 Credits ~5 tests 0.50€ -10%". Yes it's there. So I will display old price 0.56€, new 0.50€. -->
    <!-- Data derived from the exact textual content: 
        50 Credits → 0.50€, -10% (implied original ~0.56) 
        100 Credits → 1.00€ → 0.90€ -20% (popular)
        250 Credits → 2.50€ → 1.99€ -25%
        500 Credits → 5.00€ → 3.75€ -35% (BEST OFFER)
        1000 Credits → 10.00€ → 6.49€ -35%
    -->
  </div>

  <!-- Selection panel with Stripe secure payment message -->
  <div class="selection-panel" id="selectionPanel">
    <div class="selected-info">
      <span class="selected-badge" id="selectedPackageLabel">No package selected</span>
      <span class="price-total" id="selectedPriceDisplay">—</span>
    </div>
    <div class="secure-payment">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" width="20" height="20">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
      </svg>
      <span>Secure payment with Stripe</span>
    </div>
    <button class="checkout-btn" id="checkoutBtn">
      <span>💳</span> Continue to Payment
    </button>
  </div>
  <footer>Credits never expire · Use on any test</footer>
</div>

<!-- Cookie consent bar - identical to original message -->
<div class="cookie-consent" id="cookieConsent">
  <div class="cookie-text">
    🍪 We use optional cookies to improve your experience. You can accept all cookies or only the essential ones for the site to function. 
    <span class="cookie-link" id="cookiePolicyLink">View cookie policy</span>
  </div>
  <div class="cookie-buttons">
    <button class="cookie-btn" id="essentialCookiesBtn">Essential only</button>
    <button class="cookie-btn accept" id="acceptCookiesBtn">Accept all</button>
  </div>
</div>

<script>
  // Define exact packages based on provided content
  const packages = [
    {
      id: 'pkg50',
      credits: 50,
      tests: '~5 tests',
      originalPrice: 0.56,   // 0.56€ → final 0.50€ (-10%)
      finalPrice: 0.50,
      discountPercent: 10,
      popular: false,
      bestOffer: false
    },
    {
      id: 'pkg100',
      credits: 100,
      tests: '~10 tests',
      originalPrice: 1.00,
      finalPrice: 0.90,
      discountPercent: 20,
      popular: true,
      bestOffer: false
    },
    {
      id: 'pkg250',
      credits: 250,
      tests: '~25 tests',
      originalPrice: 2.50,
      finalPrice: 1.99,
      discountPercent: 25,
      popular: false,
      bestOffer: false
    },
    {
      id: 'pkg500',
      credits: 500,
      tests: '~50 tests',
      originalPrice: 5.00,
      finalPrice: 3.75,
      discountPercent: 35,
      popular: false,
      bestOffer: true
    },
    {
      id: 'pkg1000',
      credits: 1000,
      tests: '~100 tests',
      originalPrice: 10.00,
      finalPrice: 6.49,
      discountPercent: 35,
      popular: false,
      bestOffer: false
    }
  ];

  let selectedPackageId = null;   // store selected package id

  // Helper to format price in € with two decimals
  function formatPrice(price) {
    return price.toFixed(2) + '€';
  }

  // Render all credit cards
  function renderPackages() {
    const grid = document.getElementById('packagesGrid');
    if (!grid) return;
    grid.innerHTML = '';
    
    packages.forEach(pkg => {
      const card = document.createElement('div');
      card.className = `credit-card ${selectedPackageId === pkg.id ? 'selected' : ''}`;
      card.dataset.id = pkg.id;
      
      // Badge logic (popular / best offer)
      let badgeHtml = '';
      if (pkg.popular) {
        badgeHtml = `<div class="badge">✨ Popular</div>`;
      } else if (pkg.bestOffer) {
        badgeHtml = `<div class="badge best-offer">🔥 BEST OFFER</div>`;
      }
      
      // price area: if discountPercent > 0 we show old + new + discount badge
      let priceHtml = '';
      if (pkg.discountPercent && pkg.discountPercent > 0) {
        priceHtml = `
          <div class="price-row">
            <span class="old-price">${formatPrice(pkg.originalPrice)}</span>
            <span class="new-price">${formatPrice(pkg.finalPrice)}</span>
          </div>
          <div class="discount-badge">-${pkg.discountPercent}%</div>
        `;
      } else {
        priceHtml = `<div class="plain-price">${formatPrice(pkg.finalPrice)}</div>`;
      }
      
      card.innerHTML = `
        ${badgeHtml}
        <div class="credit-amount">${pkg.credits}<span> credits</span></div>
        <div class="test-hint">${pkg.tests}</div>
        ${priceHtml}
        <hr />
        <div style="font-size:0.7rem; margin-top:0.3rem; opacity:0.7;">✨ per credit efficient</div>
      `;
      
      card.addEventListener('click', (e) => {
        e.stopPropagation();
        selectPackage(pkg.id);
      });
      
      grid.appendChild(card);
    });
  }
  
  // selection logic
  function selectPackage(id) {
    selectedPackageId = id;
    renderPackages();    // re-render to update selected style
    updateSelectionPanel();
  }
  
  // Update bottom panel with selected package details
  function updateSelectionPanel() {
    const selectedPkg = packages.find(p => p.id === selectedPackageId);
    const labelSpan = document.getElementById('selectedPackageLabel');
    const priceSpan = document.getElementById('selectedPriceDisplay');
    
    if (selectedPkg) {
      labelSpan.innerHTML = `${selectedPkg.credits} credits · ${selectedPkg.tests}`;
      priceSpan.innerHTML = formatPrice(selectedPkg.finalPrice);
    } else {
      labelSpan.innerHTML = 'No package selected';
      priceSpan.innerHTML = '—';
    }
  }
  
  // Stripe checkout simulation (toast / alert, respecting original behavior)
  function handleCheckout() {
    if (!selectedPackageId) {
      // subtle friendly alert: "Select a package to continue" (exactly as reference hint)
      alert('✨ Select a package to continue ✨\nPlease choose a credit bundle above.');
      return;
    }
    const pkg = packages.find(p => p.id === selectedPackageId);
    if (pkg) {
      // Simulate redirect to Stripe checkout – keeps style consistent with original text
      alert(`🚀 Proceeding to secure Stripe checkout\n\nPackage: ${pkg.credits} credits\nTotal: ${formatPrice(pkg.finalPrice)}\n✅ TestSupp will process your payment securely.`);
      // In a real implementation, one would redirect to Stripe session.
    } else {
      alert('Unable to process. Please refresh.');
    }
  }
  
  // Cookie consent actions (mimic real cookie management and optional persistence)
  function setupCookieConsent() {
    const cookieDiv = document.getElementById('cookieConsent');
    const acceptBtn = document.getElementById('acceptCookiesBtn');
    const essentialBtn = document.getElementById('essentialCookiesBtn');
    const policyLink = document.getElementById('cookiePolicyLink');
    
    // check if already consented? For demonstration we don't persist but simulate preference
    // but we allow closing the banner after action.
    function closeConsent(choice) {
      cookieDiv.style.display = 'none';
      // optional: store in localStorage that user has chosen
      localStorage.setItem('cookiePreference', choice);
      console.log(`Cookie preference: ${choice}`);
    }
    
    acceptBtn.addEventListener('click', () => {
      closeConsent('all');
      // optional: show subtle success notification
    });
    essentialBtn.addEventListener('click', () => {
      closeConsent('essential');
    });
    policyLink.addEventListener('click', (e) => {
      e.preventDefault();
      alert('🍪 Cookie Policy: We use essential cookies for site functionality. Optional cookies help us improve your experience. You can change preferences anytime.');
    });
    
    // if previously set preference, we might auto-hide? but no, we keep until user action
    const previous = localStorage.getItem('cookiePreference');
    if (previous) {
      // if already accepted before, we could hide but for realistic re-show we keep it visible but optional
      // but to match original website pattern we keep it visible until user clicks
      // However we don't auto-hide to preserve demo interactivity.
    }
  }
  
  // Additional helper: highlight default selection? Reference UI suggests user selects a package, so we leave none selected initially.
  // But we can also pre-select a 'popular' one to be user friendly? Not required, but we choose to keep neutral.
  // However to make demo feel complete, set default selected to 'pkg100' (popular) because it's natural.
  // But to follow 'select a package to continue' we can pre-select popular package -> improves UX
  function setDefaultPopular() {
    const popularPkg = packages.find(p => p.popular === true);
    if (popularPkg) {
      selectedPackageId = popularPkg.id;
    } else {
      selectedPackageId = packages[0]?.id || null;
    }
    renderPackages();
    updateSelectionPanel();
  }
  
  // initial render
  function init() {
    renderPackages();
    setDefaultPopular();   // pre-select "Popular" 100 credits package to match real interaction (but user can change)
    updateSelectionPanel();
    document.getElementById('checkoutBtn').addEventListener('click', handleCheckout);
    setupCookieConsent();
  }
  
  init();
</script>
</body>
</html>