<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Grace SARL — Investir dans le développement durable de Nosy Be</title>
<meta name="description" content="Grace SARL, entreprise multisectorielle engagée dans le développement économique de Nosy Be, Madagascar.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ════════════════════════════════════════════════
   CSS VARIABLES — LIGHT & DARK THEMES
════════════════════════════════════════════════ */
:root {
  --green:       #1E7F5C;
  --green-light: #28A876;
  --green-pale:  #E8F5F0;
  --green-deep:  #145C42;
  --green-glow:  rgba(30,127,92,0.15);

  --transition: all 0.4s cubic-bezier(0.23,1,0.32,1);
  --radius-sm: 4px;
  --radius-md: 10px;
  --radius-lg: 18px;
  --radius-xl: 28px;
  --shadow-sm: 0 2px 12px rgba(0,0,0,0.08);
  --shadow-md: 0 8px 32px rgba(0,0,0,0.12);
  --shadow-lg: 0 20px 60px rgba(0,0,0,0.18);
}

[data-theme="dark"] {
  --bg:         #07130D;
  --bg-2:       #0D1F16;
  --bg-3:       #122619;
  --bg-card:    #0F1E14;
  --bg-glass:   rgba(13,31,22,0.8);
  --border:     rgba(30,127,92,0.18);
  --border-2:   rgba(30,127,92,0.35);
  --text:       #E6F2EC;
  --text-2:     #8FB89E;
  --text-3:     #4D7A5F;
  --accent:     #1E7F5C;
  --accent-h:   #28A876;
  --white:      #ffffff;
  --nav-bg:     rgba(7,19,13,0.92);
}

[data-theme="light"] {
  --bg:         #F4FAF7;
  --bg-2:       #FFFFFF;
  --bg-3:       #EAF5EF;
  --bg-card:    #FFFFFF;
  --bg-glass:   rgba(255,255,255,0.85);
  --border:     rgba(30,127,92,0.15);
  --border-2:   rgba(30,127,92,0.4);
  --text:       #0B2518;
  --text-2:     #3D6B52;
  --text-3:     #7AAD8A;
  --accent:     #1E7F5C;
  --accent-h:   #145C42;
  --white:      #0B2518;
  --nav-bg:     rgba(244,250,247,0.92);
}

