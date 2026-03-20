import React from 'react';

const AboutNew = () => {
  const team = [
    {
      name: 'Rakotoarivelo',
      role: 'Directeur Général',
      image: '/images/team1.jpg'
    },
    {
      name: 'Jean Razafindrainy',
      role: 'Directeur des Opérations',
      image: '/images/team2.jpg'
    },
    {
      name: 'Marie Ravelonarivo',
      role: 'Directrice Administrative',
      image: '/images/team3.jpg'
    },
    {
      name: 'Pierre Randrianampoina',
      role: 'Directeur Financier',
      image: '/images/team4.jpg'
    }
  ];

  return (
    <section className="about-new" id="apropos">
      <div className="container">
        <div className="about-header">
          <div className="about-label">Qui sommes-nous</div>
          <h2 className="section-title">Grace SARL</h2>
          <p className="section-sub">
            Entreprise à responsabilité limitée basée à Nosy Be, spécialisée dans le développement 
            d'activités économiques multisectorielles pour une croissance durable.
          </p>
        </div>

        <div className="about-grid">
          <div className="about-vision">
            <div className="vision-content">
              <h3>Notre Vision</h3>
              <p>
                Construire un écosystème économique durable à Nosy Be où l'agriculture, 
                l'immobilier, le tourisme et les services se complètent pour créer 
                une croissance inclusive et partagée.
              </p>
            </div>
          </div>

          <div className="about-mission">
            <div className="mission-content">
              <h3>Notre Mission</h3>
              <div className="mission-points">
                <div className="mission-point">
                  <div className="mission-icon">🌱</div>
                  <div className="mission-text">
                    <h4>Développer des projets structurés</h4>
                    <p>Créer des projets économiques viables et rentables</p>
                  </div>
                </div>
                <div className="mission-point">
                  <div className="mission-icon">🌾</div>
                  <div className="mission-text">
                    <h4>Soutenir la production locale</h4>
                    <p>Valoriser les ressources naturelles et les savoir-faire locaux</p>
                  </div>
                </div>
                <div className="mission-point">
                  <div className="mission-icon">🤝</div>
                  <div className="mission-text">
                    <h4>Accompagner les investisseurs</h4>
                    <p>Faciliter l'investissement et le partenariat</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div className="about-values">
            <h3>Nos Valeurs</h3>
            <div className="values-grid">
              <div className="value-card">
                <div className="value-icon">🎯</div>
                <h4>Excellence</h4>
                <p>Poursuivre la plus haute qualité dans tous nos projets</p>
              </div>
              <div className="value-card">
                <div className="value-icon">🌱</div>
                <h4>Durabilité</h4>
                <p>Construire pour l'avenir avec des matériaux et méthodes durables</p>
              </div>
              <div className="value-card">
                <div className="value-icon">🤝</div>
                <h4>Innovation</h4>
                <p>Intégrer les solutions modernes et efficaces</p>
              </div>
              <div className="value-card">
                <div className="value-icon">🤝</div>
                <h4>Intégrité</h4>
                <p>Agir avec transparence et honnêteté</p>
              </div>
            </div>
          </div>

          <div className="about-team">
            <h3>Notre Équipe</h3>
            <div className="team-grid">
              {team.map((member, index) => (
                <div className="team-member" key={index}>
                  <div className="member-photo">
                    <img src={member.image} alt={member.name} />
                  </div>
                  <div className="member-info">
                    <h4>{member.name}</h4>
                    <p className="member-role">{member.role}</p>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default AboutNew;
