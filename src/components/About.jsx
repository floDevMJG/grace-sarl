import React from 'react';

const About = () => {
  return (
    <>
      <section className="section" id="apropos">
        <div className="container">
          <div className="about-grid">
            <div className="about-img-wrap reveal from-left">
              <img src="/images/nosybe.jpg" alt="Nosy Be" className="about-img" />
              <div className="about-img-deco1"></div>
              <div className="about-img-deco2"></div>
              <div className="about-img-badge">
                <div className="about-img-badge-num">5+</div>
                <div className="about-img-badge-label">Ans d'expérience</div>
              </div>
            </div>

            <div className="about-text reveal from-right">
              <div className="label animated">Qui sommes-nous</div>
              <h2 className="section-title">Présentation de <em className="italic green">l'entreprise</em></h2>

              <p><strong>Grace SARL</strong> est une société à responsabilité limitée basée à Nosy Be, spécialisée dans le développement d'activités économiques multisectorielles.</p>
              <p>L'entreprise a été créée avec l'objectif de structurer et développer des projets capables de répondre aux besoins croissants de la région, tout en favorisant la création d'emplois et la valorisation des ressources locales.</p>
              <p>Grace SARL s'appuie sur une approche intégrée qui combine plusieurs secteurs d'activité afin de renforcer l'efficacité économique et la résilience des projets.</p>

              <div className="vision-box">
                <h4>Notre Vision</h4>
                <p>Construire un écosystème économique durable à Nosy Be où les activités agricoles, les services, l'immobilier et le tourisme se complètent pour créer une croissance équilibrée et inclusive.</p>
              </div>

              <div className="mission-list">
                <h4>Notre Mission</h4>
                <ul>
                  <li>Développer des projets économiques structurés</li>
                  <li>Soutenir la production locale</li>
                  <li>Accompagner les investissements</li>
                  <li>Améliorer les services disponibles dans la région</li>
                </ul>
              </div>

              <div className="values-grid">
                <div className="value-card">
                  <div className="value-icon">🎯</div>
                  <div className="value-title">Engagement</div>
                  <div className="value-desc">Contribuer activement au développement économique local.</div>
                </div>
                <div className="value-card">
                  <div className="value-icon">💡</div>
                  <div className="value-title">Innovation</div>
                  <div className="value-desc">Mettre en place des solutions modernes et efficaces.</div>
                </div>
                <div className="value-card">
                  <div className="value-icon">🛡️</div>
                  <div className="value-title">Responsabilité</div>
                  <div className="value-desc">Agir avec transparence et respect des communautés.</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Wave Separator */}
      <div style={{ position: 'relative', zIndex: 2, marginTop: '-2px', overflow: 'hidden', lineHeight: 0 }}>
        <svg viewBox="0 0 1200 80" preserveAspectRatio="none" style={{ display: 'block', width: '100%', height: '60px' }}>
          <path d="M0,40 C200,80 400,0 600,40 C800,80 1000,0 1200,40 L1200,80 L0,80 Z" fill="var(--bg)"/>
        </svg>
      </div>
    </>
  );
};

export default About;