/* ════════════════════════════════════════════════
   RESET & BASE
════════════════════════════════════════════════ */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;font-size:16px}
body{
  font-family:'DM Sans',sans-serif;
  background:var(--bg);
  color:var(--text);
  line-height:1.6;
  overflow-x:hidden;
  transition:background 0.4s ease, color 0.4s ease;
}
img{display:block;max-width:100%}
a{text-decoration:none;color:inherit}
button{font-family:'DM Sans',sans-serif;cursor:pointer;border:none}
::selection{background:var(--accent);color:#fff}
::-webkit-scrollbar{width:5px}
::-webkit-scrollbar-track{background:var(--bg)}
::-webkit-scrollbar-thumb{background:var(--accent);border-radius:10px}

/* ════════════════════════════════════════════════
   ANIMATIONS KEYFRAMES
════════════════════════════════════════════════ */
@keyframes fadeUp        {from{opacity:0;transform:translateY(40px)}       to{opacity:1;transform:translateY(0)}}
@keyframes fadeDown      {from{opacity:0;transform:translateY(-30px)}      to{opacity:1;transform:translateY(0)}}
@keyframes fadeLeft      {from{opacity:0;transform:translateX(50px)}       to{opacity:1;transform:translateX(0)}}
@keyframes fadeRight     {from{opacity:0;transform:translateX(-50px)}      to{opacity:1;transform:translateX(0)}}
@keyframes fadeIn        {from{opacity:0}                                   to{opacity:1}}
@keyframes scaleIn       {from{opacity:0;transform:scale(0.85)}            to{opacity:1;transform:scale(1)}}
@keyframes slideRight    {from{width:0}                                     to{width:3.5rem}}
@keyframes float         {0%,100%{transform:translateY(0)}                 50%{transform:translateY(-12px)}}
@keyframes floatSlow     {0%,100%{transform:translateY(0) rotate(0deg)}    50%{transform:translateY(-20px) rotate(5deg)}}
@keyframes pulse         {0%,100%{opacity:0.4;transform:translateY(0)}     50%{opacity:1;transform:translateY(8px)}}
@keyframes pulseDot      {0%,100%{transform:scale(1);opacity:1}            50%{transform:scale(1.5);opacity:0.5}}
@keyframes spinSlow      {from{transform:rotate(0deg)}                     to{transform:rotate(360deg)}}
@keyframes shimmer       {0%{background-position:-200% 0}                  100%{background-position:200% 0}}
@keyframes gradShift     {0%,100%{background-position:0% 50%}              50%{background-position:100% 50%}}
@keyframes typeWrite     {from{width:0}                                     to{width:100%}}
@keyframes blink         {0%,100%{border-color:transparent}                 50%{border-color:var(--green-light)}}
@keyframes ripple        {0%{transform:scale(0);opacity:0.6}               100%{transform:scale(4);opacity:0}}
@keyframes particleFloat {0%{transform:translateY(100vh) scale(0);opacity:0}
                          10%{opacity:1} 90%{opacity:0.5}
                          100%{transform:translateY(-10vh) scale(1);opacity:0}}
@keyframes preloaderIn   {0%{transform:scaleX(0)}                          100%{transform:scaleX(1)}}
@keyframes preloaderOut  {0%{opacity:1;transform:translateY(0)}            100%{opacity:0;transform:translateY(-100%)}}
@keyframes revealClip    {from{clip-path:inset(0 100% 0 0)}                to{clip-path:inset(0 0% 0 0)}}
@keyframes countPop      {0%{transform:scale(1)}                           50%{transform:scale(1.15)}   100%{transform:scale(1)}}
@keyframes glowPulse     {0%,100%{box-shadow:0 0 0 0 rgba(30,127,92,0)}
                          50%{box-shadow:0 0 0 12px rgba(30,127,92,0.15)}}
@keyframes waveMove      {0%{d:path("M0,60 C150,120 350,0 500,60 C650,120 850,0 1000,60 L1000,100 L0,100 Z")}
                          50%{d:path("M0,60 C150,0 350,120 500,60 C650,0 850,120 1000,60 L1000,100 L0,100 Z")}
                          100%{d:path("M0,60 C150,120 350,0 500,60 C650,120 850,0 1000,60 L1000,100 L0,100 Z")}}
@keyframes slideInUp     {from{transform:translateY(100%);opacity:0}       to{transform:translateY(0);opacity:1}}
@keyframes morphBg       {0%,100%{border-radius:60% 40% 30% 70%/60% 30% 70% 40%}
                          50%{border-radius:30% 60% 70% 40%/50% 60% 30% 60%}}
@keyframes lineGrow      {from{transform:scaleX(0)}                        to{transform:scaleX(1)}}
@keyframes numberRoll    {from{transform:translateY(40px);opacity:0}       to{transform:translateY(0);opacity:1}}

/* ── HERO ENTRANCE STAGGER ── */
.anim-1{animation:fadeUp 1s cubic-bezier(0.23,1,0.32,1) 0.1s both}
.anim-2{animation:fadeUp 1s cubic-bezier(0.23,1,0.32,1) 0.35s both}
.anim-3{animation:fadeUp 1s cubic-bezier(0.23,1,0.32,1) 0.6s both}
.anim-4{animation:fadeUp 1s cubic-bezier(0.23,1,0.32,1) 0.85s both}
.anim-5{animation:fadeUp 1s cubic-bezier(0.23,1,0.32,1) 1.1s both}

/* ── SCROLL-TRIGGERED REVEAL CLASSES ── */
.reveal{opacity:0;transition:opacity 0.8s cubic-bezier(0.23,1,0.32,1),transform 0.8s cubic-bezier(0.23,1,0.32,1)}
.reveal.from-bottom {transform:translateY(50px)}
.reveal.from-left   {transform:translateX(-60px)}
.reveal.from-right  {transform:translateX(60px)}
.reveal.from-scale  {transform:scale(0.88)}
.reveal.visible     {opacity:1;transform:none}

/* staggered children */
.reveal-stagger > *{opacity:0;transform:translateY(35px);transition:opacity 0.7s ease,transform 0.7s ease}
.reveal-stagger.visible > *:nth-child(1){opacity:1;transform:none;transition-delay:0s}
.reveal-stagger.visible > *:nth-child(2){opacity:1;transform:none;transition-delay:0.1s}
.reveal-stagger.visible > *:nth-child(3){opacity:1;transform:none;transition-delay:0.2s}
.reveal-stagger.visible > *:nth-child(4){opacity:1;transform:none;transition-delay:0.3s}
.reveal-stagger.visible > *:nth-child(5){opacity:1;transform:none;transition-delay:0.4s}
.reveal-stagger.visible > *:nth-child(6){opacity:1;transform:none;transition-delay:0.5s}

/* ════════════════════════════════════════════════
   UTILITIES
════════════════════════════════════════════════ */
.container{max-width:1260px;margin:0 auto;padding:0 2rem}
.section{padding:7rem 0}
.section-sm{padding:4rem 0}
.label{
  display:inline-flex;align-items:center;gap:0.6rem;
  font-size:0.68rem;font-weight:700;letter-spacing:3.5px;text-transform:uppercase;
  color:var(--accent);margin-bottom:1.2rem;
}
.label::before{
  content:'';display:block;width:0;height:1.5px;background:var(--accent);
  animation:slideRight 0.8s ease 0.2s both;
}
.label.animated::before{animation:slideRight 0.8s ease both}
h1,h2,h3,h4{font-family:'DM Serif Display',serif;line-height:1.15;color:var(--text)}
.section-title{font-size:clamp(2rem,3.5vw,3rem);font-weight:400;margin-bottom:1.25rem}
.section-sub{font-size:0.92rem;color:var(--text-2);line-height:1.85;max-width:520px;font-weight:300}
.green{color:var(--accent)}
.italic{font-style:italic}

/* BUTTONS */
.btn{
  display:inline-flex;align-items:center;gap:0.6rem;
  font-size:0.8rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;
  padding:0.85rem 2rem;border-radius:var(--radius-xl);
  transition:var(--transition);cursor:pointer;position:relative;overflow:hidden;
}
.btn::before{
  content:'';position:absolute;inset:0;
  background:rgba(255,255,255,0.1);
  transform:translateX(-100%);transition:transform 0.4s ease;
}
.btn:hover::before{transform:translateX(0)}
.btn-primary{background:var(--accent);color:#fff;border:2px solid var(--accent)}
.btn-primary:hover{background:var(--green-light);border-color:var(--green-light);transform:translateY(-2px);box-shadow:0 12px 30px rgba(30,127,92,0.35)}
.btn-outline{background:transparent;color:var(--text);border:1.5px solid var(--border-2)}
.btn-outline:hover{border-color:var(--accent);color:var(--accent);transform:translateY(-2px)}
.btn-ghost{background:rgba(255,255,255,0.08);color:#fff;border:1.5px solid rgba(255,255,255,0.2);backdrop-filter:blur(12px)}
.btn-ghost:hover{background:rgba(255,255,255,0.15);transform:translateY(-2px)}
.btn-arrow{display:inline-flex;align-items:center;gap:0.4rem;font-size:0.8rem;font-weight:600;letter-spacing:1px;color:var(--accent);transition:gap 0.3s ease}
.btn-arrow:hover{gap:0.8rem}
.btn-arrow svg{transition:transform 0.3s ease}
.btn-arrow:hover svg{transform:translateX(4px)}

/* ════════════════════════════════════════════════
   NAVBAR
════════════════════════════════════════════════ */
.nav{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  padding:0 2rem;
  background:transparent;
  border-bottom:1px solid transparent;
  transition:background 0.4s ease,border-color 0.4s ease,backdrop-filter 0.4s ease;
}
.nav.scrolled{
  background:var(--nav-bg);
  border-bottom:1px solid var(--border);
  backdrop-filter:blur(20px);
}
.nav-inner{
  max-width:1260px;margin:0 auto;
  display:flex;align-items:center;justify-content:space-between;
  height:72px;
}
.nav-logo{display:flex;align-items:center;gap:1rem}
.nav-logo img{height:38px;width:auto}
.nav-logo-sep{width:1px;height:28px;background:var(--border-2)}
.nav-logo-tag{font-size:0.6rem;color:var(--accent);letter-spacing:3px;text-transform:uppercase;font-weight:700}
.nav-links{display:flex;align-items:center;gap:2rem}
.nav-link{
  font-size:0.78rem;font-weight:500;letter-spacing:1px;text-transform:uppercase;
  color:var(--text-2);position:relative;padding-bottom:3px;
  transition:color 0.3s ease;
}
.nav-link::after{
  content:'';position:absolute;bottom:0;left:0;width:0;height:1.5px;
  background:var(--accent);transition:width 0.3s ease;
}
.nav-link:hover{color:var(--text)}
.nav-link:hover::after,.nav-link.active::after{width:100%}
.nav-link.active{color:var(--accent)}
.nav-actions{display:flex;align-items:center;gap:1rem}

/* THEME TOGGLE */
.theme-toggle{
  position:relative;width:52px;height:28px;
  background:var(--bg-3);border:1.5px solid var(--border-2);
  border-radius:14px;cursor:pointer;
  transition:background 0.3s ease,border-color 0.3s ease;
  flex-shrink:0;
}
.theme-toggle-inner{
  position:absolute;top:3px;left:3px;
  width:20px;height:20px;border-radius:50%;
  background:var(--accent);
  transition:transform 0.4s cubic-bezier(0.34,1.56,0.64,1);
  display:flex;align-items:center;justify-content:center;font-size:11px;
}
[data-theme="light"] .theme-toggle-inner{transform:translateX(24px)}
.nav-cta{
  font-size:0.72rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;
  background:var(--accent);color:#fff;padding:0.55rem 1.4rem;border-radius:var(--radius-xl);
  transition:var(--transition);
}
.nav-cta:hover{background:var(--green-light);transform:translateY(-1px);box-shadow:0 8px 20px rgba(30,127,92,0.3)}

/* MOBILE MENU */
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:4px}
.hamburger span{display:block;width:22px;height:2px;background:var(--text);border-radius:2px;transition:var(--transition)}
.hamburger.open span:nth-child(1){transform:rotate(45deg) translate(5px,5px)}
.hamburger.open span:nth-child(2){opacity:0}
.hamburger.open span:nth-child(3){transform:rotate(-45deg) translate(5px,-5px)}
.mobile-menu{
  display:none;position:fixed;top:72px;left:0;right:0;
  background:var(--nav-bg);backdrop-filter:blur(20px);
  border-bottom:1px solid var(--border);
  padding:2rem;z-index:999;
  flex-direction:column;gap:1.5rem;
  animation:fadeIn 0.3s ease both;
}
.mobile-menu.open{display:flex}
.mobile-menu .nav-link{font-size:1rem;padding:0.5rem 0;border-bottom:1px solid var(--border)}

/* ════════════════════════════════════════════════
   HERO
════════════════════════════════════════════════ */
.hero{
  position:relative;min-height:100vh;
  display:flex;align-items:center;justify-content:center;
  overflow:hidden;
}
.hero-bg{
  position:absolute;inset:0;
  background:url('/images/hero-nosybe.jpg') center/cover no-repeat;
  will-change:transform;
}
.hero-overlay{
  position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(7,19,13,0.93) 0%,rgba(7,19,13,0.78) 55%,rgba(7,19,13,0.88) 100%);
}
.hero-grid{
  position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(30,127,92,0.04) 1px,transparent 1px),
    linear-gradient(90deg,rgba(30,127,92,0.04) 1px,transparent 1px);
  background-size:60px 60px;
}
.hero-left-line{
  position:absolute;left:5rem;top:0;bottom:0;
  width:1px;background:linear-gradient(to bottom,transparent,rgba(30,127,92,0.4),transparent);
}
.hero-right-line{
  position:absolute;right:5rem;top:0;bottom:0;
  width:1px;background:linear-gradient(to bottom,transparent,rgba(30,127,92,0.2),transparent);
}
.hero-content{
  position:relative;z-index:2;
  text-align:center;padding:0 1.5rem;padding-top:80px;
  max-width:920px;margin:0 auto;
}
.hero-badge{
  display:inline-flex;align-items:center;gap:0.75rem;
  border:1px solid rgba(30,127,92,0.4);border-radius:var(--radius-xl);
  padding:0.5rem 1.3rem;margin-bottom:2.5rem;
  background:rgba(30,127,92,0.08);backdrop-filter:blur(12px);
}
.hero-badge-dot{width:7px;height:7px;border-radius:50%;background:var(--green-light);animation:pulse 2s ease infinite}
.hero-badge-text{font-size:0.67rem;color:#7FD9AE;letter-spacing:3px;text-transform:uppercase;font-weight:700}
.hero h1{
  font-size:clamp(2.8rem,6vw,5.5rem);line-height:1.08;
  color:#fff;margin-bottom:0.4rem;font-weight:400;letter-spacing:-1px;
}
.hero h1 em{color:var(--green-light);font-style:italic}
.hero-sub{
  font-size:1rem;color:rgba(255,255,255,0.65);
  max-width:560px;margin:1.5rem auto 2.5rem;line-height:1.8;font-weight:300;
}
.hero-btns{display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;margin-bottom:5rem}
.hero-scroll{
  display:flex;flex-direction:column;align-items:center;gap:0.5rem;
  animation:pulse 2.5s ease infinite;
}
.hero-scroll-text{font-size:0.6rem;color:rgba(255,255,255,0.4);letter-spacing:3px;text-transform:uppercase}
.hero-scroll-line{width:1px;height:48px;background:linear-gradient(to bottom,rgba(30,127,92,0.7),transparent)}

/* ════════════════════════════════════════════════
   ABOUT
════════════════════════════════════════════════ */
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:center}
.about-img-wrap{position:relative}
.about-img{
  width:100%;aspect-ratio:4/5;object-fit:cover;
  border-radius:var(--radius-lg);
}
.about-img-deco1{
  position:absolute;top:-1.5rem;right:-1.5rem;
  width:55%;height:55%;border:2px solid var(--border-2);
  border-radius:var(--radius-lg);z-index:-1;
}
.about-img-deco2{
  position:absolute;bottom:-1.5rem;left:-1.5rem;
  width:35%;height:35%;background:var(--green-glow);
  border-radius:var(--radius-lg);z-index:-1;
}
.about-img-badge{
  position:absolute;bottom:2rem;left:-2rem;
  background:var(--bg-card);border:1px solid var(--border-2);
  border-radius:var(--radius-md);padding:1rem 1.5rem;
  box-shadow:var(--shadow-lg);
}
.about-img-badge-num{font-family:'DM Serif Display',serif;font-size:2rem;color:var(--accent);line-height:1}
.about-img-badge-label{font-size:0.7rem;color:var(--text-2);letter-spacing:1px;margin-top:0.2rem}
.about-text{padding-left:1rem}
.about-text p{font-size:0.92rem;color:var(--text-2);line-height:1.85;margin-bottom:1rem;font-weight:300}
.about-text strong{color:var(--text);font-weight:600}
.vision-box{
  margin-top:2rem;padding:1.75rem;
  border:1px solid var(--border-2);border-left:3.5px solid var(--accent);
  background:var(--green-glow);border-radius:0 var(--radius-md) var(--radius-md) 0;
}
.vision-box h4{font-size:0.68rem;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:0.75rem;font-family:'DM Sans',sans-serif;font-weight:700}
.vision-box p{font-size:0.9rem;color:var(--text-2);line-height:1.8;font-style:italic;font-weight:300;margin:0}
.mission-list{margin-top:1.5rem}
.mission-list h4{font-size:0.68rem;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:1rem;font-family:'DM Sans',sans-serif;font-weight:700}
.mission-list ul{list-style:none;display:flex;flex-direction:column;gap:0.6rem}
.mission-list li{
  display:flex;align-items:flex-start;gap:0.75rem;
  font-size:0.88rem;color:var(--text-2);font-weight:300;
}
.mission-list li::before{
  content:'';display:block;width:6px;height:6px;border-radius:50%;
  background:var(--accent);flex-shrink:0;margin-top:0.5rem;
}
.values-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-top:2rem}
.value-card{
  padding:1.25rem;border:1px solid var(--border);border-radius:var(--radius-md);
  background:var(--bg-3);text-align:center;
  transition:var(--transition);
}
.value-card:hover{border-color:var(--accent);transform:translateY(-3px);box-shadow:var(--shadow-sm)}
.value-icon{font-size:1.6rem;margin-bottom:0.6rem}
.value-title{font-family:'DM Serif Display',serif;font-size:0.95rem;color:var(--text);margin-bottom:0.35rem}
.value-desc{font-size:0.72rem;color:var(--text-2);line-height:1.6}

