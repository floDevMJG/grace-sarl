import React from 'react';

const Team = () => {
  const teamMembers = [
    {
      name: 'Direction Générale',
      role: 'Fondateur & CEO',
      bio: 'Visionnaire du développement économique de Nosy Be, engagé depuis plus de 5 ans dans la création de valeur locale.'
    },
    {
      name: 'Directeur Agriculture',
      role: 'Responsable Agricole',
      bio: 'Expert en agriculture tropicale et développement des filières locales à Madagascar.'
    },
    {
      name: 'Responsable Immobilier',
      role: 'Directeur Immobilier',
      bio: 'Spécialiste de l\'investissement immobilier et de la gestion patrimoniale à Nosy Be.'
    },
    {
      name: 'Chef des Opérations',
      role: 'COO',
      bio: 'Coordination des opérations multisectorielles et suivi des projets de développement.'
    }
  ];

  return (
    <section className="section" id="equipe">
      <div className="container">
        <div className="activities-header">
          <div>
            <div className="label">Notre équipe</div>
            <h2 className="section-title">Les personnes derrière <em className="italic green">Grace SARL</em></h2>
          </div>
        </div>
        <div className="team-grid">
          {teamMembers.map((member, index) => (
            <div className="team-card" key={index}>
              <div className="team-photo">
                <div className="team-photo-placeholder">👤</div>
              </div>
              <div className="team-info">
                <div className="team-name">{member.name}</div>
                <div className="team-role">{member.role}</div>
                <div className="team-bio">{member.bio}</div>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};

export default Team;
