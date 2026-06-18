<?php
// ============================================================
//  index.php — Punto de entrada BLOOM
// ============================================================
require_once __DIR__ . '/includes/auth.php';

// Si ya hay sesión activa, pasar datos al JS
$logueado = usuarioLogueado();
$usuario  = $logueado ? getDatosUsuario() : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Proyecto BLOOM</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet"/>
<style>
/* ═══════════════════════════════════════════════════════════
   VARIABLES & RESET
═══════════════════════════════════════════════════════════ */
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --bloom-h:148;--bloom-s:45%;--bloom-l:38%;
  --accent:hsl(148,45%,38%);
  --accent-light:hsl(148,45%,93%);
  --accent-mid:hsl(148,45%,68%);
  --accent-deep:hsl(148,45%,20%);
  --accent-glow:hsla(148,45%,50%,.15);
  --bg:#f7f5f0;--surface:#ffffff;--surface2:hsl(148,25%,97%);
  --border:hsl(148,18%,88%);
  --text:#1a1a18;--text2:#6b6b62;--text3:#a8a8a0;
}
body{font-family:'Jost',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;overflow-x:hidden;}

/* ═══════════════════════════════════════════════════════════
   CORNER BRANCHES
═══════════════════════════════════════════════════════════ */
.corner-svg{position:fixed;pointer-events:none;z-index:0;}
#c-tl{top:0;left:0;}
#c-tr{top:0;right:0;transform:scaleX(-1);}
#c-bl{bottom:0;left:0;transform:scaleY(-1);}
#c-br{bottom:0;right:0;transform:scale(-1,-1);}

/* ═══════════════════════════════════════════════════════════
   AUTH SCREEN
═══════════════════════════════════════════════════════════ */
#authScreen{
  position:fixed;inset:0;z-index:100;
  display:flex;align-items:center;justify-content:center;
  background:linear-gradient(135deg,hsl(148,35%,96%) 0%,hsl(148,20%,92%) 100%);
  transition:opacity .5s, transform .5s;
}
#authScreen.hidden{opacity:0;pointer-events:none;transform:scale(1.03);}

.auth-card{
  background:#fff;border-radius:22px;
  box-shadow:0 12px 60px rgba(0,0,0,.10), 0 2px 8px rgba(0,0,0,.06);
  padding:2.4rem 2.6rem;width:100%;max-width:420px;
  position:relative;z-index:1;
}
.auth-logo{text-align:center;margin-bottom:1.8rem;}
.auth-logo-icon{
  width:52px;height:52px;border-radius:50%;
  background:var(--accent-light);
  display:inline-flex;align-items:center;justify-content:center;
  margin-bottom:.7rem;
}
.auth-logo-icon svg{width:30px;height:30px;}
.auth-logo-sub{font-size:10.5px;letter-spacing:.15em;text-transform:uppercase;color:var(--text3);}
.auth-logo-name{
  font-family:'Cormorant Garamond',serif;
  font-size:28px;font-weight:600;color:var(--accent-deep);line-height:1.1;
}

/* Tabs login / registro */
.auth-tabs{display:flex;border-bottom:1.5px solid var(--border);margin-bottom:1.6rem;}
.auth-tab{
  flex:1;padding:.65rem;text-align:center;font-size:13px;font-weight:500;
  cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1.5px;
  color:var(--text3);transition:color .2s, border-color .2s;
  background:none;border-top:none;border-left:none;border-right:none;
  font-family:'Jost',sans-serif;
}
.auth-tab.active{color:var(--accent);border-bottom-color:var(--accent);}

