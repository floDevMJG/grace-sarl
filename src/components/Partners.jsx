import React from 'react';

const Partners = () => {
  const partners = [
    { 
      icon: '🏦', 
      name: 'Banque Partenaire 1',
      description: 'Partenariat financier stratégique pour le développement des projets',
      website: '#'
    },
    { 
      icon: '🏗️', 
      name: 'Construction Co.',
      description: 'Expert en construction immobilière et infrastructure',
      website: '#'
    },
    { 
      icon: '🌴', 
      name: 'Tourisme Nosy Be',
      description: 'Agence de tourisme locale partenaire',
      website: '#'
    },
    { 
      icon: '⚕️', 
      name: 'Clinique Médicale',
      description: 'Services de santé pour les employés et la communauté',
      website: '#'
    },
    { 
      icon: '🚢', 
      name: 'Port & Logistique',
      description: 'Solutions de transport maritime et terrestre',
      website: '#'
    }
  ];

  return (
    <section className="section" id="partenaires">
      <div className="container">
        <div className="activities-header reveal from-bottom">
          <div>
            <div className="label">Ils nous font confiance</div>
            <h2 className="section-title">Nos <em className="italic green">Partenaires</em></h2>
            <p className="section-sub">
              Grace SARL collabore avec des partenaires de choix pour offrir des services complets et de qualité.
            </p>
          </div>
        </div>

        <div className="partners-grid reveal from-bottom">
          {partners.map((partner, index) => (
            <div className="partner-card" key={index}>
              <div className="partner-logo">
                <div className="partner-icon">{partner.icon}</div>
                <h4>{partner.name}</h4>
              </div>
              <div className="partner-info">
                <p>{partner.description}</p>
                <a href={partner.website} className="partner-cta">
                  En savoir plus →
                </a>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};

export default Partners;