/* ════════════════════════════════════════════════
   ACTIVITIES
════════════════════════════════════════════════ */
.activities-header{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:3.5rem;flex-wrap:wrap;gap:2rem}
.activities-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.75rem}
.activity-card{
  position:relative;border-radius:var(--radius-lg);overflow:hidden;
  border:1px solid var(--border);background:var(--bg-card);
  transition:var(--transition);cursor:pointer;
}
.activity-card:hover{border-color:var(--accent);transform:translateY(-6px);box-shadow:0 24px 60px rgba(30,127,92,0.2)}
.activity-card-img{
  position:relative;height:200px;overflow:hidden;
}
.activity-card-img img{width:100%;height:100%;object-fit:cover;transition:transform 0.7s ease}
.activity-card:hover .activity-card-img img{transform:scale(1.08)}
.activity-card-img-overlay{
  position:absolute;inset:0;
  background:linear-gradient(to bottom,transparent 40%,rgba(7,19,13,0.85));
}
.activity-card-tag{
  position:absolute;top:1rem;right:1rem;
  background:rgba(30,127,92,0.15);border:1px solid rgba(30,127,92,0.5);
  backdrop-filter:blur(10px);border-radius:var(--radius-xl);
  padding:0.3rem 0.8rem;font-size:0.62rem;color:#7FD9AE;
  letter-spacing:2px;text-transform:uppercase;font-weight:700;
}
.activity-card-body{padding:1.75rem}
.activity-card-icon{
  width:44px;height:44px;border-radius:var(--radius-md);
  background:var(--green-glow);border:1px solid var(--border-2);
  display:flex;align-items:center;justify-content:center;
  font-size:1.3rem;margin-bottom:1rem;
}
.activity-card-title{font-family:'DM Serif Display',serif;font-size:1.25rem;color:var(--text);margin-bottom:0.6rem}
.activity-card-desc{font-size:0.83rem;color:var(--text-2);line-height:1.75;margin-bottom:1rem;font-weight:300}
.activity-card-services{
  display:flex;flex-wrap:wrap;gap:0.5rem;margin-top:0.75rem;
}
.service-tag{
  font-size:0.65rem;letter-spacing:1px;text-transform:uppercase;
  padding:0.3rem 0.7rem;border-radius:var(--radius-xl);
  background:var(--bg-3);border:1px solid var(--border);
  color:var(--text-2);font-weight:500;
}
/* Special featured card (wide) */
.activity-card.wide{grid-column:span 2}
.activity-card.tall .activity-card-img{height:280px}

/* RENTAL SECTION */
.rental-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem}
.rental-card{
  border:1px solid var(--border);border-radius:var(--radius-md);
  padding:1.5rem;background:var(--bg-card);text-align:center;
  transition:var(--transition);
}
.rental-card:hover{border-color:var(--accent);transform:translateY(-3px);box-shadow:var(--shadow-sm)}
.rental-icon{font-size:2.2rem;margin-bottom:0.75rem}
.rental-name{font-family:'DM Serif Display',serif;font-size:1rem;color:var(--text);margin-bottom:0.4rem}
.rental-desc{font-size:0.75rem;color:var(--text-2);line-height:1.6;margin-bottom:1rem}
.rental-cta{
  display:inline-flex;align-items:center;gap:0.4rem;
  font-size:0.7rem;color:var(--accent);font-weight:700;letter-spacing:1px;text-transform:uppercase;
  transition:gap 0.3s;
}
.rental-cta:hover{gap:0.7rem}

/* ════════════════════════════════════════════════
   STATS
════════════════════════════════════════════════ */
.stats-section{
  background:var(--bg-3);border-top:1px solid var(--border);border-bottom:1px solid var(--border);
}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr)}
.stat-item{
  padding:3.5rem 2rem;text-align:center;
  border-right:1px solid var(--border);
  transition:background 0.3s;
}
.stat-item:last-child{border-right:none}
.stat-item:hover{background:var(--green-glow)}
.stat-num{
  font-family:'DM Serif Display',serif;font-size:3.5rem;
  color:var(--accent);line-height:1;letter-spacing:-1px;
}
.stat-label{font-size:0.75rem;color:var(--text-2);letter-spacing:2px;text-transform:uppercase;margin-top:0.75rem;font-weight:500}

/* ════════════════════════════════════════════════
   INVEST
════════════════════════════════════════════════ */
.invest-section{position:relative;overflow:hidden;padding:8rem 0}
.invest-bg{
  position:absolute;inset:0;
  background:url('https://images.unsplash.com/photo-1559526324-4b87b5e36e44?w=1400&q=80') center/cover;
}
.invest-overlay{
  position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(7,19,13,0.96) 0%,rgba(30,127,92,0.3) 100%);
}
.invest-content{position:relative;z-index:2;max-width:720px;margin:0 auto;text-align:center;padding:0 2rem}
.invest-content h2{font-size:clamp(2rem,4vw,3.5rem);color:#fff;margin-bottom:1.25rem}
.invest-content p{font-size:1rem;color:rgba(255,255,255,0.7);line-height:1.85;margin-bottom:2.5rem;font-weight:300}
.invest-features{
  display:flex;justify-content:center;gap:2.5rem;flex-wrap:wrap;
  margin-bottom:3rem;
}
.invest-feature{text-align:center}
.invest-feature-icon{
  width:56px;height:56px;border-radius:var(--radius-md);
  background:rgba(30,127,92,0.15);border:1px solid rgba(30,127,92,0.4);
  display:flex;align-items:center;justify-content:center;font-size:1.5rem;
  margin:0 auto 0.75rem;
}
.invest-feature-label{font-size:0.72rem;color:rgba(255,255,255,0.7);letter-spacing:2px;text-transform:uppercase;font-weight:600}
.invest-divider{
  display:flex;align-items:center;gap:1rem;justify-content:center;margin-bottom:2rem;
}
.invest-divider-line{flex:1;height:1px;background:rgba(30,127,92,0.25);max-width:80px}
.invest-divider-text{font-size:0.65rem;color:rgba(30,127,92,0.8);letter-spacing:4px;text-transform:uppercase;font-weight:700}

/* ════════════════════════════════════════════════
   PARTNERS
════════════════════════════════════════════════ */
.partners-grid{
  display:flex;flex-wrap:wrap;justify-content:center;gap:1.5rem;margin-top:3rem;
}
.partner-logo{
  padding:1.25rem 2.5rem;border:1px solid var(--border);border-radius:var(--radius-md);
  color:var(--text-3);font-size:0.8rem;letter-spacing:2px;text-transform:uppercase;font-weight:600;
  background:var(--bg-card);transition:var(--transition);
  display:flex;align-items:center;gap:0.75rem;
}
.partner-logo:hover{border-color:var(--accent);color:var(--accent);transform:translateY(-2px);box-shadow:var(--shadow-sm)}
.partner-logo-icon{font-size:1.4rem}

/* ════════════════════════════════════════════════
   TEAM
════════════════════════════════════════════════ */
.team-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.75rem}
.team-card{
  border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;
  background:var(--bg-card);transition:var(--transition);
}
.team-card:hover{border-color:var(--accent);transform:translateY(-4px);box-shadow:var(--shadow-md)}
.team-photo{
  height:200px;overflow:hidden;position:relative;
  background:linear-gradient(135deg,var(--bg-3),var(--green-glow));
  display:flex;align-items:center;justify-content:center;
}
.team-photo-placeholder{
  width:80px;height:80px;border-radius:50%;
  background:var(--accent);opacity:0.3;display:flex;align-items:center;justify-content:center;
  font-size:2rem;color:#fff;
}
.team-info{padding:1.5rem}
.team-name{font-family:'DM Serif Display',serif;font-size:1.1rem;color:var(--text);margin-bottom:0.25rem}
.team-role{font-size:0.72rem;color:var(--accent);letter-spacing:2px;text-transform:uppercase;font-weight:700}
.team-bio{font-size:0.8rem;color:var(--text-2);line-height:1.65;margin-top:0.5rem;font-weight:300}

/* ════════════════════════════════════════════════
   NEWS
════════════════════════════════════════════════ */
.news-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.75rem}
.news-card{
  border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;
  background:var(--bg-card);transition:var(--transition);
}
.news-card:hover{border-color:var(--accent);transform:translateY(-4px);box-shadow:var(--shadow-md)}
.news-img{height:180px;overflow:hidden;background:var(--bg-3);position:relative}
.news-img img{width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease}
.news-card:hover .news-img img{transform:scale(1.06)}
.news-body{padding:1.5rem}
.news-meta{display:flex;align-items:center;gap:0.75rem;margin-bottom:0.75rem}
.news-date{font-size:0.68rem;color:var(--text-3);letter-spacing:1px}
.news-cat{
  font-size:0.62rem;letter-spacing:1.5px;text-transform:uppercase;font-weight:700;
  color:var(--accent);background:var(--green-glow);
  padding:0.2rem 0.6rem;border-radius:var(--radius-xl);
}
.news-title{font-family:'DM Serif Display',serif;font-size:1.1rem;color:var(--text);margin-bottom:0.5rem;line-height:1.3}
.news-desc{font-size:0.82rem;color:var(--text-2);line-height:1.7;margin-bottom:1rem;font-weight:300}

