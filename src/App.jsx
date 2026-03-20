import React, { useState, useEffect } from 'react';
import './style.css'; // Utiliser l'ancien CSS
import Navbar from './components/Navbar';
import Hero from './components/Hero';
import About from './components/About';
import Stats from './components/Stats';
import Activities from './components/Activities';
import Invest from './components/Invest';
import Partners from './components/Partners';
import Team from './components/Team';
import News from './components/News';
import Contact from './components/Contact';
import Footer from './components/Footer';
import Preloader from './components/Preloader';
import ScrollProgress from './components/ScrollProgress';
import Particles from './components/Particles';
import useAnimations from './useAnimations';

function App() {
  const [theme, setTheme] = useState(() => {
    return localStorage.getItem('grace-theme') || 'dark';
  });
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('grace-theme', theme);
  }, [theme]);

  useAnimations();

  useEffect(() => {
    const timer = setTimeout(() => {
      setIsLoading(false);
    }, 2500);

    return () => clearTimeout(timer);
  }, []);

  if (isLoading) {
    return <Preloader />;
  }

  return (
    <div className="App">
      <ScrollProgress />
      <Particles />
      <Navbar theme={theme} toggleTheme={() => setTheme(theme === 'dark' ? 'light' : 'dark')} />
      <main>
        <Hero />
        <About />
        <Stats />
        <Activities />
        <Invest />
        <Partners />
        <Team />
        <News />
        <Contact />
      </main>
      <Footer />
    </div>
  );
}

export default App;
