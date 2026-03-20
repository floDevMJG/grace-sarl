/* ════════════════════════════════════════════════
   GRACE SARL — ANIMATION ENGINE
══════════════════════════════════════════════════ */

/* ── 1. SCROLL REVEAL ── */
const revealObs = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      revealObs.unobserve(entry.target);
    }
  });
}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.reveal, .reveal-stagger').forEach(el => revealObs.observe(el));

/* ── 2. CARD TILT 3D ── */
document.querySelectorAll('.activity-card,.team-card,.news-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const rect = card.getBoundingClientRect();
    const x = e.clientX - rect.left - rect.width / 2;
    const y = e.clientY - rect.top  - rect.height / 2;
    const rx2 = -(y / rect.height) * 8;
    const ry2 =  (x / rect.width)  * 8;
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

/* ── 3. BUTTON RIPPLE ── */
document.querySelectorAll('.btn, .form-submit, .nav-cta').forEach(btn => {
  btn.addEventListener('click', function(e) {
    const ripple = document.createElement('span');
    const rect = this.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height) * 2;
    ripple.style.cssText = `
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
    this.appendChild(ripple);
    setTimeout(() => ripple.remove(), 700);
  });
});

/* ── 4. STAGGER CARD ENTRIES VIA REVEAL ── */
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
}, { threshold: 0.05 });
document.querySelectorAll('.activities-grid,.team-grid,.news-grid,.rental-grid,.partners-grid,.values-grid').forEach(g => staggerObs.observe(g));

/* ── 5. STAT ITEMS ANIMATE BACKGROUND ON HOVER ── */
document.querySelectorAll('.stat-item').forEach(s => {
  s.addEventListener('mouseenter', () => {
    s.style.transition = 'background 0.3s ease, transform 0.3s ease';
    s.style.transform = 'scale(1.03)';
  });
  s.addEventListener('mouseleave', () => { 
    s.style.transform = ''; 
  });
});

/* ── 6. PARTNER LOGOS SHIMMER ON HOVER ── */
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

/* ── 7. HERO PARALLAX ── */
window.addEventListener('scroll', () => {
  const heroBg = document.getElementById('heroBg');
  if (heroBg) {
    heroBg.style.transform = `translateY(${window.scrollY * 0.3}px)`;
  }
}, { passive: true });

/* ── 8. CUSTOM CURSOR (desktop only) ── */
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
  document.addEventListener('mouseleave', () => { 
    dot.style.opacity='0'; 
    ring.style.opacity='0'; 
  });
})();

/* ── 9. SECTION LABELS ANIMATED LINE ── */
const labelObs = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('animated');
      labelObs.unobserve(entry.target);
    }
  });
}, { threshold: 0.8 });
document.querySelectorAll('.label').forEach(l => labelObs.observe(l));

export { revealObs, staggerObs };
