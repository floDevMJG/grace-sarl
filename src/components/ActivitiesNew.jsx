import React from 'react';

const ActivitiesNew = () => {
  const activities = [
    {
      title: 'Agriculture',
      subtitle: 'Production locale durable',
      icon: '🌿',
      image: '/images/plantation1.jpeg',
      description: 'Projets agricoles tropicaux valorisant les ressources locales',
      features: ['Production locale', 'Ressources naturelles', 'Partenariats tourisme']
    },
    {
      title: 'Immobilier',
      subtitle: 'Développement résidentiel',
      icon: '🏛️',
      image: '/images/maison.jpeg',
      description: 'Villas haut de gamme et complexes résidentiels à Nosy Be',
      features: ['Vente terrains', 'Gestion locative', 'Accompagnement', 'Construction']
    },
    {
      title: 'Transport',
      subtitle: 'Mobilité touristique',
      icon: '🚛',
      image: '/images/starex.jpeg',
      description: 'Solutions de transport pour personnes et marchandises',
      features: ['Transport touristique', 'Logistique', 'Flotte moderne']
    },
    {
      title: 'Santé',
      subtitle: 'Services médicaux',
      icon: '❤️',
      image: '/images/4x4.jpeg',
      description: 'Cliniques et services médicaux pour la communauté locale',
      features: ['Clinique mobile', 'Services médicaux', 'Urgences']
    },
    {
      title: 'Événementiel',
      subtitle: 'Organisation professionnelle',
      icon: '✨',
      image: '/images/tableChaise.jpeg',
      description: 'Matériel complet pour événements privés et professionnels',
      features: ['Location matériel', 'Sonorisation', 'Coordination']
    }
  ];

  return (
    <section className="activities-new" id="activites">
      <div className="container">
        <div className="section-header">
          <div className="section-label">Nos secteurs d'activité</div>
          <h2 className="section-title">5 pôles de <span className="highlight">croissance</span></h2>
          <p className="section-sub">
            Grace SARL développe un modèle économique intégré structurant plusieurs secteurs stratégiques
          </p>
        </div>

        <div className="activities-grid">
          {activities.map((activity, index) => (
            <div className="activity-card-new" key={index}>
              <div className="activity-image">
                <img src={activity.image} alt={activity.title} />
                <div className="activity-overlay">
                  <div className="activity-icon">{activity.icon}</div>
                </div>
              </div>
              <div className="activity-content">
                <div className="activity-header">
                  <h3>{activity.title}</h3>
                  <span className="activity-subtitle">{activity.subtitle}</span>
                </div>
                <p className="activity-description">{activity.description}</p>
                <div className="activity-features">
                  {activity.features.map((feature, i) => (
                    <span key={i} className="feature-tag">{feature}</span>
                  ))}
                </div>
                <a href="#contact" className="activity-cta">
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

export default ActivitiesNew;