/* Form fields */
.f-row{margin-bottom:1rem;}
.f-row.half{display:grid;grid-template-columns:1fr 1fr;gap:.75rem;}
.f-label{font-size:11px;letter-spacing:.07em;text-transform:uppercase;color:var(--text2);margin-bottom:5px;display:block;}
.f-input{
  width:100%;padding:10px 13px;border:1.5px solid var(--border);
  border-radius:10px;font-size:14px;font-family:'Jost',sans-serif;
  background:#fafaf8;color:var(--text);
  transition:border-color .2s, box-shadow .2s;outline:none;
}
.f-input:focus{border-color:var(--accent-mid);box-shadow:0 0 0 3px var(--accent-glow);}
.f-input.error{border-color:#ef4444;}

/* Password wrapper */
.pw-wrap{position:relative;}
.pw-wrap .f-input{padding-right:40px;}
.pw-eye{
  position:absolute;right:12px;top:50%;transform:translateY(-50%);
  cursor:pointer;color:var(--text3);background:none;border:none;
  display:flex;align-items:center;
}
.pw-eye:hover{color:var(--text2);}
.pw-eye svg{width:17px;height:17px;}

/* Submit button */
.btn-bloom{
  width:100%;padding:11px;border-radius:10px;
  background:var(--accent);color:#fff;
  font-size:14px;font-weight:500;font-family:'Jost',sans-serif;
  border:none;cursor:pointer;
  transition:background .2s, transform .1s, box-shadow .2s;
  box-shadow:0 2px 12px var(--accent-glow);
  margin-top:.4rem;
}
.btn-bloom:hover{background:hsl(148,45%,30%);box-shadow:0 4px 20px var(--accent-glow);}
.btn-bloom:active{transform:scale(.98);}
.btn-bloom:disabled{opacity:.6;cursor:not-allowed;}

/* Divider */
.auth-divider{
  display:flex;align-items:center;gap:12px;
  margin:1.3rem 0;color:var(--text3);font-size:12px;
}
.auth-divider::before,.auth-divider::after{content:'';flex:1;height:1px;background:var(--border);}

/* Social buttons */
.social-grid{display:grid;grid-template-columns:1fr 1fr;gap:.65rem;margin-bottom:.3rem;}
.btn-social{
  display:flex;align-items:center;justify-content:center;gap:8px;
  padding:9px 12px;border-radius:10px;font-size:13px;font-weight:400;
  border:1.5px solid var(--border);background:#fff;cursor:pointer;
  font-family:'Jost',sans-serif;color:var(--text);
  transition:border-color .2s, background .2s, box-shadow .2s;
}
.btn-social:hover{border-color:var(--accent-mid);background:var(--accent-light);box-shadow:0 2px 10px var(--accent-glow);}
.btn-social svg{width:18px;height:18px;flex-shrink:0;}
.social-note{font-size:10.5px;color:var(--text3);text-align:center;margin-top:.6rem;line-height:1.5;}
.social-note a{color:var(--accent);text-decoration:none;}

/* Alert message */
.auth-msg{
  padding:9px 13px;border-radius:8px;font-size:13px;
  margin-bottom:1rem;display:none;
  border:1px solid;
}
.auth-msg.ok{background:hsl(140,50%,95%);color:#166534;border-color:hsl(140,40%,78%);}
.auth-msg.err{background:#fef2f2;color:#991b1b;border-color:#fca5a5;}
.auth-msg.show{display:block;}

/* Password strength */
.pw-strength{height:3px;border-radius:2px;margin-top:5px;background:var(--border);overflow:hidden;}
.pw-strength-fill{height:100%;border-radius:2px;width:0;transition:width .3s, background .3s;}

/* ═══════════════════════════════════════════════════════════
   DASHBOARD SCREEN
═══════════════════════════════════════════════════════════ */
#dashScreen{display:none;position:relative;z-index:1;}
#dashScreen.visible{display:block;}

.app{max-width:1100px;margin:0 auto;padding:0 1.5rem 3rem;}

/* Header */
header{
  display:flex;align-items:center;justify-content:space-between;
  padding:1.4rem 0 1.1rem;border-bottom:1px solid var(--border);
}
.header-brand{display:flex;align-items:center;gap:13px;}
.brand-icon{
  width:38px;height:38px;border-radius:50%;
  background:var(--accent-light);
  display:flex;align-items:center;justify-content:center;
  transition:background .5s;
}
.brand-icon svg{width:22px;height:22px;}
.brand-sub{font-size:10px;letter-spacing:.14em;text-transform:uppercase;color:var(--text3);}
.brand-name{
  font-family:'Cormorant Garamond',serif;
  font-size:28px;font-weight:600;letter-spacing:-.01em;
  color:var(--accent-deep);transition:color .5s;line-height:1;
}
.header-right{display:flex;align-items:center;gap:10px;}
.clock{font-size:11px;letter-spacing:.06em;color:var(--text3);font-variant-numeric:tabular-nums;}

/* User avatar */
.user-menu{position:relative;}
.user-avatar{
  width:34px;height:34px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:13px;font-weight:500;color:#fff;
  cursor:pointer;border:2px solid transparent;
  transition:border-color .2s, box-shadow .2s;
  user-select:none;
}
.user-avatar:hover{box-shadow:0 0 0 3px var(--accent-glow);}
.user-dropdown{
  position:absolute;right:0;top:calc(100% + 8px);
  background:#fff;border:1px solid var(--border);
  border-radius:12px;padding:.6rem;min-width:190px;
  box-shadow:0 8px 30px rgba(0,0,0,.10);
  display:none;z-index:200;
}
.user-dropdown.open{display:block;}
.ud-info{padding:.5rem .6rem .8rem;border-bottom:1px solid var(--border);margin-bottom:.4rem;}
.ud-name{font-size:13px;font-weight:500;color:var(--text);}
.ud-email{font-size:11px;color:var(--text3);margin-top:2px;}
.ud-btn{
  display:flex;align-items:center;gap:8px;width:100%;
  padding:.55rem .6rem;border-radius:8px;font-size:12.5px;
  color:var(--text2);cursor:pointer;border:none;background:none;
  font-family:'Jost',sans-serif;transition:background .15s;
}
.ud-btn:hover{background:var(--surface2);}
.ud-btn svg{width:15px;height:15px;opacity:.7;}
.ud-btn.logout{color:#dc2626;}
.ud-btn.logout:hover{background:#fef2f2;}

.status-badge{
  display:flex;align-items:center;gap:6px;padding:5px 13px;
  border-radius:20px;font-size:11.5px;font-weight:500;border:1px solid;transition:all .4s;
}
.status-badge.ok{background:hsl(140,40%,94%);color:#1f6e3b;border-color:hsl(140,35%,75%);}
.status-badge.alert{background:#fef2f2;color:#991b1b;border-color:#fca5a5;}
.pulse{width:7px;height:7px;border-radius:50%;}
.pulse.green{background:#22c55e;animation:pulseG 2s infinite;}
.pulse.red{background:#ef4444;animation:pulseR 1s infinite;}
@keyframes pulseG{0%,100%{opacity:1;}50%{opacity:.3;}}
@keyframes pulseR{0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,.5);}70%{box-shadow:0 0 0 7px rgba(239,68,68,0);}}

/* Sensor strip */
.sensor-strip{
  display:grid;grid-template-columns:repeat(6,1fr);
  border:1px solid var(--border);border-radius:14px;overflow:hidden;
  margin:1.3rem 0;background:var(--surface);
  box-shadow:0 2px 16px var(--accent-glow);transition:box-shadow .5s, border-color .5s;
}
.s-card{padding:.85rem 1rem;border-right:1px solid var(--border);transition:background .25s, border-color .5s;}
.s-card:last-child{border-right:none;}
.s-card:hover{background:var(--surface2);}
.s-lbl{font-size:10px;letter-spacing:.09em;text-transform:uppercase;color:var(--text3);display:flex;align-items:center;gap:4px;margin-bottom:4px;}
.s-lbl svg{width:13px;height:13px;opacity:.7;}
.s-val{font-size:22px;font-weight:300;letter-spacing:-.02em;color:var(--text);line-height:1;}
.s-val em{font-size:11px;font-style:normal;font-weight:400;color:var(--text3);margin-left:1px;}
.s-bar-bg{height:2.5px;background:var(--border);border-radius:2px;margin-top:6px;}
.s-bar-fill{height:100%;border-radius:2px;transition:width 1s ease,background .5s;}

/* Center zone */
.center-zone{display:flex;flex-direction:column;align-items:center;padding:1.3rem 0;gap:1.1rem;}
.lily-outer{
  position:relative;cursor:pointer;
  filter:drop-shadow(0 8px 32px var(--accent-glow));
  transition:filter .5s, transform .25s;
}
.lily-outer:hover{transform:scale(1.04);}
.lily-outer:active{transform:scale(.97);}
.lily-ring{
  position:absolute;inset:-18px;border-radius:50%;
  border:1.5px dashed var(--accent-mid);opacity:.35;
  animation:spinRing 30s linear infinite;
}
@keyframes spinRing{to{transform:rotate(360deg);}}
.lily-hint{
  font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;
  color:var(--accent);opacity:.7;
  display:flex;align-items:center;gap:5px;transition:color .5s;
}
.lily-hint svg{width:13px;height:13px;}

/* Palette */
.palette-wrap{
  display:none;flex-wrap:wrap;gap:9px;justify-content:center;
  background:#fff;border:1px solid var(--border);border-radius:16px;
  padding:14px 18px;box-shadow:0 8px 40px rgba(0,0,0,.09);max-width:340px;
}
.palette-wrap.open{display:flex;}
.swatch{
  width:30px;height:30px;border-radius:50%;cursor:pointer;
  border:2.5px solid transparent;transition:transform .15s, border-color .15s;
  position:relative;
}
.swatch:hover{transform:scale(1.18);}
.swatch.active{border-color:var(--text);}

/* Alert banner */
.alert-banner{
  width:100%;max-width:600px;
  display:flex;align-items:flex-start;gap:12px;
  padding:13px 18px;border-radius:12px;border:1px solid;
  font-size:13px;line-height:1.5;transition:all .4s;
}
.alert-banner.ok{background:hsl(140,40%,96%);border-color:hsl(140,35%,78%);color:#166534;}
.alert-banner.warn{background:#fffbeb;border-color:#fcd34d;color:#92400e;}
.alert-banner.danger{background:#fef2f2;border-color:#fca5a5;color:#991b1b;}
.alert-banner svg{width:20px;height:20px;flex-shrink:0;margin-top:1px;}

/* Reports */
.reports-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;}
.reports-title{font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;color:var(--accent-deep);transition:color .5s;}
.tabs{display:flex;gap:4px;}
.tab{
  padding:5px 16px;border-radius:20px;font-size:12px;font-weight:500;
  cursor:pointer;border:1px solid var(--border);background:transparent;
  color:var(--text2);transition:all .18s;font-family:'Jost',sans-serif;
}
.tab.active{background:var(--accent);color:#fff;border-color:var(--accent);}
.tab:hover:not(.active){background:var(--surface2);color:var(--text);}

.metrics-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:1rem;}
.m-card{
  background:var(--surface);border:1px solid var(--border);border-radius:12px;
  padding:1rem 1.1rem;transition:border-color .5s, box-shadow .3s;
}
.m-card:hover{box-shadow:0 2px 12px var(--accent-glow);}
.m-label{font-size:10px;letter-spacing:.08em;text-transform:uppercase;color:var(--text3);margin-bottom:4px;}
.m-value{font-size:22px;font-weight:400;color:var(--text);line-height:1.1;}
.m-value em{font-size:12px;font-style:normal;color:var(--text3);}
.m-sub{font-size:11px;margin-top:3px;}
.up{color:#dc2626;}.dn{color:#16a34a;}

.chart-box{
  background:var(--surface);border:1px solid var(--border);
  border-radius:14px;padding:1.25rem 1.4rem;transition:border-color .5s;
}
.chart-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:.85rem;}
.chart-lbl{font-size:11.5px;color:var(--text2);}
.chart-legend{display:flex;gap:14px;font-size:11px;color:var(--text3);}
.leg-item{display:flex;align-items:center;gap:5px;}
.leg-dot{width:8px;height:8px;border-radius:2px;flex-shrink:0;}
.panel{display:none;} .panel.active{display:block;}

@media(max-width:750px){
  .sensor-strip{grid-template-columns:repeat(3,1fr);}
  .s-card{border-bottom:1px solid var(--border);}
  .metrics-grid{grid-template-columns:repeat(2,1fr);}
}
</style>
</head>
<body>

<!-- ══ CORNER BRANCHES ══════════════════════════════════════ -->
<svg id="c-tl" class="corner-svg" width="280" height="280" viewBox="0 0 280 280" fill="none">
  <path d="M-10 290 C20 220,10 160,40 110 C60 75,80 55,95 30" stroke="#5aaf5e" stroke-width="2.5" stroke-linecap="round" fill="none" opacity=".6"/>
  <path d="M35 170 C55 155,75 148,95 140" stroke="#5aaf5e" stroke-width="1.8" stroke-linecap="round" fill="none" opacity=".55"/>
  <path d="M55 130 C70 112,90 105,115 98" stroke="#3d7a40" stroke-width="1.5" stroke-linecap="round" fill="none" opacity=".5"/>
  <path d="M35 170 C48 145,72 138,95 140 C75 155,52 158,35 170Z" fill="#5aaf5e" opacity=".38"/>
  <path d="M55 130 C68 108,88 102,115 98 C92 112,68 116,55 130Z" fill="#3d7a40" opacity=".34"/>
  <path d="M75 95 C85 72,105 65,125 58 C105 75,85 80,75 95Z" fill="#5aaf5e" opacity=".34"/>
  <path d="M35 170 C63 150,85 143,95 140" stroke="#8fd490" stroke-width=".6" fill="none" opacity=".4"/>
  <ellipse cx="105" cy="65" rx="12" ry="7" fill="#5aaf5e" opacity=".42" transform="rotate(-35,105,65)"/>
  <ellipse cx="90" cy="48" rx="9" ry="5.5" fill="#3d7a40" opacity=".38" transform="rotate(-50,90,48)"/>
  <circle cx="125" cy="52" r="5" fill="#5aaf5e" opacity=".35"/>
  <circle cx="130" cy="44" r="4" fill="#8fd490" opacity=".45"/>
  <circle cx="120" cy="36" r="3" fill="#5aaf5e" opacity=".38"/>
  <path d="M98 38 C102 30,108 25,112 18 C115 12,112 8,108 10" stroke="#8fd490" stroke-width="1" fill="none" opacity=".4" stroke-linecap="round"/>
</svg>
<svg id="c-tr" class="corner-svg" width="280" height="280" viewBox="0 0 280 280" fill="none">
  <path d="M-10 290 C20 220,10 160,40 110 C60 75,80 55,95 30" stroke="#5aaf5e" stroke-width="2.5" stroke-linecap="round" fill="none" opacity=".55"/>
  <path d="M35 175 C58 158,78 150,100 143" stroke="#5aaf5e" stroke-width="1.8" stroke-linecap="round" fill="none" opacity=".5"/>
  <path d="M58 132 C73 115,92 108,118 100" stroke="#3d7a40" stroke-width="1.5" stroke-linecap="round" fill="none" opacity=".48"/>
  <path d="M35 175 C52 148,74 142,100 143 C78 157,54 162,35 175Z" fill="#5aaf5e" opacity=".34"/>
  <path d="M58 132 C70 110,90 105,118 100 C94 114,70 118,58 132Z" fill="#3d7a40" opacity=".32"/>
  <path d="M78 97 C88 75,107 68,128 61 C108 77,88 83,78 97Z" fill="#5aaf5e" opacity=".32"/>
  <ellipse cx="108" cy="67" rx="13" ry="7" fill="#5aaf5e" opacity=".40" transform="rotate(-38,108,67)"/>
  <circle cx="128" cy="47" r="4.5" fill="#8fd490" opacity=".42"/>
  <circle cx="118" cy="38" r="3" fill="#5aaf5e" opacity=".36"/>
</svg>
<svg id="c-bl" class="corner-svg" width="220" height="220" viewBox="0 0 220 220" fill="none">
  <path d="M-5-10 C15 45,8 95,32 135 C50 165,68 178,82 200" stroke="#5aaf5e" stroke-width="2" stroke-linecap="round" fill="none" opacity=".45"/>
  <path d="M28 100 C48 90,66 87,88 82" stroke="#5aaf5e" stroke-width="1.5" stroke-linecap="round" fill="none" opacity=".42"/>
  <path d="M28 100 C46 78,68 82,88 82 C67 93,44 92,28 100Z" fill="#3d7a40" opacity=".28"/>
  <ellipse cx="92" cy="76" rx="11" ry="6" fill="#5aaf5e" opacity=".32" transform="rotate(-30,92,76)"/>
  <circle cx="100" cy="68" r="4" fill="#8fd490" opacity=".36"/>
</svg>
<svg id="c-br" class="corner-svg" width="220" height="220" viewBox="0 0 220 220" fill="none">
  <path d="M-5-10 C15 45,8 95,32 135 C50 165,68 178,82 200" stroke="#5aaf5e" stroke-width="2" stroke-linecap="round" fill="none" opacity=".4"/>
  <path d="M30 105 C52 94,70 90,92 85" stroke="#3d7a40" stroke-width="1.5" stroke-linecap="round" fill="none" opacity=".4"/>
  <path d="M30 105 C50 84,70 88,92 85 C70 96,47 98,30 105Z" fill="#5aaf5e" opacity=".26"/>
  <ellipse cx="95" cy="78" rx="10" ry="5.5" fill="#3d7a40" opacity=".30" transform="rotate(-28,95,78)"/>
  <circle cx="102" cy="70" r="3.5" fill="#8fd490" opacity=".32"/>
</svg>

<!-- ══ AUTH SCREEN ══════════════════════════════════════════ -->
<div id="authScreen">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M12 3C10 6,6 7,6 11C6 14.3 8.7 17 12 17C15.3 17 18 14.3 18 11C18 7 14 6 12 3Z" fill="var(--accent)" opacity=".9"/>
          <path d="M12 17V21" stroke="var(--accent-deep)" stroke-width="1.5" stroke-linecap="round"/>
          <path d="M9 19H15" stroke="var(--accent)" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="auth-logo-sub">Sistema de monitoreo</div>
      <div class="auth-logo-name">Proyecto BLOOM</div>
    </div>

    <!-- Mensaje de éxito / error -->
    <div class="auth-msg" id="authMsg"></div>

    <!-- Tabs -->
    <div class="auth-tabs">
      <button class="auth-tab active" onclick="showTab('login')">Iniciar sesión</button>
      <button class="auth-tab" onclick="showTab('registro')">Crear cuenta</button>
    </div>

    <!-- ── FORM LOGIN ── -->
    <form id="formLogin" onsubmit="handleLogin(event)">
      <div class="f-row">
        <label class="f-label" for="lEmail">Correo electrónico</label>
        <input class="f-input" id="lEmail" type="email" placeholder="tu@correo.com" autocomplete="email" required/>
      </div>
      <div class="f-row">
        <label class="f-label" for="lPass">Contraseña</label>
        <div class="pw-wrap">
          <input class="f-input" id="lPass" type="password" placeholder="••••••••" autocomplete="current-password" required/>
          <button type="button" class="pw-eye" onclick="togglePw('lPass',this)" aria-label="Mostrar contraseña">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>
      <button class="btn-bloom" type="submit" id="btnLogin">Entrar a BLOOM</button>

      <div class="auth-divider">o continúa con</div>
      <div class="social-grid">
        <button type="button" class="btn-social" onclick="socialNotice('Google')">
          <svg viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
          Google
        </button>
        <button type="button" class="btn-social" onclick="socialNotice('Facebook')">
          <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" fill="#1877F2"/></svg>
          Facebook
        </button>
      </div>
      <p class="social-note">Los accesos sociales requieren configurar credenciales OAuth.<br><a href="#" onclick="alert('Ver README.md para instrucciones de configuración OAuth.')">¿Cómo configurarlos?</a></p>
    </form>

    <!-- ── FORM REGISTRO ── -->
    <form id="formRegistro" style="display:none;" onsubmit="handleRegistro(event)">
      <div class="f-row half">
        <div>
          <label class="f-label" for="rNombre">Nombre</label>
          <input class="f-input" id="rNombre" type="text" placeholder="Ana" required/>
        </div>
        <div>
          <label class="f-label" for="rApellido">Apellido</label>
          <input class="f-input" id="rApellido" type="text" placeholder="García" required/>
        </div>
      </div>
      <div class="f-row">
        <label class="f-label" for="rEmail">Correo electrónico</label>
        <input class="f-input" id="rEmail" type="email" placeholder="tu@correo.com" autocomplete="email" required/>
      </div>
      <div class="f-row">
        <label class="f-label" for="rPass">Contraseña <span style="color:var(--text3);font-size:10px;">(mín. 8 caracteres)</span></label>
        <div class="pw-wrap">
          <input class="f-input" id="rPass" type="password" placeholder="••••••••" oninput="checkStrength(this.value)" required/>
          <button type="button" class="pw-eye" onclick="togglePw('rPass',this)" aria-label="Mostrar contraseña">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
        <div class="pw-strength"><div class="pw-strength-fill" id="pwFill"></div></div>
      </div>
      <div class="f-row">
        <label class="f-label" for="rConfirm">Confirmar contraseña</label>
        <div class="pw-wrap">
          <input class="f-input" id="rConfirm" type="password" placeholder="••••••••" required/>
          <button type="button" class="pw-eye" onclick="togglePw('rConfirm',this)" aria-label="Mostrar contraseña">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>
      <button class="btn-bloom" type="submit" id="btnRegistro">Crear cuenta</button>
      <div class="auth-divider">o regístrate con</div>
      <div class="social-grid">
        <button type="button" class="btn-social" onclick="socialNotice('Google')">
          <svg viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
          Google
        </button>
        <button type="button" class="btn-social" onclick="socialNotice('Facebook')">
          <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" fill="#1877F2"/></svg>
          Facebook
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ══ DASHBOARD SCREEN ══════════════════════════════════════ -->
<div id="dashScreen">
<div class="app">
  <header>
    <div class="header-brand">
      <div class="brand-icon"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3C10 6,6 7,6 11C6 14.3 8.7 17 12 17C15.3 17 18 14.3 18 11C18 7 14 6 12 3Z" fill="var(--accent)" opacity=".85"/><path d="M12 17V21" stroke="var(--accent-deep)" stroke-width="1.5" stroke-linecap="round"/><path d="M9 19H15" stroke="var(--accent)" stroke-width="1.5" stroke-linecap="round"/></svg></div>
      <div>
        <div class="brand-sub">Sistema de monitoreo ambiental</div>
        <div class="brand-name">Proyecto BLOOM</div>
      </div>
    </div>
    <div class="header-right">
      <div class="clock" id="clock">--:--:--</div>
      <div class="status-badge ok" id="statusBadge">
        <span class="pulse green" id="statusPulse"></span>
        <span id="statusText">Sistema activo</span>
      </div>
      <!-- User avatar / dropdown -->
      <div class="user-menu">
        <div class="user-avatar" id="userAvatar" onclick="toggleDropdown()" style="background:var(--accent);" title="Mi cuenta">
          <span id="avatarInitials">?</span>
        </div>
        <div class="user-dropdown" id="userDropdown">
          <div class="ud-info">
            <div class="ud-name" id="ddName">—</div>
            <div class="ud-email" id="ddEmail">—</div>
          </div>
          <button class="ud-btn logout" onclick="handleLogout()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Cerrar sesión
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- SENSOR STRIP -->
  <div class="sensor-strip">
    <div class="s-card"><div class="s-lbl"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2c-1.5 3-4 4.5-4 8a4 4 0 008 0c0-3.5-2.5-5-4-8z"/></svg>Humo CO</div><div class="s-val" id="smokeVal">--<em>ppm</em></div><div class="s-bar-bg"><div class="s-bar-fill" id="smokeBar" style="width:0;background:#f0997b;"></div></div></div>
    <div class="s-card"><div class="s-lbl"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v6M8 6c-2 2-2 5 0 7s5 2 7 0 2-5 0-7"/><circle cx="12" cy="17" r="3"/></svg>Gas LPG</div><div class="s-val" id="gasVal">--<em>ppm</em></div><div class="s-bar-bg"><div class="s-bar-fill" id="gasBar" style="width:0;background:#85b7eb;"></div></div></div>
    <div class="s-card"><div class="s-lbl"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 14.76V3.5a2.5 2.5 0 00-5 0v11.26A4.5 4.5 0 1014 14.76z"/></svg>Temperatura</div><div class="s-val" id="tempVal">--<em>°C</em></div><div class="s-bar-bg"><div class="s-bar-fill" id="tempBar" style="width:0;background:#fac775;"></div></div></div>
    <div class="s-card"><div class="s-lbl"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2.69l5.66 5.66a8 8 0 11-11.31 0z"/></svg>Humedad</div><div class="s-val" id="humVal">--<em>%</em></div><div class="s-bar-bg"><div class="s-bar-fill" id="humBar" style="width:0;background:#9fe1cb;"></div></div></div>
    <div class="s-card"><div class="s-lbl"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>Alertas hoy</div><div class="s-val" id="alertCountVal">0<em></em></div><div class="s-bar-bg"><div class="s-bar-fill" id="alertBar" style="width:0;background:#e24b4a;"></div></div></div>
    <div class="s-card"><div class="s-lbl"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>Última lectura</div><div class="s-val" style="font-size:16px;" id="lastRead">--<em></em></div><div class="s-bar-bg"><div class="s-bar-fill" style="width:100%;background:var(--accent-mid);"></div></div></div>
  </div>

  <!-- CENTER / LILY -->
  <div class="center-zone">
    <div style="position:relative;display:inline-block;">
      <div class="lily-ring"></div>
      <div class="lily-outer" id="lilyBtn" onclick="togglePalette()" title="Personalizar color">
        <svg id="lilySvg" width="250" height="250" viewBox="0 0 260 260" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <radialGradient id="pg1" cx="50%" cy="75%" r="60%"><stop offset="0%" id="pg1a" stop-color="#a8e6cf"/><stop offset="60%" id="pg1b" stop-color="#4caf84"/><stop offset="100%" id="pg1c" stop-color="#2d7a55" stop-opacity=".8"/></radialGradient>
            <radialGradient id="pg2" cx="50%" cy="70%" r="55%"><stop offset="0%" id="pg2a" stop-color="#c5f0de" stop-opacity=".9"/><stop offset="100%" id="pg2b" stop-color="#3d9e6e" stop-opacity=".6"/></radialGradient>
            <radialGradient id="pgI" cx="50%" cy="65%" r="55%"><stop offset="0%" id="pgi0" stop-color="#d4f5e8"/><stop offset="100%" id="pgi1" stop-color="#4caf84" stop-opacity=".75"/></radialGradient>
            <radialGradient id="cg1" cx="45%" cy="40%" r="60%"><stop offset="0%" stop-color="#fff9e6"/><stop offset="50%" stop-color="#ffe082"/><stop offset="100%" stop-color="#f9a825"/></radialGradient>
            <radialGradient id="cg2" cx="50%" cy="50%" r="50%"><stop offset="0%" stop-color="#fff3cd" stop-opacity=".9"/><stop offset="100%" stop-color="#ffd54f" stop-opacity=".4"/></radialGradient>
            <radialGradient id="throat" cx="50%" cy="50%" r="50%"><stop offset="0%" stop-color="#fff9e6"/><stop offset="100%" id="throatEnd" stop-color="#a8e6cf" stop-opacity=".5"/></radialGradient>
            <linearGradient id="leafG" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#4caf50"/><stop offset="100%" stop-color="#1b5e20"/></linearGradient>
            <filter id="ps"><feGaussianBlur stdDeviation="0.4"/></filter>
          </defs>
          <g opacity=".82"><path d="M130 215 C115 200,95 185,88 165 C82 148,90 138,100 145 C112 153,122 188,130 215Z" fill="url(#leafG)" opacity=".7"/><path d="M130 215 C145 200,165 185,172 165 C178 148,170 138,160 145 C148 153,138 188,130 215Z" fill="url(#leafG)" opacity=".65"/><path d="M130 215 C116 196,98 178,92 162" stroke="#81c784" stroke-width=".8" fill="none" opacity=".45"/><path d="M130 215 C144 196,162 178,168 162" stroke="#81c784" stroke-width=".8" fill="none" opacity=".45"/></g>
          <path d="M130 210 C129 195,128 175,130 155" stroke="#388e3c" stroke-width="3" stroke-linecap="round" fill="none"/>
          <path d="M130 210 C131 195,132 175,130 155" stroke="#66bb6a" stroke-width="1" stroke-linecap="round" fill="none" opacity=".55"/>
          <g transform="rotate(0,130,130)"><path d="M130 130 C122 115,118 90,120 68 C121 55,125 45,130 40 C135 45,139 55,140 68 C142 90,138 115,130 130Z" fill="url(#pg1)" filter="url(#ps)"/><path d="M130 128 C129 110,128 85,130 42" stroke="url(#pg2)" stroke-width=".7" fill="none" opacity=".45"/><path d="M127 115 C125 98,123 78,125 60" stroke="white" stroke-width=".6" fill="none" opacity=".32" stroke-linecap="round"/></g>
          <g transform="rotate(60,130,130)"><path d="M130 130 C122 115,118 90,120 68 C121 55,125 45,130 40 C135 45,139 55,140 68 C142 90,138 115,130 130Z" fill="url(#pg1)" filter="url(#ps)" opacity=".92"/><path d="M127 115 C125 95,123 75,125 58" stroke="white" stroke-width=".6" fill="none" opacity=".28" stroke-linecap="round"/></g>
          <g transform="rotate(120,130,130)"><path d="M130 130 C122 115,118 90,120 68 C121 55,125 45,130 40 C135 45,139 55,140 68 C142 90,138 115,130 130Z" fill="url(#pg1)" filter="url(#ps)" opacity=".93"/><path d="M133 115 C135 95,136 75,134 58" stroke="white" stroke-width=".6" fill="none" opacity=".28" stroke-linecap="round"/></g>
          <g transform="rotate(180,130,130)"><path d="M130 130 C122 115,118 90,120 68 C121 55,125 45,130 40 C135 45,139 55,140 68 C142 90,138 115,130 130Z" fill="url(#pg1)" filter="url(#ps)" opacity=".90"/></g>
          <g transform="rotate(240,130,130)"><path d="M130 130 C122 115,118 90,120 68 C121 55,125 45,130 40 C135 45,139 55,140 68 C142 90,138 115,130 130Z" fill="url(#pg1)" filter="url(#ps)" opacity=".92"/></g>
          <g transform="rotate(300,130,130)"><path d="M130 130 C122 115,118 90,120 68 C121 55,125 45,130 40 C135 45,139 55,140 68 C142 90,138 115,130 130Z" fill="url(#pg1)" filter="url(#ps)" opacity=".91"/></g>
          <g transform="rotate(30,130,130)"><path d="M130 130 C124 118,121 97,122 78 C123 65,126 56,130 50 C134 56,137 65,138 78 C139 97,136 118,130 130Z" fill="url(#pgI)" opacity=".76"/></g>
          <g transform="rotate(90,130,130)"><path d="M130 130 C124 118,121 97,122 78 C123 65,126 56,130 50 C134 56,137 65,138 78 C139 97,136 118,130 130Z" fill="url(#pgI)" opacity=".74"/></g>
          <g transform="rotate(150,130,130)"><path d="M130 130 C124 118,121 97,122 78 C123 65,126 56,130 50 C134 56,137 65,138 78 C139 97,136 118,130 130Z" fill="url(#pgI)" opacity=".76"/></g>
          <g transform="rotate(210,130,130)"><path d="M130 130 C124 118,121 97,122 78 C123 65,126 56,130 50 C134 56,137 65,138 78 C139 97,136 118,130 130Z" fill="url(#pgI)" opacity=".73"/></g>
          <g transform="rotate(270,130,130)"><path d="M130 130 C124 118,121 97,122 78 C123 65,126 56,130 50 C134 56,137 65,138 78 C139 97,136 118,130 130Z" fill="url(#pgI)" opacity=".75"/></g>
          <g transform="rotate(330,130,130)"><path d="M130 130 C124 118,121 97,122 78 C123 65,126 56,130 50 C134 56,137 65,138 78 C139 97,136 118,130 130Z" fill="url(#pgI)" opacity=".74"/></g>
          <circle cx="130" cy="130" r="30" fill="url(#throat)" opacity=".55"/>
          <circle cx="130" cy="130" r="22" fill="url(#cg1)"/>
          <circle cx="130" cy="130" r="17" fill="url(#cg2)" opacity=".7"/>
          <circle cx="130" cy="130" r="10" fill="#fffde7" opacity=".5"/>
          <g stroke="#e65100" stroke-linecap="round" fill="none">
            <line x1="130" y1="128" x2="130" y2="108" stroke-width="1.2"/><ellipse cx="130" cy="106" rx="3.5" ry="2" fill="#ff8f00" stroke="none"/>
            <line x1="130" y1="128" x2="143" y2="114" stroke-width="1.2"/><ellipse cx="145" cy="112" rx="3.5" ry="2" fill="#ff8f00" stroke="none" transform="rotate(45,145,112)"/>
            <line x1="130" y1="128" x2="149" y2="128" stroke-width="1.2"/><ellipse cx="151" cy="128" rx="3.5" ry="2" fill="#ff8f00" stroke="none" transform="rotate(90,151,128)"/>
            <line x1="130" y1="128" x2="143" y2="142" stroke-width="1.2"/><ellipse cx="145" cy="144" rx="3.5" ry="2" fill="#ff8f00" stroke="none" transform="rotate(135,145,144)"/>
            <line x1="130" y1="128" x2="117" y2="142" stroke-width="1.2"/><ellipse cx="115" cy="144" rx="3.5" ry="2" fill="#ff8f00" stroke="none" transform="rotate(-135,115,144)"/>
            <line x1="130" y1="128" x2="111" y2="128" stroke-width="1.2"/><ellipse cx="109" cy="128" rx="3.5" ry="2" fill="#ff8f00" stroke="none" transform="rotate(-90,109,128)"/>
            <line x1="130" y1="128" x2="117" y2="114" stroke-width="1.2"/><ellipse cx="115" cy="112" rx="3.5" ry="2" fill="#ff8f00" stroke="none" transform="rotate(-45,115,112)"/>
          </g>
          <circle cx="130" cy="128" r="5.5" fill="#fff8e1"/>
          <circle cx="130" cy="128" r="3.5" fill="#ffe082"/>
          <circle cx="130" cy="128" r="2" fill="#ffca28"/>
          <circle cx="126" cy="121" r="1.2" fill="#ffca28" opacity=".65"/>
          <circle cx="134" cy="120" r="1" fill="#ffca28" opacity=".6"/>
          <circle cx="136" cy="128" r=".9" fill="#ffa726" opacity=".55"/>
          <circle cx="124" cy="133" r="1" fill="#ffca28" opacity=".5"/>
        </svg>
      </div>
    </div>
    <div class="lily-hint" id="lilyHint"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 011.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>toca para personalizar color</div>

    <div class="palette-wrap" id="palette">
      <div class="swatch active" style="background:#4caf84;" onclick="applyTheme(148,45,38,'#4caf84','#a8e6cf','#2d7a55')"></div>
      <div class="swatch" style="background:#378add;" onclick="applyTheme(210,55,42,'#378add','#b5d4f4','#0c447c')"></div>
      <div class="swatch" style="background:#d85a30;" onclick="applyTheme(17,62,52,'#d85a30','#f0997b','#6b2210')"></div>
      <div class="swatch" style="background:#d4537e;" onclick="applyTheme(340,55,58,'#d4537e','#f4c0d1','#72243e')"></div>
      <div class="swatch" style="background:#7f77dd;" onclick="applyTheme(244,55,67,'#7f77dd','#cecbf6','#3c3489')"></div>
      <div class="swatch" style="background:#ba7517;" onclick="applyTheme(34,77,41,'#ba7517','#fac775','#633806')"></div>
      <div class="swatch" style="background:#639922;" onclick="applyTheme(84,63,36,'#639922','#c0dd97','#27500a')"></div>
      <div class="swatch" style="background:#1d9e75;" onclick="applyTheme(163,67,37,'#1d9e75','#9fe1cb','#04342c')"></div>
      <div class="swatch" style="background:#a32d2d;" onclick="applyTheme(0,55,40,'#a32d2d','#f7c1c1','#501313')"></div>
      <div class="swatch" style="background:#993556;" onclick="applyTheme(340,48,40,'#993556','#ed93b1','#4b1528')"></div>
    </div>

    <div class="alert-banner ok" id="alertBanner">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <div><strong>Sin alertas activas</strong> — Todos los niveles dentro de parámetros normales.</div>
    </div>
  </div>

  <!-- REPORTS -->
  <div>
    <div class="reports-head">
      <div class="reports-title">Informes de sensores</div>
      <div class="tabs">
        <button class="tab active" onclick="switchTab('daily',this)">Diario</button>
        <button class="tab" onclick="switchTab('weekly',this)">Semanal</button>
        <button class="tab" onclick="switchTab('monthly',this)">Mensual</button>
      </div>
    </div>
    <div class="panel active" id="panel-daily">
      <div class="metrics-grid">
        <div class="m-card"><div class="m-label">Prom. humo hoy</div><div class="m-value">38<em> ppm</em></div><div class="m-sub dn">↓ 5% vs ayer</div></div>
        <div class="m-card"><div class="m-label">Prom. gas hoy</div><div class="m-value">220<em> ppm</em></div><div class="m-sub up">↑ 12% vs ayer</div></div>
        <div class="m-card"><div class="m-label">Pico máx. humo</div><div class="m-value">87<em> ppm</em></div><div class="m-sub" style="color:var(--text3)">a las 07:42</div></div>
        <div class="m-card"><div class="m-label">Alertas emitidas</div><div class="m-value">2</div><div class="m-sub dn">↓ 1 vs ayer</div></div>
      </div>
      <div class="chart-box"><div class="chart-top"><span class="chart-lbl">Lecturas por hora — hoy</span><div class="chart-legend"><span class="leg-item"><span class="leg-dot" style="background:#f0997b;"></span>Humo</span><span class="leg-item"><span class="leg-dot" style="background:#85b7eb;"></span>Gas</span></div></div><div style="height:190px;"><canvas id="cDaily"></canvas></div></div>
    </div>
    <div class="panel" id="panel-weekly">
      <div class="metrics-grid">
        <div class="m-card"><div class="m-label">Prom. humo semana</div><div class="m-value">41<em> ppm</em></div><div class="m-sub dn">↓ 8%</div></div>
        <div class="m-card"><div class="m-label">Prom. gas semana</div><div class="m-value">195<em> ppm</em></div><div class="m-sub dn">↓ 3%</div></div>
        <div class="m-card"><div class="m-label">Pico semanal</div><div class="m-value">142<em> ppm</em></div><div class="m-sub" style="color:var(--text3)">Mar 06:15</div></div>
        <div class="m-card"><div class="m-label">Total alertas</div><div class="m-value">9</div><div class="m-sub dn">↓ 3</div></div>
      </div>
      <div class="chart-box"><div class="chart-top"><span class="chart-lbl">Promedio diario — esta semana</span><div class="chart-legend"><span class="leg-item"><span class="leg-dot" style="background:#f0997b;"></span>Humo</span><span class="leg-item"><span class="leg-dot" style="background:#85b7eb;"></span>Gas</span></div></div><div style="height:190px;"><canvas id="cWeekly"></canvas></div></div>
    </div>
    <div class="panel" id="panel-monthly">
      <div class="metrics-grid">
        <div class="m-card"><div class="m-label">Prom. humo mes</div><div class="m-value">43<em> ppm</em></div><div class="m-sub dn">↓ 11%</div></div>
        <div class="m-card"><div class="m-label">Prom. gas mes</div><div class="m-value">210<em> ppm</em></div><div class="m-sub up">↑ 4%</div></div>
        <div class="m-card"><div class="m-label">Días sin alerta</div><div class="m-value">22</div><div class="m-sub dn" style="color:#16a34a">de 30 días</div></div>
        <div class="m-card"><div class="m-label">Total alertas</div><div class="m-value">18</div><div class="m-sub dn">↓ 6</div></div>
      </div>
      <div class="chart-box"><div class="chart-top"><span class="chart-lbl">Tendencia mensual — promedio semanal</span><div class="chart-legend"><span class="leg-item"><span class="leg-dot" style="background:#f0997b;"></span>Humo</span><span class="leg-item"><span class="leg-dot" style="background:#85b7eb;"></span>Gas</span></div></div><div style="height:190px;"><canvas id="cMonthly"></canvas></div></div>
    </div>
  </div>
</div>
</div><!-- /dashScreen -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
// ═══ AUTH UI ════════════════════════════════════════════════
function showTab(t){
  document.getElementById('formLogin').style.display   = t==='login'?'':'none';
  document.getElementById('formRegistro').style.display = t==='registro'?'':'none';
  document.querySelectorAll('.auth-tab').forEach((b,i)=>{
    b.classList.toggle('active', (i===0&&t==='login')||(i===1&&t==='registro'));
  });
  hideMsg();
}
function showMsg(txt,type){
  const el=document.getElementById('authMsg');
  el.textContent=txt; el.className='auth-msg '+type+' show';
}
function hideMsg(){ document.getElementById('authMsg').className='auth-msg'; }

function togglePw(id,btn){
  const inp=document.getElementById(id);
  inp.type=inp.type==='password'?'text':'password';
}

function checkStrength(v){
  const fill=document.getElementById('pwFill');
  let score=0;
  if(v.length>=8) score++;
  if(/[A-Z]/.test(v)) score++;
  if(/[0-9]/.test(v)) score++;
  if(/[^A-Za-z0-9]/.test(v)) score++;
  const colors=['#ef4444','#f97316','#eab308','#22c55e'];
  fill.style.width=(score/4*100)+'%';
  fill.style.background=colors[score-1]||'#e5e7eb';
}

async function handleLogin(e){
  e.preventDefault(); hideMsg();
  const btn=document.getElementById('btnLogin');
  btn.disabled=true; btn.textContent='Verificando...';
  const fd=new FormData();
  fd.append('action','login');
  fd.append('email',document.getElementById('lEmail').value);
  fd.append('password',document.getElementById('lPass').value);
  try{
    const r=await fetch('api.php',{method:'POST',body:fd});
    const data=await r.json();
    if(data.ok){ enterDash(data.nombre, document.getElementById('lEmail').value, '#4caf84'); }
    else{ showMsg(data.msg,'err'); }
  }catch(err){ showMsg('Error de conexión. Verifica que XAMPP esté activo.','err'); }
  btn.disabled=false; btn.textContent='Entrar a BLOOM';
}

async function handleRegistro(e){
  e.preventDefault(); hideMsg();
  const btn=document.getElementById('btnRegistro');
  btn.disabled=true; btn.textContent='Creando cuenta...';
  const fd=new FormData();
  fd.append('action','registro');
  fd.append('nombre',document.getElementById('rNombre').value);
  fd.append('apellido',document.getElementById('rApellido').value);
  fd.append('email',document.getElementById('rEmail').value);
  fd.append('password',document.getElementById('rPass').value);
  fd.append('confirm',document.getElementById('rConfirm').value);
  try{
    const r=await fetch('api.php',{method:'POST',body:fd});
    const data=await r.json();
    if(data.ok){
      showMsg('¡Cuenta creada! Ahora inicia sesión 🌸','ok');
      setTimeout(()=>showTab('login'),1800);
    } else { showMsg(data.msg,'err'); }
  }catch(err){ showMsg('Error de conexión. Verifica que XAMPP esté activo.','err'); }
  btn.disabled=false; btn.textContent='Crear cuenta';
}

async function handleLogout(){
  const fd=new FormData(); fd.append('action','logout');
  await fetch('api.php',{method:'POST',body:fd});
  document.getElementById('dashScreen').classList.remove('visible');
  document.getElementById('dashScreen').style.display='none';
  document.getElementById('authScreen').classList.remove('hidden');
  stopSensors();
}

function socialNotice(p){
  showMsg(`El acceso con ${p} requiere configurar OAuth. Ver README.md para instrucciones.`,'ok');
}

// ═══ DASHBOARD ENTRY ════════════════════════════════════════
function enterDash(nombre, email, color){
  // Populate user info
  const initials=(nombre||'U').split(' ').map(w=>w[0]).join('').slice(0,2).toUpperCase();
  document.getElementById('avatarInitials').textContent=initials;
  document.getElementById('ddName').textContent=nombre;
  document.getElementById('ddEmail').textContent=email;
  document.getElementById('userAvatar').style.background=color;
  // Transition
  document.getElementById('authScreen').classList.add('hidden');
  setTimeout(()=>{
    document.getElementById('dashScreen').style.display='block';
    setTimeout(()=>document.getElementById('dashScreen').classList.add('visible'),10);
  },500);
  startDash();
}

// Auto-login si ya hay sesión PHP activa
<?php if ($logueado && $usuario): ?>
window.addEventListener('DOMContentLoaded', ()=>{
  enterDash(<?= json_encode($usuario['nombre']) ?>, <?= json_encode($usuario['email']) ?>, <?= json_encode($usuario['color']) ?>);
});
<?php endif; ?>

// ═══ USER DROPDOWN ══════════════════════════════════════════
function toggleDropdown(){
  document.getElementById('userDropdown').classList.toggle('open');
}
document.addEventListener('click',function(e){
  if(!e.target.closest('.user-menu'))
    document.getElementById('userDropdown')?.classList.remove('open');
});

// ═══ THEME ══════════════════════════════════════════════════
function applyTheme(h,s,l,c1,c2,c3){
  const r=document.documentElement;
  r.style.setProperty('--bloom-h',h);
  r.style.setProperty('--bloom-s',s+'%');
  r.style.setProperty('--bloom-l',l+'%');
  r.style.setProperty('--accent',`hsl(${h},${s}%,${l}%)`);
  r.style.setProperty('--accent-light',`hsl(${h},${s}%,93%)`);
  r.style.setProperty('--accent-mid',`hsl(${h},${s}%,68%)`);
  r.style.setProperty('--accent-deep',`hsl(${h},${s}%,20%)`);
  r.style.setProperty('--accent-glow',`hsla(${h},${s}%,50%,.15)`);
  r.style.setProperty('--surface2',`hsl(${h},22%,97%)`);
  r.style.setProperty('--border',`hsl(${h},16%,88%)`);
  setStop('pg1a',lighten(c2,.9)); setStop('pg1b',c1); setStop('pg1c',c3);
  setStop('pg2a',lighten(c2,.95)); setStop('pg2b',c1);
  setStop('pgi0',lighten(c2,.92)); setStop('pgi1',c1);
  setStop('throatEnd',lighten(c2,.9));
  document.querySelectorAll('.swatch').forEach(s=>s.classList.remove('active'));
  event.currentTarget.classList.add('active');
  closePalette();
}
function setStop(id,c){ const el=document.getElementById(id); if(el) el.setAttribute('stop-color',c); }
function lighten(hex,f){
  let r=parseInt(hex.slice(1,3),16),g=parseInt(hex.slice(3,5),16),b=parseInt(hex.slice(5,7),16);
  r=Math.round(r+(255-r)*(1-f)); g=Math.round(g+(255-g)*(1-f)); b=Math.round(b+(255-b)*(1-f));
  return `rgb(${r},${g},${b})`;
}

// ═══ PALETTE ════════════════════════════════════════════════
function togglePalette(){
  const p=document.getElementById('palette'), h=document.getElementById('lilyHint');
  p.classList.toggle('open');
  h.style.display=p.classList.contains('open')?'none':'flex';
}
function closePalette(){
  document.getElementById('palette').classList.remove('open');
  document.getElementById('lilyHint').style.display='flex';
}

// ═══ SENSORS ════════════════════════════════════════════════
let smoke=38,gas=220,temp=23.5,hum=58,alertCount=0,isAlert=false,sensorTimer=null;
function rand(v,d,mn,mx){return Math.max(mn,Math.min(mx,v+(Math.random()-.5)*d));}
function stopSensors(){if(sensorTimer){clearInterval(sensorTimer);sensorTimer=null;}}

function updateSensors(){
  smoke=rand(smoke,14,8,160); gas=rand(gas,35,60,650);
  temp=rand(temp,.8,18,40);   hum=rand(hum,2.5,28,92);
  const sr=Math.round(smoke),gr=Math.round(gas),tr=Math.round(temp*10)/10,hr=Math.round(hum);
  document.getElementById('smokeVal').innerHTML=sr+'<em>ppm</em>';
  document.getElementById('gasVal').innerHTML=gr+'<em>ppm</em>';
  document.getElementById('tempVal').innerHTML=tr+'<em>°C</em>';
  document.getElementById('humVal').innerHTML=hr+'<em>%</em>';
  document.getElementById('smokeBar').style.width=Math.min(100,Math.round(sr/160*100))+'%';
  document.getElementById('gasBar').style.width=Math.min(100,Math.round(gr/650*100))+'%';
  document.getElementById('tempBar').style.width=Math.min(100,Math.round((tr-15)/25*100))+'%';
  document.getElementById('humBar').style.width=hr+'%';
  const newAlert=sr>100||gr>500;
  if(newAlert&&!isAlert){alertCount++;document.getElementById('alertCountVal').innerHTML=alertCount+'<em></em>';document.getElementById('alertBar').style.width=Math.min(100,alertCount*15)+'%';}
  isAlert=newAlert;
  const n=new Date();
  document.getElementById('lastRead').innerHTML=String(n.getHours()).padStart(2,'0')+':'+String(n.getMinutes()).padStart(2,'0')+':'+String(n.getSeconds()).padStart(2,'0')+'<em></em>';
  const b=document.getElementById('alertBanner'),badge=document.getElementById('statusBadge'),pulse=document.getElementById('statusPulse'),stxt=document.getElementById('statusText');
  if(sr>100&&gr>500){setBanner('danger','<path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>','<strong>¡Alerta crítica!</strong> — Humo: '+sr+' ppm · Gas: '+gr+' ppm.');badge.className='status-badge alert';pulse.className='pulse red';stxt.textContent='Alerta crítica';}
  else if(sr>100){setBanner('danger','<path d="M12 2c-1.5 3-4 4.5-4 8a4 4 0 008 0c0-3.5-2.5-5-4-8z"/>','<strong>Alerta de humo</strong> — Nivel CO: '+sr+' ppm.');badge.className='status-badge alert';pulse.className='pulse red';stxt.textContent='Alerta activa';}
  else if(gr>500){setBanner('danger','<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>','<strong>Alerta de gas</strong> — Nivel LPG: '+gr+' ppm.');badge.className='status-badge alert';pulse.className='pulse red';stxt.textContent='Alerta activa';}
  else if(sr>70||gr>350){setBanner('warn','<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>','<strong>Nivel elevado</strong> — Humo: '+sr+' ppm · Gas: '+gr+' ppm.');badge.className='status-badge ok';pulse.className='pulse green';stxt.textContent='Precaución';}
  else{setBanner('ok','<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>','<strong>Sin alertas</strong> — Humo: '+sr+' ppm · Gas: '+gr+' ppm. Entorno seguro.');badge.className='status-badge ok';pulse.className='pulse green';stxt.textContent='Sistema activo';}
}
function setBanner(cls,ico,msg){const b=document.getElementById('alertBanner');b.className='alert-banner '+cls;b.innerHTML=`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">${ico}</svg><div>${msg}</div>`;}

// ═══ CLOCK ══════════════════════════════════════════════════
let clockTimer=null;
function updateClock(){const n=new Date();document.getElementById('clock').textContent=String(n.getHours()).padStart(2,'0')+':'+String(n.getMinutes()).padStart(2,'0')+':'+String(n.getSeconds()).padStart(2,'0');}

// ═══ TABS ═══════════════════════════════════════════════════
function switchTab(name,btn){
  document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));btn.classList.add('active');
  document.querySelectorAll('.panel').forEach(p=>p.classList.remove('active'));document.getElementById('panel-'+name).classList.add('active');
}

// ═══ CHARTS ═════════════════════════════════════════════════
let chartsBuilt=false;
function buildCharts(){
  if(chartsBuilt) return; chartsBuilt=true;
  const gc='rgba(100,100,90,0.08)',tc='#a8a8a0';
  const baseOpts={responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{mode:'index',intersect:false,backgroundColor:'rgba(255,255,250,.96)',titleColor:'#1a1a18',bodyColor:'#6b6b62',borderColor:'rgba(0,0,0,.07)',borderWidth:1,cornerRadius:8,padding:10}},scales:{x:{grid:{color:gc},ticks:{color:tc,font:{size:10}}},y:{grid:{color:gc},ticks:{color:tc,font:{size:10}}}}};
  new Chart(document.getElementById('cDaily'),{type:'line',data:{labels:['00','01','02','03','04','05','06','07','08','09','10','11','12','13','14','15','16','17'],datasets:[{label:'Humo',data:[22,18,15,14,16,28,52,87,64,45,38,42,36,31,29,34,38,35],borderColor:'#d85a30',backgroundColor:'rgba(240,153,123,.1)',borderWidth:2,tension:.4,pointRadius:2.5,pointBackgroundColor:'#f0997b',fill:true},{label:'Gas',data:[140,125,118,110,120,160,240,310,280,230,195,210,185,170,165,190,215,220],borderColor:'#378add',backgroundColor:'rgba(133,183,235,.07)',borderWidth:2,borderDash:[5,3],tension:.4,pointRadius:2.5,pointBackgroundColor:'#85b7eb',fill:true}]},options:JSON.parse(JSON.stringify(baseOpts))});
  new Chart(document.getElementById('cWeekly'),{type:'bar',data:{labels:['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'],datasets:[{label:'Humo',data:[44,68,35,41,38,25,28],backgroundColor:'rgba(240,153,123,.65)',borderColor:'#d85a30',borderWidth:1,borderRadius:5},{label:'Gas',data:[200,285,165,195,180,130,145],backgroundColor:'rgba(133,183,235,.45)',borderColor:'#378add',borderWidth:1,borderRadius:5}]},options:JSON.parse(JSON.stringify(baseOpts))});
  new Chart(document.getElementById('cMonthly'),{type:'line',data:{labels:['Sem 1','Sem 2','Sem 3','Sem 4'],datasets:[{label:'Humo',data:[52,46,40,38],borderColor:'#d85a30',backgroundColor:'rgba(240,153,123,.13)',borderWidth:2.5,tension:.35,fill:true,pointRadius:5,pointBackgroundColor:'#f0997b',pointBorderColor:'#fff',pointBorderWidth:1.5},{label:'Gas',data:[230,215,200,195],borderColor:'#378add',backgroundColor:'rgba(133,183,235,.08)',borderWidth:2.5,borderDash:[5,3],tension:.35,fill:true,pointRadius:5,pointBackgroundColor:'#85b7eb',pointBorderColor:'#fff',pointBorderWidth:1.5}]},options:JSON.parse(JSON.stringify(baseOpts))});
}

function startDash(){
  updateClock(); updateSensors();
  clockTimer=setInterval(updateClock,1000);
  sensorTimer=setInterval(updateSensors,3000);
  setTimeout(buildCharts,300);
}
</script>
</body>
</html>
