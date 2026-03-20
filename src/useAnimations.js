import { useEffect } from 'react';

const useAnimations = () => {
  useEffect(() => {
    // Import animations dynamically
    import('./animations.js').then(() => {
      console.log('Animations loaded');
    }).catch(err => {
      console.error('Failed to load animations:', err);
    });

    // Add cursor elements if they don't exist
    if (!document.getElementById('cursor-dot')) {
      const dot = document.createElement('div');
      dot.id = 'cursor-dot';
      dot.style.cssText = `
        position:fixed;width:6px;height:6px;border-radius:50%;background:var(--green-light);
        pointer-events:none;z-index:9998;transform:translate(-50%,-50%);opacity:0;transition:opacity 0.3s
      `;
      document.body.appendChild(dot);
    }

    if (!document.getElementById('cursor-ring')) {
      const ring = document.createElement('div');
      ring.id = 'cursor-ring';
      ring.style.cssText = `
        position:fixed;width:32px;height:32px;border-radius:50%;border:1.5px solid rgba(30,127,92,0.6);
        pointer-events:none;z-index:9997;transform:translate(-50%,-50%);opacity:0;transition:opacity 0.3s,width 0.25s ease,height 0.25s ease
      `;
      document.body.appendChild(ring);
    }

    return () => {
      // Cleanup cursor elements if needed
      const dot = document.getElementById('cursor-dot');
      const ring = document.getElementById('cursor-ring');
      if (dot) dot.remove();
      if (ring) ring.remove();
    };
  }, []);
};

export default useAnimations;