/* ════════════════════════════════════════════════
   CONTACT
════════════════════════════════════════════════ */
.contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:start}
.contact-info{display:flex;flex-direction:column;gap:1.5rem}
.contact-info-text{font-size:0.9rem;color:var(--text-2);line-height:1.85;font-weight:300;margin-bottom:0.5rem}
.contact-item{
  display:flex;align-items:flex-start;gap:1rem;
  padding:1.25rem;border:1px solid var(--border);border-radius:var(--radius-md);
  background:var(--bg-card);transition:var(--transition);
}
.contact-item:hover{border-color:var(--accent)}
.contact-item-icon{
  width:42px;height:42px;border-radius:var(--radius-md);
  background:var(--green-glow);border:1px solid var(--border-2);
  display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;
}
.contact-item-label{font-size:0.65rem;color:var(--accent);letter-spacing:2px;text-transform:uppercase;font-weight:700;margin-bottom:0.25rem}
.contact-item-value{font-size:0.9rem;color:var(--text-2)}
.contact-map{
  border-radius:var(--radius-lg);overflow:hidden;
  border:1px solid var(--border);aspect-ratio:16/10;
}
.contact-map iframe{width:100%;height:100%;border:none;filter:saturate(0.5) brightness(0.8)}
[data-theme="dark"] .contact-map iframe{filter:grayscale(1) invert(0.9) hue-rotate(180deg) brightness(0.85)}

/* FORM */
.contact-form{display:flex;flex-direction:column;gap:1.25rem}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.form-group{display:flex;flex-direction:column;gap:0.5rem}
.form-label{font-size:0.65rem;color:var(--accent);letter-spacing:2px;text-transform:uppercase;font-weight:700}
.form-input,.form-textarea,.form-select{
  width:100%;padding:0.9rem 1.2rem;
  background:var(--bg-3);border:1px solid var(--border);
  border-radius:var(--radius-md);color:var(--text);
  font-family:'DM Sans',sans-serif;font-size:0.9rem;
  transition:border-color 0.3s ease,box-shadow 0.3s ease;outline:none;
}
.form-input::placeholder,.form-textarea::placeholder{color:var(--text-3)}
.form-input:focus,.form-textarea:focus,.form-select:focus{
  border-color:var(--accent);
  box-shadow:0 0 0 3px rgba(30,127,92,0.1);
}
.form-textarea{resize:vertical;min-height:130px}
.form-select{appearance:none;cursor:pointer;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%231E7F5C' stroke-width='1.5' fill='none'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 1rem center;
}
.form-submit{
  width:100%;padding:1rem 2rem;
  background:var(--accent);color:#fff;
  font-size:0.8rem;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;
  border:none;border-radius:var(--radius-xl);cursor:pointer;
  transition:var(--transition);position:relative;overflow:hidden;
}
.form-submit:hover{background:var(--green-light);transform:translateY(-2px);box-shadow:0 12px 30px rgba(30,127,92,0.35)}

/* ════════════════════════════════════════════════
   FOOTER
════════════════════════════════════════════════ */
.footer{
  background:var(--bg-2);border-top:1px solid var(--border);
  padding:5rem 0 2rem;
}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:4rem;margin-bottom:4rem}
.footer-brand img{height:38px;margin-bottom:1.25rem}
.footer-brand p{font-size:0.83rem;color:var(--text-2);line-height:1.8;max-width:280px;font-weight:300}
.footer-brand-tag{
  display:inline-block;margin-top:1.25rem;
  font-size:0.65rem;color:var(--accent);letter-spacing:2px;
  text-transform:uppercase;font-weight:700;
  border-top:1px solid var(--border-2);padding-top:1rem;
}
.footer-col h5{
  font-family:'DM Sans',sans-serif;font-size:0.68rem;
  letter-spacing:3px;text-transform:uppercase;color:var(--accent);
  font-weight:700;margin-bottom:1.5rem;
}
.footer-links{display:flex;flex-direction:column;gap:0.8rem}
.footer-link{
  font-size:0.85rem;color:var(--text-2);transition:color 0.3s ease;
  display:flex;align-items:center;gap:0.5rem;font-weight:300;
}
.footer-link:hover{color:var(--accent)}
.footer-link::before{content:'→';font-size:0.7rem;opacity:0;transition:opacity 0.3s,transform 0.3s;transform:translateX(-4px)}
.footer-link:hover::before{opacity:1;transform:translateX(0)}
.footer-bottom{
  border-top:1px solid var(--border);padding-top:2rem;
  display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;
}
.footer-copy{font-size:0.75rem;color:var(--text-3)}
.footer-legal{display:flex;gap:2rem}
.footer-legal a{font-size:0.72rem;color:var(--text-3);transition:color 0.3s}
.footer-legal a:hover{color:var(--accent)}

/* SLOGAN */
.slogan-strip{
  background:var(--accent);padding:1.25rem 0;text-align:center;
  border-top:1px solid var(--green-deep);
}
.slogan-strip p{
  font-family:'DM Serif Display',serif;font-size:1.1rem;color:#fff;
  font-style:italic;letter-spacing:0.5px;
}

/* ════════════════════════════════════════════════
   SECTION DIVIDER
════════════════════════════════════════════════ */
.divider{
  display:flex;align-items:center;gap:1.25rem;
  margin-bottom:4rem;
}
.divider-line{flex:1;height:1px;background:linear-gradient(to right,var(--border),transparent)}
.divider-line.rev{background:linear-gradient(to left,var(--border),transparent)}
.divider-text{font-size:0.62rem;color:var(--accent);letter-spacing:4px;text-transform:uppercase;font-weight:700;white-space:nowrap}

/* ════════════════════════════════════════════════
   RESPONSIVE
════════════════════════════════════════════════ */
@media(max-width:1024px){
  .about-grid,.contact-grid{grid-template-columns:1fr;gap:3rem}
  .about-text{padding-left:0}
  .about-img-wrap{max-width:500px;margin:0 auto}
  .activities-grid{grid-template-columns:repeat(2,1fr)}
  .activity-card.wide{grid-column:span 1}
  .rental-grid{grid-template-columns:repeat(2,1fr)}
  .team-grid{grid-template-columns:repeat(2,1fr)}
  .news-grid{grid-template-columns:repeat(2,1fr)}
  .footer-grid{grid-template-columns:1fr 1fr;gap:2rem}
  .stats-grid{grid-template-columns:repeat(2,1fr)}
  .stat-item:nth-child(2){border-right:none}
  .stat-item:nth-child(3){border-right:1px solid var(--border)}
  .stat-item{border-bottom:1px solid var(--border)}
}
@media(max-width:768px){
  .nav-links,.nav-cta{display:none}
  .hamburger{display:flex}
  .section{padding:5rem 0}
  .activities-grid,.team-grid,.news-grid{grid-template-columns:1fr}
  .rental-grid{grid-template-columns:repeat(2,1fr)}
  .stats-grid{grid-template-columns:repeat(2,1fr)}
  .form-row{grid-template-columns:1fr}
  .footer-grid{grid-template-columns:1fr}
  .invest-features{gap:1.5rem}
  .values-grid{grid-template-columns:1fr}
  .hero-left-line,.hero-right-line{display:none}
}
@media(max-width:480px){
  .container{padding:0 1.25rem}
  .rental-grid{grid-template-columns:1fr}
  .hero h1{font-size:2.4rem}
}

/* ── EXTRA ANIMATION STYLES ── */
@keyframes waveAnim {
  0%,100%{d:path("M0,40 C200,80 400,0 600,40 C800,80 1000,0 1200,40 L1200,80 L0,80 Z")}
  50%{d:path("M0,40 C200,0 400,80 600,40 C800,0 1000,80 1200,40 L1200,80 L0,80 Z")}
}
/* Stat pop */
@keyframes countPop{0%{transform:scale(1)}50%{transform:scale(1.12)}100%{transform:scale(1)}}

/* Hero badge pulse dot */
.hero-badge-dot{animation:pulseDot 2s ease infinite}

/* Magnetic nav CTA */
.nav-cta{transition:var(--transition);display:inline-block}

/* Section label animated underline */
.label{position:relative}
.label::before{animation:slideRight 0.9s cubic-bezier(0.23,1,0.32,1) 0.3s both}

/* Card transform origin */
.activity-card,.team-card,.news-card{transform-style:preserve-3d;will-change:transform}

/* About section image zoom on hover */
.about-img-wrap:hover .about-img{transform:scale(1.02);transition:transform 0.6s ease}
.about-img{transition:transform 0.6s ease}

/* Stats hover */
.stat-item{transition:background 0.3s ease, transform 0.3s ease}
.stat-num{transition:color 0.3s ease}
.stat-item:hover .stat-num{color:var(--green-light)}

/* Link underline animate */
.footer-link{position:relative;overflow:hidden}
.footer-link::after{content:'';position:absolute;bottom:-1px;left:0;width:0;height:1px;background:var(--accent);transition:width 0.3s ease}
.footer-link:hover::after{width:100%}

/* Slogan strip shimmer */
.slogan-strip p{
  background:linear-gradient(90deg,#fff 0%,rgba(255,255,255,0.7) 50%,#fff 100%);
  background-size:200% 100%;
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
  animation:shimmer 3s ease infinite;
}

/* Value card hover glow */
.value-card:hover{animation:glowPulse 1.5s ease infinite}

/* Partner logo stagger */
.partners-grid .partner-logo{transition:var(--transition)}

/* Form input focus animation */
.form-input,.form-textarea,.form-select{transition:border-color 0.3s ease,box-shadow 0.3s ease,transform 0.2s ease}
.form-input:focus,.form-textarea:focus{transform:translateY(-1px)}

/* rental card hover shine */
.rental-card::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(120deg,transparent 30%,rgba(30,127,92,0.04) 50%,transparent 70%);
  transform:translateX(-100%);transition:transform 0.5s ease;
}
.rental-card{position:relative;overflow:hidden}
.rental-card:hover::after{transform:translateX(100%)}

/* Invest features float */
.invest-feature-icon{animation:float 3s ease-in-out infinite}
.invest-feature:nth-child(2) .invest-feature-icon{animation-delay:0.5s}
.invest-feature:nth-child(3) .invest-feature-icon{animation-delay:1s}
.invest-feature:nth-child(4) .invest-feature-icon{animation-delay:1.5s}

/* hero badge entrance */
.hero-badge{animation:fadeDown 0.8s ease 0.2s both}

/* scroll indicator pulse */
.hero-scroll{animation:pulse 2.5s ease-in-out infinite}

/* mobile menu slide */
.mobile-menu.open{animation:slideInUp 0.35s cubic-bezier(0.23,1,0.32,1) both}

/* reduce motion */
@media(prefers-reduced-motion:reduce){
  *{animation-duration:0.01ms!important;transition-duration:0.01ms!important}
}

</style>
</head>
<body>

