import React from 'react';

const NewsNew = () => {
  const news = [
    {
      id: 1,
      title: 'Lancement du nouveau projet immobilier "Nosy Paradise"',
      category: 'Immobilier',
      date: '15 Mars 2024',
      image: '/images/maison.jpeg',
      excerpt: 'Grace SARL annonce le lancement d\'un projet résidentiel de luxe sur la côte ouest de Nosy Be.',
      content: 'Ce projet comprend 50 villas premium avec vue sur l\'océan, des installations modernes et un accès direct à la plage.',
      author: 'Direction Communication'
    },
    {
      id: 2,
      title: 'Partenariat stratégique avec Nosy Be Tourism',
      category: 'Partenariat',
      date: '10 Mars 2024',
      image: '/images/plagenosybe.jpeg',
      excerpt: 'Signature d\'un accord de partenariat majeur pour le développement touristique de la région.',
      content: 'Ce partenariat permettra de développer conjointement des projets touristiques durables et de haute qualité.',
      author: 'Direction Stratégie'
    },
    {
      id: 3,
      title: 'Expansion de la flotte de transport maritime',
      category: 'Transport',
      date: '5 Mars 2024',
      image: '/images/starex.jpeg',
      excerpt: 'Acquisition de 5 nouveaux bateaux pour renforcer notre service de transport touristique.',
      content: 'Cette expansion répond à la demande croissante de transport maritime pour les touristes et les locaux.',
      author: 'Direction Opérations'
    },
    {
      id: 4,
      title: 'Programme de soutien aux agriculteurs locaux',
      category: 'Agriculture',
      date: '1 Mars 2024',
      image: '/images/plantation1.jpeg',
      excerpt: 'Lancement d\'un programme d\'accompagnement technique et financier pour 200 agriculteurs.',
      content: 'Ce programme vise à améliorer les rendements et à valoriser la production agricole locale.',
      author: 'Direction Agriculture'
    }
  ];

  const categories = ['Toutes', 'Immobilier', 'Partenariat', 'Transport', 'Agriculture'];

  return (
    <section className="news-new" id="actualites">
      <div className="container">
        <div className="section-header">
          <div className="section-label">Actualités</div>
          <h2 className="section-title">Nos dernières <span className="highlight">actualités</span></h2>
          <p className="section-sub">
            Suivez l\'actualité de Grace SARL et le développement économique de Nosy Be
          </p>
        </div>

        <div className="news-filters">
          {categories.map((category, index) => (
            <button key={index} className={`filter-btn ${index === 0 ? 'active' : ''}`}>
              {category}
            </button>
          ))}
        </div>

        <div className="news-grid">
          {news.map((article) => (
            <article className="news-card-new" key={article.id}>
              <div className="news-image">
                <img src={article.image} alt={article.title} />
                <div className="news-category">{article.category}</div>
              </div>
              <div className="news-content">
                <div className="news-meta">
                  <span className="news-date">{article.date}</span>
                  <span className="news-author">par {article.author}</span>
                </div>
                <h3 className="news-title">{article.title}</h3>
                <p className="news-excerpt">{article.excerpt}</p>
                <a href="#" className="news-link">
                  Lire la suite →
                </a>
              </div>
            </article>
          ))}
        </div>

        <div className="news-cta">
          <h3>Restez informé</h3>
          <p>
            Abonnez-vous à notre newsletter pour recevoir les dernières actualités de Grace SARL
          </p>
          <div className="newsletter-form">
            <input type="email" placeholder="Votre email" />
            <button className="btn-primary">
              S'abonner
            </button>
          </div>
        </div>
      </div>
    </section>
  );
};

export default NewsNew;
