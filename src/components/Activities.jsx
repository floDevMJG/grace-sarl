import React, { useState } from 'react';
import ActivityModal from './ActivityModal';

const Activities = () => {
  const [selectedActivity, setSelectedActivity] = useState(null);
  const [isModalOpen, setIsModalOpen] = useState(false);
  const activities = [
    {
      title: 'Agriculture',
      tag: 'Secteur primaire',
      icon: '🌿',
      image: '/images/plantation1.jpeg',
      description: 'Grace SARL développe des projets agricoles destinés à renforcer l\'approvisionnement local et à soutenir les activités touristiques de Nosy Be.',
      services: ['Production locale', 'Ressources naturelles', 'Partenariats tourisme']
    },
    {
      title: 'Immobilier',
      tag: 'Patrimoine',
      icon: '🏛️',
      image: '/images/maison.jpeg',
      description: 'Grace SARL accompagne les investisseurs et particuliers dans leurs projets immobiliers à Nosy Be.',
      services: ['🏷️ Vente de terrains', '🏠 Gestion locative', '📋 Accompagnement administratif', '🏗️ Développement immobilier'],
      wide: true
    },
    {
      title: 'Transport & Logistique',
      tag: 'Mobilité',
      icon: '🚛',
      image: '/images/starex.jpeg',
      description: 'Services de transport et logistique pour faciliter la mobilité des personnes et marchandises à Nosy Be.',
      services: ['Touristique', 'Marchandises', 'Logistique']
    },
    {
      title: 'Santé',
      tag: 'Social',
      icon: '❤️',
      image: '/images/4x4.jpeg',
      description: 'Initiatives visant à améliorer l\'accès aux services de santé pour les populations locales et les visiteurs.',
      services: ['Clinique mobile', 'Services médicaux']
    },
    {
      title: 'Événementiel',
      tag: 'Services',
      icon: '✨',
      image: '/images/tableChaise.jpeg',
      description: 'Solutions complètes pour l\'organisation d\'événements professionnels et privés à Nosy Be.',
      services: ['Chaises & Tables', 'Vaisselle', 'Sonorisation']
    }
  ];

  const rentals = [
    { icon: '🚐', name: 'Starex & Minibus', desc: 'Véhicules confortables pour excursions, transferts aéroport et groupes touristiques.' },
    { icon: '🍽️', name: 'Tables & Chaises', desc: 'Location de mobilier pour réceptions, mariages et événements professionnels.' },
    { icon: '🔊', name: 'Sonorisation', desc: 'Système audio professionnel pour concerts, conférences et fêtes privées.' },
    { icon: '🥂', name: 'Vaisselle & Couverts', desc: 'Service complet de vaisselle et couverts pour vos repas et réceptions.' }
  ];

  const openModal = (activity) => {
    setSelectedActivity(activity);
    setIsModalOpen(true);
  };

  const closeModal = () => {
    setSelectedActivity(null);
    setIsModalOpen(false);
  };

  return (
    <section className="section" id="activites">
      <div className="container">
        <div className="activities-header reveal from-bottom">
          <div>
            <div className="label">Nos secteurs</div>
            <h2 className="section-title">Secteurs <em className="italic green">d'activité</em></h2>
          </div>
          <p className="section-sub">Grace SARL développe un modèle économique intégré visant à structurer plusieurs secteurs stratégiques pour soutenir la croissance de Nosy Be.</p>
        </div>

        <div className="activities-grid">
          {activities.map((activity, index) => (
            <div key={index} className={`activity-card ${activity.wide ? 'wide' : ''}`} onClick={() => openModal(activity)}>
              <div className="activity-card-img">
                <img src={activity.image} alt={activity.title} />
                <div className="activity-card-img-overlay"></div>
                <span className="activity-card-tag">{activity.tag}</span>
              </div>
              <div className={`activity-card-body ${activity.wide ? 'wide' : ''}`}>
                <div className={activity.wide ? 'activity-card-text' : ''}>
                  <div className="activity-card-icon">{activity.icon}</div>
                  <h3 className="activity-card-title">{activity.title}</h3>
                  <p className="activity-card-desc">{activity.description}</p>
                </div>
                {activity.wide && (
                  <div>
                    <div className="activity-card-services">
                      {activity.services.map((service, i) => (
                        <span key={i} className="service-tag">{service}</span>
                      ))}
                    </div>
                    <a href="#contact" className="btn-arrow">
                      En savoir plus
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                      </svg>
                    </a>
                  </div>
                )}
                {!activity.wide && (
                  <>
                    <div className="activity-card-services">
                      {activity.services.map((service, i) => (
                        <span key={i} className="service-tag">{service}</span>
                      ))}
                    </div>
                    <a href="#contact" className="btn-arrow">
                      En savoir plus
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                      </svg>
                    </a>
                  </>
                )}
              </div>
            </div>
          ))}
        </div>

        {/* RENTAL / LOCATION */}
        <div className="rental-section">
          <div className="activities-header">
            <div>
              <div className="label">Nos locations</div>
              <h3 className="rental-title">Location de <em className="italic green">véhicules & matériel</em></h3>
              <p className="section-sub">
                Commandez directement par email ou formulaire de contact
              </p>
            </div>
          </div>
          <div className="rental-grid">
            {rentals.map((rental, index) => (
              <div className="rental-card" key={index}>
                <div className="rental-icon">{rental.icon}</div>
                <div className="rental-name">{rental.name}</div>
                <div className="rental-desc">{rental.desc}</div>
                <a href="#contact" className="rental-cta">Commander →</a>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* ACTIVITY MODAL */}
      <ActivityModal 
        activity={selectedActivity} 
        isOpen={isModalOpen} 
        onClose={closeModal} 
      />
    </section>
  );
};

export default Activities;