<!-- ═══════════════════════════════════
     PRELOADER
═══════════════════════════════════ -->
<div id="preloader" style="
  position:fixed;inset:0;z-index:9999;
  background:#07130D;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  transition:opacity 0.8s ease,transform 0.8s ease;
">
  <div style="position:relative;margin-bottom:2.5rem;text-align:center">
    <div style="width:70px;height:70px;border-radius:50%;border:2px solid rgba(30,127,92,0.2);border-top-color:var(--green-light);animation:spinSlow 1s linear infinite;margin:0 auto 1.5rem"></div>
    <div style="font-size:0.6rem;color:var(--accent);letter-spacing:5px;text-transform:uppercase;font-weight:700;animation:fadeIn 0.5s ease 0.3s both;opacity:0">Grace SARL</div>
    <div style="font-size:0.5rem;color:var(--text-3);letter-spacing:3px;text-transform:uppercase;margin-top:0.4rem;animation:fadeIn 0.5s ease 0.5s both;opacity:0">Nosy Be · Madagascar</div>
  </div>
  <div style="width:180px;height:1px;background:var(--border);border-radius:2px;overflow:hidden">
    <div id="preloader-bar" style="height:100%;width:0;background:linear-gradient(90deg,var(--green-deep),var(--green-light));transition:width 0.08s linear"></div>
  </div>
</div>

<!-- SCROLL PROGRESS -->
<div id="scroll-progress" style="position:fixed;top:0;left:0;right:0;height:2.5px;z-index:1001;background:linear-gradient(90deg,var(--green-deep),var(--green-light),#7FD9AE);transform-origin:left;transform:scaleX(0);transition:transform 0.1s linear"></div>

<!-- CUSTOM CURSOR (desktop only) -->
<div id="cursor-dot"  style="position:fixed;width:6px;height:6px;border-radius:50%;background:var(--green-light);pointer-events:none;z-index:9998;transform:translate(-50%,-50%);opacity:0;transition:opacity 0.3s"></div>
<div id="cursor-ring" style="position:fixed;width:32px;height:32px;border-radius:50%;border:1.5px solid rgba(30,127,92,0.6);pointer-events:none;z-index:9997;transform:translate(-50%,-50%);opacity:0;transition:opacity 0.3s,width 0.25s ease,height 0.25s ease"></div>

<!-- FLOATING PARTICLES (hero only) -->
<div id="particles-hero" style="position:fixed;inset:0;pointer-events:none;z-index:1;overflow:hidden"></div>

<!-- ═══════════════════════════════════
     NAVBAR
═══════════════════════════════════ -->
<nav class="nav" id="navbar">
  <div class="nav-inner">
    <a href="#" class="nav-logo">
      <img src="https://019d085d-2bbb-7bbe-9261-d07bd1ae5fd9.mochausercontent.com/logo.png" alt="Grace SARL" />
      <div class="nav-logo-sep"></div>
      <span class="nav-logo-tag">Nosy Be</span>
    </a>

    <div class="nav-links">
      <a href="#accueil"    class="nav-link active">Accueil</a>
      <a href="#apropos"    class="nav-link">À propos</a>
      <a href="#activites"  class="nav-link">Activités</a>
      <a href="#investir"   class="nav-link">Investir</a>
      <a href="#partenaires" class="nav-link">Partenaires</a>
      <a href="#equipe"     class="nav-link">Équipe</a>
      <a href="#actualites" class="nav-link">Actualités</a>
      <a href="#contact"    class="nav-link">Contact</a>
    </div>

    <div class="nav-actions">
      <button class="theme-toggle" id="themeToggle" aria-label="Changer le thème" title="Mode jour / nuit">
        <div class="theme-toggle-inner" id="themeIcon">🌙</div>
      </button>
      <a href="#contact" class="nav-cta">Contactez-nous</a>
      <div class="hamburger" id="hamburger">
        <span></span><span></span><span></span>
      </div>
    </div>
  </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
  <a href="#accueil"     class="nav-link">Accueil</a>
  <a href="#apropos"     class="nav-link">À propos</a>
  <a href="#activites"   class="nav-link">Activités</a>
  <a href="#investir"    class="nav-link">Investir</a>
  <a href="#partenaires" class="nav-link">Partenaires</a>
  <a href="#equipe"      class="nav-link">Équipe</a>
  <a href="#actualites"  class="nav-link">Actualités</a>
  <a href="#contact"     class="nav-link">Contact</a>
  <a href="#contact" class="btn btn-primary" style="justify-content:center">Contactez-nous</a>
</div>

<!-- ═══════════════════════════════════
     HERO
═══════════════════════════════════ -->
<section class="hero" id="accueil">
  <div class="hero-bg" id="heroBg"></div>
  <div class="hero-overlay"></div>
  <div class="hero-grid"></div>
  <div class="hero-left-line"></div>
  <div class="hero-right-line"></div>

  <div class="hero-content">
    <div class="hero-badge anim-1">
      <span class="hero-badge-dot"></span>
      <span class="hero-badge-text">Entreprise Multisectorielle · Madagascar</span>
      <span class="hero-badge-dot"></span>
    </div>

    <h1 class="anim-2">
      Grace SARL<br>
      Investir dans le<br>
      <em id="typed-word">développement durable</em><br>
      de Nosy Be
    </h1>

    <p class="hero-sub anim-3">
      Entreprise multisectorielle engagée dans la création d'opportunités économiques, le développement local et l'innovation à Nosy Be.
    </p>

    <div class="hero-btns anim-4">
      <a href="#activites" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        Découvrir nos activités
      </a>
      <a href="#contact" class="btn btn-ghost">Devenir partenaire</a>
    </div>

    <div class="hero-scroll anim-5">
      <span class="hero-scroll-text">Découvrir</span>
      <div class="hero-scroll-line"></div>
    </div>
  </div>
</section>

<!-- WAVE SEPARATOR -->
<div style="position:relative;z-index:2;margin-top:-2px;overflow:hidden;line-height:0">
  <svg viewBox="0 0 1200 80" preserveAspectRatio="none" style="display:block;width:100%;height:60px">
    <path d="M0,40 C200,80 400,0 600,40 C800,80 1000,0 1200,40 L1200,80 L0,80 Z" fill="var(--bg)"/>
  </svg>
</div>

<!-- ═══════════════════════════════════
     ABOUT
═══════════════════════════════════ -->
<section class="section" id="apropos" style="background:var(--bg)">
  <div class="container">
    <div class="about-grid">
      <!-- Image -->
      <div class="about-img-wrap reveal from-left">
        <img src="https://019d085d-2bbb-7bbe-9261-d07bd1ae5fd9.mochausercontent.com/nosybe.jpg" alt="Nosy Be" class="about-img" />
        <div class="about-img-deco1"></div>
        <div class="about-img-deco2"></div>
        <div class="about-img-badge">
          <div class="about-img-badge-num">5+</div>
          <div class="about-img-badge-label">Ans d'expérience</div>
        </div>
      </div>
      <!-- Text -->
      <div class="about-text reveal from-right">
        <div class="label animated">Qui sommes-nous</div>
        <h2 class="section-title">Présentation de <em class="italic green">l'entreprise</em></h2>

        <p><strong>Grace SARL</strong> est une société à responsabilité limitée basée à Nosy Be, spécialisée dans le développement d'activités économiques multisectorielles.</p>
        <p>L'entreprise a été créée avec l'objectif de structurer et développer des projets capables de répondre aux besoins croissants de la région, tout en favorisant la création d'emplois et la valorisation des ressources locales.</p>
        <p>Grace SARL s'appuie sur une approche intégrée qui combine plusieurs secteurs d'activité afin de renforcer l'efficacité économique et la résilience des projets.</p>

        <div class="vision-box">
          <h4>Notre Vision</h4>
          <p>Construire un écosystème économique durable à Nosy Be où les activités agricoles, les services, l'immobilier et le tourisme se complètent pour créer une croissance équilibrée et inclusive.</p>
        </div>

        <div class="mission-list">
          <h4>Notre Mission</h4>
          <ul>
            <li>Développer des projets économiques structurés</li>
            <li>Soutenir la production locale</li>
            <li>Accompagner les investissements</li>
            <li>Améliorer les services disponibles dans la région</li>
          </ul>
        </div>

        <div class="values-grid">
          <div class="value-card">
            <div class="value-icon">🎯</div>
            <div class="value-title">Engagement</div>
            <div class="value-desc">Contribuer activement au développement économique local.</div>
          </div>
          <div class="value-card">
            <div class="value-icon">💡</div>
            <div class="value-title">Innovation</div>
            <div class="value-desc">Mettre en place des solutions modernes et efficaces.</div>
          </div>
          <div class="value-card">
            <div class="value-icon">🛡️</div>
            <div class="value-title">Responsabilité</div>
            <div class="value-desc">Agir avec transparence et respect des communautés.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     STATS
═══════════════════════════════════ -->
<section class="stats-section section-sm">
  <div class="container">
    <div class="stats-grid reveal-stagger">
      <div class="stat-item">
        <div class="stat-num" data-target="25" data-suffix="+">0+</div>
        <div class="stat-label">Projets développés</div>
      </div>
      <div class="stat-item">
        <div class="stat-num" data-target="5" data-suffix="">0</div>
        <div class="stat-label">Secteurs d'activité</div>
      </div>
      <div class="stat-item">
        <div class="stat-num" data-target="50" data-suffix="+">0+</div>
        <div class="stat-label">Emplois créés</div>
      </div>
      <div class="stat-item">
        <div class="stat-num" data-target="10" data-suffix="+">0+</div>
        <div class="stat-label">Partenaires</div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     ACTIVITIES
