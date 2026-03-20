import React from 'react';

const News = () => {
  const newsItems = [
    {
      date: 'Mars 2026',
      category: 'Agriculture',
      title: 'Nouveau projet agricole à Nosy Be',
      description: 'Grace SARL lance un programme agricole innovant pour renforcer la production locale et soutenir les agriculteurs de la région.',
      image: '/images/zebu2.jpeg'
    },
    {
      date: 'Février 2026',
      category: 'Immobilier',
      title: 'Ouverture d\'un nouveau site résidentiel',
      description: 'Un nouveau complexe résidentiel de standing ouvre ses portes à Nosy Be, offrant des villas tropicales modernes aux investisseurs.',
      image: '/images/maison.jpeg'
    },
    {
      date: 'Janvier 2026',
      category: 'Événementiel',
      title: 'Grande soirée de gala à Nosy Be',
      description: 'Grace SARL a organisé et fourni l\'équipement complet pour le plus grand gala annuel de l\'île, réunissant 500 invités.',
      image: '/images/chaise1.jpeg'
    }
  ];

  return (
    <section className="section" id="actualites">
      <div className="container">
        <div className="activities-header">
          <div>
            <div className="label">Actualités</div>
            <h2 className="section-title">Dernières <em className="italic green">nouvelles</em></h2>
          </div>
          <a href="#" className="btn-arrow">
            Toutes les actualités 
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
              <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
          </a>
        </div>
        <div className="news-grid">
          {newsItems.map((news, index) => (
            <div className="news-card" key={index}>
              <div className="news-img">
                <img src={news.image} alt={news.title} />
              </div>
              <div className="news-body">
                <div className="news-meta">
                  <span className="news-date">{news.date}</span>
                  <span className="news-cat">{news.category}</span>
                </div>
                <div className="news-title">{news.title}</div>
                <div className="news-desc">{news.description}</div>
                <a href="#" className="btn-arrow">
                  Lire la suite 
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                  </svg>
                </a>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};

export default News;
