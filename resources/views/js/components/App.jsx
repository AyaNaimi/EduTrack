import React from 'react';
import { useTheme } from './ThemeProvider';
import ThemeToggle from './ThemeToggle';

const App = () => {
  const { theme } = useTheme();

  return (
    <div className="min-h-screen bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">
      <header className="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center py-4">
            <h1 className="text-2xl font-bold text-gray-900 dark:text-gray-100">
              EduTrack
            </h1>
            <ThemeToggle />
          </div>
        </div>
      </header>

      <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div className="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
          <h2 className="text-xl font-semibold mb-4">
            Bienvenue sur EduTrack
          </h2>
          <p className="text-gray-600 dark:text-gray-400">
            Application de gestion éducative avec support du thème sombre/clair.
          </p>
          <p className="mt-4 text-sm text-gray-500 dark:text-gray-500">
            Thème actuel: <span className="font-medium capitalize">{theme}</span>
          </p>
        </div>
      </main>
    </div>
  );
};

export default App;