═══════════════════════════════════ -->
<section class="section" id="activites" style="background:var(--bg-2)">
  <div class="container">
    <div class="activities-header reveal from-bottom">
      <div>
        <div class="label">Nos secteurs</div>
        <h2 class="section-title">Secteurs <em class="italic green">d'activité</em></h2>
      </div>
      <p class="section-sub">Grace SARL développe un modèle économique intégré visant à structurer plusieurs secteurs stratégiques pour soutenir la croissance de Nosy Be.</p>
    </div>

    <div class="activities-grid">
      <!-- Agriculture -->
      <div class="activity-card">
        <div class="activity-card-img">
          <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?w=800&q=80" alt="Agriculture" />
          <div class="activity-card-img-overlay"></div>
          <span class="activity-card-tag">Secteur primaire</span>
        </div>
        <div class="activity-card-body">
          <div class="activity-card-icon">🌿</div>
          <h3 class="activity-card-title">Agriculture</h3>
          <p class="activity-card-desc">Grace SARL développe des projets agricoles destinés à renforcer l'approvisionnement local et à soutenir les activités touristiques de Nosy Be.</p>
          <div class="activity-card-services">
            <span class="service-tag">Production locale</span>
            <span class="service-tag">Ressources naturelles</span>
            <span class="service-tag">Partenariats tourisme</span>
          </div>
          <a href="#contact" class="btn-arrow" style="margin-top:1.25rem;display:inline-flex">
            En savoir plus
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>

      <!-- Immobilier (wide) -->
      <div class="activity-card wide">
        <div class="activity-card-img" style="height:200px">
          <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80" alt="Immobilier" />
          <div class="activity-card-img-overlay"></div>
          <span class="activity-card-tag">Patrimoine</span>
        </div>
        <div class="activity-card-body" style="display:flex;gap:2rem;flex-wrap:wrap">
          <div style="flex:1;min-width:200px">
            <div class="activity-card-icon">🏛️</div>
            <h3 class="activity-card-title">Immobilier</h3>
            <p class="activity-card-desc">Grace SARL accompagne les investisseurs et particuliers dans leurs projets immobiliers à Nosy Be.</p>
          </div>
          <div style="flex:1;min-width:200px">
            <div class="activity-card-services" style="flex-direction:column;gap:0.5rem">
              <span class="service-tag">🏷️ Vente de terrains</span>
              <span class="service-tag">🏠 Gestion locative</span>
              <span class="service-tag">📋 Accompagnement administratif</span>
              <span class="service-tag">🏗️ Développement immobilier</span>
            </div>
            <a href="#contact" class="btn-arrow" style="margin-top:1.25rem;display:inline-flex">
              En savoir plus
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>
      </div>

      <!-- Transport -->
      <div class="activity-card">
        <div class="activity-card-img">
          <img src="https://019d085d-2bbb-7bbe-9261-d07bd1ae5fd9.mochausercontent.com/WhatsApp-Image-2026-03-20-at-01.03.45-(2).jpeg" alt="Transport" />
          <div class="activity-card-img-overlay"></div>
          <span class="activity-card-tag">Mobilité</span>
        </div>
        <div class="activity-card-body">
          <div class="activity-card-icon">🚛</div>
          <h3 class="activity-card-title">Transport & Logistique</h3>
          <p class="activity-card-desc">Services de transport et logistique pour faciliter la mobilité des personnes et marchandises à Nosy Be.</p>
          <div class="activity-card-services">
            <span class="service-tag">Touristique</span>
            <span class="service-tag">Marchandises</span>
            <span class="service-tag">Logistique</span>
          </div>
          <a href="#contact" class="btn-arrow" style="margin-top:1.25rem;display:inline-flex">
            En savoir plus
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>

      <!-- Santé -->
      <div class="activity-card">
        <div class="activity-card-img">
          <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=800&q=80" alt="Santé" />
          <div class="activity-card-img-overlay"></div>
          <span class="activity-card-tag">Social</span>
        </div>
        <div class="activity-card-body">
          <div class="activity-card-icon">❤️</div>
          <h3 class="activity-card-title">Santé</h3>
          <p class="activity-card-desc">Initiatives visant à améliorer l'accès aux services de santé pour les populations locales et les visiteurs.</p>
          <div class="activity-card-services">
            <span class="service-tag">Clinique mobile</span>
            <span class="service-tag">Services médicaux</span>
          </div>
          <a href="#contact" class="btn-arrow" style="margin-top:1.25rem;display:inline-flex">
            En savoir plus
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>

      <!-- Événementiel -->
      <div class="activity-card">
        <div class="activity-card-img">
          <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=800&q=80" alt="Événementiel" />
          <div class="activity-card-img-overlay"></div>
          <span class="activity-card-tag">Services</span>
        </div>
        <div class="activity-card-body">
          <div class="activity-card-icon">✨</div>
          <h3 class="activity-card-title">Événementiel</h3>
          <p class="activity-card-desc">Solutions complètes pour l'organisation d'événements professionnels et privés à Nosy Be.</p>
          <div class="activity-card-services">
            <span class="service-tag">Chaises & Tables</span>
            <span class="service-tag">Vaisselle</span>
            <span class="service-tag">Sonorisation</span>
          </div>
          <a href="#contact" class="btn-arrow" style="margin-top:1.25rem;display:inline-flex">
            En savoir plus
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </div>

    <!-- RENTAL / LOCATION -->
    <div style="margin-top:5rem">
      <div class="divider">
        <div class="divider-line"></div>
        <span class="divider-text">Nos locations</span>
        <div class="divider-line rev"></div>
      </div>
      <div style="text-align:center;margin-bottom:2.5rem">
        <h3 style="font-family:'DM Serif Display',serif;font-size:1.75rem;color:var(--text)">Location de <em class="italic green">véhicules & matériel</em></h3>
        <p style="font-size:0.9rem;color:var(--text-2);margin-top:0.5rem">Commandez directement par email ou formulaire de contact</p>
      </div>
      <div class="rental-grid">
        <div class="rental-card">
          <div class="rental-icon">🚐</div>
          <div class="rental-name">Starex & Minibus</div>
          <div class="rental-desc">Véhicules confortables pour excursions, transferts aéroport et groupes touristiques.</div>
          <a href="#contact" class="rental-cta">Commander →</a>
        </div>
        <div class="rental-card">
          <div class="rental-icon">🍽️</div>
          <div class="rental-name">Tables & Chaises</div>
          <div class="rental-desc">Location de mobilier pour réceptions, mariages et événements professionnels.</div>
          <a href="#contact" class="rental-cta">Commander →</a>
        </div>
        <div class="rental-card">
          <div class="rental-icon">🔊</div>
          <div class="rental-name">Sonorisation</div>
          <div class="rental-desc">Système audio professionnel pour concerts, conférences et fêtes privées.</div>
          <a href="#contact" class="rental-cta">Commander →</a>
        </div>
        <div class="rental-card">
          <div class="rental-icon">🥂</div>
          <div class="rental-name">Vaisselle & Couverts</div>
          <div class="rental-desc">Service complet de vaisselle et couverts pour vos repas et réceptions.</div>
          <a href="#contact" class="rental-cta">Commander →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     INVEST
═══════════════════════════════════ -->
<section class="invest-section" id="investir">
  <div class="invest-bg"></div>
  <div class="invest-overlay"></div>
  <div class="invest-content reveal from-scale">
    <div class="invest-divider">
      <div class="invest-divider-line"></div>
      <span class="invest-divider-text">Opportunités</span>
      <div class="invest-divider-line"></div>
    </div>
    <h2>Investir dans le <em class="italic" style="color:var(--green-light)">développement</em> de Nosy Be</h2>
    <p>Investissez dans les secteurs à forte croissance de Nosy Be. Rejoignez-nous pour contribuer au développement économique de la région et bénéficier d'un marché en pleine expansion.</p>

    <div class="invest-features">
      <div class="invest-feature">
        <div class="invest-feature-icon">📈</div>
        <div class="invest-feature-label">Croissance forte</div>
      </div>
      <div class="invest-feature">
        <div class="invest-feature-icon">🌍</div>
        <div class="invest-feature-label">Marché porteur</div>
      </div>
      <div class="invest-feature">
        <div class="invest-feature-icon">🤝</div>
        <div class="invest-feature-label">Partenariats solides</div>
      </div>
      <div class="invest-feature">
        <div class="invest-feature-icon">⚖️</div>
        <div class="invest-feature-label">Cadre légal sécurisé</div>
      </div>
    </div>

    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
      <a href="#contact" class="btn btn-primary">Voir les opportunités</a>
      <a href="#contact" class="btn btn-ghost">Devenir partenaire</a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     PARTNERS
═══════════════════════════════════ -->
<section class="section" id="partenaires" style="background:var(--bg-2)">
  <div class="container">
    <div style="text-align:center">
      <div class="label" style="justify-content:center">Ils nous font confiance</div>
      <h2 class="section-title">Nos <em class="italic green">Partenaires</em></h2>
    </div>
    <div class="partners-grid reveal from-bottom">
      <div class="partner-logo"><span class="partner-logo-icon">🏦</span>Banque Partenaire 1</div>
      <div class="partner-logo"><span class="partner-logo-icon">🏗️</span>Construction Co.</div>
      <div class="partner-logo"><span class="partner-logo-icon">🌴</span>Tourisme Nosy Be</div>
      <div class="partner-logo"><span class="partner-logo-icon">⚕️</span>Clinique Médicale</div>
      <div class="partner-logo"><span class="partner-logo-icon">🚢</span>Port & Logistique</div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     TEAM
═══════════════════════════════════ -->
<section class="section" id="equipe">
  <div class="container">
    <div style="text-align:center;margin-bottom:3.5rem">
      <div class="label" style="justify-content:center">Notre équipe</div>
      <h2 class="section-title">Les personnes derrière <em class="italic green">Grace SARL</em></h2>
    </div>
    <div class="team-grid">
      <div class="team-card">
        <div class="team-photo">
          <div class="team-photo-placeholder">👤</div>
        </div>
        <div class="team-info">
          <div class="team-name">Direction Générale</div>
          <div class="team-role">Fondateur & CEO</div>
          <div class="team-bio">Visionnaire du développement économique de Nosy Be, engagé depuis plus de 5 ans dans la création de valeur locale.</div>
        </div>
      </div>
      <div class="team-card">
        <div class="team-photo">
          <div class="team-photo-placeholder">👤</div>
        </div>
        <div class="team-info">
          <div class="team-name">Directeur Agriculture</div>
          <div class="team-role">Responsable Agricole</div>
          <div class="team-bio">Expert en agriculture tropicale et développement des filières locales à Madagascar.</div>
        </div>
      </div>
      <div class="team-card">
        <div class="team-photo">
          <div class="team-photo-placeholder">👤</div>
        </div>
        <div class="team-info">
          <div class="team-name">Responsable Immobilier</div>
          <div class="team-role">Directeur Immobilier</div>
          <div class="team-bio">Spécialiste de l'investissement immobilier et de la gestion patrimoniale à Nosy Be.</div>
        </div>
      </div>
      <div class="team-card">
        <div class="team-photo">
          <div class="team-photo-placeholder">👤</div>
        </div>
        <div class="team-info">
          <div class="team-name">Chef des Opérations</div>
          <div class="team-role">COO</div>
          <div class="team-bio">Coordination des opérations multisectorielles et suivi des projets de développement.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     NEWS
