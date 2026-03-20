import React from 'react';

const Invest = () => {
  const features = [
    { icon: '📈', label: 'Croissance forte' },
    { icon: '🌍', label: 'Marché porteur' },
    { icon: '🤝', label: 'Partenariats solides' },
    { icon: '⚖️', label: 'Cadre légal sécurisé' }
  ];

  const opportunities = [
    { 
      icon: '🏗️', 
      title: 'Développement immobilier',
      desc: 'Villas haut de gamme et complexes résidentiels',
      roi: '12-15%',
      period: '3-5 ans'
    },
    { 
      icon: '🌾', 
      title: 'Tourisme durable',
      desc: 'Éco-lodges et hébergements respectueux de l\'environnement',
      roi: '15-20%',
      period: '5-7 ans'
    },
    { 
      icon: '🚢', 
      title: 'Transport maritime',
      desc: 'Flotte de navettes et bateaux touristiques',
      roi: '18-25%',
      period: '2-4 ans'
    },
    { 
      icon: '🏥️', 
      title: 'Équipements événementiels',
      desc: 'Location de matériel professionnel pour événements',
      roi: '10-15%',
      period: '1-3 ans'
    }
  ];

  return (
    <section className="section" id="investir">
      <div className="container">
        <div className="activities-header reveal from-bottom">
          <div>
            <div className="label">Opportunités</div>
            <h2 className="section-title">Investissez dans l'<em className="italic green">avenir</em></h2>
            <p className="section-sub">
              Des opportunités d'investissement rentables et durables à Nosy Be
            </p>
          </div>
        </div>

        <div className="invest-grid reveal from-bottom">
          {opportunities.map((opportunity, index) => (
            <div className="opportunity-card" key={index}>
              <div className="opportunity-header">
                <div className="opportunity-icon">{opportunity.icon}</div>
                <div className="opportunity-titles">
                  <h4>{opportunity.title}</h4>
                  <div className="opportunity-meta">
                    <span className="roi">ROI {opportunity.roi}</span>
                    <span className="period">{opportunity.period}</span>
                  </div>
                </div>
              </div>
              <div className="opportunity-body">
                <p>{opportunity.desc}</p>
                <div className="opportunity-features">
                  {features.map((feature, i) => (
                    <div className="feature-tag" key={i}>{feature.label}</div>
                  ))}
                </div>
              </div>
              <div className="opportunity-footer">
                <a href="#contact" className="opportunity-cta">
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

export default Invest;
