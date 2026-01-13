import React from 'react';
import { useTheme } from './ThemeProvider';

const ThemeToggle = () => {
  const { theme, toggleTheme } = useTheme();

  return (
    <button
      onClick={toggleTheme}
      className="theme-toggle focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 transition-all duration-300 hover-lift"
      aria-label={`Passer au thème ${theme === 'dark' ? 'clair' : 'sombre'}`}
    >
      <div className="theme-toggle-slider">
        <i className={`ph ${theme === 'dark' ? 'ph-moon' : 'ph-sun'} text-sm`}></i>
      </div>
    </button>
  );
};

export default ThemeToggle;