═══════════════════════════════════ -->
<section class="section" id="actualites" style="background:var(--bg-2)">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:3.5rem;flex-wrap:wrap;gap:1.5rem">
      <div>
        <div class="label">Actualités</div>
        <h2 class="section-title">Dernières <em class="italic green">nouvelles</em></h2>
      </div>
      <a href="#" class="btn-arrow">Toutes les actualités <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
    </div>
    <div class="news-grid">
      <div class="news-card">
        <div class="news-img"><img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?w=600&q=80" alt="News" /></div>
        <div class="news-body">
          <div class="news-meta">
            <span class="news-date">Mars 2026</span>
            <span class="news-cat">Agriculture</span>
          </div>
          <div class="news-title">Nouveau projet agricole à Nosy Be</div>
          <div class="news-desc">Grace SARL lance un programme agricole innovant pour renforcer la production locale et soutenir les agriculteurs de la région.</div>
          <a href="#" class="btn-arrow">Lire la suite <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
      </div>
      <div class="news-card">
        <div class="news-img"><img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80" alt="News" /></div>
        <div class="news-body">
          <div class="news-meta">
            <span class="news-date">Février 2026</span>
            <span class="news-cat">Immobilier</span>
          </div>
          <div class="news-title">Ouverture d'un nouveau site résidentiel</div>
          <div class="news-desc">Un nouveau complexe résidentiel de standing ouvre ses portes à Nosy Be, offrant des villas tropicales modernes aux investisseurs.</div>
          <a href="#" class="btn-arrow">Lire la suite <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
      </div>
      <div class="news-card">
        <div class="news-img"><img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=600&q=80" alt="News" /></div>
        <div class="news-body">
          <div class="news-meta">
            <span class="news-date">Janvier 2026</span>
            <span class="news-cat">Événementiel</span>
          </div>
          <div class="news-title">Grande soirée de gala à Nosy Be</div>
          <div class="news-desc">Grace SARL a organisé et fourni l'équipement complet pour le plus grand gala annuel de l'île, réunissant 500 invités.</div>
          <a href="#" class="btn-arrow">Lire la suite <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     CONTACT
═══════════════════════════════════ -->
<section class="section" id="contact">
  <div class="container">
    <div style="text-align:center;margin-bottom:4rem">
      <div class="label" style="justify-content:center">Contact</div>
      <h2 class="section-title">Contactez-<em class="italic green">nous</em></h2>
      <p class="section-sub" style="margin:0 auto">Vous avez un projet ou des questions ? Notre équipe est disponible pour vous accompagner.</p>
    </div>

    <div class="contact-grid">
      <!-- Form -->
      <div>
        <form class="contact-form" id="contactForm">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Nom complet</label>
              <input type="text" class="form-input" placeholder="Jean Dupont" required />
            </div>
            <div class="form-group">
              <label class="form-label">Adresse email</label>
              <input type="email" class="form-input" placeholder="contact@example.com" required />
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Téléphone</label>
            <input type="tel" class="form-input" placeholder="+261 XX XX XXX XX" />
          </div>
          <div class="form-group">
            <label class="form-label">Nature de la demande</label>
            <select class="form-select form-input">
              <option value="">Sélectionner un sujet…</option>
              <option>Investissement</option>
              <option>Agriculture</option>
              <option>Immobilier</option>
              <option>Transport / Location véhicule</option>
              <option>Événementiel / Location matériel</option>
              <option>Santé</option>
              <option>Partenariat</option>
              <option>Autre</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Message</label>
            <textarea class="form-textarea" placeholder="Décrivez votre projet, commande ou demande…" required></textarea>
          </div>
          <button type="submit" class="form-submit" id="submitBtn">
            Envoyer le message →
          </button>
          <div id="formSuccess" style="display:none;text-align:center;padding:1rem;background:var(--green-glow);border:1px solid var(--border-2);border-radius:var(--radius-md);color:var(--accent);font-size:0.9rem;font-weight:600">
            ✅ Message envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.
          </div>
        </form>
      </div>

      <!-- Info + Map -->
      <div class="contact-info">
        <p class="contact-info-text">Basée à Nosy Be, Madagascar, Grace SARL est disponible pour tout projet de développement, investissement ou location de matériel.</p>
        <div class="contact-item">
          <div class="contact-item-icon">📍</div>
          <div>
            <div class="contact-item-label">Localisation</div>
            <div class="contact-item-value">Nosy Be, Madagascar</div>
          </div>
        </div>
        <div class="contact-item">
          <div class="contact-item-icon">✉️</div>
          <div>
            <div class="contact-item-label">Email</div>
            <div class="contact-item-value"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="197a76776d787a6d597e6b787a7c6a786b7537747e">[email&#160;protected]</a></div>
          </div>
        </div>
        <div class="contact-item">
          <div class="contact-item-icon">📞</div>
          <div>
            <div class="contact-item-label">Téléphone</div>
            <div class="contact-item-value">+261 XX XX XXX XX</div>
          </div>
        </div>
        <div class="contact-item">
          <div class="contact-item-icon">🕐</div>
          <div>
            <div class="contact-item-label">Horaires</div>
            <div class="contact-item-value">Lun – Ven : 8h00 – 17h00</div>
          </div>
        </div>
        <div class="contact-map">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d60799.01234567!2d48.2634!3d-13.4167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTPCsDI1JzAwLjEiUyA0OMKwMTUnNDguMiJF!5e0!3m2!1sen!2smg!4v1234567890"
            allowfullscreen loading="lazy" title="Grace SARL — Nosy Be">
          </iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════
     FOOTER
═══════════════════════════════════ -->
<div class="slogan-strip">
  <p>Grace SARL — Investir aujourd'hui dans le développement de demain.</p>
</div>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand reveal from-left">
        <img src="https://019d085d-2bbb-7bbe-9261-d07bd1ae5fd9.mochausercontent.com/logo.png" alt="Grace SARL" />
        <p>Entreprise multisectorielle engagée dans la création d'opportunités économiques, le développement local et l'innovation à Nosy Be, Madagascar.</p>
        <span class="footer-brand-tag">Au cœur du développement économique de Nosy Be</span>
      </div>
      <div class="footer-col">
        <h5>Navigation</h5>
        <div class="footer-links">
          <a href="#accueil"     class="footer-link">Accueil</a>
          <a href="#apropos"     class="footer-link">À propos</a>
          <a href="#activites"   class="footer-link">Activités</a>
          <a href="#investir"    class="footer-link">Investir</a>
          <a href="#partenaires" class="footer-link">Partenaires</a>
          <a href="#equipe"      class="footer-link">Équipe</a>
          <a href="#actualites"  class="footer-link">Actualités</a>
          <a href="#contact"     class="footer-link">Contact</a>
        </div>
      </div>
      <div class="footer-col">
        <h5>Activités</h5>
        <div class="footer-links">
          <a href="#activites" class="footer-link">Agriculture</a>
          <a href="#activites" class="footer-link">Immobilier</a>
          <a href="#activites" class="footer-link">Transport</a>
          <a href="#activites" class="footer-link">Santé</a>
          <a href="#activites" class="footer-link">Événementiel</a>
          <a href="#activites" class="footer-link">Location véhicules</a>
          <a href="#activites" class="footer-link">Location matériel</a>
        </div>
      </div>
      <div class="footer-col">
        <h5>Contact</h5>
        <div class="footer-links">
          <a href="/cdn-cgi/l/email-protection#e784888993868493a780958684829486958bc98a80" class="footer-link"><span class="__cf_email__" data-cfemail="bdded2d3c9dcdec9fddacfdcded8cedccfd193d0da">[email&#160;protected]</span></a>
          <a href="tel:+261000000000"           class="footer-link">+261 XX XX XXX XX</a>
          <span class="footer-link" style="cursor:default">Nosy Be, Madagascar</span>
          <span class="footer-link" style="cursor:default">Lun – Ven : 8h – 17h</span>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="footer-copy">© 2026 Grace SARL. Tous droits réservés.</div>
      <div class="footer-legal">
        <a href="#">Mentions légales</a>
        <a href="#">Confidentialité</a>
        <a href="#">CGU</a>
      </div>
    </div>
  </div>
</footer>

<!-- ═══════════════════════════════════
     JAVASCRIPT
═══════════════════════════════════ -->
<script>
/* ══════════════════════════════════════════════════
   GRACE SARL — ANIMATION ENGINE
══════════════════════════════════════════════════ */

/* ── 1. PRELOADER ── */
(function() {
  const bar = document.getElementById('preloader-bar');
  const loader = document.getElementById('preloader');
  let progress = 0;
  const iv = setInterval(() => {
    progress += Math.random() * 18 + 5;
    if (progress >= 100) { progress = 100; clearInterval(iv); }
    bar.style.width = progress + '%';
    if (progress === 100) {
      setTimeout(() => {
        loader.style.opacity = '0';
        loader.style.transform = 'translateY(-8px)';
        setTimeout(() => { loader.style.display = 'none'; initAnimations(); }, 700);
      }, 300);
    }
  }, 80);
})();

function initAnimations() {

/* ── 2. THEME ── */
const html = document.documentElement;
const toggle = document.getElementById('themeToggle');
const icon   = document.getElementById('themeIcon');
const THEME_KEY = 'grace-theme';
function applyTheme(t) {
  html.setAttribute('data-theme', t);
  icon.textContent = t === 'dark' ? '🌙' : '☀️';
  localStorage.setItem(THEME_KEY, t);
}
applyTheme(localStorage.getItem(THEME_KEY) || 'dark');
toggle.addEventListener('click', () => {
  applyTheme(html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
});

/* ── 3. SCROLL PROGRESS ── */
const prog = document.getElementById('scroll-progress');
window.addEventListener('scroll', () => {
  const s = window.scrollY;
  const h = document.documentElement.scrollHeight - window.innerHeight;
  prog.style.transform = `scaleX(${s / h})`;
}, {passive:true});

/* ── 4. NAVBAR ── */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 60);
}, {passive:true});

/* ── 5. HERO PARALLAX ── */
const heroBg = document.getElementById('heroBg');
window.addEventListener('scroll', () => {
  if (heroBg) heroBg.style.transform = `translateY(${window.scrollY * 0.3}px)`;
}, {passive:true});

/* ── 6. TYPED TEXT EFFECT ── */
(function() {
  const words = ['durable', 'inclusif', 'innovant', 'local'];
  let wi = 0, ci = 0, deleting = false;
  const em = document.getElementById('typed-word');
  if (!em) return;
  function type() {
    const w = words[wi];
    if (!deleting) {
      em.textContent = w.slice(0, ++ci);
      if (ci === w.length) { deleting = true; setTimeout(type, 1800); return; }
    } else {
      em.textContent = w.slice(0, --ci);
      if (ci === 0) { deleting = false; wi = (wi + 1) % words.length; }
    }
    setTimeout(type, deleting ? 60 : 110);
  }
  em.style.borderRight = '2px solid var(--green-light)';
  em.style.animation = 'blink 0.8s step-end infinite';
  setTimeout(type, 1500);
})();

/* ── 7. FLOATING PARTICLES ── */
(function() {
  const container = document.getElementById('particles-hero');
  if (!container) return;
  const count = window.innerWidth < 768 ? 10 : 22;
  const colors = ['rgba(30,127,92,0.4)','rgba(40,168,118,0.3)','rgba(127,217,174,0.25)','rgba(30,127,92,0.2)'];
  for (let i = 0; i < count; i++) {
    const p = document.createElement('div');
    const size = Math.random() * 5 + 2;
    const delay = Math.random() * 12;
    const duration = Math.random() * 10 + 12;
    const x = Math.random() * 100;
    p.style.cssText = `
      position:absolute;
      width:${size}px;height:${size}px;
      border-radius:50%;
      background:${colors[Math.floor(Math.random()*colors.length)]};
      left:${x}%;bottom:-10px;
      animation:particleFloat ${duration}s ease-in-out ${delay}s infinite;
      pointer-events:none;
    `;
    container.appendChild(p);
  }
})();

/* ── 8. CUSTOM CURSOR ── */
(function() {
  if (window.innerWidth < 1024) return;
  const dot  = document.getElementById('cursor-dot');
  const ring = document.getElementById('cursor-ring');
  if (!dot || !ring) return;
  let mx=0, my=0, rx=0, ry=0;
  document.addEventListener('mousemove', e => {
    mx = e.clientX; my = e.clientY;
    dot.style.left = mx + 'px'; dot.style.top = my + 'px';
    dot.style.opacity = '1'; ring.style.opacity = '1';
  });
  function animRing() {
    rx += (mx - rx) * 0.12;
    ry += (my - ry) * 0.12;
    ring.style.left = rx + 'px'; ring.style.top = ry + 'px';
    requestAnimationFrame(animRing);
  }
  animRing();
  document.querySelectorAll('a,button,.activity-card,.btn,.rental-card').forEach(el => {
    el.addEventListener('mouseenter', () => {
      ring.style.width = '56px'; ring.style.height = '56px';
      ring.style.borderColor = 'var(--green-light)';
      dot.style.transform = 'translate(-50%,-50%) scale(2)';
    });
    el.addEventListener('mouseleave', () => {
      ring.style.width = '32px'; ring.style.height = '32px';
      ring.style.borderColor = 'rgba(30,127,92,0.6)';
      dot.style.transform = 'translate(-50%,-50%) scale(1)';
    });
  });
  document.addEventListener('mouseleave', () => { dot.style.opacity='0'; ring.style.opacity='0'; });
})();

/* ── 9. SCROLL REVEAL ── */
const revealObs = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('visible');
      revealObs.unobserve(e.target);
    }
  });
}, {threshold: 0.12, rootMargin: '0px 0px -40px 0px'});
document.querySelectorAll('.reveal, .reveal-stagger').forEach(el => revealObs.observe(el));

