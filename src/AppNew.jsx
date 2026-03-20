import React, { useState, useEffect } from 'react';
import HeroNew from './components/HeroNew';
import AboutNew from './components/AboutNew';
import ActivitiesNew from './components/ActivitiesNew';
import InvestNew from './components/InvestNew';
import PartnersNew from './components/PartnersNew';
import ContactNew from './components/ContactNew';
import NewsNew from './components/NewsNew';

const AppNew = () => {
  const [activeSection, setActiveSection] = useState('accueil');
  const [isMenuOpen, setIsMenuOpen] = useState(false);

  useEffect(() => {
    // Gestion du scroll actif
    const handleScroll = () => {
      const sections = ['accueil', 'apropos', 'activites', 'investir', 'partenaires', 'equipe', 'actualites', 'contact'];
      
      sections.forEach(sectionId => {
        const element = document.getElementById(sectionId);
        if (element) {
          const rect = element.getBoundingClientRect();
          const isInViewport = rect.top <= 100 && rect.bottom >= 100;
          
          if (isInViewport) {
            setActiveSection(sectionId);
          }
        }
      });
    };

    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const scrollToSection = (sectionId) => {
    const element = document.getElementById(sectionId);
    if (element) {
      element.scrollIntoView({ behavior: 'smooth' });
    }
  };

  const navItems = [
    { id: 'accueil', label: 'Accueil' },
    { id: 'apropos', label: 'À propos' },
    { id: 'activites', label: 'Nos activités' },
    { id: 'investir', label: 'Investir avec nous' },
    { id: 'partenaires', label: 'Partenaires' },
    { id: 'equipe', label: 'Équipe' },
    { id: 'actualites', label: 'Actualités' },
    { id: 'contact', label: 'Contact' }
  ];

  return (
    <div className="app-new">
      <nav className="navbar-new">
        <div className="nav-container">
          <div className="nav-logo">
            <h1>Grace SARL</h1>
          </div>
          
          <div className={`nav-menu ${isMenuOpen ? 'open' : ''}`}>
            <button 
              className="nav-toggle"
              onClick={() => setIsMenuOpen(!isMenuOpen)}
            >
              <span></span>
              <span></span>
              <span></span>
            </button>
            
            <ul className="nav-list">
              {navItems.map((item) => (
                <li key={item.id}>
                  <a 
                    href={`#${item.id}`}
                    className={`nav-link ${activeSection === item.id ? 'active' : ''}`}
                    onClick={() => scrollToSection(item.id)}
                  >
                    {item.label}
                  </a>
                </li>
              ))}
            </ul>
          </div>
        </div>
      </nav>

      <main className="main-content">
        <HeroNew />
        <AboutNew />
        <ActivitiesNew />
        <InvestNew />
        <PartnersNew />
        <NewsNew />
        <ContactNew />
      </main>

      <footer className="footer-new">
        <div className="footer-container">
          <div className="footer-section">
            <h3>Grace SARL</h3>
            <p>Investir dans le développement durable de Nosy Be</p>
          </div>
          
          <div className="footer-section">
            <h4>Navigation</h4>
            <ul className="footer-links">
              {navItems.map((item) => (
                <li key={item.id}>
                  <a href={`#${item.id}`}>{item.label}</a>
                </li>
              ))}
            </ul>
          </div>
          
          <div className="footer-section">
            <h4>Contact</h4>
            <div className="footer-contact">
              <p>📍 Nosy Be, Madagascar</p>
              <p>📧 contact@gracesarl.mg</p>
              <p>📞 +261 340 00 00 00</p>
            </div>
          </div>
        </div>
        
        <div className="footer-bottom">
          <p>&copy; 2024 Grace SARL. Tous droits réservés.</p>
        </div>
      </footer>
    </div>
  );
};

export default AppNew;
