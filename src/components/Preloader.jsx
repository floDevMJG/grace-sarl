import React, { useState, useEffect } from 'react';

const Preloader = () => {
  const [progress, setProgress] = useState(0);

  useEffect(() => {
    const interval = setInterval(() => {
      setProgress(prev => {
        const newProgress = prev + Math.random() * 18 + 5;
        return newProgress >= 100 ? 100 : newProgress;
      });
    }, 80);

    return () => clearInterval(interval);
  }, []);

  return (
    <div style={{
      position: 'fixed',
      inset: 0,
      zIndex: 9999,
      background: '#07130D',
      display: 'flex',
      flexDirection: 'column',
      alignItems: 'center',
      justifyContent: 'center',
      transition: 'opacity 0.8s ease, transform 0.8s ease'
    }}>
      <div style={{ position: 'relative', marginBottom: '2.5rem', textAlign: 'center' }}>
        <div style={{
          width: '70px',
          height: '70px',
          borderRadius: '50%',
          border: '2px solid rgba(30,127,92,0.2)',
          borderTopColor: 'var(--green-light)',
          animation: 'spinSlow 1s linear infinite',
          margin: '0 auto 1.5rem'
        }}></div>
        <div style={{
          fontSize: '0.6rem',
          color: 'var(--accent)',
          letterSpacing: '5px',
          textTransform: 'uppercase',
          fontWeight: 700,
          animation: 'fadeIn 0.5s ease 0.3s both',
          opacity: 0
        }}>Grace SARL</div>
        <div style={{
          fontSize: '0.5rem',
          color: 'var(--text-3)',
          letterSpacing: '3px',
          textTransform: 'uppercase',
          marginTop: '0.4rem',
          animation: 'fadeIn 0.5s ease 0.5s both',
          opacity: 0
        }}>Nosy Be · Madagascar</div>
      </div>
      <div style={{
        width: '180px',
        height: '1px',
        background: 'var(--border)',
        borderRadius: '2px',
        overflow: 'hidden'
      }}>
        <div style={{
          height: '100%',
          width: `${progress}%`,
          background: 'linear-gradient(90deg,var(--green-deep),var(--green-light))',
          transition: 'width 0.08s linear'
        }}></div>
      </div>
    </div>
  );
};

export default Preloader;
