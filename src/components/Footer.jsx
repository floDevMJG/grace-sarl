import React from 'react';

const Footer = () => {
  const footerLinks = {
    navigation: [
      { href: '#accueil', label: 'Accueil' },
      { href: '#apropos', label: 'À propos' },
      { href: '#activites', label: 'Activités' },
      { href: '#investir', label: 'Investir' },
      { href: '#partenaires', label: 'Partenaires' },
      { href: '#equipe', label: 'Équipe' },
      { href: '#actualites', label: 'Actualités' },
      { href: '#contact', label: 'Contact' }
    ],
    activities: [
      { href: '#activites', label: 'Agriculture' },
      { href: '#activites', label: 'Immobilier' },
      { href: '#activites', label: 'Transport' },
      { href: '#activites', label: 'Santé' },
      { href: '#activites', label: 'Événementiel' },
      { href: '#activites', label: 'Location véhicules' }
    ],
    contact: [
      { href: 'mailto:contact@grace-sarl.mg', label: 'contact@grace-sarl.mg' },
      { href: 'tel:+261000000000', label: '+261 XX XX XXX XX' },
      { label: 'Lun – Ven : 8h – 17h' }
    ]
  };

  const handleSmoothScroll = (e, href) => {
    if (href.startsWith('#')) {
      e.preventDefault();
      const target = document.querySelector(href);
      if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }
  };

  return (
    <>
      <div className="slogan-strip">
        <p>Grace SARL — Investir aujourd'hui dans le développement de demain.</p>
      </div>

      <footer className="footer">
        <div className="container">
          <div className="footer-grid">
            <div className="footer-brand reveal from-left">
              <img src="/images/logo.png" alt="Grace SARL" />
              <p>
                Entreprise multisectorielle engagée dans la création d'opportunités économiques, le développement local et l'innovation à Nosy Be, Madagascar.
              </p>
              <span className="footer-brand-tag">Au cœur du développement économique de Nosy Be</span>
            </div>

            <div className="footer-col">
              <h5>Navigation</h5>
              <div className="footer-links">
                {footerLinks.navigation.map((link, index) => (
                  <a 
                    key={index} 
                    href={link.href} 
                    className="footer-link"
                    onClick={(e) => handleSmoothScroll(e, link.href)}
                  >
                    {link.label}
                  </a>
                ))}
              </div>
            </div>

            <div className="footer-col">
              <h5>Activités</h5>
              <div className="footer-links">
                {footerLinks.activities.map((link, index) => (
                  <a 
                    key={index} 
                    href={link.href} 
                    className="footer-link"
                    onClick={(e) => handleSmoothScroll(e, link.href)}
                  >
                    {link.label}
                  </a>
                ))}
              </div>
            </div>

            <div className="footer-col">
              <h5>Contact</h5>
              <div className="footer-links">
                {footerLinks.contact.map((link, index) => {
                  if (link.href) {
                    return (
                      <a key={index} href={link.href} className="footer-link">
                        {link.label}
                      </a>
                    );
                  } else {
                    return (
                      <span key={index} className="footer-link" style={{ cursor: 'default' }}>
                        {link.label}
                      </span>
                    );
                  }
                })}
              </div>
            </div>
          </div>

          <div className="footer-bottom">
            <div className="footer-copy">© 2026 Grace SARL. Tous droits réservés.</div>
            <div className="footer-legal">
              <a href="#">Mentions légales</a>
              <a href="#">Confidentialité</a>
              <a href="#">CGU</a>
            </div>
          </div>
        </div>
      </footer>
    </>
  );
};

export default Footer;
