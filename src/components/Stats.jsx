import React, { useState, useEffect, useRef } from 'react';

const Stats = () => {
  const [counters, setCounters] = useState({
    projects: 0,
    sectors: 0,
    jobs: 0,
    partners: 0
  });
  const [isVisible, setIsVisible] = useState(false);
  const statsRef = useRef(null);

  const statsData = [
    { target: 25, suffix: '+', label: 'Projets développés', key: 'projects' },
    { target: 5, suffix: '', label: 'Secteurs d\'activité', key: 'sectors' },
    { target: 50, suffix: '+', label: 'Emplois créés', key: 'jobs' },
    { target: 10, suffix: '+', label: 'Partenaires', key: 'partners' }
  ];

  useEffect(() => {
    const observer = new IntersectionObserver(
      (entries) => {
        if (entries[0].isIntersecting && !isVisible) {
          setIsVisible(true);
        }
      },
      { threshold: 0.5 }
    );

    if (statsRef.current) {
      observer.observe(statsRef.current);
    }

    return () => {
      if (statsRef.current) {
        observer.unobserve(statsRef.current);
      }
    };
  }, [isVisible]);

  useEffect(() => {
    if (!isVisible) return;

    const duration = 2200;
    const steps = 60;
    const stepDuration = duration / steps;

    const timers = statsData.map(stat => {
      let currentStep = 0;
      const timer = setInterval(() => {
        currentStep++;
        const progress = currentStep / steps;
        const easeProgress = 1 - Math.pow(1 - progress, 5);
        const currentValue = Math.round(easeProgress * stat.target);
        
        setCounters(prev => ({
          ...prev,
          [stat.key]: currentValue
        }));

        if (currentStep >= steps) {
          clearInterval(timer);
        }
      }, stepDuration);

      return timer;
    });

    return () => {
      timers.forEach(timer => clearInterval(timer));
    };
  }, [isVisible]);

  return (
    <section className="stats-section section-sm">
      <div className="container">
        <div style={{ textAlign: 'center', marginBottom: '3rem' }}>
          <div className="label animated" style={{ justifyContent: 'center', marginBottom: '1rem' }}>
            Notre impact en chiffres
          </div>
          <h2 className="section-title" style={{ color: 'white', marginBottom: '1rem' }}>
            Depuis sa création, <em style={{ color: 'var(--green-light)', fontStyle: 'italic' }}>Grace SARL</em> a contribué activement
          </h2>
          <p style={{ color: 'rgba(255,255,255,0.8)', maxWidth: '600px', margin: '0 auto', lineHeight: 1.6 }}>
            Voici quelques indicateurs qui reflètent l'engagement de l'entreprise sur le terrain.
          </p>
        </div>
        <div className="stats-grid reveal-stagger" ref={statsRef}>
          {statsData.map((stat, index) => (
            <div className="stat-item" key={stat.key}>
              <div className="stat-num">
                {counters[stat.key]}{stat.suffix}
              </div>
              <div className="stat-label">{stat.label}</div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};

export default Stats;
