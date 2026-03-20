import React, { useState, useEffect } from 'react';

const Hero = () => {
  return (
    <section className="hero" id="accueil">
      <div className="hero-bg" id="heroBg"></div>
      <div className="hero-overlay"></div>
      <div className="hero-grid"></div>
      <div className="hero-content">
        <div className="hero-text">
          <div className="hero-badge anim-1">
            <div className="hero-badge-dot"></div>
            <span className="hero-badge-text">Entreprise Multisectorielle · Madagascar</span>
          </div>
          <h1>Grace SARL</h1>
          <h2 className="hero-sub">
            Investir dans le développement durable de Nosy Be
          </h2>
          <p className="hero-description">
            Entreprise multisectorielle engagée dans la création d'opportunités économiques, 
            le développement local et l'innovation pour une croissance inclusive.
          </p>
          <div className="hero-btns">
            <a href="#activites" className="btn btn-primary">
              Découvrir nos activités
            </a>
            <a href="#investir" className="btn btn-outline">
              Devenir partenaire
            </a>
          </div>
        </div>
      </div>
    </section>
  );
};

export default Hero;
