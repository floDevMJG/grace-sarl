import React from 'react';

const HeroNew = () => {
  return (
    <section className="hero-new" id="accueil">
      <div className="hero-overlay"></div>
      <div className="hero-content">
        <div className="hero-text">
          <div className="hero-label">
            <span className="label-text">Investissement</span>
            <span className="label-separator">•</span>
            <span className="label-text">Innovation</span>
            <span className="label-separator">•</span>
            <span className="label-text">Développement</span>
          </div>
          <h1 className="hero-title">
            Grace SARL
          </h1>
          <h2 className="hero-subtitle">
            Investir dans le développement durable de Nosy Be
          </h2>
          <p className="hero-description">
            Entreprise multisectorielle engagée dans la création d'opportunités économiques, 
            le développement local et l'innovation pour une croissance inclusive.
          </p>
          <div className="hero-stats">
            <div className="stat-item">
              <div className="stat-number">25+</div>
              <div className="stat-label">Projets réalisés</div>
            </div>
            <div className="stat-item">
              <div className="stat-number">5</div>
              <div className="stat-label">Secteurs d'activité</div>
            </div>
            <div className="stat-item">
              <div className="stat-number">50+</div>
              <div className="stat-label">Emplois créés</div>
            </div>
          </div>
          <div className="hero-cta">
            <a href="#activites" className="btn-primary">
              Découvrir nos activités
            </a>
            <a href="#investir" className="btn-secondary">
              Devenir partenaire
            </a>
          </div>
        </div>
      </div>
    </section>
  );
};

export default HeroNew;
