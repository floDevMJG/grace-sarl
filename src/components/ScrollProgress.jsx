import React, { useEffect, useState } from 'react';

const ScrollProgress = () => {
  const [scrollProgress, setScrollProgress] = useState(0);

  useEffect(() => {
    const handleScroll = () => {
      const scrollTop = window.scrollY;
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const progress = scrollTop / docHeight;
      setScrollProgress(progress);
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  return (
    <div style={{
      position: 'fixed',
      top: 0,
      left: 0,
      right: 0,
      height: '2.5px',
      zIndex: 1001,
      background: 'linear-gradient(90deg,var(--green-deep),var(--green-light),#7FD9AE)',
      transformOrigin: 'left',
      transform: `scaleX(${scrollProgress})`,
      transition: 'transform 0.1s linear'
    }} />
  );
};

export default ScrollProgress;
