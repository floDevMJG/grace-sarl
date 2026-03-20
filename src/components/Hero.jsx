import React, { useState, useEffect } from 'react';

const Hero = () => {
  const [wordIndex, setWordIndex] = useState(0);
  const [isDeleting, setIsDeleting] = useState(false);
  const [charIndex, setCharIndex] = useState(0);

  const words = ['durable', 'inclusif', 'innovant', 'local'];

  useEffect(() => {
    const currentWordFull = words[wordIndex];
    
    const timer = setTimeout(() => {
      if (!isDeleting) {
        if (charIndex < currentWordFull.length) {
          setCharIndex(charIndex + 1);
        } else {
          setIsDeleting(true);
        }
      } else {
        if (charIndex > 0) {
          setCharIndex(charIndex - 1);
        } else {
          setIsDeleting(false);
          setWordIndex((prevIndex) => (prevIndex + 1) % words.length);
          setCharIndex(0);
        }
      }
    }, isDeleting ? 60 : 110);

    return () => clearTimeout(timer);
  }, [charIndex, isDeleting, wordIndex]);

  const displayText = words[wordIndex].slice(0, charIndex);

  return (
    <section className="hero" id="accueil">
      <div className="hero-bg" id="heroBg" style={{
        backgroundImage: 'url(/images/hero-nosybe.jpg)',
        backgroundSize: 'cover',
        backgroundPosition: 'center',
        backgroundRepeat: 'no-repeat',
        backgroundAttachment: 'fixed'
      }}></div>
      <div className="hero-overlay"></div>
      <div className="hero-grid"></div>
      <div className="hero-left-line"></div>
      <div className="hero-right-line"></div>
      
      <div className="hero-content">
        <div className="hero-text">
          <div className="hero-badge anim-1">
            <div className="hero-badge-dot"></div>
            <span className="hero-badge-text">Entreprise Multisectorielle · Madagascar</span>
            <div className="hero-badge-dot"></div>
          </div>
          
          <h1 className="anim-2">
            Grace SARL<br />
            Investir dans le<br />
            <em id="typed-word">développement {displayText}</em><br />
            de Nosy Be
          </h1>
          
          <p className="hero-sub anim-3">
            Entreprise multisectorielle engagée dans la création d'opportunités économiques, 
            le développement local et l'innovation à Nosy Be.
          </p>
          
          <div className="hero-btns anim-4">
            <a href="#activites" className="btn btn-primary">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
              Découvrir nos activités
            </a>
            <a href="#contact" className="btn btn-ghost">Devenir partenaire</a>
          </div>
          
          <div className="hero-scroll anim-5">
            <span className="hero-scroll-text">Découvrir</span>
            <div className="hero-scroll-line"></div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default Hero;