/* ── 10. CARD TILT 3D ── */
document.querySelectorAll('.activity-card,.team-card,.news-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    const x = e.clientX - r.left - r.width / 2;
    const y = e.clientY - r.top  - r.height / 2;
    const rx2 = -(y / r.height) * 8;
    const ry2 =  (x / r.width)  * 8;
    card.style.transform = `translateY(-6px) rotateX(${rx2}deg) rotateY(${ry2}deg)`;
    card.style.transition = 'transform 0.15s ease';
  });
  card.addEventListener('mouseleave', () => {
    card.style.transform = '';
    card.style.transition = 'var(--transition)';
  });
  card.style.transformStyle = 'preserve-3d';
  card.style.willChange = 'transform';
});

/* ── 11. BUTTON RIPPLE ── */
document.querySelectorAll('.btn, .form-submit, .nav-cta').forEach(btn => {
  btn.addEventListener('click', function(e) {
    const r = document.createElement('span');
    const rect = this.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height) * 2;
    r.style.cssText = `
      position:absolute;width:${size}px;height:${size}px;
      border-radius:50%;
      background:rgba(255,255,255,0.18);
      left:${e.clientX - rect.left - size/2}px;
      top:${e.clientY - rect.top  - size/2}px;
      animation:ripple 0.65s ease-out forwards;
      pointer-events:none;
    `;
    this.style.position = 'relative';
    this.style.overflow = 'hidden';
    this.appendChild(r);
    setTimeout(() => r.remove(), 700);
  });
});

/* ── 12. COUNTER ANIMATION (enhanced) ── */
const statsObs = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (!e.isIntersecting) return;
    const el = e.target;
    const target   = parseInt(el.dataset.target);
    const suffix   = el.dataset.suffix || '';
    const duration = 2200;
    let start = null;
    const step = ts => {
      if (!start) start = ts;
      const prog = Math.min((ts - start) / duration, 1);
      const ease = 1 - Math.pow(1 - prog, 5);
      el.textContent = Math.round(ease * target) + suffix;
      if (prog < 1) requestAnimationFrame(step);
      else {
        el.style.animation = 'countPop 0.4s ease';
        setTimeout(() => el.style.animation = '', 400);
      }
    };
    requestAnimationFrame(step);
    statsObs.unobserve(el);
  });
}, {threshold: 0.5});
document.querySelectorAll('.stat-num[data-target]').forEach(s => statsObs.observe(s));

/* ── 13. ACTIVE NAV ── */
const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.nav-link');
const navObs = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      navLinks.forEach(l => {
        l.classList.toggle('active', l.getAttribute('href') === '#' + e.target.id);
      });
    }
  });
}, {threshold: 0.35});
sections.forEach(s => navObs.observe(s));

/* ── 14. MOBILE MENU ── */
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');
hamburger.addEventListener('click', () => {
  hamburger.classList.toggle('open');
  mobileMenu.classList.toggle('open');
});
mobileMenu.querySelectorAll('a').forEach(a => {
  a.addEventListener('click', () => {
    hamburger.classList.remove('open');
    mobileMenu.classList.remove('open');
  });
});

/* ── 15. FORM WITH ANIMATION ── */
const form = document.getElementById('contactForm');
if (form) form.addEventListener('submit', function(e) {
  e.preventDefault();
  const btn     = document.getElementById('submitBtn');
  const success = document.getElementById('formSuccess');
  btn.innerHTML = '<span style="display:inline-flex;align-items:center;gap:0.5rem"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation:spinSlow 0.8s linear infinite"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg> Envoi en cours…</span>';
  btn.disabled = true; btn.style.opacity = '0.75';
  setTimeout(() => {
    btn.style.display = 'none';
    success.style.display = 'block';
    success.style.animation = 'scaleIn 0.4s cubic-bezier(0.23,1,0.32,1)';
    this.reset();
  }, 1400);
});

/* ── 16. SMOOTH SCROLL ── */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const id = a.getAttribute('href');
    if (id === '#') return;
    const t = document.querySelector(id);
    if (t) { e.preventDefault(); t.scrollIntoView({behavior:'smooth',block:'start'}); }
  });
});

/* ── 17. SECTION LABELS ANIMATED LINE ── */
const labelObs = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      const before = e.target.querySelector('::before');
      e.target.style.setProperty('--line-w', '3.5rem');
      labelObs.unobserve(e.target);
    }
  });
}, {threshold: 0.8});
document.querySelectorAll('.label').forEach(l => labelObs.observe(l));

/* ── 18. PARTNER LOGOS SHIMMER ON HOVER ── */
document.querySelectorAll('.partner-logo').forEach(p => {
  p.addEventListener('mouseenter', () => {
    p.style.background = 'linear-gradient(120deg, var(--bg-card) 0%, var(--bg-3) 50%, var(--bg-card) 100%)';
    p.style.backgroundSize = '200% 100%';
    p.style.animation = 'shimmer 1.2s ease infinite';
  });
  p.addEventListener('mouseleave', () => {
    p.style.background = 'var(--bg-card)';
    p.style.animation = '';
  });
});

/* ── 19. STAGGER CARD ENTRIES VIA REVEAL ── */
const staggerObs = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    const parent = entry.target;
    const children = parent.querySelectorAll('.activity-card,.team-card,.news-card,.rental-card,.value-card,.partner-logo');
    children.forEach((child, i) => {
      child.style.opacity = '0';
      child.style.transform = 'translateY(40px)';
      setTimeout(() => {
        child.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        child.style.opacity = '1';
        child.style.transform = 'translateY(0)';
      }, i * 100);
    });
    staggerObs.unobserve(parent);
  });
}, {threshold: 0.05});
document.querySelectorAll('.activities-grid,.team-grid,.news-grid,.rental-grid,.partners-grid,.values-grid').forEach(g => staggerObs.observe(g));

/* ── 20. STAT ITEMS ANIMATE BACKGROUND ON HOVER ── */
document.querySelectorAll('.stat-item').forEach(s => {
  s.addEventListener('mouseenter', () => {
    s.style.transition = 'background 0.3s ease, transform 0.3s ease';
    s.style.transform = 'scale(1.03)';
  });
  s.addEventListener('mouseleave', () => { s.style.transform = ''; });
});

} // end initAnimations
</script>
