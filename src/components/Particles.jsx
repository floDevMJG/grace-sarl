import React, { useEffect, useRef } from 'react';

const Particles = () => {
  const containerRef = useRef(null);

  useEffect(() => {
    const container = containerRef.current;
    if (!container) return;

    const count = window.innerWidth < 768 ? 10 : 22;
    const colors = [
      'rgba(30,127,92,0.4)',
      'rgba(40,168,118,0.3)',
      'rgba(127,217,174,0.25)',
      'rgba(30,127,92,0.2)'
    ];

    for (let i = 0; i < count; i++) {
      const particle = document.createElement('div');
      const size = Math.random() * 5 + 2;
      const delay = Math.random() * 12;
      const duration = Math.random() * 10 + 12;
      const x = Math.random() * 100;
      
      particle.style.cssText = `
        position:absolute;
        width:${size}px;height:${size}px;
        border-radius:50%;
        background:${colors[Math.floor(Math.random()*colors.length)]};
        left:${x}%;bottom:-10px;
        animation:particleFloat ${duration}s ease-in-out ${delay}s infinite;
        pointer-events:none;
      `;
      container.appendChild(particle);
    }

    return () => {
      container.innerHTML = '';
    };
  }, []);

  return (
    <div 
      ref={containerRef}
      style={{
        position: 'fixed',
        inset: 0,
        pointerEvents: 'none',
        zIndex: 1,
        overflow: 'hidden'
      }}
    />
  );
};

export default Particles;
