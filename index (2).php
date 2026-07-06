<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>NZP Now | Everything to Your Doorstep</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        :root {
            --primary: #ff4b3e;
            --primary-dark: #e0392d;
            --primary-light: #fff0ee;
            --primary-grad: linear-gradient(135deg, #ff7a30 0%, #ff4b3e 55%, #ff3366 100%);
            --nzp-accent-grad: linear-gradient(180deg, #fff7f0 0%, #fff1e9 55%, #f6f7fb 100%);
            --bg-soft: #f6f7fb; --text-dark: #1f2430; --text-muted: #7a8194;
            --card-shadow: 0 2px 10px rgba(31,36,48,0.06);
            --card-shadow-lg: 0 12px 28px rgba(31,36,48,0.10);
            --nzp-brand-green: #1ba672; --nzp-green-dark: #0d8f5f;
            --gold: #ffb300;
            --surface: #ffffff; --surface-alt: #f4f5f9; --border-soft: #edeef3;
            --radius-sm: 10px; --radius-md: 14px; --radius-lg: 20px; --radius-xl: 26px;
            --space-1: 4px; --space-2: 8px; --space-3: 12px; --space-4: 16px; --space-5: 24px; --space-6: 32px;
            --ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .app-container.dark-theme {
            --bg-soft: #0f1117; --text-dark: #f1f2f6; --text-muted: #9096a8;
            --card-shadow: 0 2px 10px rgba(0,0,0,0.35);
            --card-shadow-lg: 0 12px 28px rgba(0,0,0,0.45);
            --surface: #191c24; --surface-alt: #22262f; --border-soft: #2b2f3a;
        }
        .app-container.dark-theme .app-screen, .app-container.dark-theme .category-icon-box, .app-container.dark-theme .dish-card, .app-container.dark-theme .btn-add-floating, .app-container.dark-theme .checkout-bill-card, .app-container.dark-theme .payment-method-box, .app-container.dark-theme .delivery-instructions-box, .app-container.dark-theme .address-action-green-box, .app-container.dark-theme .address-form-content-card, .app-container.dark-theme .address-input-box, .app-container.dark-theme .bottom-nav, .app-container.dark-theme .cart-item-row, .app-container.dark-theme .cat-grid-card, .app-container.dark-theme .profile-menu-card, .app-container.dark-theme .top-back-bar, .app-container.dark-theme .royalty-tx-row, .app-container.dark-theme .auth-card, .app-container.dark-theme .notif-card, .app-container.dark-theme .search-suggestions-box, .app-container.dark-theme .wallet-summary-card, .app-container.dark-theme .wishlist-card, .app-container.dark-theme .home-tab, .app-container.dark-theme .home-mega-tabs, .app-container.dark-theme .restaurant-card { background: var(--surface) !important; color: var(--text-dark); }
        .app-container.dark-theme .coupon-box { background: #142621 !important; }
        .app-container.dark-theme input, .app-container.dark-theme select, .app-container.dark-theme textarea { background: var(--surface-alt) !important; color: var(--text-dark) !important; border-color: var(--border-soft) !important; }
        .app-container.dark-theme .input-group label { color: var(--text-muted); }
        .app-container.dark-theme .section-title span { color: var(--text-dark); }
        .app-container.dark-theme .store-search-input, .app-container.dark-theme #store-search-input { color: var(--text-dark); }
        .app-container.dark-theme .app-header { background: linear-gradient(180deg, #1c1420 0%, #191c24 100%); }
        .app-container.dark-theme .location-subtext, .app-container.dark-theme .notification-bell { color: #f1f2f6 !important; }
        .app-container.dark-theme .home-tab { background: var(--surface-alt); }
        .app-container.dark-theme .filter-chip { background: var(--surface-alt); border-color: var(--border-soft); color: var(--text-muted); }

        .theme-toggle-row { display:flex; align-items:center; justify-content:space-between; }
        .theme-switch { position: relative; width: 46px; height: 26px; background: #cbd5e1; border-radius: 20px; cursor: pointer; transition: 0.25s; flex-shrink:0; }
        .theme-switch.on { background: var(--primary-grad); }
        .theme-switch::after { content:''; position:absolute; top:3px; left:3px; width:20px; height:20px; background:white; border-radius:50%; transition:0.25s; box-shadow:0 1px 3px rgba(0,0,0,0.3); }
        .theme-switch.on::after { transform: translateX(20px); }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; -webkit-tap-highlight-color: transparent; }
        body { background: #14151a; display: flex; justify-content: center; align-items: center; min-height: 100vh; overflow-x: hidden; }

        .app-container { width: 100%; max-width: 414px; height: 100vh; background: var(--bg-soft); position: relative; overflow: hidden; display: flex; flex-direction: column; }
        @media (min-width: 415px) { .app-container { height: 90vh; border-radius: 32px; box-shadow: 0 30px 70px rgba(0,0,0,0.45); } }

        .app-screen { display: none; width: 100%; height: calc(100% - 78px); overflow-y: auto; padding-bottom: 80px; background: var(--bg-soft); -webkit-overflow-scrolling: touch; }
        .app-screen.active { display: block; animation: screenFadeIn 0.25s ease; }
        @keyframes screenFadeIn { from { opacity: 0; } to { opacity: 1; } }

        #screen-splash { background: radial-gradient(circle at 30% 20%, #2a1420 0%, #14151a 60%); height: 100%; width: 100%; position: absolute; top: 0; left: 0; z-index: 9999; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: white; padding: 20px; overflow: hidden; }
        .splash-logo-circle { width: 110px; height: 110px; background: var(--primary-grad); border: 4px solid rgba(255,255,255,0.15); border-radius: 32px; display: flex; justify-content: center; align-items: center; margin: 0 auto 20px; font-size: 50px; color: #ffffff; box-shadow: 0 0 50px rgba(255,75,62,0.55); animation: splashEntrance 1.1s cubic-bezier(0.68, -0.55, 0.27, 1.55) forwards, pulseGlow 2s infinite alternate 1.1s; position: relative; z-index: 2; }
        .splash-app-name { font-size: 38px; font-weight: 800; letter-spacing: 1px; margin-bottom: 8px; background: linear-gradient(135deg, #ff9a56, #ff4b3e); -webkit-background-clip: text; -webkit-text-fill-color: transparent; animation: slideUpFade 0.7s ease forwards 0.45s; opacity: 0; transform: translateY(20px); }
        .splash-motto { font-size: 14px; font-weight: 500; opacity: 0; letter-spacing: 1px; color: #9096a8; animation: slideUpFade 0.7s ease forwards 0.65s; }
        @keyframes splashEntrance { 0% { transform: scale(0) rotate(-160deg); opacity: 0; } 100% { transform: scale(1) rotate(0deg); opacity: 1; } }
        @keyframes pulseGlow { 0% { box-shadow: 0 0 30px rgba(255,75,62,0.35); transform: scale(1); } 100% { box-shadow: 0 0 60px rgba(255,75,62,0.8); transform: scale(1.04); } }
        @keyframes slideUpFade { to { opacity: 1; transform: translateY(0); } }
        @keyframes shimmer { 0% { background-position: -300px 0; } 100% { background-position: 300px 0; } }

        .auth-card { background: var(--surface); margin: max(60px, env(safe-area-inset-top)) 20px 40px; border-radius: var(--radius-lg); box-shadow: var(--card-shadow-lg); border-top: 5px solid; border-image: var(--primary-grad) 1; padding: 35px 22px; position: relative; }
        .logo-circle { width: 72px; height: 72px; background: var(--primary-light); border-radius: 22px; display: flex; justify-content: center; align-items: center; margin: 0 auto 20px; color: var(--primary); font-size: 30px; }
        .input-group { margin-bottom: 18px; position: relative; }
        .input-group label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 6px; letter-spacing: 0.4px; }
        .input-group i { position: absolute; left: 15px; bottom: 14px; color: var(--primary); }
        .input-group input { width: 100%; padding: 13px 12px 13px 42px; border: 1.5px solid #e7e8ee; border-radius: 12px; font-size: 14px; outline: none; transition: 0.2s; background: var(--surface-alt); }
        .input-group input:focus { border-color: var(--primary); background: var(--surface); box-shadow: 0 0 0 3px rgba(255,75,62,0.1); }
        .btn-gradient { background: var(--primary-grad); color: white; border: none; width: 100%; padding: 15px; border-radius: 14px; font-weight: 700; font-size: 15px; cursor: pointer; transition: 0.15s; box-shadow: 0 8px 18px rgba(255,75,62,0.28); display: flex; justify-content: center; align-items: center; gap: 8px; letter-spacing: 0.2px; }
        .btn-gradient:active { transform: scale(0.97); }
        .btn-skip-guest { position: absolute; top: 15px; right: 15px; background: var(--surface-alt); color: var(--text-dark); border: none; padding: 7px 13px; border-radius: 10px; font-size: 11px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 4px; }
        .auth-tabs { display:flex; gap:6px; margin-bottom:22px; background:var(--surface-alt); padding:4px; border-radius:14px; }
        .auth-tab-btn { flex:1; text-align:center; padding:10px 0; font-size:12px; font-weight:700; color:var(--text-muted); border-radius:11px; cursor:pointer; transition:0.2s; }
        .auth-tab-btn.active { background:var(--surface); color:var(--primary); box-shadow:0 3px 8px rgba(0,0,0,0.08); }
        .auth-link-row { display:flex; justify-content:space-between; margin-top:16px; font-size:11.5px; font-weight:700; }
        .auth-link-row span { color:var(--primary); cursor:pointer; }

        .wishlist-heart { position:absolute; top:10px; right:10px; width:30px; height:30px; background:rgba(255,255,255,0.95); backdrop-filter: blur(4px); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; color:#c3c7d1; cursor:pointer; z-index:2; transition:0.2s; box-shadow: 0 2px 6px rgba(0,0,0,0.12); }
        .wishlist-heart.active { color:var(--primary); }
        .wishlist-heart.active i { font-weight:900; }
        .wishlist-heart:active { transform: scale(0.85); }
        .referral-hero { background:var(--primary-grad); margin:16px; border-radius:var(--radius-lg); padding:26px 18px; color:white; text-align:center; box-shadow: var(--card-shadow-lg); }
        .referral-code-box { background:rgba(255,255,255,0.16); border:2px dashed rgba(255,255,255,0.6); border-radius:14px; padding:13px; margin-top:14px; font-size:20px; font-weight:800; letter-spacing:3px; }
        .wallet-summary-card { background:var(--surface); margin:16px; border-radius:var(--radius-md); padding:20px; box-shadow:var(--card-shadow); }

        .app-header { background: var(--nzp-accent-grad); padding: max(45px, env(safe-area-inset-top)) 16px 14px; display: flex; flex-direction: column; gap: 12px; position: sticky; top: 0; z-index: 200; }
        .header-top-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; width: 100%; }
        .header-line-1 { font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; display:flex; align-items:center; gap:4px; }
        .delivery-slot-container { display: flex; flex-direction: column; flex: 1; align-items: flex-start; text-align: left; }
        .location-clickable-trigger { background: transparent; border: none; text-align: left; padding: 0; cursor: pointer; outline: none; display: flex; align-items: center; width: fit-content; }
        .location-subtext { font-size: 16px; font-weight: 800; color: #14151a; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; max-width: 230px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .top-right-profile-box { display: flex; align-items: center; justify-content: flex-end; margin-top: 4px; gap: 12px; }

        .notification-bell { font-size: 21px; color: #1f2430; position: relative; cursor: pointer; width: 42px; height: 42px; background: var(--surface); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border: 1px solid var(--border-soft); }
        .notification-badge { position: absolute; top: 6px; right: 8px; background: var(--primary); width: 9px; height: 9px; border-radius: 50%; border: 2px solid var(--surface); display: none; }
        .notif-card { background: var(--surface); margin: 12px 16px; border-radius: var(--radius-md); padding: 16px; box-shadow: var(--card-shadow); border: 1px solid var(--border-soft); display: flex; gap: 12px; align-items: flex-start; }
        .notif-img { width: 50px; height: 50px; border-radius: 12px; object-fit: cover; background: var(--surface-alt); flex-shrink: 0; }
        .notif-content h4 { font-size: 13px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px; }
        .notif-content p { font-size: 11px; color: var(--text-muted); line-height: 1.4; }

        .coupon-box { margin: 0 16px 16px; padding: 14px; border-radius: var(--radius-md); border: 1.5px dashed var(--nzp-brand-green); display: flex; gap: 10px; align-items: center; background: #eefaf4; }
        .coupon-box input { flex: 1; border: none; outline: none; font-size: 13px; font-weight: 700; text-transform: uppercase; background: transparent; color: var(--text-dark); }
        .coupon-box input::placeholder { font-weight: 500; text-transform: none; color: #9aa1ae; }
        .coupon-box button { background: var(--text-dark); color: white; border: none; padding: 7px 15px; border-radius: 9px; font-size: 11px; font-weight: 700; cursor: pointer; transition: 0.2s; }

        .royalty-usage-card { background: #fffaf0; margin: 0 16px 16px; padding: 14px; border-radius: var(--radius-md); border: 1px solid #fde9bb; display: flex; align-items: center; gap: 12px; cursor: pointer; box-shadow: var(--card-shadow); transition: 0.2s; }
        .royalty-usage-card input { accent-color: var(--gold); width: 18px; height: 18px; cursor: pointer; }
        .royalty-usage-card label { font-size: 13px; font-weight: 700; color: #8a5a00; cursor: pointer; flex: 1; display:flex; flex-direction:column; }
        .royalty-usage-card label span { font-size: 11px; font-weight: 500; color: #a97400; margin-top:2px; }

        .profile-avatar-btn { width: 42px; height: 42px; background: var(--surface); border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 17px; color: #1f2430; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border: 1px solid var(--border-soft); cursor: pointer; }

        .search-container { position: relative; width: 100%; z-index: 10; }
        .search-container input { width: 100%; padding: 13px 45px; border: none; border-radius: 14px; background: var(--surface); font-size: 14px; box-shadow: 0 4px 14px rgba(31,36,48,0.08); outline: none; font-weight: 500; }
        .search-container input::placeholder { color: #a7abb8; font-weight: 400; }
        .search-container .search-icon { position: absolute; left: 16px; top: 16px; color: var(--primary); font-size: 15px; cursor: pointer; }
        .search-container .mic-icon { position: absolute; right: 16px; top: 15px; color: var(--nzp-brand-green); font-size: 16px; cursor: pointer; padding: 2px; }
        .search-suggestions-box { position: absolute; top: 100%; left: 0; width: 100%; background: var(--surface); border-radius: 14px; box-shadow: 0 14px 30px rgba(0,0,0,0.16); margin-top: 8px; display: none; max-height: 260px; overflow-y: auto; border: 1px solid var(--border-soft); }
        .suggestion-item { padding: 12px 16px; border-bottom: 1px solid var(--border-soft); display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13px; font-weight: 600; color: var(--text-dark); }
        .suggestion-item:last-child { border-bottom: none; }
        .suggestion-item:hover, .suggestion-item:active { background: var(--surface-alt); }

        .offer-strip { margin: 0 16px 4px; display: flex; align-items: center; gap: 8px; background: linear-gradient(90deg, #fff1e9, #fff8f0); border: 1px solid #ffdcc7; border-radius: 12px; padding: 9px 14px; font-size: 11.5px; font-weight: 700; color: #b6501f; }
        .offer-strip i { color: var(--primary); font-size: 13px; }

        .home-mega-tabs { display: flex; gap: 10px; overflow-x: auto; padding: 14px 16px; background: var(--surface); border-bottom: 1px solid var(--border-soft); scrollbar-width: none; position: relative; z-index: 10; }
        .home-mega-tabs::-webkit-scrollbar { display: none; }
        .home-tab { flex: 1; min-width: 80px; display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 12px 8px; border-radius: var(--radius-sm); background: var(--surface-alt); border: 1.5px solid transparent; transition: all 0.25s var(--ease-spring); cursor: pointer; position: relative; }
        .home-tab span.tab-icon { font-size: 24px; display: block; transition: transform 0.25s var(--ease-spring); }
        .home-tab.active span.tab-icon { transform: scale(1.15) translateY(-1px); }
        .home-tab span.tab-text { font-size: 11.5px; font-weight: 700; white-space: nowrap; color: var(--text-muted); }
        .home-tab.active { box-shadow: 0 4px 14px rgba(31,36,48,0.10); transform: translateY(-1px); }

        .home-tab.active[data-tab="food"] { background: #fff0ee; border-color: var(--primary); }
        .home-tab.active[data-tab="food"] span.tab-text { color: var(--primary-dark); }
        .home-tab.active[data-tab="grocery"] { background: #eafaf3; border-color: var(--nzp-brand-green); }
        .home-tab.active[data-tab="grocery"] span.tab-text { color: var(--nzp-green-dark); }
        .home-tab.active[data-tab="fish"] { background: #fff7e6; border-color: var(--gold); }
        .home-tab.active[data-tab="fish"] span.tab-text { color: #b17700; }
        .home-tab.active[data-tab="gifts"] { background: #f5f0ff; border-color: #8b5cf6; }
        .home-tab.active[data-tab="gifts"] span.tab-text { color: #6d28d9; }

        .home-tab-content { display: none; animation: slideUpFade 0.3s ease; }
        .home-tab-content.active { display: block; }

        .section-title { padding: 18px 16px 10px; font-size: 16.5px; font-weight: 800; color: var(--text-dark); display: flex; justify-content: space-between; align-items: center; letter-spacing: -0.2px; }

        .promo-banner-wrap { padding: 4px 0 6px; }
        .promo-slider-container { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; gap: 12px; padding: 10px 16px 5px; scrollbar-width: none; }
        .promo-slider-container::-webkit-scrollbar { display: none; }
        .promo-slide { flex: 0 0 100%; width: 100%; aspect-ratio: 16 / 7; height: auto; object-fit: contain; border-radius: var(--radius-md); scroll-snap-align: center; background: var(--surface-alt); box-shadow: var(--card-shadow); display: block; }
        .promo-dots { display: flex; justify-content: center; gap: 6px; padding-bottom: 4px; }
        .promo-dots span { width: 6px; height: 6px; border-radius: 50%; background: #e0e2ea; transition: 0.2s; }
        .promo-dots span.active { width: 16px; border-radius: 4px; background: var(--primary); }

        .category-scroller { display: flex; gap: 14px; overflow-x: auto; padding: 12px 16px; scrollbar-width: none; }
        .category-scroller::-webkit-scrollbar { display: none; }
        .category-node { flex: 0 0 auto; display: flex; flex-direction: column; align-items: center; cursor: pointer; min-width: 68px; }
        .category-icon-box { width: 60px; height: 60px; border-radius: 20px; display: flex; justify-content: center; align-items: center; font-size: 27px; box-shadow: var(--card-shadow); margin-bottom: 6px; border: 1px solid var(--border-soft); background: var(--surface); transition: transform 0.15s; }
        .category-node:active .category-icon-box { transform: scale(0.9); }
        .category-node span { font-size: 11px; font-weight: 700; color: var(--text-dark); text-align: center; }

        .filter-chip-row { display: flex; gap: 10px; overflow-x: auto; padding: 4px 16px 14px; scrollbar-width: none; }
        .filter-chip-row::-webkit-scrollbar { display: none; }
        .filter-chip { flex-shrink: 0; display: flex; align-items: center; gap: 6px; padding: 9px 14px; border-radius: 20px; border: 1.5px solid var(--border-soft); background: var(--surface); font-size: 12px; font-weight: 700; color: var(--text-dark); cursor: pointer; white-space: nowrap; transition: 0.15s; box-shadow: var(--card-shadow); }
        .filter-chip.active { background: var(--text-dark); border-color: var(--text-dark); color: #fff; }
        .filter-chip i { font-size: 11px; }

        .horizontal-grid { display: flex; gap: 12px; overflow-x: auto; padding: 5px 16px 15px; scrollbar-width: none; scroll-snap-type: x mandatory; }
        .horizontal-grid::-webkit-scrollbar { display: none; }

        .dish-card { background: var(--surface); border-radius: var(--radius-sm); box-shadow: var(--card-shadow); overflow: hidden; border: 1px solid var(--border-soft); position: relative; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.15s var(--ease-spring), box-shadow 0.15s ease; }
        .dish-card:active { transform: scale(0.97); }
        @media (hover:hover) { .dish-card:hover { transform: translateY(-3px); box-shadow: var(--card-shadow-lg); } }
        .badge-pill { position: absolute; z-index: 2; font-size: 8.5px; font-weight: 800; padding: 3px 7px; border-radius: 6px; letter-spacing: 0.2px; display: inline-flex; align-items: center; gap: 3px; box-shadow: 0 2px 6px rgba(0,0,0,0.14); }
        .badge-bestseller { top: 6px; left: 6px; background: var(--gold); color: #4a2e00; }
        .badge-fast { top: 6px; left: 6px; background: var(--nzp-brand-green); color: #fff; }
        .badge-bestseller + .badge-fast, .badge-fast + .badge-bestseller { top: 24px; }
        .dish-save-tag { font-size: 9.5px; font-weight: 800; color: var(--nzp-green-dark); background: #eafaf3; padding: 1px 6px; border-radius: 5px; display: inline-block; margin-top: 2px; }
        .add-to-cart-pop { animation: addBounce 0.35s var(--ease-spring); }
        @keyframes addBounce { 0% { transform: scale(1); } 40% { transform: scale(1.18); } 100% { transform: scale(1); } }
        @keyframes rippleFx { to { transform: scale(2.6); opacity: 0; } }
        .ripple-span { position: absolute; border-radius: 50%; background: rgba(255,255,255,0.55); transform: scale(0); animation: rippleFx 0.5s ease-out; pointer-events: none; }
        .horizontal-grid .dish-card { flex: 0 0 30vw; max-width: 128px; scroll-snap-align: start; }
        .horizontal-grid .dish-card img { width: 100%; height: 88px; object-fit: cover; background: var(--surface-alt); border-bottom: 1px solid var(--border-soft); }

        .wrap-grid { display: flex; flex-wrap: wrap; gap: 12px; padding: 10px 16px; }
        .wrap-grid .dish-card { flex: 0 0 calc(50% - 6px); }
        .wrap-grid .dish-card img { width: 100%; height: 118px; object-fit: cover; border-bottom: 1px solid var(--border-soft); }

        .restaurants-grid { display: flex; flex-direction: column; gap: 16px; padding: 6px 16px 100px; }
        .restaurant-card { display: flex; flex-direction: column; background: var(--surface); border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--card-shadow); border: 1px solid var(--border-soft); cursor: pointer; transition: transform 0.15s var(--ease-spring), box-shadow 0.15s ease; }
        .restaurant-card:active { transform: scale(0.985); }
        @media (hover:hover) { .restaurant-card:hover { transform: translateY(-4px); box-shadow: var(--card-shadow-lg); } }
        .restaurant-img-wrap { position: relative; height: 168px; width: 100%; }
        .restaurant-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .rest-offer-overlay { position: absolute; bottom: 0; left: 0; background: linear-gradient(to top, rgba(0,0,0,0.88), transparent); width: 100%; padding: 34px 14px 12px; font-size: 15px; font-weight: 800; color: #fff; letter-spacing: 0.3px; }
        .restaurant-card-body { padding: 14px 16px 16px; }
        .restaurant-card-body h3 { font-size: 17.5px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px; letter-spacing: -0.2px; }
        .restaurant-card-body p { font-size: 12.5px; color: var(--text-muted); font-weight: 500; margin-bottom: 9px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .rest-meta-row { display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 700; color: var(--text-muted); }
        .rest-rating { display: inline-flex; align-items: center; gap: 4px; background: var(--nzp-brand-green); color: #fff; padding: 3px 7px; border-radius: 7px; font-size: 11px; }
        .rest-rating.is-new { background: #8a90a1; }

        .vendor-cat-layout { display: flex; height: calc(100% - 0px); }
        .vendor-cat-sidebar { width: 92px; flex-shrink: 0; background: var(--surface-alt); overflow-y: auto; scrollbar-width: none; padding-bottom: 100px; }
        .vendor-cat-sidebar-item { padding: 16px 6px; text-align: center; font-size: 10.5px; font-weight: 700; color: var(--text-muted); cursor: pointer; border-left: 3px solid transparent; transition: 0.15s; line-height: 1.3; }
        .vendor-cat-sidebar-item.active { background: var(--surface); color: var(--primary); border-left-color: var(--primary); font-weight: 800; }
        .vendor-cat-content { flex: 1; overflow-y: auto; scrollbar-width: none; padding-bottom: 100px; }
        .vendor-cat-content .wrap-grid { padding: 12px 10px; }
        .vendor-cat-content .wrap-grid .dish-card { flex: 0 0 calc(50% - 6px); }
        .vendor-cat-empty { text-align: center; padding: 50px 20px; color: var(--text-muted); font-size: 12.5px; }

        .petuk-food-grid { display: flex; flex-direction: column; gap: 14px; padding: 10px 16px 30px; }
        .petuk-food-card { background: var(--surface); border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--card-shadow); border: 1px solid var(--border-soft); display: flex; cursor:pointer; padding: 12px; gap: 12px; transition: transform 0.12s;}
        .petuk-food-card:active { transform: scale(0.98); }
        .petuk-food-card img { width: 100px; height: 100px; object-fit: cover; flex-shrink: 0; border-radius: 14px;}
        .petuk-food-card-body { flex: 1; position: relative; display: flex; flex-direction: column; justify-content: center;}
        .petuk-food-card-body h5 { font-size: 13.5px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px; line-height: 1.3;}
        .petuk-food-tag { display: inline-flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 700; color: var(--nzp-green-dark); background: #eafaf3; padding: 3px 8px; border-radius: 7px; width: fit-content; margin-bottom: 8px; }
        .petuk-food-tag.is-new { color: #8a90a1; background: var(--surface-alt); }
        .petuk-food-price-row { display: flex; align-items: center; justify-content: space-between; margin-top: auto; }

        .dish-details { padding: 9px; display: flex; flex-direction: column; flex-grow: 1; justify-content: space-between; }
        .dish-price-row { display: flex; justify-content: space-between; align-items: center; margin-top: 6px; }

        .catalog-inline-qty-pill { display: flex; align-items: center; background: var(--nzp-brand-green); border-radius: 8px; color: white; padding: 4px; width: 100%; justify-content: space-between; font-size: 12px; font-weight: 700; }
        .catalog-inline-qty-pill button { background: transparent; border: none; color: white; font-weight: 800; font-size: 14px; cursor: pointer; width: 22px; height: 22px; display: flex; justify-content: center; align-items: center; }
        .btn-add-floating { width: 100%; height: 30px; border-radius: 8px; background: var(--surface); color: var(--primary); display: flex; justify-content: center; align-items: center; border: 1.5px solid var(--primary-light); font-weight: 800; font-size: 12px; cursor: pointer; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
        .btn-add-floating:active { transform: scale(0.93); }
        .dish-size-badge { font-size: 9.5px; font-weight: 700; color: var(--text-muted); background: var(--surface-alt); display: inline-block; padding: 2px 7px; border-radius: 6px; margin-bottom: 4px; width: fit-content; }
        .dish-card.out-of-stock img { filter: grayscale(0.7) brightness(0.85); }
        .dish-card.out-of-stock::after { content: 'OUT OF STOCK'; position: absolute; top: 40%; left: 0; width: 100%; text-align: center; background: rgba(15,23,42,0.85); color: #fff; font-size: 10px; font-weight: 800; padding: 4px 0; letter-spacing: 0.5px; z-index: 3; }

        .pdp-hero-img-wrap { position: relative; width: 100%; height: 260px; background: var(--surface-alt); overflow: hidden; }
        .pdp-hero-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .pdp-back-btn, .pdp-wishlist-btn { position: absolute; top: max(45px, env(safe-area-inset-top)); width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.95); display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(0,0,0,0.2); cursor: pointer; z-index: 5; }
        .pdp-back-btn { left: 16px; color:#14151a;}
        .pdp-wishlist-btn { right: 16px; color: var(--primary); }
        .pdp-body { padding: 20px 18px 120px; }
        .pdp-diet-dot { width: 14px; height: 14px; border: 1.5px solid; display: inline-flex; align-items: center; justify-content: center; border-radius: 3px; margin-right: 6px; }
        .pdp-diet-dot::after { content: ''; width: 7px; height: 7px; border-radius: 50%; }
        .pdp-title { font-size: 21px; font-weight: 800; color: var(--text-dark); margin: 8px 0 4px; letter-spacing: -0.3px; }
        .pdp-size-badge { font-size: 11.5px; font-weight: 700; color: var(--nzp-green-dark); background: #eafaf3; padding: 4px 10px; border-radius: 8px; display: inline-block; margin-bottom: 10px; }
        .pdp-price-row { display: flex; align-items: baseline; gap: 10px; margin: 10px 0 16px; }
        .pdp-price-row .now { font-size: 24px; font-weight: 800; color: var(--text-dark); }
        .pdp-price-row .was { font-size: 14px; color: #a7abb8; text-decoration: line-through; }
        .pdp-price-row .off { font-size: 11.5px; font-weight: 800; color: var(--primary); }
        .pdp-section-label { font-size: 12px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.4px; margin: 18px 0 10px; }
        .pdp-desc { font-size: 13px; color: var(--text-muted); line-height: 1.6; }
        .pdp-variant-row { display: flex; gap: 10px; flex-wrap: wrap; }
        .pdp-variant-chip { padding: 9px 15px; border-radius: 14px; border: 1.5px solid var(--border-soft); background: var(--surface); font-size: 12.5px; font-weight: 700; color: var(--text-dark); cursor: pointer; text-align: center; min-width: 72px; }
        .pdp-variant-chip .v-price { display: block; font-size: 11px; font-weight: 700; color: var(--nzp-green-dark); margin-top: 3px; }
        .pdp-variant-chip.active { border-color: var(--primary); background: var(--primary-light); box-shadow: 0 0 0 2px rgba(255,75,62,0.12); }
        .pdp-qty-stepper { display: flex; align-items: center; gap: 16px; background: var(--surface-alt); border-radius: 14px; padding: 8px 16px; width: fit-content; }
        .pdp-qty-stepper button { width: 30px; height: 30px; border-radius: 50%; border: none; background: var(--primary-grad); color: #fff; font-size: 16px; font-weight: 800; cursor: pointer; }
        .pdp-qty-stepper span { font-size: 16px; font-weight: 800; min-width: 22px; text-align: center; }
        .pdp-sticky-footer { position: fixed; bottom: 0; left: 0; width: 100%; max-width: 414px; margin: 0 auto; right: 0; background: var(--surface); border-top: 1px solid var(--border-soft); padding: 14px 18px calc(14px + env(safe-area-inset-bottom)); display: flex; align-items: center; gap: 14px; box-shadow: 0 -8px 24px rgba(0,0,0,0.08); z-index: 50; }
        .pdp-sticky-total b { display: block; font-size: 17px; font-weight: 800; color: var(--text-dark); }
        .pdp-sticky-total span { font-size: 10.5px; color: var(--text-muted); font-weight: 600; }

        .popup-floating-cart-pill { position: absolute; bottom: 90px; left: 16px; right: 16px; background: var(--primary-grad); padding: 15px 18px; border-radius: 16px; display: none; justify-content: space-between; align-items: center; color: white; z-index: 99999; box-shadow: 0 10px 28px rgba(255,75,62,0.35); cursor: pointer; animation: slideUpPill 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .popup-cart-left { display: flex; align-items: center; gap: 12px; }
        .popup-cart-icons-bundle { display: flex; align-items: center; background: rgba(255,255,255,0.2); padding: 5px 9px; border-radius: 8px; }
        .popup-cart-details { display: flex; flex-direction: column; }
        .popup-cart-title { font-size: 14px; font-weight: 700; }
        .popup-cart-subtitle { font-size: 11px; opacity: 0.9; }
        .popup-cart-right { font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 4px; }

        .checkout-bill-card { background: var(--surface); margin: 16px; padding: 16px; border-radius: var(--radius-md); box-shadow: var(--card-shadow); border: 1px solid var(--border-soft); }
        .bill-header-title { font-size: 14px; font-weight: 700; color: var(--text-dark); margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
        .bill-row-item { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; font-size: 13px; color: #5b6172; }
        .bill-row-item .right-aligned-value-box { text-align: right; display: flex; align-items: center; gap: 6px; justify-content: flex-end; font-weight: 600; color: var(--text-dark); }
        .bill-row-item.grand-total-row { margin-top: 12px; padding-top: 12px; border-top: 1px dashed var(--border-soft); font-size: 16px; font-weight: 800; color: var(--text-dark); }
        .blue-saved-badge { color: var(--nzp-green-dark); font-weight: 700; background: #eafaf3; padding: 3px 9px; border-radius: 6px; font-size: 12px; display: inline-block; }
        .red-delivery-threshold-warning { color: var(--primary-dark); font-size: 11.5px; font-weight: 700; margin: 2px 16px 12px; display: none; padding: 8px 12px; background: var(--primary-light); border-radius: 8px; }
        .payment-method-box { background: var(--surface); margin: 0 16px 16px; padding: 14px; border-radius: var(--radius-md); border: 1px solid var(--border-soft); box-shadow: var(--card-shadow); }
        .delivery-instructions-box { background: var(--surface); margin: 0 16px 16px; padding: 14px; border-radius: var(--radius-md); border: 1px solid var(--border-soft); box-shadow: var(--card-shadow); }
        .delivery-instructions-box label { font-size: 12px; font-weight: 700; color: var(--text-dark); display: block; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.3px; }
        .delivery-instructions-box textarea { width: 100%; border: 1px solid #d8dae2; border-radius: 10px; padding: 10px; font-size: 12px; outline: none; resize: none; font-family: inherit; transition: 0.2s; }
        .delivery-instructions-box textarea:focus { border-color: var(--primary); }
        .address-action-green-box { background: var(--surface); border-top: 1px solid var(--border-soft); padding: 16px; display: flex; flex-direction: column; gap: 10px; }
        .btn-green-proceed { background: var(--primary-grad); color: white; border: none; font-weight: 700; font-size: 15px; width: 100%; padding: 15px; border-radius: 14px; text-align: center; cursor: pointer; box-shadow: 0 8px 18px rgba(255,75,62,0.28); text-transform: uppercase; letter-spacing: 0.3px; }
        .add-new-address-trigger { color: var(--primary); font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 4px; padding: 4px 0; width: fit-content; }
        .saved-address-display-row { background: var(--surface-alt); border: 1px solid var(--border-soft); padding: 10px 12px; border-radius: 10px; font-size: 12px; color: var(--text-dark); display: flex; align-items: center; gap: 8px; font-weight: 500; }

        .address-form-overlay-modal { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15,17,23,0.6); z-index: 999999; display: none; justify-content: flex-end; flex-direction: column; align-items: flex-end; }
        .address-form-content-card { background: var(--surface); border-top-left-radius: 26px; border-top-right-radius: 26px; padding: 24px 20px; max-height: 90%; overflow-y: auto; width: 100%; position: relative; }
        .address-form-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .address-form-header h4 { font-size: 18px; font-weight: 800; color: var(--text-dark); }
        .map-search-container { position: relative; margin-bottom: 14px; width: 100%; }
        .map-search-container input { width: 100%; padding: 12px 14px 12px 40px; border: 1px solid #d8dae2; border-radius: 12px; font-size: 13px; outline: none; transition: 0.2s; background: var(--surface-alt); font-weight: 500; }
        .map-search-container input:focus { border-color: var(--primary); background: var(--surface); box-shadow: 0 0 0 3px rgba(255,75,62,0.1); }
        .map-search-icon { position: absolute; left: 14px; top: 14px; color: var(--text-muted); font-size: 15px; }
        #location-search-suggestions { position: absolute; top: 100%; left: 0; right: 0; background: var(--surface); border-radius: 12px; box-shadow: 0 14px 30px rgba(0,0,0,0.16); margin-top: 6px; display: none; max-height: 200px; overflow-y: auto; border: 1px solid var(--border-soft); z-index: 9999; }
        .loc-suggestion-item { padding: 12px 16px; border-bottom: 1px solid var(--border-soft); cursor: pointer; font-size: 12px; color: var(--text-dark); display: flex; align-items: flex-start; gap: 10px; font-weight: 500; line-height: 1.4; }
        #map-container { height: 180px; width: 100%; border-radius: var(--radius-md); margin-bottom: 8px; z-index: 1; border: 1px solid var(--border-soft); box-shadow: inset 0 2px 4px rgba(0,0,0,0.06); }
        .map-instruction { font-size: 11px; color: var(--text-muted); text-align: center; margin-bottom: 16px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 6px; }
        .reference-form-row { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 16px; padding: 14px; border: 1px solid var(--border-soft); border-radius: var(--radius-md); background: var(--surface-alt); }
        .reference-form-icon { font-size: 20px; color: var(--primary); margin-top: 2px; }
        .reference-form-body { flex: 1; display: flex; flex-direction: column; }
        .reference-form-label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.5px; }
        .reference-form-value { font-size: 13px; font-weight: 700; color: var(--text-dark); line-height: 1.4; }
        .reference-form-change-link { background: var(--primary-light); color: var(--primary); border: none; padding: 7px 13px; border-radius: 9px; font-size: 11px; font-weight: 700; cursor: pointer; transition: 0.2s; white-space: nowrap; }
        .address-input-box { width: 100%; padding: 14px; border: 1px solid #d8dae2; border-radius: 12px; font-size: 13px; outline: none; transition: 0.2s; margin-bottom: 12px; font-weight: 500; background: var(--surface); }
        .address-input-box:focus { border-color: var(--primary); }
        .contact-toggle-container { display: flex; gap: 20px; margin-bottom: 16px; }
        .radio-inline-label { font-size: 13px; font-weight: 600; color: var(--text-dark); display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .address-tag-scroller { display: flex; gap: 10px; margin: 10px 0 24px; }
        .address-tag-pill { padding: 10px 18px; border: 1px solid #d8dae2; border-radius: 20px; font-size: 12px; font-weight: 600; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; gap: 6px; background: var(--surface); transition: 0.2s; }
        .address-tag-pill.selected { border-color: var(--nzp-brand-green); background: #eafaf3; color: var(--nzp-green-dark); box-shadow: 0 2px 8px rgba(27,166,114,0.15); }

        .bottom-nav { position: absolute; bottom: 0; left: 0; width: 100%; height: 78px; background: var(--surface); display: flex; justify-content: space-around; align-items: center; border-top: 1px solid var(--border-soft); z-index: 9999; padding-bottom: 12px; box-shadow: 0 -4px 16px rgba(0,0,0,0.04); }
        .nav-item { display: flex; flex-direction: column; align-items: center; color: #8a90a1; text-decoration: none; font-size: 10px; font-weight: 700; cursor: pointer; transition: 0.15s; position: relative; }
        .nav-item i { font-size: 20px; margin-bottom: 3px; color: #8a90a1; }
        .nav-item.active { color: var(--text-dark); }
        .nav-item.active i { color: var(--primary); }
        .petuk-badge-btn { background: var(--primary-grad); color: white !important; font-weight: 800 !important; font-size: 13px !important; padding: 9px 18px; border-radius: 12px; box-shadow: 0 4px 12px rgba(255,75,62,0.32); text-transform: uppercase; letter-spacing: 0.5px; text-decoration: none; }

        .cart-item-row { display: flex; align-items: center; background: var(--surface); padding: 12px; margin: 8px 16px; border-radius: var(--radius-sm); box-shadow: var(--card-shadow); gap: 12px; border: 1px solid var(--border-soft); transition: box-shadow 0.15s ease; animation: slideUpFade 0.25s ease; }
        .cart-item-row img { width: 55px; height: 55px; min-width: 55px; max-width: 55px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
        .qty-controls { display: flex; align-items: center; gap: 10px; margin-left: auto; background: var(--nzp-brand-green); padding: 5px 9px; border-radius: 8px; color: white; }
        .qty-btn { background: transparent; border: none; color: white; font-weight: 700; font-size: 14px; cursor: pointer; width: 20px; height: 20px; }

        .categories-full-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; padding: 20px 16px; }
        .cat-grid-card { background: var(--surface); padding: 18px 10px; border-radius: var(--radius-md); border: 1px solid var(--border-soft); box-shadow: var(--card-shadow); display: flex; flex-direction: column; align-items: center; text-align: center; cursor: pointer; transition: transform 0.12s; }
        .cat-grid-card:active { transform: scale(0.94); }
        .cat-grid-emoji { font-size: 32px; margin-bottom: 8px; }
        .cat-grid-name { font-size: 12px; font-weight: 700; color: var(--text-dark); }

        .profile-header-banner { background: var(--primary-grad); padding: max(45px, env(safe-area-inset-top)) 20px 45px; text-align: center; color: white; border-bottom-left-radius: 28px; border-bottom-right-radius: 28px; position: relative; }
        .profile-avatar-large { width: 76px; height: 76px; background: white; border-radius: 50%; margin: 0 auto 10px; display: flex; justify-content: center; align-items: center; font-size: 30px; font-weight: 800; color: var(--primary); box-shadow: 0 8px 24px rgba(0,0,0,0.18); border: 3px solid rgba(255,255,255,0.5); }
        .profile-content-body { padding: 0 16px; margin-top: -20px; }
        .profile-menu-card { background: var(--surface); border-radius: var(--radius-md); box-shadow: var(--card-shadow); padding: 10px 0; margin-bottom: 16px; border: 1px solid var(--border-soft); }
        .profile-menu-item { padding: 16px 20px; display: flex; align-items: center; gap: 15px; border-bottom: 1px solid var(--border-soft); cursor: pointer; transition: 0.2s; }
        .profile-menu-item:last-child { border-bottom: none; }
        .profile-menu-icon { width: 38px; height: 38px; border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 16px; }
        .profile-menu-text { flex: 1; font-size: 13px; font-weight: 600; color: var(--text-dark); }
        .profile-menu-chevron { color: #c3c7d1; font-size: 14px; }

        .top-back-bar { padding: max(45px, env(safe-area-inset-top)) 20px 20px; background:var(--surface); display:flex; align-items:center; gap:15px; border-bottom:1px solid var(--border-soft); position: sticky; top:0; z-index:100; }
        .top-back-bar h3 { font-size:16px; font-weight:700; color: var(--text-dark); }
        .royalty-tx-row { display:flex; justify-content:space-between; align-items:center; background:var(--surface); padding:12px 16px; border-radius:var(--radius-sm); margin-bottom:10px; border:1px solid var(--border-soft); }

        .rating-stars { display: flex; gap: 10px; justify-content: center; margin: 10px 0 20px; }
        .rating-stars i { font-size: 26px; color: #d8dae2; cursor: pointer; transition: 0.2s; }
        .rating-stars i.active { color: var(--gold); }

        .category-promo-banners-container { display: flex; flex-direction: column; gap: 14px; padding: 0 16px 30px; }
        .category-promo-banners-container img { width: 100%; aspect-ratio: 16/7; object-fit: contain; background: var(--surface-alt); border-radius: var(--radius-md); box-shadow: var(--card-shadow); }

        .skeleton { background: linear-gradient(90deg, var(--surface-alt) 25%, #e9eaf1 37%, var(--surface-alt) 63%); background-size: 400px 100%; animation: shimmer 1.4s ease infinite; border-radius: var(--radius-sm); }
        .skeleton-restaurant { height: 240px; margin: 0 0 16px; border-radius: var(--radius-md); }
        .skeleton-dish { flex: 0 0 30vw; max-width: 128px; height: 150px; border-radius: var(--radius-sm); }

        .empty-state-box { text-align: center; padding: 50px 24px; color: var(--text-muted); }
        .empty-state-box i { font-size: 40px; color: #d8dae2; margin-bottom: 14px; display: block; }
        .empty-state-box p { font-size: 12.5px; font-weight: 500; line-height: 1.5; }
    </style>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>

<div class="app-container">
    <div id="screen-splash">
        <div class="splash-logo-circle"><i class="fa-solid fa-bolt"></i></div>
        <h1 class="splash-app-name">NZP Now</h1>
        <p class="splash-motto">Everything to Your Doorstep</p>
    </div>

    <!-- AUTH SCREENS -->
    <div id="screen-login" class="app-screen">
        <div class="auth-card">
            <button class="btn-skip-guest" onclick="skipLoginAndBrowse()">Skip <i class="fa-solid fa-arrow-right"></i></button>
            <div class="logo-circle"><i class="fa-solid fa-bolt"></i></div>
            <h3 style="text-align: center; margin-bottom: 5px; font-weight:700; color:var(--text-dark);">Welcome Back</h3>
            <p style="text-align: center; font-size:12px; color:var(--text-muted); margin-bottom: 20px;">Login to track orders, wallet & rewards</p>

            <div class="auth-tabs">
                <div class="auth-tab-btn active" id="login-mode-mobile" onclick="setLoginMode('mobile')">Mobile</div>
                <div class="auth-tab-btn" id="login-mode-email" onclick="setLoginMode('email')">Email</div>
            </div>

            <div id="login-error-log" style="background:#fef2f2; color:#ef4444; padding:10px; border-radius:8px; margin-bottom:15px; font-size:12px; display:none;"></div>

            <div class="input-group" id="login-mobile-group">
                <label>Mobile Number</label>
                <i class="fa-solid fa-phone"></i>
                <input type="tel" id="login-phone" placeholder="10-digit mobile number">
            </div>
            <div class="input-group" id="login-email-group" style="display:none;">
                <label>Email Address</label>
                <i class="fa-solid fa-envelope"></i>
                <input type="email" id="login-email" placeholder="you@example.com">
            </div>
            <div class="input-group">
                <label>Password</label>
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="login-password" placeholder="Enter your password">
            </div>
            <label style="display:flex; align-items:center; gap:8px; font-size:12px; font-weight:600; color:var(--text-muted); margin-bottom:18px;">
                <input type="checkbox" id="login-remember-me" checked style="width:16px; height:16px; accent-color: var(--nzp-brand-green);"> Remember me on this device
            </label>
            <button class="btn-gradient" onclick="loginWithPassword()"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
            <div class="auth-link-row">
                <span onclick="switchScreen('screen-forgot', true)">Forgot Password?</span>
                <span onclick="switchScreen('screen-register', true)">Create Account</span>
            </div>
        </div>
    </div>

    <div id="screen-register" class="app-screen">
        <div class="auth-card" style="margin-top:max(30px, env(safe-area-inset-top));">
            <div class="logo-circle"><i class="fa-solid fa-user-plus"></i></div>
            <h3 style="text-align: center; margin-bottom: 5px; font-weight:700; color:var(--text-dark);">Create Your Account</h3>
            <p style="text-align: center; font-size:12px; color:var(--text-muted); margin-bottom: 20px;">Fast delivery starts with accurate details</p>
            <div id="register-error-log" style="background:#fef2f2; color:#ef4444; padding:10px; border-radius:8px; margin-bottom:15px; font-size:12px; display:none;"></div>

            <div class="input-group"><label>Full Name *</label><i class="fa-solid fa-user"></i><input type="text" id="reg-name" placeholder="Alex Mercer"></div>
            <div class="input-group"><label>Mobile Number *</label><i class="fa-solid fa-phone"></i><input type="tel" id="reg-mobile" placeholder="10-digit mobile number"></div>
            <div class="input-group"><label>Email Address *</label><i class="fa-solid fa-envelope"></i><input type="email" id="reg-email" placeholder="you@example.com"></div>
            <div class="input-group"><label>Password *</label><i class="fa-solid fa-lock"></i><input type="password" id="reg-password" placeholder="Minimum 6 characters"></div>
            <div class="input-group"><label>Confirm Password *</label><i class="fa-solid fa-lock"></i><input type="password" id="reg-confirm-password" placeholder="Re-enter password"></div>

            <div class="input-group">
                <label>GPS Location *</label>
                <i class="fa-solid fa-location-crosshairs"></i>
                <input type="text" id="reg-gps-display" placeholder="Tap the button below to capture" readonly>
            </div>
            <button type="button" class="btn-gradient" style="background:#0284c7; box-shadow:none; margin-bottom:20px;" onclick="captureRegistrationGps()"><i class="fa-solid fa-satellite-dish"></i> Use My Current Location</button>

            <div class="input-group"><label>House / Flat Number *</label><i class="fa-solid fa-house"></i><input type="text" id="reg-house" placeholder="House / Flat No."></div>
            <div class="input-group"><label>Area / Locality *</label><i class="fa-solid fa-map"></i><input type="text" id="reg-area" placeholder="Area / Locality"></div>
            <div class="input-group"><label>Nearest Landmark</label><i class="fa-solid fa-signs-post"></i><input type="text" id="reg-landmark" placeholder="Nearest Landmark (optional)"></div>
            <div class="input-group"><label>PIN Code *</label><i class="fa-solid fa-map-pin"></i><input type="text" id="reg-pincode" placeholder="6-digit PIN code" maxlength="6"></div>

            <button class="btn-gradient" onclick="registerNewUser()"><i class="fa-solid fa-check"></i> Create Account</button>
            <div class="auth-link-row" style="justify-content:center;">
                <span onclick="switchScreen('screen-login', true)">Already have an account? Login</span>
            </div>
        </div>
    </div>

    <div id="screen-forgot" class="app-screen">
        <div class="auth-card">
            <div class="logo-circle"><i class="fa-solid fa-key"></i></div>
            <h3 style="text-align: center; margin-bottom: 5px; font-weight:700; color:var(--text-dark);">Reset Password</h3>
            <p style="text-align: center; font-size:12px; color:var(--text-muted); margin-bottom: 25px;">Verify your mobile & email to set a new password</p>
            <div id="forgot-error-log" style="background:#fef2f2; color:#ef4444; padding:10px; border-radius:8px; margin-bottom:15px; font-size:12px; display:none;"></div>
            <div class="input-group"><label>Registered Mobile Number</label><i class="fa-solid fa-phone"></i><input type="tel" id="forgot-mobile" placeholder="10-digit mobile number"></div>
            <div class="input-group"><label>Registered Email Address</label><i class="fa-solid fa-envelope"></i><input type="email" id="forgot-email" placeholder="you@example.com"></div>
            <div class="input-group"><label>New Password</label><i class="fa-solid fa-lock"></i><input type="password" id="forgot-new-password" placeholder="Minimum 6 characters"></div>
            <button class="btn-gradient" onclick="resetForgottenPassword()"><i class="fa-solid fa-rotate"></i> Reset Password</button>
            <div class="auth-link-row" style="justify-content:center;"><span onclick="switchScreen('screen-login', true)">Back to Login</span></div>
        </div>
    </div>

    <!-- MAIN HOME SCREEN -->
    <div id="screen-home" class="app-screen">
        <div class="app-header">
            <div class="header-top-row">
                <div class="delivery-slot-container">
                    <div class="header-line-1"><i class="fa-solid fa-bolt" style="font-size:13px;"></i> NZP Now Delivery To</div>
                    <button class="location-clickable-trigger" onclick="openAddressCaptureReferenceOverlay()">
                        <div class="location-subtext" id="header-location-string">
                            Select Location... <i class="fa-solid fa-caret-down"></i>
                        </div>
                    </button>
                </div>
                <div class="top-right-profile-box">
                    <div class="notification-bell" onclick="switchScreen('screen-notifications')">
                        <i class="fa-regular fa-bell"></i>
                        <div class="notification-badge" id="notif-badge"></div>
                    </div>
                    <button class="profile-avatar-btn" onclick="switchScreen('screen-profile-view')"><i class="fa-regular fa-user"></i></button>
                </div>
            </div>
            
            <div class="search-container">
                <i class="fa-solid fa-magnifying-glass search-icon" onclick="triggerSearchByIcon()"></i>
                <input type="text" id="store-search-input" placeholder="Search vegetables, items & munchies..." onkeyup="handleSearchInput(event)">
                <i class="fa-solid fa-microphone mic-icon" onclick="startVoiceSearch()"></i>
                <div id="search-suggestions-box" class="search-suggestions-box"></div>
            </div>
        </div>

        <div class="offer-strip" style="margin-top:12px;"><i class="fa-solid fa-bolt"></i> Free delivery above ₹499 within 1km &nbsp;•&nbsp; New here? Use code <b>&nbsp;WELCOME10</b></div>

        <div class="home-mega-tabs">
            <div class="home-tab active" data-tab="food" id="tab-btn-food" onclick="switchHomeTab('food')">
                <span class="tab-icon">🍔</span><span class="tab-text">Food</span>
            </div>
            <div class="home-tab" data-tab="grocery" id="tab-btn-grocery" onclick="switchHomeTab('grocery')">
                <span class="tab-icon">🛒</span><span class="tab-text">Grocery</span>
            </div>
            <div class="home-tab" data-tab="fish" id="tab-btn-fish" onclick="switchHomeTab('fish')">
                <span class="tab-icon">🥩</span><span class="tab-text">Fish & Meat</span>
            </div>
            <div class="home-tab" data-tab="gifts" id="tab-btn-gifts" onclick="switchHomeTab('gifts')">
                <span class="tab-icon">🎁</span><span class="tab-text">Gifts</span>
            </div>
        </div>

        <!-- TABS BODY PANELS -->
        <div id="tab-content-food" class="home-tab-content active">
            <div class="category-scroller">
                <div class="category-node" onclick="openCategoryPage('Food', 'Biryani')"><div class="category-icon-box">🍚</div><span>Biryani</span></div>
                <div class="category-node" onclick="openCategoryPage('Food', 'Pizza')"><div class="category-icon-box">🍕</div><span>Pizza</span></div>
                <div class="category-node" onclick="openCategoryPage('Food', 'Burger')"><div class="category-icon-box">🍔</div><span>Burger</span></div>
                <div class="category-node" onclick="openCategoryPage('Food', 'Chinese')"><div class="category-icon-box">🍜</div><span>Chinese</span></div>
                <div class="category-node" onclick="openCategoryPage('Food', 'Desserts')"><div class="category-icon-box">🍦</div><span>Desserts</span></div>
            </div>
            <div class="promo-slider-container" id="promo-banner-food"></div>
            <div class="promo-dots" id="promo-dots-food"></div>
            <div class="section-title"><span>Top Ordered Items</span></div>
            <div class="horizontal-grid" id="food-top-items"><div class="skeleton skeleton-dish"></div><div class="skeleton skeleton-dish"></div><div class="skeleton skeleton-dish"></div></div>
            <div class="section-title"><span>Nearest & Top Rated</span></div>
            <div class="filter-chip-row" id="restaurant-filter-chips">
                <button class="filter-chip active" data-filter="all" onclick="applyRestaurantFilter('all', this)"><i class="fa-solid fa-list"></i> All</button>
                <button class="filter-chip" data-filter="rating" onclick="applyRestaurantFilter('rating', this)"><i class="fa-solid fa-star"></i> Rating 4.0+</button>
                <button class="filter-chip" data-filter="fast" onclick="applyRestaurantFilter('fast', this)"><i class="fa-solid fa-bolt"></i> Fast Delivery</button>
                <button class="filter-chip" data-filter="offers" onclick="applyRestaurantFilter('offers', this)"><i class="fa-solid fa-tags"></i> Offers</button>
            </div>
            <div class="restaurants-grid" id="food-restaurants-grid"><div class="skeleton skeleton-restaurant"></div><div class="skeleton skeleton-restaurant"></div></div>
        </div>

        <div id="tab-content-grocery" class="home-tab-content">
            <div class="category-scroller">
                <div class="category-node" onclick="openCategoryPage('Vegetables')"><div class="category-icon-box">🥬</div><span>Vegetables</span></div>
                <div class="category-node" onclick="openCategoryPage('Fruits')"><div class="category-icon-box">🍎</div><span>Fruits</span></div>
                <div class="category-node" onclick="openCategoryPage('Grocery')"><div class="category-icon-box">🛒</div><span>Grocery</span></div>
                <div class="category-node" onclick="openCategoryPage('Snacks')"><div class="category-icon-box">🍟</div><span>Snacks</span></div>
            </div>
            <div class="promo-slider-container" id="promo-banner-grocery"></div>
            <div class="promo-dots" id="promo-dots-grocery"></div>
            <div class="section-title"><span>Bestsellers</span></div>
            <div class="horizontal-grid" id="bestsellers-render-engine"></div>
            <div class="section-title"><span>Trending Essentials</span></div>
            <div class="horizontal-grid" id="dishes-render-engine"></div>
            <div id="dynamic-categories-render-engine"></div>
        </div>

        <div id="tab-content-fish" class="home-tab-content">
            <div class="category-scroller">
                <div class="category-node" onclick="openCategoryPage('Fish & Chicken', 'Fish')"><div class="category-icon-box">🐟</div><span>Fish</span></div>
                <div class="category-node" onclick="openCategoryPage('Fish & Chicken', 'Chicken')"><div class="category-icon-box">🍗</div><span>Chicken</span></div>
                <div class="category-node" onclick="openCategoryPage('Fish & Chicken', 'Mutton')"><div class="category-icon-box">🥩</div><span>Mutton</span></div>
            </div>
            <div class="promo-slider-container" id="promo-banner-fish"></div>
            <div class="promo-dots" id="promo-dots-fish"></div>
            <div class="section-title"><span>Fresh Meat & Seafood</span></div>
            <div class="wrap-grid" id="fish-items-grid"></div>
        </div>

        <div id="tab-content-gifts" class="home-tab-content">
            <div class="category-scroller">
                <div class="category-node" onclick="openCategoryPage('Gifts', 'For Him')"><div class="category-icon-box">👨</div><span>For Him</span></div>
                <div class="category-node" onclick="openCategoryPage('Gifts', 'For Her')"><div class="category-icon-box">👩</div><span>For Her</span></div>
                <div class="category-node" onclick="openCategoryPage('Gifts', 'Occasions')"><div class="category-icon-box">🎉</div><span>Occasions</span></div>
                <div class="category-node" onclick="openCategoryPage('Gifts', 'Chocolates')"><div class="category-icon-box">🍫</div><span>Chocolates</span></div>
            </div>
            <div class="promo-slider-container" id="promo-banner-gifts"></div>
            <div class="promo-dots" id="promo-dots-gifts"></div>
            <div class="section-title"><span>Exclusive Gifts</span></div>
            <div class="wrap-grid" id="gifts-items-grid"></div>
        </div>
    </div>

    <!-- RESTAURANT MENU SPECIFIC SCREEN -->
    <div id="screen-restaurant-menu" class="app-screen" style="padding-bottom:0;">
        <div class="pdp-hero-img-wrap" style="height: 180px;">
            <div class="pdp-back-btn" onclick="history.back()"><i class="fa-solid fa-arrow-left" style="color:#0f172a;"></i></div>
            <img id="rest-menu-cover" src="">
        </div>
        <div style="padding: 16px; background: var(--surface); border-bottom: 1px solid var(--border-soft);">
            <h2 id="rest-menu-name" style="font-size: 22px; font-weight: 800; color: var(--text-dark);">Restaurant Name</h2>
            <p id="rest-menu-cuisine" style="font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">Cuisine • 30 mins</p>
            <div id="rest-menu-offer-container" style="margin-bottom: 10px;"></div>
            <div id="rest-menu-coupons-list" style="display:flex; flex-direction:column; gap:8px; margin-top:12px;"></div>
        </div>
        <div class="petuk-food-grid" id="rest-menu-dishes-grid" style="padding-top: 16px;"></div>
    </div>

    <!-- VENDOR CATEGORY / SIDEBAR PAGE -->
    <div id="screen-vendor-category" class="app-screen" style="padding-bottom:0;">
        <div class="top-back-bar">
            <i class="fa-solid fa-arrow-left" onclick="switchScreen('screen-home')" style="cursor:pointer; font-size:18px;"></i>
            <h3 id="vendor-cat-page-title">Category</h3>
        </div>
        <div class="vendor-cat-layout">
            <div class="vendor-cat-sidebar" id="vendor-cat-sidebar"></div>
            <div class="vendor-cat-content" id="vendor-cat-content"></div>
        </div>
    </div>

    <!-- LEGACY PETUK SCREEN -->
    <div id="screen-petuk" class="app-screen" style="padding-bottom:0;">
        <div class="top-back-bar">
            <i class="fa-solid fa-arrow-left" onclick="switchScreen('screen-home')" style="cursor:pointer; font-size:18px;"></i>
            <h3>Trending / Petuk</h3>
        </div>
        <div class="petuk-food-grid" id="petuk-food-render-engine"></div>
    </div>

    <!-- PRODUCT DETAIL PAGE (PDP) -->
    <div id="screen-product-detail" class="app-screen" style="padding-bottom:0; background:var(--surface);">
        <div class="pdp-hero-img-wrap">
            <div class="pdp-back-btn" onclick="history.back()"><i class="fa-solid fa-arrow-left" style="color:#0f172a;"></i></div>
            <div class="pdp-wishlist-btn" id="pdp-wishlist-btn" onclick="toggleWishlist(currentPdpId, event)"><i class="fa-solid fa-heart"></i></div>
            <img id="pdp-img" src="">
        </div>
        <div class="pdp-body">
            <div id="pdp-diet-row" style="display:none;"><span class="pdp-diet-dot" id="pdp-diet-dot"></span><span id="pdp-diet-label" style="font-size:11px; font-weight:700; color:var(--text-muted);"></span></div>
            <h2 class="pdp-title" id="pdp-name">Product Name</h2>
            <div id="pdp-size-wrap"></div>
            <div class="pdp-price-row">
                <span class="now" id="pdp-price-now">₹0</span>
                <span class="was" id="pdp-price-was"></span>
                <span class="off" id="pdp-price-off"></span>
            </div>
            <div id="pdp-stock-warning" style="display:none; background:#fef2f2; color:#ef4444; font-size:11.5px; font-weight:700; padding:8px 12px; border-radius:8px; margin-bottom:12px;"><i class="fa-solid fa-circle-exclamation"></i> Currently out of stock</div>

            <div id="pdp-variants-block" style="display:none;">
                <div class="pdp-section-label">Select Size / Weight</div>
                <div class="pdp-variant-row" id="pdp-variant-row"></div>
            </div>

            <div class="pdp-section-label">About this item</div>
            <p class="pdp-desc" id="pdp-desc">No description available.</p>

            <div class="pdp-section-label">Quantity</div>
            <div class="pdp-qty-stepper">
                <button onclick="adjustPdpQty(-1)"><i class="fa-solid fa-minus"></i></button>
                <span id="pdp-qty">1</span>
                <button onclick="adjustPdpQty(1)"><i class="fa-solid fa-plus"></i></button>
            </div>

            <div class="pdp-section-label">You may also like</div>
            <div class="horizontal-grid" id="pdp-related-grid"></div>
        </div>
        <div class="pdp-sticky-footer">
            <div class="pdp-sticky-total"><b id="pdp-total-price">₹0</b><span>Total</span></div>
            <button class="btn-gradient" id="pdp-add-btn" style="flex:1;" onclick="addToCartFromDetail()"><i class="fa-solid fa-basket-shopping"></i> Add to Cart</button>
        </div>
    </div>

    <!-- NOTIFICATIONS SCREEN -->
    <div id="screen-notifications" class="app-screen">
        <div class="top-back-bar">
            <i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i>
            <h3>Notifications</h3>
        </div>
        <div id="notifications-list" style="padding-top:10px;"></div>
    </div>

    <!-- SEARCH RESULTS SCREEN -->
    <div id="screen-search-results" class="app-screen">
        <div class="top-back-bar">
            <i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i>
            <h3 id="search-results-query-text">Search Results</h3>
        </div>
        <div class="wrap-grid" id="search-results-render-engine"></div>
    </div>

    <!-- ALL CATEGORIES SCREEN -->
    <div id="screen-all-categories" class="app-screen">
        <div class="top-back-bar">
            <i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i>
            <h3>Explore Categories</h3>
        </div>
        <div class="categories-full-grid">
            <div class="cat-grid-card" onclick="openCategoryPage('Vegetables')"><div class="cat-grid-emoji">🥬</div><div class="cat-grid-name">Vegetables</div></div>
            <div class="cat-grid-card" onclick="openCategoryPage('Fruits')"><div class="cat-grid-emoji">🍎</div><div class="cat-grid-name">Fruits</div></div>
            <div class="cat-grid-card" onclick="openCategoryPage('Grocery')"><div class="cat-grid-emoji">🛒</div><div class="cat-grid-name">Grocery</div></div>
            <div class="cat-grid-card" onclick="switchHomeTab('food')"><div class="cat-grid-emoji">🍔</div><div class="cat-grid-name">Food</div></div>
            <div class="cat-grid-card" onclick="openCategoryPage('Fish & Chicken', 'Chicken')"><div class="cat-grid-emoji">🍗</div><div class="cat-grid-name">Fish & Chicken</div></div>
        </div>
        <div class="category-promo-banners-container" id="category-promo-banners-container"></div>
    </div>

    <!-- PROFILE MANAGEMENT VIEW -->
    <div id="screen-profile-view" class="app-screen" style="background:#f1f5f9; padding-bottom:100px;">
        <div class="profile-header-banner">
            <div style="display:flex; justify-content:space-between; padding-bottom:10px;">
                <i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i>
                <span style="font-weight:700; font-size:14px;">Profile</span>
                <i class="fa-solid fa-gear" style="font-size:18px;"></i>
            </div>
            <div class="profile-avatar-large" id="prof-avatar-letter">N</div>
            <h2 style="font-weight:800; font-size:22px; margin-bottom:4px;" id="prof-render-name-gorgeous">Loading...</h2>
            <p style="font-size:13px; opacity:0.9; font-weight:500;" id="prof-render-phone-gorgeous">+91 xxxxxxxxxx</p>
        </div>
        
        <div class="profile-content-body">
            <div class="profile-menu-card">
                <div class="profile-menu-item" onclick="switchScreen('screen-my-orders')"><div class="profile-menu-icon" style="background:#eff6ff; color:#3b82f6;"><i class="fa-solid fa-box-open"></i></div><div class="profile-menu-text">Your Orders</div><i class="fa-solid fa-chevron-right profile-menu-chevron"></i></div>
                <div class="profile-menu-item" onclick="switchScreen('screen-my-addresses')"><div class="profile-menu-icon" style="background:#fefce8; color:#eab308;"><i class="fa-solid fa-location-dot"></i></div><div class="profile-menu-text">Address Book</div><i class="fa-solid fa-chevron-right profile-menu-chevron"></i></div>
                <div class="profile-menu-item" onclick="switchScreen('screen-my-rewards')"><div class="profile-menu-icon" style="background:#fcf5ff; color:#a855f7;"><i class="fa-solid fa-wallet"></i></div><div class="profile-menu-text">Wallet & Rewards</div><i class="fa-solid fa-chevron-right profile-menu-chevron"></i></div>
                <div class="profile-menu-item" onclick="switchScreen('screen-wishlist'); loadWishlistScreen();"><div class="profile-menu-icon" style="background:#fef2f2; color:#ef4444;"><i class="fa-solid fa-heart"></i></div><div class="profile-menu-text">Wishlist</div><i class="fa-solid fa-chevron-right profile-menu-chevron"></i></div>
                <div class="profile-menu-item" onclick="switchScreen('screen-referral'); loadReferralScreen();"><div class="profile-menu-icon" style="background:#eefdf5; color:#059669;"><i class="fa-solid fa-gift"></i></div><div class="profile-menu-text">Refer & Earn</div><i class="fa-solid fa-chevron-right profile-menu-chevron"></i></div>
            </div>

            <div class="profile-menu-card">
                <div class="profile-menu-item theme-toggle-row" style="cursor:default;"><div class="profile-menu-icon" style="background:#eef2ff; color:#6366f1;"><i class="fa-solid fa-moon"></i></div><div class="profile-menu-text">Dark Mode</div><div class="theme-switch" id="theme-toggle-switch" onclick="toggleDarkMode()"></div></div>
            </div>

            <div class="profile-menu-card">
                <div class="profile-menu-item" onclick="shareNzpApp()"><div class="profile-menu-icon" style="background:#fff7ed; color:#f97316;"><i class="fa-solid fa-share-nodes"></i></div><div class="profile-menu-text">Share our app</div><i class="fa-solid fa-chevron-right profile-menu-chevron"></i></div>
                <div class="profile-menu-item" onclick="switchScreen('screen-support')"><div class="profile-menu-icon" style="background:#f0fdf4; color:#22c55e;"><i class="fa-solid fa-headset"></i></div><div class="profile-menu-text">Customer Support</div><i class="fa-solid fa-chevron-right profile-menu-chevron"></i></div>
                <div class="profile-menu-item" onclick="switchScreen('screen-policy')"><div class="profile-menu-icon" style="background:#fff1f2; color:#f43f5e;"><i class="fa-solid fa-circle-info"></i></div><div class="profile-menu-text">About Us / Policies</div><i class="fa-solid fa-chevron-right profile-menu-chevron"></i></div>
            </div>

            <div class="profile-menu-card">
                <div class="profile-menu-item" onclick="terminateUserSession()"><div class="profile-menu-icon" style="background:#fef2f2; color:#ef4444;"><i class="fa-solid fa-power-off"></i></div><div class="profile-menu-text" style="color:#ef4444;">Log Out</div></div>
            </div>
        </div>
    </div>

    <!-- TRACKING/HISTORY SCREENS -->
    <div id="screen-my-orders" class="app-screen">
        <div class="top-back-bar"><i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i><h3>Your Order History</h3></div>
        <div id="active-orders-tracking-pipeline" style="padding:10px 0 20px 0;"></div>
    </div>
    
    <div id="screen-my-addresses" class="app-screen">
        <div class="top-back-bar"><i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i><h3>Address Book</h3></div>
        <div style="padding: 16px;"><div style="background:white; border-radius:12px; padding:16px; box-shadow:var(--card-shadow); border:1px solid #e2e8f0; display:flex; gap:12px;"><div style="width: 36px; height: 36px; background: #f0fdf4; border-radius: 8px; display: flex; justify-content: center; align-items: center; color: var(--nzp-brand-green); font-size: 16px;"><i class="fa-solid fa-house"></i></div><div><h5 style="font-size:14px; font-weight:700;">Current Delivery Address</h5><p style="font-size:12px; color:var(--text-muted); margin-top:4px; line-height:1.4;" id="address-book-render">Loading...</p></div></div></div>
    </div>

    <div id="screen-my-rewards" class="app-screen">
        <div class="top-back-bar"><i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i><h3>Wallet & Royalty Rewards</h3></div>
        <div style="padding: 20px 16px;">
            <div style="background: linear-gradient(135deg, #1e1e1e, #333); border-radius: 16px; padding: 25px; text-align: center; color: white; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
                <i class="fa-solid fa-wallet" style="font-size: 32px; color: #fbbf24; margin-bottom: 10px;"></i>
                <h4 style="font-size: 14px; opacity: 0.9;">Available Wallet Balance</h4>
                <div style="font-size: 36px; font-weight: 800; color: #fef3c7;" id="reward-balance-amount">₹0.00</div>
                <button class="btn-gradient" style="margin-top:16px; background:#fbbf24; color:#1e1e1e; box-shadow:none;" onclick="showCustomAlert('Recharge Wallet', 'Online wallet recharge via UPI/Card is coming soon. Your Royalty Cashback is credited automatically on every delivered order.', 'info')"><i class="fa-solid fa-plus"></i> Recharge Wallet</button>
            </div>
            <p style="font-size: 12px; color: var(--text-muted); text-align: center; margin-top: 15px; font-weight: 500;">Earn 1.2% guaranteed royalty cash back directly into your account on every successfully delivered order!</p>
            <div style="margin-top: 30px;"><h4 style="font-size: 14px; font-weight: 700; color: var(--text-dark); margin-bottom: 12px;">Transaction History</h4><div id="royalty-history-list"></div></div>
        </div>
    </div>

    <div id="screen-wishlist" class="app-screen">
        <div class="top-back-bar"><i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i><h3>My Wishlist</h3></div>
        <div id="wishlist-render-engine" style="padding-top:10px;"></div>
    </div>

    <div id="screen-referral" class="app-screen">
        <div class="top-back-bar"><i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i><h3>Refer & Earn</h3></div>
        <div class="referral-hero">
            <i class="fa-solid fa-gift" style="font-size:32px; margin-bottom:8px;"></i>
            <h3 style="font-size:16px; font-weight:700;">Invite Friends, Earn Rewards</h3>
            <p style="font-size:12px; opacity:0.9; margin-top:6px;">Share your code — you and your friend both earn wallet credit on their first order.</p>
            <div class="referral-code-box" id="referral-code-display">LOADING</div>
            <button class="btn-gradient" style="margin-top:16px; background:white; color:var(--nzp-brand-green); box-shadow:none;" onclick="shareReferralCode()"><i class="fa-solid fa-share-nodes"></i> Share Code</button>
        </div>
        <div style="padding:0 16px;">
            <div class="wallet-summary-card" style="margin:0 0 16px; display:flex; justify-content:space-between; align-items:center;">
                <span style="font-size:13px; font-weight:700; color:var(--text-dark);">Total Referral Earnings</span>
                <span style="font-size:18px; font-weight:800; color:var(--nzp-brand-green);" id="referral-earnings-amount">₹0.00</span>
            </div>
            <h4 style="font-size:14px; font-weight:700; color:var(--text-dark); margin-bottom:12px;">Referral History</h4><div id="referral-history-list"></div>
        </div>
    </div>

    <div id="screen-support" class="app-screen">
        <div class="top-back-bar"><i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i><h3>Customer Support</h3></div>
        <div style="padding: 16px;"><div style="background:white; border-radius:14px; box-shadow:var(--card-shadow); border:1px solid #e2e8f0; overflow:hidden;"><div style="padding:16px; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; gap:12px;"><div style="width: 40px; height: 40px; background: #eff6ff; border-radius: 50%; display: flex; justify-content: center; align-items: center; color: #3b82f6;"><i class="fa-solid fa-phone"></i></div><div><div style="font-size:11px; color:var(--text-muted); font-weight:600;">Call Us (8 AM to 11 PM)</div><div style="font-size:15px; font-weight:700; color:#000;">8884858805</div></div></div><div style="padding:16px; display:flex; align-items:center; gap:12px;"><div style="width: 40px; height: 40px; background: #fff1f2; border-radius: 50%; display: flex; justify-content: center; align-items: center; color: #f43f5e;"><i class="fa-solid fa-envelope"></i></div><div><div style="font-size:11px; color:var(--text-muted); font-weight:600;">Email Us</div><div style="font-size:14px; font-weight:700; color:#000;">hitobiplob@gmail.com</div></div></div></div></div>
    </div>
    <div id="screen-policy" class="app-screen">
        <div class="top-back-bar"><i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i><h3>About Us / Policies</h3></div>
        <div style="padding: 20px; font-size: 12px; color: var(--text-muted); line-height: 1.6;">
            <h4 style="font-size:14px; color:var(--text-dark); margin-bottom:8px;">Welcome to NZP Now</h4><p style="margin-bottom:16px;">We are your premier delivery partner dedicated to bringing everything you need straight to your doorstep safely, efficiently, and with care. Our goal is to save your valuable time.</p>
            <h4 style="font-size:14px; color:var(--text-dark); margin-bottom:8px;">Cancellation Policy</h4><p style="margin-bottom:16px;">Orders cannot be cancelled once packed or shipped. Please carefully review items in your cart prior to checkout.</p>
            <h4 style="font-size:14px; color:var(--text-dark); margin-bottom:8px;">Refund Policy</h4><p>If an item arrives damaged or is missing, please contact our support within 24 hours of delivery. Refunds are processed to the original payment method or as Royalty points within 3-5 business days.</p>
        </div>
    </div>

    <!-- CHECKOUT SCREEN -->
    <div id="screen-checkout" class="app-screen">
        <div class="top-back-bar"><i class="fa-solid fa-arrow-left" onclick="history.back()" style="cursor:pointer; font-size:18px;"></i><h3>Checkout</h3></div>
        
        <div class="delivery-instructions-box" style="margin-top: 16px;">
            <label style="display:flex; justify-content:space-between; align-items:center;">Select Delivery Slot <span style="background:#fefce8; color:#eab308; padding:2px 6px; border-radius:4px; font-size:9px; font-weight:800; border:1px solid #fde047;"><i class="fa-solid fa-bolt"></i> ASAP = +₹10</span></label>
            <select id="delivery-slot-picker" onchange="recalculateCartMetricState()" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; font-size: 13px; font-weight: 600; outline: none; font-family: inherit; background:#f8fafc; color: var(--text-dark);"></select>
        </div>

        <div id="checkout-items-bucket-list"></div>

        <div class="coupon-box">
            <i class="fa-solid fa-ticket"></i>
            <input type="text" id="coupon-input" placeholder="Have a coupon code?">
            <button onclick="applyCoupon()">APPLY</button>
        </div>

        <label class="royalty-usage-card">
            <input type="checkbox" id="use-royalty-cb" onchange="toggleRoyalty()">
            <label for="use-royalty-cb" id="checkout-royalty-label">Use Royalty Balance<span>₹0.00 available</span></label>
            <i class="fa-solid fa-crown" style="color: #eab308; font-size: 20px;"></i>
        </label>

        <div class="delivery-instructions-box" style="border: 1px solid #3b82f6;">
            <label style="color:#2563eb;"><i class="fa-solid fa-hand-holding-heart"></i> Tip your delivery partner</label>
            <div style="display:flex; gap:10px; margin-top:8px; overflow-x:auto; padding-bottom:5px;" id="tip-options-container">
                <button class="bs-filter-chip active" onclick="applyTip(0, this)" style="padding:6px 12px; border-radius:8px; border:1px solid #cbd5e1; background:white; font-size:12px; font-weight:600; cursor:pointer;">No Tip</button>
                <button class="bs-filter-chip" onclick="applyTip(10, this)" style="padding:6px 12px; border-radius:8px; border:1px solid #cbd5e1; background:white; font-size:12px; font-weight:600; cursor:pointer;">₹10</button>
                <button class="bs-filter-chip" onclick="applyTip(20, this)" style="padding:6px 12px; border-radius:8px; border:1px solid #cbd5e1; background:white; font-size:12px; font-weight:600; cursor:pointer;">₹20</button>
                <button class="bs-filter-chip" onclick="applyTip(50, this)" style="padding:6px 12px; border-radius:8px; border:1px solid #cbd5e1; background:white; font-size:12px; font-weight:600; cursor:pointer;">₹50</button>
            </div>
            <p style="font-size:10px; color:var(--text-muted); margin-top:6px;">100% of your tip goes to your delivery partner. They are working hard!</p>
        </div>

        <div class="checkout-bill-card">
            <div class="bill-header-title">Bill Details</div>
            <div class="bill-row-item"><span>Total Items Price</span><div class="right-aligned-value-box"><span id="bill-subtotal-val">₹0.00</span></div></div>
            <div class="bill-row-item" id="coupon-discount-row" style="display:none; color: #16a34a; font-weight: 700;"><span>Coupon Discount</span><div class="right-aligned-value-box"><span id="bill-coupon-val">-₹0.00</span></div></div>
            <div class="bill-row-item" id="royalty-discount-row" style="display:none; color: #eab308; font-weight: 700;"><span>Royalty Applied</span><div class="right-aligned-value-box"><span id="bill-royalty-val">-₹0.00</span></div></div>
            <div class="bill-row-item"><span>Packaging Charges</span><div class="right-aligned-value-box"><span style="text-decoration:line-through; color:var(--text-muted); font-weight:500;">₹20.00</span><span style="color:#0c8346; font-weight:800;">FREE</span></div></div>
            <div class="bill-row-item"><span>Handling Fee</span><div class="right-aligned-value-box"><span>₹2.00</span></div></div>
            <div class="bill-row-item"><span>Delivery Charge</span><div class="right-aligned-value-box"><span id="bill-delivery-charge-val">₹20.00</span></div></div>
            <div class="bill-row-item" id="delivery-tip-row" style="display:none; color: #3b82f6; font-weight: 700;"><span>Delivery Tip</span><div class="right-aligned-value-box"><span id="bill-tip-val">₹0.00</span></div></div>
            <div class="bill-row-item"><span>Total Saved</span><div class="right-aligned-value-box"><span class="blue-saved-badge" id="bill-savings-indicator">Saved ₹0</span></div></div>
            <div class="bill-row-item grand-total-row"><span>Grand Total</span><span id="bill-grand-total-val">₹0.00</span></div>
        </div>

        <div class="red-delivery-threshold-warning" id="bill-delivery-warning-alert">Shop for ₹500 more to get FREE delivery</div>
        <div id="free-delivery-progress-wrap" style="display:none; margin: 0 16px 12px; background: var(--surface); border-radius: var(--radius-sm); padding: 10px 12px; box-shadow: var(--card-shadow); border: 1px solid var(--border-soft);">
            <div style="height:6px; border-radius:4px; background:var(--surface-alt); overflow:hidden;"><div id="free-delivery-progress-bar" style="height:100%; width:0%; background:var(--primary-grad); border-radius:4px; transition: width 0.4s var(--ease-spring);"></div></div>
        </div>

        <div class="delivery-instructions-box"><label>Delivery Instructions</label><textarea id="checkout-delivery-instructions" rows="2" placeholder="e.g. Leave at the gate, Don't ring bell..."></textarea></div>

        <div class="payment-method-box">
            <h5 style="font-size: 13px; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Select Payment Method</h5>
            <label style="display: flex; align-items: center; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9; cursor: pointer;">
                <div style="display: flex; align-items: center; gap: 10px;"><div style="width: 32px; height: 32px; background: #f0f9ff; border-radius: 8px; display: flex; justify-content: center; align-items: center; color: #0284c7;"><i class="fa-solid fa-credit-card"></i></div><div><div style="font-size: 13px; font-weight: 700; color: #000;">Pay Online (Razorpay)</div><div style="font-size: 11px; color: var(--text-muted);">UPI, Cards, Wallets, NetBanking</div></div></div>
                <input type="radio" name="payment_method" value="razorpay" checked style="accent-color: var(--nzp-brand-green); width: 18px; height: 18px;">
            </label>
            <label style="display: flex; align-items: center; justify-content: space-between; padding: 10px 0; cursor: pointer;">
                <div style="display: flex; align-items: center; gap: 10px;"><div style="width: 32px; height: 32px; background: #f0fdf4; border-radius: 8px; display: flex; justify-content: center; align-items: center; color: #16a34a;"><i class="fa-solid fa-money-bill"></i></div><div><div style="font-size: 13px; font-weight: 700; color: #000;">Cash on Delivery</div><div style="font-size: 11px; color: var(--text-muted);">Pay cash to the executive</div></div></div>
                <input type="radio" name="payment_method" value="cod" style="accent-color: var(--nzp-brand-green); width: 18px; height: 18px;">
            </label>
        </div>

        <div class="address-action-green-box">
            <div class="add-new-address-trigger" onclick="openAddressCaptureReferenceOverlay()"><i class="fa-solid fa-plus"></i> Add new address / Edit location &gt;</div>
            <div id="saved-address-output-container" style="margin-bottom:6px;"><div class="saved-address-display-row"><i class="fa-solid fa-location-dot" style="color:var(--nzp-brand-green);"></i><span id="saved-address-text-node">No structured delivery context specified yet.</span></div></div>
            <button class="btn-green-proceed" onclick="processCheckoutFlow()">Choose Address & Pay Securely</button>
            <div style="display:flex; justify-content:center; gap:16px; margin-top:4px;">
                <span style="font-size:10px; color:var(--text-muted); font-weight:600; display:flex; align-items:center; gap:4px;"><i class="fa-solid fa-shield-halved" style="color:var(--nzp-brand-green);"></i> Secure Payments</span>
                <span style="font-size:10px; color:var(--text-muted); font-weight:600; display:flex; align-items:center; gap:4px;"><i class="fa-solid fa-rotate-left" style="color:var(--nzp-brand-green);"></i> Easy Returns</span>
            </div>
        </div>
    </div>

    <!-- ORDER AGAIN / THANKS MODALS -->
    <div id="screen-orders" class="app-screen">
        <div class="top-back-bar"><h3>Order Again</h3></div>
        <div style="padding:10px 16px 5px;"><p style="font-size:11px; color: var(--text-muted);">Your most frequently purchased items</p></div>
        <div class="wrap-grid" id="order-again-render-engine"></div>
    </div>

    <div id="screen-thanks" class="app-screen" style="text-align:center; padding-top:70px;">
        <div style="width:85px; height:85px; background:#d1fae5; border-radius:50%; display:flex; justify-content:center; align-items:center; margin:0 auto 25px; color:#10b981; font-size:42px;"><i class="fa-solid fa-circle-check"></i></div>
        <h2 style="font-weight:800; color:var(--text-dark);">Order Sent for Approval!</h2>
        <div style="padding:20px 40px; display:flex; flex-direction:column; gap:14px;"><button class="btn-gradient" onclick="switchScreen('screen-my-orders')">View Orders History</button><button class="btn-gradient" style="background:#cbd5e1; color:var(--text-dark);" onclick="switchScreen('screen-home')">Return to Storefront</button></div>
    </div>

    <!-- MAP OVERLAYS -->
    <div class="address-form-overlay-modal" id="address-form-modal-overlay">
        <div class="address-form-content-card">
            <div class="address-form-header"><h4>Add address details</h4><i class="fa-solid fa-xmark" style="cursor:pointer; font-size:22px; color:var(--text-muted);" onclick="closeAddressCaptureReferenceOverlay()"></i></div>
            <div class="map-search-container"><i class="fa-solid fa-magnifying-glass map-search-icon"></i><input type="text" id="location-search-input" placeholder="Search for your area, apartment, or street..." oninput="handleLocationSearch(event)"><div id="location-search-suggestions"></div></div>
            <div id="map-container"></div>
            <div class="map-instruction"><i class="fa-solid fa-map-pin" style="color:var(--nzp-brand-green);"></i> Drag the map pin to select your exact location</div>
            <div class="reference-form-row"><div class="reference-form-icon"><i class="fa-solid fa-location-crosshairs"></i></div><div class="reference-form-body"><div class="reference-form-label">Delivery Location</div><div class="reference-form-value" id="addr-street-mock">Locating...</div><div class="reference-form-label" style="text-transform:none; margin-top:2px;" id="addr-city-mock">...</div></div><button class="reference-form-change-link" onclick="acquireHeaderLiveLocation()"><i class="fa-solid fa-location-arrow"></i> Locate Me</button></div>
            <input type="text" class="address-input-box" id="form-input-house-details" placeholder="House No. / Tower No. / Floor">
            <input type="text" class="address-input-box" id="form-input-landmark" placeholder="Nearest Landmark (Optional, e.g. Opposite Metro)">
            <h5 style="font-size:13px; font-weight:800; color:var(--text-dark); margin-bottom:10px;">Contact details</h5>
            <div class="contact-toggle-container"><label class="radio-inline-label"><input type="radio" name="contact-recipient-toggle" value="Myself" checked onclick="toggleContactFieldsState(true)"> Myself</label><label class="radio-inline-label"><input type="radio" name="contact-recipient-toggle" value="Someone else" onclick="toggleContactFieldsState(false)"> Someone else</label></div>
            <input type="text" class="address-input-box" id="form-input-receiver-name" placeholder="Receiver's name*">
            <input type="tel" class="address-input-box" id="form-input-receiver-phone" placeholder="Receiver's phone number*">
            <h5 style="font-size:13px; font-weight:800; color:var(--text-dark); margin-bottom:6px;">Save address as</h5>
            <div class="address-tag-scroller"><button class="address-tag-pill selected" onclick="highlightAddressTagSelection(this, 'Home')"><i class="fa-solid fa-house"></i> Home</button><button class="address-tag-pill" onclick="highlightAddressTagSelection(this, 'Work')"><i class="fa-solid fa-briefcase"></i> Work</button><button class="address-tag-pill" onclick="highlightAddressTagSelection(this, 'Other')"><i class="fa-solid fa-location-dot"></i> Other</button></div>
            <button class="btn-gradient" style="background:var(--nzp-brand-green); border-radius:14px; padding:16px; font-weight:700; font-size:15px; margin-top:10px;" onclick="saveStructuredAddressParametersPayload()">Save Address & Continue</button>
        </div>
    </div>

    <!-- RATING MODAL -->
    <div class="address-form-overlay-modal" id="rating-modal-overlay">
        <div class="address-form-content-card" style="padding-bottom: 40px; margin-top:auto;">
            <div class="address-form-header"><h4>Rate Your Experience</h4><i class="fa-solid fa-xmark" style="cursor:pointer; font-size:22px; color:var(--text-muted);" onclick="closeRatingModal()"></i></div>
            <p style="font-size:12px; color:var(--text-muted); text-align:center; margin-bottom:15px;">Your feedback helps us improve and rewards the best delivery partners!</p>
            <input type="hidden" id="rating-target-order">
            <div style="text-align:center;"><label style="font-size:13px; font-weight:700; color:var(--text-dark);">Delivery Partner</label><div class="rating-stars" id="stars-rider"></div></div>
            <div style="text-align:center;"><label style="font-size:13px; font-weight:700; color:var(--text-dark);">Restaurant/Store Quality</label><div class="rating-stars" id="stars-store"></div></div>
            <div style="text-align:center;"><label style="font-size:13px; font-weight:700; color:var(--text-dark);">NZP Service & App</label><div class="rating-stars" id="stars-app"></div></div>
            <button class="btn-gradient" style="margin-top:15px;" onclick="submitOrderRating()">Submit Feedback</button>
        </div>
    </div>

    <!-- TRACKING MODAL -->
    <div class="address-form-overlay-modal" id="tracking-modal-overlay" style="z-index: 9999999;">
        <div class="address-form-content-card" style="height: 80vh; display:flex; flex-direction:column;">
            <div class="address-form-header"><h4>Live Tracking</h4><i class="fa-solid fa-xmark" style="cursor:pointer; font-size:22px; color:var(--text-muted);" onclick="closeLiveTracking()"></i></div>
            <div id="tracking-map-container" style="flex:1; width: 100%; border-radius: var(--radius-md); border: 1px solid var(--border-soft); z-index: 1;"></div>
            <div style="padding: 15px 0 0; text-align:center;">
                <h4 id="tracking-rider-name" style="font-size:16px; font-weight:800; color:var(--text-dark);">Rider Name</h4>
                <p id="tracking-eta" style="font-size:12px; color:var(--emerald-green); font-weight:700; margin-top:4px;">Fetching live location...</p>
            </div>
        </div>
    </div>

    <!-- ALERT DIALOGS -->
    <div id="nzp-custom-alert" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999999; display: none; justify-content: center; align-items: center; padding: 20px;">
        <div style="background: white; border-radius: 20px; padding: 25px 20px; text-align: center; width: 100%; max-width: 320px; box-shadow: 0 10px 30px rgba(0,0,0,0.25); animation: slideUpPill 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
            <div id="alert-icon-container" style="width: 60px; height: 60px; background: #fef2f2; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin: 0 auto 15px; color: #ef4444; font-size: 28px;"><i class="fa-solid fa-triangle-exclamation" id="alert-icon"></i></div>
            <h3 id="alert-title" style="font-size: 18px; font-weight: 800; color: var(--text-dark); margin-bottom: 8px;">Notice</h3>
            <p id="alert-message" style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 20px;">Message</p>
            <button onclick="closeCustomAlert()" class="btn-gradient" id="alert-btn" style="box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);">Okay</button>
        </div>
    </div>

    <!-- FLOATING CART STRIP -->
    <div class="popup-floating-cart-pill" id="nzp-popup-cart-pill" onclick="proceedToAuthOrCheckout()">
        <div class="popup-cart-left"><div class="popup-cart-icons-bundle"><i class="fa-solid fa-basket-shopping" style="font-size:16px;"></i></div><div class="popup-cart-details"><span class="popup-cart-title" id="popup-cart-qty-count">1 Item</span><span class="popup-cart-subtitle" id="popup-cart-total-preview">₹0.00</span></div></div>
        <div class="popup-cart-right">View cart <i class="fa-solid fa-caret-right"></i></div>
    </div>

    <!-- FOOTER NAV DOCK -->
    <nav class="bottom-nav" id="app-global-nav" style="display:none;">
        <a class="nav-item active" id="nv-home" onclick="handleNavTap('screen-home', this)"><i class="fa-solid fa-house"></i><span>Home</span></a>
        <a class="nav-item" id="nv-orderagain" onclick="handleNavTap('screen-orders', this)"><i class="fa-solid fa-rotate-left"></i><span>Order Again</span></a>
        <a class="nav-item" id="nv-categories" onclick="handleNavTap('screen-all-categories', this)"><i class="fa-solid fa-border-all"></i><span>Categories</span></a>
        <a class="nav-item petuk-badge-btn" id="nv-petuk" onclick="handleNavTap('screen-petuk', this)">Trending</a>
    </nav>
</div>

<script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>
<script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js"></script>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

<script>
    const firebaseConfig = {
        apiKey: "AIzaSyCyW5OKziohqV5eNja4VaT0XJGBz7gQKqk",
        authDomain: "nzp-now.firebaseapp.com",
        databaseURL: "https://nzp-now-default-rtdb.firebaseio.com",
        projectId: "nzp-now",
        storageBucket: "nzp-now.firebasestorage.app",
        messagingSenderId: "398822456091",
        appId: "1:398822456091:web:4791056a97ebb46a02b1be"
    };
    firebase.initializeApp(firebaseConfig);
    const db = firebase.database();
    const auth = firebase.auth();

    let activeUser = null, storeCatalog = [], cartStorage = [];
    let userDataRecord = null, chosenAddressTagType = "Home";
    let initialLaunchFlag = true;
    let isGuestSession = false; 
    let capturedRegGps = null;
    
    let promoBannersFood = [], promoBannersGrocery = [], promoBannersFish = [], promoBannersGifts = [];
    let globalRestaurants = {};
    let globalCoupons = {};

    const STORE_LAT = 23.874194;
    const STORE_LNG = 88.534811;
    const MAX_DELIVERY_RADIUS_KM = 8;
    let currentDistance = null;
    let deliveryMap = null;
    let deliveryMarker = null;

    let trackingMap = null;
    let trackingRiderMarker = null;
    let trackingDestMarker = null;
    let activeTrackingRef = null;

    function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
        if(!lat1 || !lon1 || !lat2 || !lon2) return null;
        const R = 6371; 
        const dLat = (lat2 - lat1) * (Math.PI / 180);
        const dLon = (lon2 - lon1) * (Math.PI / 180); 
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(lat1 * (Math.PI / 180)) * Math.cos(lat2 * (Math.PI / 180)) * Math.sin(dLon / 2) * Math.sin(dLon / 2); 
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)); 
        return R * c; 
    }

    let appliedCouponData = null; 
    let currentRoyaltyBalance = 0;
    let royaltyAppliedAmt = 0;
    let selectedTip = 0;

    if (localStorage.getItem("nzp_cart_cache")) {
        try { cartStorage = JSON.parse(localStorage.getItem("nzp_cart_cache")); } 
        catch(e) { cartStorage = []; }
    }

    function showCustomAlert(title, message, type = 'error') {
        document.getElementById('alert-title').innerText = title;
        document.getElementById('alert-message').innerText = message;
        const iconContainer = document.getElementById('alert-icon-container');
        const icon = document.getElementById('alert-icon');
        const btn = document.getElementById('alert-btn');
        if (type === 'error') {
            iconContainer.style.background = '#fef2f2'; iconContainer.style.color = '#ef4444';
            icon.className = 'fa-solid fa-triangle-exclamation';
            btn.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)'; btn.style.boxShadow = '0 4px 15px rgba(239, 68, 68, 0.3)';
        } else if (type === 'success') {
            iconContainer.style.background = '#f0fdf4'; iconContainer.style.color = '#10b981';
            icon.className = 'fa-solid fa-circle-check';
            btn.style.background = 'var(--primary-grad)'; btn.style.boxShadow = '0 4px 15px rgba(16, 185, 129, 0.3)';
        } else {
            iconContainer.style.background = '#fffbeb'; iconContainer.style.color = '#f59e0b';
            icon.className = 'fa-solid fa-bell';
            btn.style.background = 'linear-gradient(135deg, #f59e0b, #d97706)'; btn.style.boxShadow = '0 4px 15px rgba(245, 158, 11, 0.3)';
        }
        document.getElementById('nzp-custom-alert').style.display = 'flex';
    }
    
    function closeCustomAlert() { document.getElementById('nzp-custom-alert').style.display = 'none'; }

    window.onload = function() {
        history.replaceState({ screen: 'screen-splash' }, '', '#screen-splash');
        applySavedTheme();
        generateDeliverySlots();

        setTimeout(() => {
            initialLaunchFlag = false;
            const splashEl = document.getElementById('screen-splash');
            splashEl.style.transition = "opacity 0.4s ease, transform 0.4s ease";
            splashEl.style.opacity = "0";
            splashEl.style.transform = "scale(1.1)";
            setTimeout(() => { 
                splashEl.style.display = "none"; 
                evaluateAppRoutingState(); 
                listenToPushNotifications();
                
                db.ref('marketing/banners_categories').on('value', snap => {
                    const cont = document.getElementById('category-promo-banners-container');
                    cont.innerHTML = '';
                    if(snap.exists()) {
                        let data = snap.val();
                        if(data.banner1) cont.innerHTML += `<img src="${data.banner1.image}">`;
                        if(data.banner2) cont.innerHTML += `<img src="${data.banner2.image}">`;
                    }
                });
            }, 400);
        }, 1800);
    };

    function generateDeliverySlots() {
        const picker = document.getElementById('delivery-slot-picker');
        picker.innerHTML = '<option value="1h">ASAP (Within 1 hour)</option>';
        const timeRanges = ['8:00 AM - 10:00 AM', '10:00 AM - 12:00 PM', '12:00 PM - 2:00 PM', '2:00 PM - 4:00 PM', '5:00 PM - 7:00 PM', '7:00 PM - 10:00 PM'];
        for (let i = 0; i <= 3; i++) {
            let d = new Date(); d.setDate(d.getDate() + i);
            let dayName = i === 0 ? "Today" : (i === 1 ? "Tomorrow" : d.toLocaleDateString('en-IN', {weekday:'short', month:'short', day:'numeric'}));
            let dateStr = d.toDateString(); 
            timeRanges.forEach(slot => { picker.innerHTML += `<option value="${dateStr} | ${slot}">${dayName}, ${slot}</option>`; });
        }
    }

    window.addEventListener('popstate', (event) => {
        const screenId = event.state && event.state.screen ? event.state.screen : 'screen-home';
        switchScreen(screenId, false);
    });

    function switchScreen(screenId, pushHistory = true) {
        document.querySelectorAll('.app-screen').forEach(s => s.classList.remove('active'));
        const targetScreen = document.getElementById(screenId);
        if(targetScreen) targetScreen.classList.add('active');
        if(pushHistory && (!history.state || history.state.screen !== screenId)) { history.pushState({ screen: screenId }, '', `#${screenId}`); }
        const suggestionsBox = document.getElementById('search-suggestions-box');
        if(suggestionsBox) suggestionsBox.style.display = 'none';
        const floatingCartPill = document.getElementById('nzp-popup-cart-pill');
        const navigationDock = document.getElementById('app-global-nav');
        if(['screen-login', 'screen-register', 'screen-forgot'].includes(screenId)){
            if(floatingCartPill) floatingCartPill.style.display = 'none';
            if(navigationDock) navigationDock.style.display = 'none';
        } else {
            if(navigationDock) navigationDock.style.display = 'flex';
            if(floatingCartPill) { floatingCartPill.style.display = (['screen-home', 'screen-search-results', 'screen-all-categories', 'screen-petuk', 'screen-vendor-category', 'screen-restaurant-menu', 'screen-product-detail'].includes(screenId) && cartStorage.length > 0) ? 'flex' : 'none'; }
        }
        if (screenId === 'screen-notifications') { document.getElementById('notif-badge').style.display = 'none'; }
        if(screenId === 'screen-home') { renderAllHomeTabs(); }
    }
    
    function switchHomeTab(tabName) {
        document.querySelectorAll('.home-tab').forEach(el => el.classList.remove('active'));
        document.getElementById(`tab-btn-${tabName}`).classList.add('active');
        document.querySelectorAll('.home-tab-content').forEach(el => el.classList.remove('active'));
        document.getElementById(`tab-content-${tabName}`).classList.add('active');
        renderAllHomeTabs();
    }

    function openRestaurantMenu(restId) {
        const rest = globalRestaurants[restId];
        if(!rest) return;
        switchScreen('screen-restaurant-menu', true);
        document.getElementById('rest-menu-cover').src = rest.cover || rest.logo || 'https://placehold.co/800x400/1e293b/FFF?text=Restaurant';
        document.getElementById('rest-menu-name').innerText = rest.name;
        document.getElementById('rest-menu-cuisine').innerText = `${rest.cuisine || 'Varied'} • ${rest.prepTime || '30 mins'} • ★ 4.5`;
        const offerContainer = document.getElementById('rest-menu-offer-container');
        const bestOfferHtml = getBestOfferBadge(restId);
        if(bestOfferHtml) { offerContainer.innerHTML = bestOfferHtml; offerContainer.style.display = 'block'; } 
        else { offerContainer.style.display = 'none'; }
        const couponListContainer = document.getElementById('rest-menu-coupons-list');
        couponListContainer.innerHTML = '';
        let hasCoupons = false;
        for (let code in globalCoupons) {
            let c = globalCoupons[code];
            if (c.restaurantId === restId) {
                hasCoupons = true;
                let desc = c.type === 'percent' ? `${c.discount}% OFF` : `₹${c.discount} OFF`;
                if (c.maxCap > 0) desc += ` (Up to ₹${c.maxCap})`;
                if (c.minOrder > 0) desc += `<br><span style="color:var(--text-muted); font-size:10px;">On orders above ₹${c.minOrder}</span>`;
                couponListContainer.innerHTML += `
                    <div style="background:#f0fdf4; border:1px dashed var(--nzp-brand-green); padding:10px 14px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <div style="font-size:11px; font-weight:800; color:var(--text-dark); text-transform:uppercase;">CODE: <span style="color:var(--nzp-brand-green); font-size:14px;">${code}</span></div>
                            <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">${desc}</div>
                        </div>
                        <button style="background:var(--text-dark); color:white; border:none; padding:6px 12px; border-radius:6px; font-size:10px; font-weight:700; cursor:pointer;" onclick="copyToClipboard('${code}')">COPY</button>
                    </div>`;
            }
        }
        if(!hasCoupons) { couponListContainer.style.display = 'none'; } else { couponListContainer.style.display = 'flex'; }
        const restDishes = storeCatalog.filter(d => d.restaurantId === restId || d.vendorId === restId);
        const grid = document.getElementById('rest-menu-dishes-grid');
        if(restDishes.length === 0) { grid.innerHTML = '<p style="text-align:center; padding: 40px; color:var(--text-muted);">No items available right now.</p>'; } 
        else { grid.innerHTML = restDishes.map(d => generatePetukCardHtml(d)).join(''); }
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => { showCustomAlert("Copied", `Coupon code ${text} copied to clipboard!`, "success"); });
    }

    function openCategoryPage(catName, subcatName = 'All') {
        switchScreen('screen-vendor-category', true);
        document.getElementById('vendor-cat-page-title').innerText = catName + (subcatName !== 'All' ? ` - ${subcatName}` : '');
        const catItems = storeCatalog.filter(d => d.category && d.category.toLowerCase() === catName.toLowerCase());
        const subcats = [...new Set(catItems.map(i => i.subcategory || 'General'))];
        let sidebarHtml = `<div class="vendor-cat-sidebar-item ${subcatName === 'All' ? 'active' : ''}" onclick="renderSubcatContent('${catName}', 'All', this)">All</div>`;
        subcats.forEach(sub => { sidebarHtml += `<div class="vendor-cat-sidebar-item ${subcatName === sub ? 'active' : ''}" onclick="renderSubcatContent('${catName}', '${sub}', this)">${sub}</div>`; });
        document.getElementById('vendor-cat-sidebar').innerHTML = sidebarHtml;
        renderSubcatContent(catName, subcatName, null);
    }

    function renderSubcatContent(catName, subcat, el) {
        if(el) { document.querySelectorAll('.vendor-cat-sidebar-item').forEach(n => n.classList.remove('active')); el.classList.add('active'); }
        let items = storeCatalog.filter(d => d.category && d.category.toLowerCase() === catName.toLowerCase());
        if (subcat !== 'All') items = items.filter(d => (d.subcategory || 'General') === subcat);
        const contentContainer = document.getElementById('vendor-cat-content');
        if(items.length === 0) { contentContainer.innerHTML = `<div class="vendor-cat-empty"><i class="fa-solid fa-basket-shopping"></i><br>No items currently available in ${subcat}.</div>`; } 
        else { contentContainer.innerHTML = `<div class="wrap-grid">${items.map(dish => generateDishCardHtml(dish)).join('')}</div>`; }
    }

    let lastActiveRestaurants = [];
    let currentRestaurantFilter = 'all';

    function renderAllHomeTabs() {
        if(storeCatalog.length === 0 && Object.keys(globalRestaurants).length === 0) return;
        let foodDishes = storeCatalog.filter(d => d.category === 'Food' || d.vendorType === 'Food');
        document.getElementById('food-top-items').innerHTML = foodDishes.slice(0, 8).map(d => generateDishCardHtml(d)).join('') || '<p style="font-size:12px; color:var(--text-muted); padding:10px;">No items yet.</p>';
        let activeRestaurants = Object.keys(globalRestaurants).map(id => ({id, ...globalRestaurants[id]})).filter(r => r.status !== 'Suspended' && r.status !== 'Pending Approval');
        activeRestaurants.forEach(r => { r.dist = getDistanceFromLatLonInKm(userDataRecord?.lat || STORE_LAT, userDataRecord?.lng || STORE_LNG, r.lat || STORE_LAT, r.lng || STORE_LNG) || 999; });
        activeRestaurants.sort((a,b) => a.dist - b.dist);
        lastActiveRestaurants = activeRestaurants;
        renderRestaurantCards(filterRestaurantList(activeRestaurants, currentRestaurantFilter));
        let groceryItems = storeCatalog.filter(d => d.category !== 'Food' && d.vendorType !== 'Food' && d.category !== 'Fish & Chicken' && d.category !== 'Gifts');
        renderBestsellersGrid(groceryItems);
        renderTrendingGrid(groceryItems);
        renderDynamicCategoryRows(groceryItems);
        let fishItems = storeCatalog.filter(d => d.category === 'Fish & Chicken');
        document.getElementById('fish-items-grid').innerHTML = fishItems.map(d => generateDishCardHtml(d)).join('') || '<div class="empty-state-box" style="width:100%;"><i class="fa-solid fa-fish"></i><p>No fish or meat available right now.</p></div>';
        let giftItems = storeCatalog.filter(d => d.category === 'Gifts');
        document.getElementById('gifts-items-grid').innerHTML = giftItems.map(d => generateDishCardHtml(d)).join('') || '<div class="empty-state-box" style="width:100%;"><i class="fa-solid fa-gift"></i><p>No gifts available right now.</p></div>';
    }

    function filterRestaurantList(list, filterType) {
        if (filterType === 'rating') { return list.filter(r => parseFloat(r.rating) >= 4.0); }
        if (filterType === 'fast') { return list.filter(r => { const mins = parseInt(r.prepTime); return !isNaN(mins) && mins <= 30; }); }
        if (filterType === 'offers') { return list.filter(r => !!getBestOfferBadge(r.id)); }
        return list;
    }

    function applyRestaurantFilter(filterType, btnEl) {
        currentRestaurantFilter = filterType;
        document.querySelectorAll('#restaurant-filter-chips .filter-chip').forEach(b => b.classList.remove('active'));
        if(btnEl) btnEl.classList.add('active');
        renderRestaurantCards(filterRestaurantList(lastActiveRestaurants, filterType));
    }

    function renderRestaurantCards(activeRestaurants) {
        const restGrid = document.getElementById('food-restaurants-grid');
        restGrid.innerHTML = '';
        if(activeRestaurants.length === 0) { restGrid.innerHTML = '<div class="empty-state-box" style="width:100%;"><i class="fa-solid fa-circle-exclamation"></i><p>No restaurants match this filter right now.</p></div>'; return; }
        activeRestaurants.forEach(r => {
            const offerHtml = getBestOfferBadge(r.id) ? `<div class="rest-offer-overlay">${getBestOfferString(r.id)}</div>` : '';
            let distanceStr = r.dist < 100 ? `<span style="font-size:10px; color:#64748b; font-weight:700;">${r.dist.toFixed(1)} km</span>` : '';
            const prepMinutes = parseInt(r.prepTime) || 30;
            const topBadges = [];
            if (parseFloat(r.rating) >= 4.4) topBadges.push(`<div class="badge-pill badge-bestseller"><i class="fa-solid fa-fire"></i> Trending</div>`);
            if (prepMinutes <= 20) topBadges.push(`<div class="badge-pill badge-fast" style="${topBadges.length ? 'top:24px;' : ''}"><i class="fa-solid fa-bolt"></i> Fast Delivery</div>`);
            if (r.dist !== undefined && r.dist <= 1.0) topBadges.push(`<div class="badge-pill" style="${topBadges.length ? 'top:'+(6+18*topBadges.length)+'px;' : ''} background:#0c8346; color:#fff;"><i class="fa-solid fa-truck"></i> Free Delivery</div>`);
            restGrid.innerHTML += `
                <div class="restaurant-card" onclick="openRestaurantMenu('${r.id}')">
                    <div class="restaurant-img-wrap"><img src="${r.cover || r.logo || 'https://placehold.co/400x200/1e293b/FFF?text=Restaurant'}" loading="lazy">${topBadges.join('')}${offerHtml}</div>
                    <div class="restaurant-card-body">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start;"><h3>${r.name}</h3>${distanceStr}</div>
                        <p>${r.cuisine || 'Multi-Cuisine'}</p>
                        <div class="rest-meta-row">${buildRatingBadgeHtml(r.rating)}<span>• ${r.prepTime || '30 mins'}</span></div>
                    </div>
                </div>`;
        });
    }

    function buildRatingBadgeHtml(rating) {
        const r = parseFloat(rating);
        if (r && r > 0) { return `<span class="rest-rating"><i class="fa-solid fa-star"></i> ${r.toFixed(1)}</span>`; }
        return `<span class="rest-rating is-new"><i class="fa-solid fa-star"></i> New</span>`;
    }

    function buildDishRatingTagHtml(rating) {
        const r = parseFloat(rating);
        if (r && r > 0) { return `<div class="petuk-food-tag"><i class="fa-solid fa-star"></i> ${r.toFixed(1)}</div>`; }
        return `<div class="petuk-food-tag is-new"><i class="fa-solid fa-star"></i> New</div>`;
    }

    function getBestOfferString(restId) {
        let bestOffer = null;
        for (let code in globalCoupons) {
            if (globalCoupons[code].restaurantId === restId) { bestOffer = globalCoupons[code]; break; }
        }
        if (!bestOffer) return '';
        let text = bestOffer.type === 'percent' ? `${bestOffer.discount}% OFF` : `₹${bestOffer.discount} OFF`;
        if (bestOffer.maxCap > 0) text += ` UPTO ₹${bestOffer.maxCap}`;
        return text;
    }

    function getBestOfferBadge(restId) {
        const str = getBestOfferString(restId);
        if(!str) return '';
        return `<div style="color: #ea580c; font-size: 11px; font-weight: 800; background: #fff7ed; padding: 4px 8px; border-radius: 6px; display: inline-block; border: 1px dashed #fdba74;"><i class="fa-solid fa-tags"></i> ${str}</div>`;
    }

    function generatePetukCardHtml(dish) {
        const outOfStock = (dish.stock !== undefined && dish.stock !== null && parseInt(dish.stock) <= 0);
        return `
            <div class="petuk-food-card ${outOfStock ? 'out-of-stock' : ''}" onclick="openProductDetail('${dish.id}')">
                <img src="${dish.image || 'https://placehold.co/150'}">
                <div class="petuk-food-card-body">
                    <h5>${dish.name}</h5>
                    ${buildDishRatingTagHtml(dish.rating)}
                    <div class="petuk-food-price-row">
                        <span style="font-weight:800; color:var(--text-dark); font-size:13px;">₹${dish.price}</span>
                        <div class="qty-binder-${dish.id}" style="min-width: 70px;">${outOfStock ? '' : buildDynamicQuantityActionMarkup(dish.id)}</div>
                    </div>
                </div>
            </div>`;
    }

    function renderTrendingGrid(dataset) {
        const container = document.getElementById('dishes-render-engine'); 
        if(!container) return; 
        container.innerHTML = '';
        dataset.slice(6, 14).forEach(dish => { container.innerHTML += generateDishCardHtml(dish); });
        renderWishlistHearts();
    }

    function listenToPushNotifications() {
        db.ref('marketing/broadcasts_customer').on('value', snapshot => {
            const list = document.getElementById('notifications-list');
            list.innerHTML = '';
            if(!snapshot.exists()) {
                list.innerHTML = '<p style="text-align:center; font-size:12px; color:#888; margin-top:20px;">No new notifications</p>';
                return;
            }
            document.getElementById('notif-badge').style.display = 'block'; 
            let notifs = [];
            snapshot.forEach(child => notifs.push(child.val()));
            notifs.reverse().forEach(n => {
                list.innerHTML += `
                    <div class="notif-card">
                        ${n.image ? `<img src="${n.image}" class="notif-img">` : `<div class="notif-img" style="display:flex; justify-content:center; align-items:center;"><i class="fa-solid fa-bullhorn" style="color:var(--neon-blue); font-size:20px;"></i></div>`}
                        <div class="notif-content">
                            <h4>${n.title}</h4>
                            <p>${n.message}</p>
                        </div>
                    </div>`;
            });
        });
    }

    function toggleRoyalty() { recalculateCartMetricState(); }

    function shareNzpApp() {
        if (navigator.share) {
            navigator.share({ title: 'NZP Now', text: 'Get everything to your doorstep with NZP Now! Fast and fresh delivery.', url: window.location.href, }).catch(console.error);
        } else { showCustomAlert("Unsupported", "Share feature is not supported on this browser.", "error"); }
    }

    function startVoiceSearch() {
        if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            const recognition = new SpeechRecognition();
            const searchInput = document.getElementById('store-search-input');
            const originalPlaceholder = searchInput.placeholder;
            searchInput.placeholder = "Listening... Speak now.";
            recognition.onresult = function(event) {
                const transcript = event.results[0][0].transcript;
                searchInput.value = transcript;
                executeSearch(transcript);
                searchInput.placeholder = originalPlaceholder;
            };
            recognition.onerror = function(event) {
                searchInput.placeholder = originalPlaceholder;
                if(event.error !== 'no-speech') { showCustomAlert("Voice Error", "Voice recognition error: " + event.error, "error"); }
            }
            recognition.start();
        } else { showCustomAlert("Unsupported", "Voice search is not supported in your browser.", "error"); }
    }

    function skipLoginAndBrowse() {
        isGuestSession = true; activeUser = null; userDataRecord = { name: "Guest Customer", address: "Please Add Delivery Location", phone: "N/A" };
        document.getElementById('header-location-string').innerHTML = `Select Location... <i class="fa-solid fa-caret-down"></i>`;
        switchScreen('screen-home', true); startGlobalDataSync();
    }

    function proceedToAuthOrCheckout() {
        if (isGuestSession) {
            showCustomAlert("Authentication Required", "Please login or create an account to place your order.", "warning");
            isGuestSession = false; switchScreen('screen-login', true);
        } else { switchScreen('screen-checkout', true); }
    }

    function handleNavTap(screenId, anchorNode) {
        document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
        if (anchorNode) anchorNode.classList.add('active');
        switchScreen(screenId, true);
    }

    function setLoginMode(mode) {
        document.getElementById('login-mode-mobile').classList.toggle('active', mode === 'mobile');
        document.getElementById('login-mode-email').classList.toggle('active', mode === 'email');
        document.getElementById('login-mobile-group').style.display = mode === 'mobile' ? 'block' : 'none';
        document.getElementById('login-email-group').style.display = mode === 'email' ? 'block' : 'none';
    }

    // UPDATED WITH SECURITY: Evaluates native Firebase Auth status token states
    function evaluateAppRoutingState() {
        auth.onAuthStateChanged((user) => {
            if (user && !isGuestSession) {
                // Determine user unique structural identification via database lookup
                db.ref('users').orderByChild('email').equalTo(user.email).once('value', snapshot => {
                    if (snapshot.exists()) {
                        let matchedKey = null;
                        snapshot.forEach(child => { matchedKey = child.key; userDataRecord = child.val(); });
                        activeUser = { id: matchedKey };
                        isGuestSession = false;
                        syncUserInterfaceState();
                    } else {
                        if (!isGuestSession) switchScreen('screen-login', true);
                    }
                });
            } else if (!isGuestSession) {
                switchScreen('screen-login', true);
            }
        });
    }

    // UPDATED WITH SECURITY: Uses standard Firebase Auth instead of scanning custom hashes on frontend
    function loginWithPassword() {
        const isEmailMode = document.getElementById('login-mode-email').classList.contains('active');
        const password = document.getElementById('login-password').value;
        const errorLog = document.getElementById('login-error-log');
        errorLog.style.display = 'none';

        if (!password) { errorLog.innerText = "Please enter your password."; errorLog.style.display = 'block'; return; }

        if (isEmailMode) {
            const email = document.getElementById('login-email').value.trim().toLowerCase();
            if (!email) { errorLog.innerText = "Please enter your registered email."; errorLog.style.display = 'block'; return; }
            executeSecureFirebaseLogin(email, password);
        } else {
            const rawPhone = document.getElementById('login-phone').value.trim();
            if (rawPhone.length !== 10 || isNaN(rawPhone)) { errorLog.innerText = "Please provide a valid 10-digit mobile number."; errorLog.style.display = 'block'; return; }
            
            // Map the mobile number to its corresponding secure registration email background ledger
            db.ref('users/' + rawPhone).once('value', snapshot => {
                if (!snapshot.exists()) { errorLog.innerText = "No account found with this mobile number."; errorLog.style.display = 'block'; return; }
                const record = snapshot.val();
                executeSecureFirebaseLogin(record.email, password);
            });
        }
    }

    function executeSecureFirebaseLogin(email, password) {
        const errorLog = document.getElementById('login-error-log');
        auth.signInWithEmailAndPassword(email, password)
            .catch(error => {
                errorLog.innerText = "Invalid login credentials. Please try again.";
                errorLog.style.display = 'block';
            });
    }

    function captureRegistrationGps() {
        const display = document.getElementById('reg-gps-display');
        if (!navigator.geolocation) { display.value = "Geolocation not supported on this device"; return; }
        display.value = "Locating...";
        navigator.geolocation.getCurrentPosition(position => {
            capturedRegGps = { lat: position.coords.latitude, lng: position.coords.longitude };
            display.value = `Captured: ${capturedRegGps.lat.toFixed(5)}, ${capturedRegGps.lng.toFixed(5)}`;
        }, error => { display.value = "Could not fetch location — you can still continue"; });
    }

    // UPDATED WITH SECURITY: Implements native signups targeting secure backend authentication engines
    function registerNewUser() {
        const errorLog = document.getElementById('register-error-log'); errorLog.style.display = 'none';
        const name = document.getElementById('reg-name').value.trim(); 
        const mobile = document.getElementById('reg-mobile').value.trim(); 
        const email = document.getElementById('reg-email').value.trim().toLowerCase();
        const password = document.getElementById('reg-password').value; 
        const confirmPassword = document.getElementById('reg-confirm-password').value;
        const house = document.getElementById('reg-house').value.trim(); 
        const area = document.getElementById('reg-area').value.trim(); 
        const landmark = document.getElementById('reg-landmark').value.trim(); 
        const pincode = document.getElementById('reg-pincode').value.trim();

        if (!name || !mobile || !email || !password || !house || !area || !pincode) { errorLog.innerText = "Please fill all required fields marked *."; errorLog.style.display = 'block'; return; }
        if (mobile.length !== 10 || isNaN(mobile)) { errorLog.innerText = "Please provide a valid 10-digit mobile number."; errorLog.style.display = 'block'; return; }
        if (!/^\S+@\S+\.\S+$/.test(email)) { errorLog.innerText = "Please provide a valid email address."; errorLog.style.display = 'block'; return; }
        if (password.length < 6) { errorLog.innerText = "Password must be at least 6 characters."; errorLog.style.display = 'block'; return; }
        if (password !== confirmPassword) { errorLog.innerText = "Password and Confirm Password do not match."; errorLog.style.display = 'block'; return; }

        db.ref('users/' + mobile).once('value').then(existingSnap => {
            if (existingSnap.exists()) { errorLog.innerText = "An account with this mobile number already exists."; errorLog.style.display = 'block'; return; }
            
            auth.createUserWithEmailAndPassword(email, password)
                .then(() => {
                    const composedAddress = `${house}, ${area}${landmark ? ' (Near ' + landmark + ')' : ''} - ${pincode}`;
                    const newUser = {
                        name, mobile, email, phone: mobile, address: composedAddress,
                        house, area, landmark, pincode, lat: capturedRegGps ? capturedRegGps.lat : null, lng: capturedRegGps ? capturedRegGps.lng : null,
                        createdAt: firebase.database.ServerValue.TIMESTAMP, walletBalance: 0, referralCode: 'NZP' + mobile.slice(-6)
                    };
                    db.ref('users/' + mobile).set(newUser).then(() => {
                        showCustomAlert("Welcome!", "Your account has been created successfully.", "success");
                    });
                })
                .catch(err => { errorLog.innerText = err.message; errorLog.style.display = 'block'; });
        });
    }

    function resetForgottenPassword() {
        const errorLog = document.getElementById('forgot-error-log'); errorLog.style.display = 'none';
        const email = document.getElementById('forgot-email').value.trim().toLowerCase();
        if (!/^\S+@\S+\.\S+$/.test(email)) { errorLog.innerText = "Please provide a valid email address."; errorLog.style.display = 'block'; return; }
        
        auth.sendPasswordResetEmail(email)
            .then(() => { showCustomAlert("Email Dispatched", "Password reset link sent to your registered email.", "success"); switchScreen('screen-login', true); })
            .catch(err => { errorLog.innerText = err.message; errorLog.style.display = 'block'; });
    }

    function syncUserInterfaceState() {
        updateActiveDistance();
        document.getElementById('header-location-string').innerHTML = userDataRecord.address.substring(0, 25) + `... <i class="fa-solid fa-caret-down"></i>`;
        const gorgeousName = document.getElementById('prof-render-name-gorgeous'); const gorgeousPhone = document.getElementById('prof-render-phone-gorgeous'); const avatarLetter = document.getElementById('prof-avatar-letter');
        if (gorgeousName) gorgeousName.innerText = userDataRecord.name;
        if (gorgeousPhone) gorgeousPhone.innerText = userDataRecord.phone;
        if (avatarLetter && userDataRecord.name) avatarLetter.innerText = userDataRecord.name.charAt(0).toUpperCase();
        document.getElementById('form-input-receiver-name').value = userDataRecord.name;
        document.getElementById('form-input-receiver-phone').value = userDataRecord.phone !== "N/A" ? userDataRecord.phone : "";
        document.getElementById('saved-address-text-node').innerText = userDataRecord.address;
        document.getElementById('address-book-render').innerText = userDataRecord.address;
        switchScreen('screen-home', true); startGlobalDataSync();
    }

    function initPromoSliders(tabName) {
        const container = document.getElementById(`promo-banner-${tabName}`); if (!container) return;
        let banners = [];
        if(tabName === 'food') banners = promoBannersFood; if(tabName === 'grocery') banners = promoBannersGrocery; if(tabName === 'fish') banners = promoBannersFish; if(tabName === 'gifts') banners = promoBannersGifts;
        container.innerHTML = banners.map(b => `<img src="${b}" class="promo-slide">`).join('');
        const dotsBox = document.getElementById(`promo-dots-${tabName}`);
        if (dotsBox) { dotsBox.innerHTML = banners.length > 1 ? banners.map((b, i) => `<span class="${i === 0 ? 'active' : ''}"></span>`).join('') : ''; }
    }

    function updatePromoDots(tabName, activeIdx) {
        const dotsBox = document.getElementById(`promo-dots-${tabName}`); if (!dotsBox) return;
        dotsBox.querySelectorAll('span').forEach((dot, i) => dot.classList.toggle('active', i === activeIdx));
    }

    let slideIndex = 0;
    setInterval(() => {
        if(!document.getElementById('screen-home').classList.contains('active')) return;
        slideIndex++;
        ['food', 'grocery', 'fish', 'gifts'].forEach(tabName => {
            const container = document.getElementById(`promo-banner-${tabName}`);
            let banners = [];
            if(tabName === 'food') banners = promoBannersFood; if(tabName === 'grocery') banners = promoBannersGrocery; if(tabName === 'fish') banners = promoBannersFish; if(tabName === 'gifts') banners = promoBannersGifts;
            if(container && banners.length > 0) { let currentSlide = slideIndex % banners.length; container.scrollTo({ left: container.clientWidth * currentSlide, behavior: 'smooth' }); updatePromoDots(tabName, currentSlide); }
        });
    }, 7000);

    function startGlobalDataSync() {
        const fallbackImg = "https://placehold.co/400x150/0c8346/FFF?text=Welcome+to+NZP+Now";
        db.ref('marketing/banners_food').on('value', snap => { promoBannersFood = []; snap.forEach(c => promoBannersFood.push(c.val().image)); if(promoBannersFood.length === 0) promoBannersFood = [fallbackImg]; initPromoSliders('food'); });
        db.ref('marketing/banners_grocery').on('value', snap => { promoBannersGrocery = []; snap.forEach(c => promoBannersGrocery.push(c.val().image)); if(promoBannersGrocery.length === 0) promoBannersGrocery = [fallbackImg]; initPromoSliders('grocery'); });
        db.ref('marketing/banners_fish').on('value', snap => { promoBannersFish = []; snap.forEach(c => promoBannersFish.push(c.val().image)); if(promoBannersFish.length === 0) promoBannersFish = [fallbackImg]; initPromoSliders('fish'); });
        db.ref('marketing/banners_gifts').on('value', snap => { promoBannersGifts = []; snap.forEach(c => promoBannersGifts.push(c.val().image)); if(promoBannersGifts.length === 0) promoBannersGifts = [fallbackImg]; initPromoSliders('gifts'); });
        db.ref('restaurants').on('value', snap => { globalRestaurants = snap.val() || {}; renderAllHomeTabs(); });
        db.ref('coupons').on('value', snap => { globalCoupons = snap.val() || {}; renderAllHomeTabs(); });
        db.ref('dishes').on('value', snapshot => {
            storeCatalog = [];
            snapshot.forEach(child => { let itemData = child.val(); storeCatalog.push({ id: child.key, ...itemData }); });
            renderAllHomeTabs(); renderOrderAgainGrid(storeCatalog); recalculateCartMetricState();
        });
        if(!isGuestSession) hookRealtimeTrackingEngines();
    }

    function generateDishCardHtml(dish) {
        const hasDiscount = dish.mrp && dish.mrp > dish.price;
        const discountPercent = hasDiscount ? Math.round(((dish.mrp - dish.price) / dish.mrp) * 100) : 0;
        let topBadge = '';
        if (hasDiscount && discountPercent >= 5) { topBadge = `<div class="badge-pill" style="background:#3b82f6; color:#fff;">${discountPercent}% OFF</div>`; }
        else if (parseFloat(dish.rating) >= 4.3) { topBadge = `<div class="badge-pill badge-bestseller"><i class="fa-solid fa-fire"></i> Bestseller</div>`; }
        const sizeLabel = dish.packSize || (dish.variants && dish.variants[0] ? dish.variants[0].size : null);
        const outOfStock = (dish.stock !== undefined && dish.stock !== null && parseInt(dish.stock) <= 0);
        const ratingTag = parseFloat(dish.rating) > 0 ? `<span style="font-size:9.5px; font-weight:700; color:var(--nzp-green-dark); display:inline-flex; align-items:center; gap:2px; margin-bottom:3px;"><i class="fa-solid fa-star" style="font-size:8px;"></i> ${parseFloat(dish.rating).toFixed(1)}</span>` : '';
        return `
            <div class="dish-card ${outOfStock ? 'out-of-stock' : ''}" onclick="openProductDetail('${dish.id}')">
                ${topBadge}
                <div class="wishlist-heart" data-pid="${dish.id}" onclick="toggleWishlist('${dish.id}', event)"><i class="fa-solid fa-heart"></i></div>
                <img src="${dish.image}" loading="lazy">
                <div class="dish-details">
                    ${ratingTag}
                    <h5 style="font-size:11px; font-weight:700; color:var(--text-dark); display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; white-space:normal; line-height:1.2; margin-bottom:4px; height:26px;">${dish.name}</h5>
                    ${sizeLabel ? `<span class="dish-size-badge">${sizeLabel}</span>` : ''}
                    <div class="dish-price-row">${buildPricingHtml(dish)}</div>
                    <div style="margin-top:auto; padding-top:8px;"><div class="qty-binder-${dish.id}">${outOfStock ? '' : buildDynamicQuantityActionMarkup(dish.id)}</div></div>
                </div>
            </div>`;
    }

    function buildPricingHtml(dish) {
        if (dish.mrp && dish.mrp > dish.price) {
            const saveAmt = (dish.mrp - dish.price).toFixed(0);
            return `<div style="display:flex; flex-direction:column; align-items:flex-start; line-height:1.2;"><span style="font-weight:800; color:#000; font-size:12px;">₹${dish.price} <span style="text-decoration:line-through; color:#94a3b8; font-size:10px; font-weight:500;">₹${dish.mrp}</span></span><span class="dish-save-tag">Save ₹${saveAmt}</span></div>`;
        }
        return `<span style="font-weight:800; color:#000; font-size:12px;">₹${dish.price}</span>`;
    }

    function buildDynamicQuantityActionMarkup(dishId) {
        const inCart = cartStorage.find(item => item.id === dishId);
        if(inCart) { return `<div class="catalog-inline-qty-pill"><button onclick="event.stopPropagation(); adjustCartQty('${dishId}', -1)">-</button><span>${inCart.qty}</span><button onclick="event.stopPropagation(); adjustCartQty('${dishId}', 1)">+</button></div>`; } 
        else { return `<button class="btn-add-floating" onclick="event.stopPropagation(); injectItemToCart('${dishId}')">+ ADD</button>`; }
    }

    function renderBestsellersGrid(dataset) {
        const container = document.getElementById('bestsellers-render-engine'); if(!container) return; container.innerHTML = '';
        dataset.slice(0, 6).forEach(dish => { container.innerHTML += generateDishCardHtml(dish); }); renderWishlistHearts();
    }

    function renderOrderAgainGrid(dataset) {
        const container = document.getElementById('order-again-render-engine'); if(!container) return; container.innerHTML = '';
        dataset.slice(0, 10).forEach(dish => { container.innerHTML += generateDishCardHtml(dish); });
    }

    let currentPdpId = null, currentPdpVariantIndex = -1, currentPdpQty = 1;

    function openProductDetail(dishId) {
        const dish = storeCatalog.find(d => d.id === dishId); if(!dish) return;
        currentPdpId = dishId; currentPdpQty = 1; currentPdpVariantIndex = (dish.variants && dish.variants.length > 0) ? 0 : -1;
        document.getElementById('pdp-img').src = dish.image || ''; document.getElementById('pdp-name').innerText = dish.name || '';
        document.getElementById('pdp-desc').innerText = dish.description && dish.description.trim() ? dish.description : 'No description available for this item yet.';
        document.getElementById('pdp-qty').innerText = '1';
        const dietRow = document.getElementById('pdp-diet-row');
        if(dish.dietType && dish.dietType !== 'NA') {
            dietRow.style.display = 'flex'; dietRow.style.alignItems = 'center';
            const dot = document.getElementById('pdp-diet-dot'); const label = document.getElementById('pdp-diet-label');
            const dietColor = dish.dietType === 'Veg' ? '#10b981' : (dish.dietType === 'Egg' ? '#f59e0b' : '#ef4444');
            dot.className = 'pdp-diet-dot'; dot.style.borderColor = dietColor; dot.innerHTML = `<span style="width:7px;height:7px;border-radius:50%;background:${dietColor};display:block;"></span>`;
            label.innerText = dish.dietType === 'Veg' ? 'Pure Veg' : (dish.dietType === 'Egg' ? 'Contains Egg' : 'Non-Vegetarian'); label.style.color = dietColor;
        } else { dietRow.style.display = 'none'; }
        const stockOut = (dish.stock !== undefined && dish.stock !== null && parseInt(dish.stock) <= 0);
        document.getElementById('pdp-stock-warning').style.display = stockOut ? 'block' : 'none';
        document.getElementById('pdp-add-btn').disabled = stockOut; document.getElementById('pdp-add-btn').style.opacity = stockOut ? '0.5' : '1';
        renderPdpVariants(dish); updatePdpPricing(); renderPdpRelated(dish); renderWishlistHearts();
        switchScreen('screen-product-detail', true); document.getElementById('screen-product-detail').scrollTop = 0;
    }

    function renderPdpVariants(dish) {
        const block = document.getElementById('pdp-variants-block'); const row = document.getElementById('pdp-variant-row'); const sizeWrap = document.getElementById('pdp-size-wrap');
        row.innerHTML = ''; sizeWrap.innerHTML = '';
        if(dish.variants && dish.variants.length > 0) {
            block.style.display = 'block';
            dish.variants.forEach((v, idx) => { row.innerHTML += `<div class="pdp-variant-chip ${idx === currentPdpVariantIndex ? 'active' : ''}" onclick="selectPdpVariant(${idx})">${v.size}<span class="v-price">₹${v.price}</span></div>`; });
        } else {
            block.style.display = 'none'; if(dish.packSize) sizeWrap.innerHTML = `<span class="pdp-size-badge">${dish.packSize}</span>`;
        }
    }

    function selectPdpVariant(idx) { currentPdpVariantIndex = idx; const dish = storeCatalog.find(d => d.id === currentPdpId); renderPdpVariants(dish); updatePdpPricing(); }
    function adjustPdpQty(delta) { currentPdpQty = Math.max(1, currentPdpQty + delta); document.getElementById('pdp-qty').innerText = currentPdpQty; updatePdpPricing(); }
    function getPdpActivePricing() {
        const dish = storeCatalog.find(d => d.id === currentPdpId); if(!dish) return { price: 0, mrp: 0 };
        if(dish.variants && dish.variants.length > 0 && currentPdpVariantIndex >= 0) { const v = dish.variants[currentPdpVariantIndex]; return { price: v.price, mrp: v.mrp || v.price }; }
        return { price: dish.price, mrp: dish.mrp || dish.price };
    }

    function updatePdpPricing() {
        const { price, mrp } = getPdpActivePricing();
        document.getElementById('pdp-price-now').innerText = `₹${price}`;
        if(mrp && mrp > price) { document.getElementById('pdp-price-was').innerText = `₹${mrp}`; document.getElementById('pdp-price-off').innerText = `${Math.round(((mrp - price) / mrp) * 100)}% OFF`; } 
        else { document.getElementById('pdp-price-was').innerText = ''; document.getElementById('pdp-price-off').innerText = ''; }
        document.getElementById('pdp-total-price').innerText = `₹${(price * currentPdpQty).toFixed(2)}`;
    }

    function renderPdpRelated(dish) {
        const container = document.getElementById('pdp-related-grid'); if(!container) return; container.innerHTML = '';
        let related = [];
        if (dish.restaurantId) { related = storeCatalog.filter(d => d.restaurantId === dish.restaurantId && d.id !== dish.id).slice(0, 8); } 
        else { related = storeCatalog.filter(d => d.id !== dish.id && d.category === dish.category).slice(0, 8); if(related.length === 0) related = storeCatalog.filter(d => d.id !== dish.id).slice(0, 8); }
        related.forEach(d => { container.innerHTML += generateDishCardHtml(d); });
    }

    function addToCartFromDetail() {
        const dish = storeCatalog.find(d => d.id === currentPdpId); if(!dish) return;
        if (cartStorage.length > 0) {
            const currentRestId = cartStorage[0].restaurantId || null; const newRestId = dish.restaurantId || null;
            if (currentRestId !== newRestId) { showCustomAlert("Cart Conflict", "Your cart contains items from a different store. Please clear your cart first.", "warning"); return; }
        }
        const { price, mrp } = getPdpActivePricing();
        if(dish.variants && dish.variants.length > 0 && currentPdpVariantIndex >= 0) {
            const v = dish.variants[currentPdpVariantIndex]; const compositeId = `${dish.id}::${v.size}`; const existing = cartStorage.find(i => i.id === compositeId);
            if(existing) { existing.qty += currentPdpQty; } else { cartStorage.push({ ...dish, id: compositeId, name: `${dish.name} (${v.size})`, price: v.price, mrp: v.mrp || v.price, qty: currentPdpQty }); }
        } else {
            const existing = cartStorage.find(i => i.id === dish.id);
            if(existing) { existing.qty += currentPdpQty; } else { cartStorage.push({ ...dish, qty: currentPdpQty }); }
        }
        recalculateCartMetricState(); showCustomAlert("Added to Cart", `${currentPdpQty} x ${dish.name} added.`, "success");
    }

    function renderDynamicCategoryRows(dataset) {
        const container = document.getElementById('dynamic-categories-render-engine'); if(!container) return; container.innerHTML = '';
        const categories = ['Vegetables', 'Fruits', 'Grocery', 'Pharmacy', 'Fresh'];
        categories.forEach(cat => {
            const catItems = dataset.filter(d => d.category && d.category.toLowerCase() === cat.toLowerCase());
            if(catItems.length > 0) {
                let itemsHtml = catItems.map(dish => generateDishCardHtml(dish)).join('');
                container.innerHTML += `<div class="section-title" style="padding-top: 20px;"><span>${cat}</span><i class="fa-solid fa-circle-arrow-right" style="font-size:18px; color:var(--nzp-brand-green); cursor:pointer;" onclick="openCategoryPage('${cat}')"></i></div><div class="horizontal-grid">${itemsHtml}</div>`;
            }
        });
    }

    let locSearchTimeout = null;
    function handleLocationSearch(event) {
        const query = event.target.value.trim(); const suggestionsBox = document.getElementById('location-search-suggestions');
        clearTimeout(locSearchTimeout); if (query.length < 3) { suggestionsBox.style.display = 'none'; return; }
        locSearchTimeout = setTimeout(() => {
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=5&countrycodes=in`)
            .then(res => res.json())
            .then(data => {
                if (data && data.length > 0) {
                    suggestionsBox.innerHTML = data.map(item => `<div class="loc-suggestion-item" onclick="selectSearchedLocation(${item.lat}, ${item.lon}, '${item.display_name.replace(/'/g, "\\'")}')"><i class="fa-solid fa-location-dot"></i><span>${item.display_name}</span></div>`).join('');
                    suggestionsBox.style.display = 'block';
                } else {
                    suggestionsBox.innerHTML = `<div class="loc-suggestion-item" style="color:var(--text-muted); justify-content:center;">No location found.</div>`;
                    suggestionsBox.style.display = 'block';
                }
            }).catch(() => { suggestionsBox.style.display = 'none'; });
        }, 500); 
    }

    function selectSearchedLocation(lat, lng, displayName) {
        document.getElementById('location-search-suggestions').style.display = 'none'; document.getElementById('location-search-input').value = displayName.split(',')[0]; 
        if(deliveryMap && deliveryMarker) { deliveryMap.setView([lat, lng], 16); deliveryMarker.setLatLng([lat, lng]); }
        updateLocationFromCoordinates(lat, lng);
    }

    function initOrUpdateMap(lat, lng) {
        if (!deliveryMap) {
            deliveryMap = L.map('map-container').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(deliveryMap);
            deliveryMarker = L.marker([lat, lng], { draggable: true }).addTo(deliveryMap);
            deliveryMarker.on('dragend', function(event) { const position = deliveryMarker.getLatLng(); updateLocationFromCoordinates(position.lat, position.lng); });
        } else {
            deliveryMap.setView([lat, lng], 15); deliveryMarker.setLatLng([lat, lng]);
        }
        setTimeout(() => { deliveryMap.invalidateSize(); }, 300);
    }

    function updateActiveDistance() {
        if (!userDataRecord || (!userDataRecord.lat && !userDataRecord.tempLat)) return null;
        let userLat = userDataRecord.lat || userDataRecord.tempLat; let userLng = userDataRecord.lng || userDataRecord.tempLng;
        let originLat = STORE_LAT; let originLng = STORE_LNG;
        if (cartStorage.length > 0 && cartStorage[0].restaurantId && globalRestaurants[cartStorage[0].restaurantId]) {
            const r = globalRestaurants[cartStorage[0].restaurantId]; if (r.lat && r.lng) { originLat = r.lat; originLng = r.lng; }
        }
        currentDistance = getDistanceFromLatLonInKm(userLat, userLng, originLat, originLng);
        return currentDistance;
    }

    function updateLocationFromCoordinates(lat, lng) {
        if(userDataRecord) { userDataRecord.tempLat = lat; userDataRecord.tempLng = lng; } 
        else { userDataRecord = { tempLat: lat, tempLng: lng, name: "Guest", phone: "N/A" }; }
        updateActiveDistance();
        document.getElementById('addr-street-mock').innerText = "Analyzing map coordinates...";
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {
            let neighborhood = data.address.suburb || data.address.neighbourhood || data.address.road || "Pinned Area";
            let city = data.address.city || data.address.town || data.address.county || "City"; let state = data.address.state || "State";
            document.getElementById('addr-city-mock').innerText = `${city}, ${state}`; document.getElementById('addr-street-mock').innerText = neighborhood;
            document.getElementById('header-location-string').innerHTML = neighborhood + `... <i class="fa-solid fa-caret-down"></i>`;
            if(currentDistance && currentDistance > MAX_DELIVERY_RADIUS_KM) { showCustomAlert("Delivery Restriction", `Notice: Location is ${currentDistance.toFixed(1)} km away. Radius limit is ${MAX_DELIVERY_RADIUS_KM} km.`, "warning"); }
            recalculateCartMetricState(); renderAllHomeTabs();
        })
        .catch(() => { document.getElementById('addr-street-mock').innerText = "Manual Pin Location"; document.getElementById('addr-city-mock').innerText = "Unknown Region"; });
    }

    function acquireHeaderLiveLocation() {
        const locationBadge = document.getElementById('header-location-string'); locationBadge.innerText = "Locating GPS...";
        if(navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const lat = position.coords.latitude, lng = position.coords.longitude;
                if (userDataRecord && auth.currentUser) { userDataRecord.lat = lat; userDataRecord.lng = lng; db.ref('users/' + activeUser.id).update({ lat: lat, lng: lng }); }
                updateActiveDistance();
                if(document.getElementById('address-form-modal-overlay').style.display === 'flex') { initOrUpdateMap(lat, lng); }
                updateLocationFromCoordinates(lat, lng);
            }, () => { locationBadge.innerHTML = "Location Identified <i class='fa-solid fa-caret-down'></i>"; });
        } else { showCustomAlert("Unsupported", "Geolocation is not supported by your browser.", "error"); }
    }

    function executeSearch(query) {
        query = (query || '').trim(); if(!query) return;
        document.getElementById('search-suggestions-box').style.display = 'none'; document.getElementById('store-search-input').value = query; 
        let scoredItems = storeCatalog.map(item => { return { ...item, score: getMatchScore(query, item.name) }; });
        let finalResults = scoredItems.filter(item => item.score >= 60).sort((a, b) => b.score - a.score);
        renderSearchResults(finalResults, query); switchScreen('screen-search-results', true);
    }
    
    function getMatchScore(query, target) {
        let q = (query || '').toLowerCase(); let t = (target || '').toLowerCase();
        if(!q || !t) return 0; if(t.includes(q)) return 100;
        let words = q.split(' ').filter(Boolean); let score = 0;
        words.forEach(w => { if(t.includes(w)) score += 30; });
        return score;
    }

    function renderSearchResults(results, query) {
        const container = document.getElementById('search-results-render-engine'); document.getElementById('search-results-query-text').innerText = `Results for "${query}"`;
        if(results.length === 0) { container.innerHTML = `<div class="empty-state-box" style="width:100%;"><i class="fa-solid fa-magnifying-glass"></i><p>No items found matching "${query}".</p></div>`; return; }
        container.innerHTML = ''; results.forEach(dish => { container.innerHTML += generateDishCardHtml(dish); }); recalculateCartMetricState(); renderWishlistHearts();
    }

    function handleSearchInput(event) {
        const suggestionsBox = document.getElementById('search-suggestions-box'); const query = event.target.value.trim();
        if (event.key === 'Enter') { suggestionsBox.style.display = 'none'; if(query) executeSearch(query); return; }
        if (!query) { suggestionsBox.style.display = 'none'; suggestionsBox.innerHTML = ''; return; }
        let scoredItems = storeCatalog.map(item => ({ ...item, score: getMatchScore(query, item.name) }));
        let matches = scoredItems.filter(item => item.score >= 30).sort((a, b) => b.score - a.score).slice(0, 6);
        if (matches.length === 0) {
            suggestionsBox.innerHTML = `<div class="suggestion-item" style="color:var(--text-muted); justify-content:center; cursor:default;">No matching items</div>`;
        } else {
            suggestionsBox.innerHTML = matches.map(item => `
                <div class="suggestion-item" onclick="executeSearch('${(item.name || '').replace(/'/g, "\\'")}')">
                    <i class="fa-solid fa-magnifying-glass" style="color:var(--text-muted); font-size:11px;"></i>
                    <span>${item.name}</span>
                </div>`).join('');
        }
        suggestionsBox.style.display = 'block';
    }

    function triggerSearchByIcon() {
        const input = document.getElementById('store-search-input'); const query = input.value.trim();
        if (query) { executeSearch(query); } else { input.focus(); }
    }

    document.addEventListener('click', function(e) {
        const box = document.getElementById('search-suggestions-box'); const searchContainer = document.querySelector('.search-container');
        if (box && searchContainer && !searchContainer.contains(e.target)) { box.style.display = 'none'; }
    });

    // Lightweight ripple micro-interaction for primary CTA buttons
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-gradient, .btn-green-proceed, .btn-add-floating');
        if (!btn) return;
        const computedPos = getComputedStyle(btn).position;
        if (computedPos === 'static') btn.style.position = 'relative';
        btn.style.overflow = 'hidden';
        const rect = btn.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const span = document.createElement('span');
        span.className = 'ripple-span';
        span.style.width = span.style.height = size + 'px';
        span.style.left = (e.clientX - rect.left - size/2) + 'px';
        span.style.top = (e.clientY - rect.top - size/2) + 'px';
        btn.appendChild(span);
        setTimeout(() => span.remove(), 500);
    });

    function injectItemToCart(itemId) {
        const target = storeCatalog.find(d => d.id === itemId); if(!target) return;
        if (cartStorage.length > 0) {
            const currentRestId = cartStorage[0].restaurantId || null; const newRestId = target.restaurantId || null;
            if (currentRestId !== newRestId) { showCustomAlert("Cart Conflict", "Your cart contains items from a different store.", "warning"); return; }
        }
        const existing = cartStorage.find(item => item.id === itemId);
        if(existing) { existing.qty++; } else { cartStorage.push({ ...target, qty: 1 }); }
        recalculateCartMetricState();
        document.querySelectorAll(`.qty-binder-${itemId}`).forEach(el => { el.classList.add('add-to-cart-pop'); setTimeout(() => el.classList.remove('add-to-cart-pop'), 350); });
    }

    function adjustCartQty(itemId, adjustment) {
        const match = cartStorage.find(i => i.id === itemId);
        if(match) { match.qty += adjustment; if(match.qty <= 0) cartStorage = cartStorage.filter(i => i.id !== itemId); }
        recalculateCartMetricState();
    }

    function getDynamicBaseFee() {
        updateActiveDistance(); if (currentDistance === null) return 15;
        let baseFee = 15.00; if (currentDistance > 1.3) { baseFee += ((currentDistance - 1.3) * 9); }
        return Math.round(baseFee);
    }

    function applyTip(amt, el) {
        selectedTip = amt; document.querySelectorAll('#tip-options-container .bs-filter-chip').forEach(b => b.classList.remove('active'));
        el.classList.add('active'); recalculateCartMetricState();
    }

    function applyCoupon() {
        const codeInput = document.getElementById('coupon-input').value.trim().toUpperCase();
        if(!codeInput) return showCustomAlert("Error", "Please enter a coupon code.", "error");
        db.ref('coupons/' + codeInput).once('value', snapshot => {
            if(snapshot.exists()) {
                let subtotal = 0; cartStorage.forEach(i => subtotal += (i.price * i.qty)); const coupon = snapshot.val();
                if (coupon.minOrder && subtotal < coupon.minOrder) { return showCustomAlert("Minimum Order Not Met", `This coupon requires minimum order of ₹${coupon.minOrder}.`, "warning"); }
                if (coupon.restaurantId) {
                    const cartIsFromResto = cartStorage.length > 0 && cartStorage[0].restaurantId === coupon.restaurantId;
                    if (!cartIsFromResto) { return showCustomAlert("Invalid Store", "This coupon is only valid for a specific restaurant.", "error"); }
                }
                appliedCouponData = coupon;
                let msg = appliedCouponData.type === 'percent' ? `${appliedCouponData.discount}% OFF` : `₹${appliedCouponData.discount} OFF`;
                if (appliedCouponData.maxCap > 0) msg += ` (Up to ₹${appliedCouponData.maxCap})`;
                showCustomAlert("Coupon Applied!", "🎉 You get " + msg + ".", "success"); recalculateCartMetricState();
            } else {
                showCustomAlert("Invalid Coupon", "❌ Invalid or expired coupon code.", "error"); appliedCouponData = null; recalculateCartMetricState();
            }
        });
    }

    function recalculateCartMetricState() {
        localStorage.setItem("nzp_cart_cache", JSON.stringify(cartStorage));
        let totalQty = 0, subtotal = 0; const bucketContainer = document.getElementById('checkout-items-bucket-list');
        if(bucketContainer) bucketContainer.innerHTML = '';
        if(bucketContainer && cartStorage.length === 0) { bucketContainer.innerHTML = '<div class="empty-state-box"><i class="fa-solid fa-cart-shopping"></i><p>Your cart is empty. Add items to see them here.</p></div>'; }
        cartStorage.forEach(item => {
            totalQty += item.qty; subtotal += (item.price * item.qty);
            if(bucketContainer) { bucketContainer.innerHTML += `<div class="cart-item-row"><img src="${item.image}"><div style="flex:1;"><h5 style="font-size:12px; font-weight:700;">${item.name}</h5><p style="font-size:11px; color:var(--text-muted); font-weight:600;">₹${item.price}</p></div><div class="qty-controls"><button class="qty-btn" onclick="adjustCartQty('${item.id}',-1)">-</button><span style="font-size:12px; font-weight:700;">${item.qty}</span><button class="qty-btn" onclick="adjustCartQty('${item.id}',1)">+</button></div></div>`; }
        });
        storeCatalog.forEach(dish => { document.querySelectorAll(`.qty-binder-${dish.id}`).forEach(el => { el.innerHTML = buildDynamicQuantityActionMarkup(dish.id); }); });
        if (activeUser && cartStorage.length > 0) { db.ref('abandoned_carts/' + activeUser.id).set({ customer: userDataRecord ? userDataRecord.name : "Guest", phone: (userDataRecord ? userDataRecord.mobile : activeUser.id), items: cartStorage, total: subtotal, lastUpdated: firebase.database.ServerValue.TIMESTAMP }); } 
        else if (activeUser && cartStorage.length === 0) { db.ref('abandoned_carts/' + activeUser.id).remove(); }
        const floatingCartPill = document.getElementById('nzp-popup-cart-pill');
        if(floatingCartPill) {
            const activeScreen = document.querySelector('.app-screen.active');
            if(totalQty > 0 && activeScreen && ['screen-home', 'screen-search-results', 'screen-all-categories', 'screen-restaurant-menu', 'screen-product-detail'].includes(activeScreen.id)) {
                document.getElementById('popup-cart-qty-count').innerText = `${totalQty} Item${totalQty > 1 ? 's' : ''}`;
                document.getElementById('popup-cart-total-preview').innerText = `₹${subtotal.toFixed(2)}`;
                floatingCartPill.style.display = 'flex';
            } else { floatingCartPill.style.display = 'none'; }
        }
        let discountAmt = 0; const couponRow = document.getElementById('coupon-discount-row');
        if (appliedCouponData && subtotal > 0) {
            if (appliedCouponData.minOrder && subtotal < appliedCouponData.minOrder) {
                appliedCouponData = null; document.getElementById('coupon-input').value = '';
                showCustomAlert("Coupon Removed", "Cart total dropped below minimum required.", "warning");
                if(couponRow) couponRow.style.display = 'none';
            } else {
                if (appliedCouponData.type === 'percent') {
                    discountAmt = subtotal * (appliedCouponData.discount / 100); if (appliedCouponData.maxCap && discountAmt > appliedCouponData.maxCap) { discountAmt = appliedCouponData.maxCap; }
                } else { discountAmt = appliedCouponData.discount; }
                if(couponRow) { couponRow.style.display = 'flex'; document.getElementById('bill-coupon-val').innerText = `-₹${discountAmt.toFixed(2)}`; }
            }
        } else { if(couponRow) couponRow.style.display = 'none'; appliedCouponData = null; document.getElementById('coupon-input').value = ''; }
        let baseDeliveryFee = getDynamicBaseFee(); let slotPicker = document.getElementById('delivery-slot-picker'); let selectedSlot = slotPicker ? slotPicker.value : '1h';
        if (subtotal > 0 && selectedSlot === '1h') { baseDeliveryFee += 10.00; }
        let isDiscountEligible = (subtotal > 499) && (currentDistance !== null && currentDistance <= 1.0);
        let deliveryCharge = isDiscountEligible ? 0 : baseDeliveryFee; if (subtotal === 0) deliveryCharge = 0.00;
        let handlingFee = subtotal > 0 ? 2.00 : 0.00;
        const redLineDeliveryWarning = document.getElementById('bill-delivery-warning-alert');
        const progressWrap = document.getElementById('free-delivery-progress-wrap'); const progressBar = document.getElementById('free-delivery-progress-bar');
        if (currentDistance !== null && currentDistance <= 1.0) {
            if(subtotal > 0 && subtotal <= 499) { 
                let differenceNeeded = 500 - subtotal; if(redLineDeliveryWarning) { redLineDeliveryWarning.innerText = `Shop for ₹${differenceNeeded.toFixed(0)} more to get FREE delivery`; redLineDeliveryWarning.style.display = 'block'; }
                if(progressWrap) { progressWrap.style.display = 'block'; progressBar.style.width = Math.min(100, (subtotal/500)*100).toFixed(0) + '%'; }
            } else { if(redLineDeliveryWarning) redLineDeliveryWarning.style.display = 'none'; if(progressWrap) progressWrap.style.display = 'none'; }
        } else {
            if(redLineDeliveryWarning && subtotal > 0) { redLineDeliveryWarning.innerText = `Free delivery valid only within 1km.`; redLineDeliveryWarning.style.display = 'block'; } 
            else if (redLineDeliveryWarning) { redLineDeliveryWarning.style.display = 'none'; }
            if(progressWrap) progressWrap.style.display = 'none';
        }
        let preliminaryTotal = (subtotal - discountAmt) + handlingFee + deliveryCharge + selectedTip;
        if (preliminaryTotal < 0) preliminaryTotal = 0;
        royaltyAppliedAmt = 0; let isRoyaltyChecked = document.getElementById('use-royalty-cb') ? document.getElementById('use-royalty-cb').checked : false;
        const royaltyRow = document.getElementById('royalty-discount-row');
        if (isRoyaltyChecked && currentRoyaltyBalance > 0 && subtotal > 0) {
            royaltyAppliedAmt = Math.min(currentRoyaltyBalance, preliminaryTotal); preliminaryTotal -= royaltyAppliedAmt;
            if(royaltyRow) { royaltyRow.style.display = 'flex'; document.getElementById('bill-royalty-val').innerText = `-₹${royaltyAppliedAmt.toFixed(2)}`; }
        } else { if(royaltyRow) royaltyRow.style.display = 'none'; }
        let itemSavings = Math.round(subtotal * 0.15); let structuralShippingSavings = isDiscountEligible ? baseDeliveryFee : 0.00;
        let totalCompoundSavingsValue = itemSavings + structuralShippingSavings + discountAmt + royaltyAppliedAmt;
        if(document.getElementById('bill-subtotal-val')) {
            document.getElementById('bill-subtotal-val').innerText = '₹' + subtotal.toFixed(2);
            document.getElementById('bill-savings-indicator').innerText = 'Saved ₹' + totalCompoundSavingsValue.toFixed(0);
            if(isDiscountEligible) { document.getElementById('bill-delivery-charge-val').innerHTML = `<span style="text-decoration: line-through; color: var(--text-muted); font-weight:400; margin-right:5px;">₹${baseDeliveryFee.toFixed(2)}</span><span style="color: #0c8346;">FREE</span>`; } 
            else { document.getElementById('bill-delivery-charge-val').innerText = subtotal === 0 ? '₹0.00' : '₹' + deliveryCharge.toFixed(2); }
            const tipRow = document.getElementById('delivery-tip-row');
            if(selectedTip > 0 && subtotal > 0) { tipRow.style.display = 'flex'; document.getElementById('bill-tip-val').innerText = '₹' + selectedTip.toFixed(2); } 
            else { tipRow.style.display = 'none'; }
            document.getElementById('bill-grand-total-val').innerText = '₹' + preliminaryTotal.toFixed(2);
        }
    }

    function openAddressCaptureReferenceOverlay() { 
        document.getElementById('address-form-modal-overlay').style.display = 'flex'; document.getElementById('location-search-input').value = ''; document.getElementById('location-search-suggestions').style.display = 'none';
        acquireHeaderLiveLocation();
    }
    function closeAddressCaptureReferenceOverlay() { document.getElementById('address-form-modal-overlay').style.display = 'none'; }

    function toggleContactFieldsState(isMyself) {
        const nameInput = document.getElementById('form-input-receiver-name'); const phoneInput = document.getElementById('form-input-receiver-phone');
        if(isMyself && userDataRecord) { nameInput.value = userDataRecord.name; phoneInput.value = userDataRecord.phone !== "N/A" ? userDataRecord.phone : ""; } 
        else { nameInput.value = ''; phoneInput.value = ''; nameInput.placeholder = "Enter alternate recipient name"; }
    }

    function highlightAddressTagSelection(buttonNode, valueLabel) {
        document.querySelectorAll('.address-tag-pill').forEach(b => b.classList.remove('selected'));
        buttonNode.classList.add('selected'); chosenAddressTagType = valueLabel;
    }

    function saveStructuredAddressParametersPayload() {
        const houseDetail = document.getElementById('form-input-house-details').value.trim();
        const landmarkDetail = document.getElementById('form-input-landmark').value.trim();
        const areaDetail = document.getElementById('addr-street-mock').innerText;
        const cityDetail = document.getElementById('addr-city-mock').innerText;
        const receiverName = document.getElementById('form-input-receiver-name').value.trim();
        if(!houseDetail) { showCustomAlert("Missing Details", "Please provide House/Floor details.", "warning"); return; }
        if(userDataRecord && userDataRecord.tempLat) {
            userDataRecord.lat = userDataRecord.tempLat; userDataRecord.lng = userDataRecord.tempLng;
            if(activeUser) { db.ref('users/' + activeUser.id).update({ lat: userDataRecord.lat, lng: userDataRecord.lng }); }
        }
        let landmarkString = landmarkDetail ? `, Near: ${landmarkDetail}` : '';
        let constructedCompositeString = `[${chosenAddressTagType}] ${houseDetail}${landmarkString}, ${areaDetail}, ${cityDetail} (Attn: ${receiverName || "Guest"})`;
        document.getElementById('saved-address-text-node').innerText = constructedCompositeString;
        closeAddressCaptureReferenceOverlay();
    }

    // UPDATED WITH SECURITY: Connects directly with your new create_order.php backend endpoint loop
    function processCheckoutFlow() {
        if(cartStorage.length === 0) { showCustomAlert("Empty Cart", "Your cart is currently empty.", "warning"); return; }
        if(currentDistance === null) { showCustomAlert("Location Required", "Please allow map coordinates processing first.", "warning"); return; }
        if(currentDistance > MAX_DELIVERY_RADIUS_KM) { showCustomAlert("Out of Delivery Zone", `Radius limit is ${MAX_DELIVERY_RADIUS_KM} km.`, "error"); return; }
        
        const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        let subtotal = 0; cartStorage.forEach(i => subtotal += (i.price * i.qty));
        let discountAmt = 0;
        if(appliedCouponData) {
            if(appliedCouponData.type === 'percent') { discountAmt = subtotal * (appliedCouponData.discount / 100); if(appliedCouponData.maxCap && discountAmt > appliedCouponData.maxCap) discountAmt = appliedCouponData.maxCap; } 
            else { discountAmt = appliedCouponData.discount; }
        }
        let baseFee = getDynamicBaseFee(); if (subtotal > 0 && document.getElementById('delivery-slot-picker').value === '1h') { baseFee += 10; }
        let deliveryFee = (subtotal > 499 && currentDistance <= 1.0) ? 0 : baseFee;
        let preliminaryTotal = (subtotal - discountAmt) + (subtotal > 0 ? 2.00 : 0) + deliveryFee + selectedTip;
        if(preliminaryTotal < 0) preliminaryTotal = 0;

        let finalRoyaltyDeducted = 0; let isRoyaltyChecked = document.getElementById('use-royalty-cb') ? document.getElementById('use-royalty-cb').checked : false;
        if (isRoyaltyChecked && currentRoyaltyBalance > 0 && subtotal > 0) { finalRoyaltyDeducted = Math.min(currentRoyaltyBalance, preliminaryTotal); preliminaryTotal -= finalRoyaltyDeducted; }

        if(preliminaryTotal === 0 && finalRoyaltyDeducted > 0) { commitFinalizedOrderSystem("Paid via Royalty Balance"); return; }
        
        if (selectedPaymentMethod === 'razorpay') {
            // Trigger server request block to build backend signatures safely
            fetch('create_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ amount: preliminaryTotal }) // THIS LINE WAS FIXED
            })
            .then(res => res.json())
            .then(orderData => {
                if(!orderData.id) { throw new Error("Backend Signature generation failed."); }
                
                var options = {
                    "key": orderData.key, 
                    "amount": orderData.amount,
                    "currency": "INR",
                    "name": "NZP Now",
                    "description": "Payment for Delivery Order",
                    "order_id": orderData.id,
                    "handler": function (response) { commitFinalizedOrderSystem("Paid Online (Razorpay ID: " + response.razorpay_payment_id + ")"); },
                    "prefill": { "name": userDataRecord.name || "", "contact": userDataRecord.mobile || "" },
                    "theme": { "color": "#0c8346" }
                };
                var rzp = new Razorpay(options); 
                rzp.on('payment.failed', function (response){ showCustomAlert("Payment Failed", response.error.description, "error"); }); 
                rzp.open();
            })
            .catch(err => showCustomAlert("Transaction Error", "Could not securely generate payment signatures. Try again.", "error"));
        } else { 
            commitFinalizedOrderSystem("Cash on Delivery"); 
        }
    }

    function commitFinalizedOrderSystem(paymentMethodLabel) {
        let subtotal = 0; cartStorage.forEach(i => subtotal += (i.price * i.qty));
        let discountAmt = 0;
        if(appliedCouponData) {
            if(appliedCouponData.type === 'percent') { discountAmt = subtotal * (appliedCouponData.discount / 100); if(appliedCouponData.maxCap && discountAmt > appliedCouponData.maxCap) discountAmt = appliedCouponData.maxCap; } 
            else { discountAmt = appliedCouponData.discount; }
        }
        let baseFee = getDynamicBaseFee(); if (subtotal > 0 && document.getElementById('delivery-slot-picker').value === '1h') { baseFee += 10; }
        let deliveryFee = (subtotal > 499 && currentDistance <= 1.0) ? 0 : baseFee;
        let preliminaryTotal = (subtotal - discountAmt) + deliveryFee + 2.00 + selectedTip;
        let finalRoyaltyDeducted = 0; let isRoyaltyChecked = document.getElementById('use-royalty-cb') ? document.getElementById('use-royalty-cb').checked : false;
        if (isRoyaltyChecked && currentRoyaltyBalance > 0 && subtotal > 0) { finalRoyaltyDeducted = Math.min(currentRoyaltyBalance, preliminaryTotal); preliminaryTotal -= finalRoyaltyDeducted; }
        
        let manualInstructions = document.getElementById('checkout-delivery-instructions').value.trim();
        let numericOrderId = Math.floor(100000000 + Math.random() * 900000000).toString();
        let deliveryOtp = Math.floor(1000 + Math.random() * 9000).toString();
        let custLat = (userDataRecord && (userDataRecord.lat || userDataRecord.tempLat)) || null;
        let custLng = (userDataRecord && (userDataRecord.lng || userDataRecord.tempLng)) || null;

        const payload = {
            orderId: numericOrderId, customer: userDataRecord.name, phone: userDataRecord.mobile || "N/A",
            address: document.getElementById('saved-address-text-node').innerText, instructions: manualInstructions || "None provided",
            payment_type: paymentMethodLabel, delivery_slot: document.getElementById('delivery-slot-picker').value, 
            distance_km: currentDistance ? parseFloat(currentDistance.toFixed(2)) : null, delivery_fee: deliveryFee, tip: selectedTip,
            restaurantId: cartStorage[0].restaurantId || null, restaurantName: cartStorage[0].restaurantId ? (globalRestaurants[cartStorage[0].restaurantId] ? globalRestaurants[cartStorage[0].restaurantId].name : null) : null,
            items: cartStorage.map(i => ({ name: i.name, qty: i.qty, price: i.price, image: i.image })),
            subtotal: subtotal, discount: discountAmt, royaltyUsed: finalRoyaltyDeducted, rated: false,
            total: Math.max(0, preliminaryTotal), status: "Pending Approval", timestamp: firebase.database.ServerValue.TIMESTAMP,
            deliveryOtp: deliveryOtp, lat: custLat, lng: custLng
        };
        
        db.ref('orders').push(payload).then(() => { 
            if(activeUser) db.ref('abandoned_carts/' + activeUser.id).remove();
            cartStorage = []; appliedCouponData = null; selectedTip = 0;
            if(document.getElementById('use-royalty-cb')) document.getElementById('use-royalty-cb').checked = false;
            document.getElementById('coupon-input').value = ''; localStorage.removeItem("nzp_cart_cache");
            document.getElementById('checkout-delivery-instructions').value = '';
            document.querySelectorAll('#tip-options-container .bs-filter-chip').forEach(b => b.classList.remove('active'));
            document.querySelector('#tip-options-container .bs-filter-chip').classList.add('active');
            recalculateCartMetricState(); switchScreen('screen-thanks', true); 
        });
    }

    window.toggleOrderItems = function(orderId) {
        const itemsContainer = document.getElementById(`order-items-slider-${orderId}`); const iconNode = document.getElementById(`order-chevron-${orderId}`);
        if(itemsContainer.style.display === 'none') { itemsContainer.style.display = 'flex'; iconNode.classList.remove('fa-chevron-down'); iconNode.classList.add('fa-chevron-up'); } 
        else { itemsContainer.style.display = 'none'; iconNode.classList.remove('fa-chevron-up'); iconNode.classList.add('fa-chevron-down'); }
    };

    function renderRoyaltyHistory(historyList) {
        const container = document.getElementById('royalty-history-list'); container.innerHTML = '';
        if(historyList.length === 0) { container.innerHTML = '<p style="font-size:12px; color:var(--text-muted); text-align:center; margin-top:20px;">No royalty transactions yet.</p>'; return; }
        historyList.forEach(tx => {
            let isEarn = tx.type === 'Earned'; let color = isEarn ? '#10b981' : '#ef4444'; let sign = isEarn ? '+' : '-'; let dateStr = new Date(tx.date).toLocaleDateString();
            container.innerHTML += `<div class="royalty-tx-row"><div><div style="font-size:13px; font-weight:700;">${tx.desc}</div><div style="font-size:11px; color:var(--text-muted);">${dateStr}</div></div><div style="font-size:14px; font-weight:800; color:${color};">${sign}₹${tx.amount.toFixed(2)}</div></div>`;
        });
    }

    function calcTargetTime(timestamp, slot) {
        let ts = timestamp || Date.now();
        if(slot && slot.includes("|")) {
            let parts = slot.split('|'); let datePart = parts[0].trim(); let timePart = parts[1].trim(); let endTimeStr = timePart.split('-')[1].trim(); 
            let target = new Date(`${datePart} ${endTimeStr}`); if(!isNaN(target.getTime())) return target.getTime();
        }
        if (!slot || slot === '1h') return ts + (60 * 60 * 1000); 
        const slotEndHours = { '8-10': 10, '10-12': 12, '12-2': 14, '2-4': 16, '5-7': 19, '7-10': 22 };
        let target = new Date(ts); target.setHours(slotEndHours[slot] || 23, 59, 59, 999);
        if (target.getTime() < ts) { target.setDate(target.getDate() + 1); } return target.getTime();
    }

    function openLiveTracking(orderId, dpId, destLat, destLng, riderName) {
        document.getElementById('tracking-modal-overlay').style.display = 'flex';
        document.getElementById('tracking-rider-name').innerText = riderName || 'Delivery Partner';
        document.getElementById('tracking-eta').innerText = 'Locating...';
        let destination = [destLat || STORE_LAT, destLng || STORE_LNG];
        if(!trackingMap) {
            trackingMap = L.map('tracking-map-container').setView(destination, 14); L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(trackingMap);
            trackingDestMarker = L.marker(destination, { icon: L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/2991/2991231.png', iconSize: [30,30] }) }).addTo(trackingMap);
            trackingRiderMarker = L.marker([STORE_LAT, STORE_LNG], { icon: L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/1048/1048314.png', iconSize: [35,35] }) }).addTo(trackingMap);
        } else { trackingDestMarker.setLatLng(destination); }
        setTimeout(() => trackingMap.invalidateSize(), 300);
        if (activeTrackingRef) activeTrackingRef.off();
        activeTrackingRef = db.ref('rider_locations/' + dpId);
        activeTrackingRef.on('value', snap => {
            if(snap.exists()) {
                let loc = snap.val(); let rLat = loc.lat; let rLng = loc.lng; trackingRiderMarker.setLatLng([rLat, rLng]);
                let dist = getDistanceFromLatLonInKm(rLat, rLng, destination[0], destination[1]); let estMins = Math.ceil(dist * 3) + 2; 
                document.getElementById('tracking-eta').innerText = `Rider is ~${dist.toFixed(1)} km away (ETA: ${estMins} mins)`;
                let bounds = L.latLngBounds([[rLat, rLng], destination]); trackingMap.fitBounds(bounds, { padding: [30, 30] });
            }
        });
    }

    function closeLiveTracking() { document.getElementById('tracking-modal-overlay').style.display = 'none'; if(activeTrackingRef) activeTrackingRef.off(); }

    function hookRealtimeTrackingEngines() {
        db.ref('orders').orderByChild('phone').equalTo(userDataRecord ? userDataRecord.mobile : "").on('value', snapshot => {
            const trackingContainer = document.getElementById('active-orders-tracking-pipeline'); if(!trackingContainer) return; trackingContainer.innerHTML = '';
            if(!snapshot.exists()) { trackingContainer.innerHTML = `<p style="font-size:12px; text-align:center; padding:40px; color:var(--text-muted);">No orders logged yet.</p>`; document.getElementById('reward-balance-amount').innerText = "₹0.00"; return; }
            let ordersArray = []; let totalRoyaltyEarned = 0; let totalRoyaltyUsed = 0; let royaltyHistory = [];
            snapshot.forEach(child => {
                let orderData = child.val(); let oId = child.key; ordersArray.push({ id: oId, ...orderData });
                let numericDisplayId = orderData.orderId || oId.substring(oId.length-6);
                if(orderData.status === 'Delivered') { let earned = (orderData.total * 0.012); totalRoyaltyEarned += earned; royaltyHistory.push({ type: 'Earned', amount: earned, date: orderData.timestamp, desc: `Delivery Reward (#${numericDisplayId})` }); }
                if(orderData.royaltyUsed && orderData.royaltyUsed > 0 && orderData.status !== 'Rejected') { totalRoyaltyUsed += orderData.royaltyUsed; royaltyHistory.push({ type: 'Used', amount: orderData.royaltyUsed, date: orderData.timestamp, desc: `Used for Order #${numericDisplayId}` }); }
            });
            currentRoyaltyBalance = totalRoyaltyEarned - totalRoyaltyUsed; if(currentRoyaltyBalance < 0) currentRoyaltyBalance = 0;
            ordersArray.reverse(); royaltyHistory.sort((a,b) => b.date - a.date);
            if(document.getElementById('reward-balance-amount')) document.getElementById('reward-balance-amount').innerText = `₹${currentRoyaltyBalance.toFixed(2)}`;
            if(document.getElementById('checkout-royalty-label')) document.getElementById('checkout-royalty-label').innerHTML = `Use Royalty Balance<span>₹${currentRoyaltyBalance.toFixed(2)} available</span>`;
            renderRoyaltyHistory(royaltyHistory); recalculateCartMetricState(); 
            ordersArray.forEach(order => {
                let numericDisplayId = order.orderId || order.id.substring(order.id.length-6);
                let itemsHtml = order.items ? order.items.map(item => `<div style="flex: 0 0 calc(33.33% - 8px); text-align: center; border: 1px solid #e2e8f0; border-radius: 8px; padding: 6px; background: #f8fafc;">${item.image ? `<img src="${item.image}" style="width:100%; height:40px; object-fit:cover; margin-bottom:4px; border-radius:4px;">` : `<div style="height:40px; background:#e2e8f0; border-radius:4px; margin-bottom:4px;"></div>`}<div style="font-size:9px; font-weight:700; color:var(--text-dark); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.name}</div><div style="font-size:9px; color:var(--text-muted); font-weight:600;">Qty: ${item.qty}</div></div>`).join('') : '<p style="font-size:10px; color:var(--text-muted);">No items recorded.</p>';
                let statusColor = "#3b82f6";
                if(order.status === "Pending Approval") statusColor = "#f59e0b"; 
                else if(order.status === "Packing" || order.status === "Cooking") statusColor = "#f97316"; 
                else if(order.status === "Rejected") statusColor = "#ef4444"; 
                else if(order.status === "Delivered") statusColor = "#10b981"; 
                let targetMs = calcTargetTime(order.timestamp, order.delivery_slot);
                let riderAssigned = (order.status === 'Accepted by Delivery Partner' || order.status === 'Out for Delivery');
                let otpBlockHtml = (riderAssigned && order.deliveryOtp) ? `
                    <div style="margin-top:10px; background:linear-gradient(135deg,#0f172a,#1e293b); border-radius:10px; padding:12px; display:flex; align-items:center; justify-content:space-between;">
                        <div>
                            <div style="font-size:10px; color:#94a3b8; font-weight:700; text-transform:uppercase; letter-spacing:0.4px;">Delivery OTP</div>
                            <div style="font-size:22px; font-weight:800; color:#fbbf24; letter-spacing:6px;">${order.deliveryOtp}</div>
                        </div>
                        <div style="font-size:10px; color:#cbd5e1; max-width:120px; text-align:right; line-height:1.4;"><i class="fa-solid fa-shield-halved" style="color:#10b981;"></i> Share only at delivery</div>
                    </div>` : '';
                let rateBtnHtml = '';
                if(order.status === "Delivered" && !order.rated) { rateBtnHtml = `<button class="btn-gradient" style="margin-top:12px; padding:10px; font-size:13px; background:#fbbf24; color:#000; box-shadow:none;" onclick="openRatingModal('${order.id}')">Rate Your Experience</button>`; } 
                else if (order.status === "Delivered" && order.rated) { rateBtnHtml = `<p style="font-size:11px; font-weight:700; color:var(--nzp-brand-green); text-align:center; margin-top:12px;"><i class="fa-solid fa-star"></i> Feedback Submitted</p>`; }
                let trackBtnHtml = '';
                if (order.dp_id && (order.status === 'Accepted by Delivery Partner' || order.status === 'Ready for Pickup' || order.status === 'Out for Delivery')) {
                    let rName = order.dp_name || 'Delivery Partner';
                    trackBtnHtml = `<button class="btn-gradient" style="margin-top:12px; padding:10px; font-size:13px; background:linear-gradient(135deg,#0ea5e9,#2563eb); box-shadow:none;" onclick="openLiveTracking('${order.id}', '${order.dp_id}', ${order.lat}, ${order.lng}, '${rName}')"><i class="fa-solid fa-map-location-dot"></i> Track Rider Location</button>`;
                }
                trackingContainer.innerHTML += `
                    <div style="background:white; border-radius:14px; margin:10px 16px; padding:15px; box-shadow:var(--card-shadow); border:1px solid #e2e8f0;">
                        <div style="display:flex; justify-content:space-between; font-weight:700; font-size:13px; color:var(--nzp-brand-green);"><span>Order ID: #${numericDisplayId}</span><span>₹${order.total}</span></div>
                        <div style="font-size:11px; font-weight:600; color:var(--text-muted); margin-top:2px;">Paid via: ${order.payment_type || 'Cash on Delivery'}</div>
                        <div style="margin: 8px 0; font-size:12px; font-weight:600;" class="live-countdown" data-target="${targetMs}" data-status="${order.status}" data-timestamp="${order.timestamp}">Calculating...</div>
                        <p style="font-size:12px; font-weight:600; color:var(--text-dark); margin-top:6px;">Status: <span style="color:${statusColor};">${order.status}</span></p>
                        ${otpBlockHtml}
                        <div style="margin-top:10px; cursor:pointer; font-size:11px; font-weight:700; color:#0284c7; text-align:center; padding:8px; background:#f0f9ff; border-radius:8px;" onclick="toggleOrderItems('${order.id}')">Tap to view items <i id="order-chevron-${order.id}" class="fa-solid fa-chevron-down" style="margin-left:4px;"></i></div>
                        <div id="order-items-slider-${order.id}" style="display:none; margin-top:10px; gap:12px; overflow-x:auto; scrollbar-width:none; padding-bottom:4px;">${itemsHtml}</div>
                        ${trackBtnHtml} ${rateBtnHtml}
                    </div>`;
            });
        });
    }

    function openRatingModal(orderId) {
        document.getElementById('rating-target-order').value = orderId; currentRatingScores = { rider: 5, store: 5, app: 5 };
        setStarRating('rider', 5); setStarRating('store', 5); setStarRating('app', 5); document.getElementById('rating-modal-overlay').style.display = 'flex';
    }
    function closeRatingModal() { document.getElementById('rating-modal-overlay').style.display = 'none'; }
    function setStarRating(category, score) {
        currentRatingScores[category] = score; const container = document.getElementById(`stars-${category}`); container.innerHTML = '';
        for(let i=1; i<=5; i++) { container.innerHTML += `<i class="fa-solid fa-star ${i <= score ? 'active' : ''}" onclick="setStarRating('${category}', ${i})"></i>`; }
    }
    function submitOrderRating() {
        const orderId = document.getElementById('rating-target-order').value;
        db.ref('orders/' + orderId).update({ rated: true, ratings: currentRatingScores }).then(() => { closeRatingModal(); showCustomAlert("Thank You!", "Feedback submitted.", "success"); });
    }

    function terminateUserSession() {
        auth.signOut().then(() => {
            activeUser = null; userDataRecord = null; isGuestSession = false; cartStorage = [];
            localStorage.removeItem("nzp_cart_cache"); location.reload();
        });
    }

    function applySavedTheme() {
        const saved = localStorage.getItem('nzp_theme'); const container = document.querySelector('.app-container');
        if (saved === 'dark' && container) { container.classList.add('dark-theme'); const sw = document.getElementById('theme-toggle-switch'); if (sw) sw.classList.add('on'); }
    }
    function toggleDarkMode() {
        const container = document.querySelector('.app-container'); const isDark = container.classList.toggle('dark-theme');
        localStorage.setItem('nzp_theme', isDark ? 'dark' : 'light'); const sw = document.getElementById('theme-toggle-switch'); if (sw) sw.classList.toggle('on', isDark);
    }

    function getWishlistKey() { return activeUser ? activeUser.id : null; }
    function toggleWishlist(productId, event) {
        if (event) event.stopPropagation(); const key = getWishlistKey(); if (!key) { showCustomAlert("Login Required", "Please log in to use the wishlist.", "warning"); return; }
        const ref = db.ref('wishlists/' + key + '/' + productId);
        ref.once('value', snap => { if (snap.exists()) { ref.remove(); } else { ref.set({ addedAt: firebase.database.ServerValue.TIMESTAMP }); } renderWishlistHearts(); });
    }

    let currentWishlistIds = [];
    function renderWishlistHearts() {
        const key = getWishlistKey(); if (!key) return;
        db.ref('wishlists/' + key).once('value', snap => {
            currentWishlistIds = snap.exists() ? Object.keys(snap.val()) : [];
            document.querySelectorAll('.wishlist-heart').forEach(el => { const pid = el.getAttribute('data-pid'); el.classList.toggle('active', currentWishlistIds.includes(pid)); });
        });
    }

    function loadWishlistScreen() {
        const container = document.getElementById('wishlist-render-engine'); const key = getWishlistKey();
        if (!key) { container.innerHTML = '<p style="text-align:center; padding:40px; font-size:12px; color:var(--text-muted);">Login to view saved items.</p>'; return; }
        db.ref('wishlists/' + key).once('value', snap => {
            if (!snap.exists()) { container.innerHTML = '<p style="text-align:center; padding:40px; font-size:12px; color:var(--text-muted);">Your wishlist is empty.</p>'; return; }
            const ids = Object.keys(snap.val()); const items = storeCatalog.filter(p => ids.includes(String(p.id)));
            if (items.length === 0) { container.innerHTML = '<p style="text-align:center; padding:40px; font-size:12px; color:var(--text-muted);">Saved items unavailable.</p>'; return; }
            container.innerHTML = '';
            items.forEach(p => {
                container.innerHTML += `
                    <div class="wishlist-card" style="background:var(--surface); margin:10px 16px; border-radius:14px; padding:12px; display:flex; gap:12px; align-items:center; box-shadow:var(--card-shadow);">
                        <img src="${p.image || ''}" style="width:60px; height:60px; object-fit:cover; border-radius:10px; background:#f1f5f9;">
                        <div style="flex:1;"><div style="font-size:13px; font-weight:700; color:var(--text-dark);">${p.name}</div><div style="font-size:12px; font-weight:700; color:var(--nzp-brand-green); margin-top:4px;">₹${p.price}</div></div>
                        <button class="btn-gradient" style="width:auto; padding:8px 14px; font-size:11px;" onclick='injectItemToCart("${p.id}"); toggleWishlist("${p.id}")'>Move to Cart</button>
                    </div>`;
            });
        });
    }

    function loadReferralScreen() {
        const codeEl = document.getElementById('referral-code-display'); const earningsEl = document.getElementById('referral-earnings-amount'); const historyEl = document.getElementById('referral-history-list');
        if (!activeUser) { if(codeEl) codeEl.innerText = "LOGIN REQUIRED"; return; }
        const code = (userDataRecord && userDataRecord.referralCode) ? userDataRecord.referralCode : ('NZP' + activeUser.id.slice(-6));
        if (codeEl) codeEl.innerText = code;
        db.ref('referrals/' + activeUser.id).once('value', snap => {
            let total = 0; let historyHtml = '';
            if (snap.exists()) {
                const data = snap.val();
                Object.values(data.history || {}).forEach(h => { total += (h.amount || 0); historyHtml += `<div class="royalty-tx-row" style="background:var(--surface); margin:8px 16px; padding:12px; border-radius:10px; display:flex; justify-content:space-between; font-size:12px;"><span>${h.desc || 'Referral Bonus'}</span><span style="color:var(--nzp-brand-green); font-weight:700;">+₹${h.amount}</span></div>`; });
            }
            if (earningsEl) earningsEl.innerText = `₹${total.toFixed(2)}`;
            if (historyEl) historyEl.innerHTML = historyHtml || '<p style="text-align:center; font-size:12px; color:var(--text-muted); padding:20px;">No referral earnings yet.</p>';
        });
    }

    function shareReferralCode() {
        const code = (userDataRecord && userDataRecord.referralCode) ? userDataRecord.referralCode : '';
        const shareText = `Join NZP Now! Use my referral code ${code}: ${window.location.href}`;
        if (navigator.share) { navigator.share({ title: 'NZP Now', text: shareText }).catch(console.error); }
        else { navigator.clipboard.writeText(shareText); showCustomAlert("Copied!", "Referral message copied.", "success"); }
    }
</script>
</body>
</html>