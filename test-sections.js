// Test script to verify all sections are working
console.log('🔍 Testing sections...');

const sections = [
  'accueil',
  'apropos', 
  'activites',
  'investir',
  'partenaires',
  'equipe',
  'actualites',
  'contact'
];

sections.forEach(sectionId => {
  const element = document.getElementById(sectionId);
  if (element) {
    console.log(`✅ Section ${sectionId} found`);
    
    // Check if section has proper styling
    const styles = window.getComputedStyle(element);
    const hasBackground = styles.backgroundColor && styles.backgroundColor !== 'rgba(0, 0, 0, 0)';
    const hasPadding = styles.padding && styles.padding !== '0px';
    
    console.log(`   📏 Background: ${hasBackground ? '✅' : '❌'}`);
    console.log(`   📏 Padding: ${hasPadding ? '✅' : '❌'}`);
  } else {
    console.log(`❌ Section ${sectionId} NOT found`);
  }
});

// Test navigation links
console.log('\n🧭 Testing navigation...');
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach((link, index) => {
  const href = link.getAttribute('href');
  const target = document.querySelector(href);
  console.log(`Nav link ${index + 1}: ${href} -> ${target ? '✅' : '❌'}`);
});

// Test theme toggle
console.log('\n🎨 Testing theme toggle...');
const themeToggle = document.getElementById('themeToggle');
if (themeToggle) {
  console.log('✅ Theme toggle found');
  const currentTheme = document.documentElement.getAttribute('data-theme');
  console.log(`   Current theme: ${currentTheme}`);
} else {
  console.log('❌ Theme toggle NOT found');
}

console.log('\n🎯 Test complete!');
