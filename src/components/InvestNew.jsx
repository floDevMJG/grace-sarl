import React from 'react';

const InvestNew = () => {
  const opportunities = [
    {
      title: 'Immobilier de luxe',
      subtitle: 'Villas et résidences haut de gamme',
      roi: '12-15%',
      period: '3-5 ans',
      icon: '🏛️',
      image: '/images/maison.jpeg',
      description: 'Investissement dans des propriétés premium avec forte demande touristique',
      highlights: ['Emplacements premium', 'Retour rapide', 'Gestion complète']
    },
    {
      title: 'Tourisme durable',
      subtitle: 'Éco-lodges et hébergements responsables',
      roi: '15-20%',
      period: '5-7 ans',
      icon: '🌾',
      image: '/images/plagenosybe.jpeg',
      description: 'Projets touristiques respectueux de l\'environnement et de la culture locale',
      highlights: ['Éco-responsable', 'Expérience unique', 'Marché en croissance']
    },
    {
      title: 'Transport maritime',
      subtitle: 'Flotte touristique et logistique',
      roi: '18-25%',
      period: '2-4 ans',
      icon: '🚢',
      image: '/images/starex.jpeg',
      description: 'Investissement dans la mobilité maritime pour le tourisme nosybéen',
      highlights: ['Flotte moderne', 'Trafic élevé', 'Monopole local']
    },
    {
      title: 'Équipements événementiels',
      subtitle: 'Location de matériel professionnel',
      roi: '10-15%',
      period: '1-3 ans',
      icon: '🏥️',
      image: '/images/tableChaise.jpeg',
      description: 'Services de location pour événements professionnels et privés',
      highlights: ['Demande constante', 'Rentabilité rapide', 'Faible concurrence']
    }
  ];

  const stats = [
    { number: '25+', label: 'Projets réalisés' },
    { number: '5', label: 'Secteurs d\'activité' },
    { number: '50+', label: 'Emplois créés' },
    { number: '10M€', label: 'Investissements totaux' }
  ];

  return (
    <section className="invest-new" id="investir">
      <div className="container">
        <div className="section-header">
          <div className="section-label">Opportunités d'investissement</div>
          <h2 className="section-title">Investissez dans l'<span className="highlight">avenir</span> de Nosy Be</h2>
          <p className="section-sub">
            Des opportunités rentables dans les secteurs à forte croissance de la région
          </p>
        </div>

        <div className="impact-stats">
          {stats.map((stat, index) => (
            <div className="impact-card" key={index}>
              <div className="impact-number">{stat.number}</div>
              <div className="impact-label">{stat.label}</div>
            </div>
          ))}
        </div>

        <div className="opportunities-grid">
          {opportunities.map((opportunity, index) => (
            <div className="opportunity-card-new" key={index}>
              <div className="opportunity-header">
                <div className="opportunity-icon">{opportunity.icon}</div>
                <div className="opportunity-meta">
                  <div className="roi-badge">ROI {opportunity.roi}</div>
                  <div className="period-badge">{opportunity.period}</div>
                </div>
              </div>
              <div className="opportunity-content">
                <h3>{opportunity.title}</h3>
                <p className="opportunity-subtitle">{opportunity.subtitle}</p>
                <p className="opportunity-description">{opportunity.description}</p>
                <div className="opportunity-highlights">
                  {opportunity.highlights.map((highlight, i) => (
                    <span key={i} className="highlight-tag">{highlight}</span>
                  ))}
                </div>
              </div>
              <div className="opportunity-footer">
                <a href="#contact" className="opportunity-cta">
                  Contacter un conseiller →
                </a>
              </div>
            </div>
          ))}
        </div>

        <div className="invest-cta-section">
          <p className="invest-sub">
            Prêt à investir dans le développement économique de Nosy Be ?
          </p>
          <div className="cta-buttons">
            <a href="#contact" className="btn-primary">
              Recevoir le dossier d'investissement
            </a>
            <a href="#contact" className="btn-secondary">
              Prendre rendez-vous
            </a>
          </div>
        </div>
      </div>
    </section>
  );
};

export default InvestNew;
