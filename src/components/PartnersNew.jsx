import React from 'react';

const PartnersNew = () => {
  const partners = [
    {
      name: 'Banque Malgache',
      logo: '🏦',
      type: 'Partenaire financier',
      description: 'Soutien financier pour tous nos projets'
    },
    {
      name: 'Nosy Be Tourism',
      logo: '🌴',
      type: 'Partenaire touristique',
      description: 'Promotion et développement des activités touristiques'
    },
    {
      name: 'Construction Nosy Be',
      logo: '🏗️',
      type: 'Partenaire construction',
      description: 'Expert en bâtiment et infrastructure'
    },
    {
      name: 'Clinique Nosy Be',
      logo: '⚕️',
      type: 'Partenaire santé',
      description: 'Services médicaux et santé communautaire'
    },
    {
      name: 'Port de Nosy Be',
      logo: '🚢',
      type: 'Partenaire logistique',
      description: 'Gestion portuaire et transport maritime'
    },
    {
      name: 'Energie Madagascar',
      logo: '⚡',
      type: 'Partenaire énergie',
      description: 'Solutions énergétiques durables'
    }
  ];

  return (
    <section className="partners-new" id="partenaires">
      <div className="container">
        <div className="section-header">
          <div className="section-label">Ils nous font confiance</div>
          <h2 className="section-title">Nos <span className="highlight">partenaires</span> stratégiques</h2>
          <p className="section-sub">
            Un réseau de partenaires de choix pour des projets de qualité
          </p>
        </div>

        <div className="partners-grid">
          {partners.map((partner, index) => (
            <div className="partner-card-new" key={index}>
              <div className="partner-header">
                <div className="partner-logo">{partner.logo}</div>
                <div className="partner-info">
                  <h3>{partner.name}</h3>
                  <span className="partner-type">{partner.type}</span>
                </div>
              </div>
              <div className="partner-description">
                <p>{partner.description}</p>
              </div>
              <div className="partner-footer">
                <a href="#contact" className="partner-cta">
                  En savoir plus →
                </a>
              </div>
            </div>
          ))}
        </div>

        <div className="partners-cta">
          <h3>Devenez partenaire</h3>
          <p>
            Rejoignez notre réseau de partenaires et contribuez au développement de Nosy Be
          </p>
          <a href="#contact" className="btn-primary">
            Proposer un partenariat
          </a>
        </div>
      </div>
    </section>
  );
};

export default PartnersNew;
