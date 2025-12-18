import './bootstrap';

// Dark Mode Toggle Functionality for Tailwind v4
document.addEventListener('DOMContentLoaded', function() {
    initDarkModeToggle();
});

function initDarkModeToggle() {
    const themeToggle = document.getElementById('theme-toggle');
    
    // Mevcut tema durumunu kontrol et
    const currentTheme = localStorage.getItem('theme');
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    // Başlangıç tema ayarı
    if (currentTheme === 'dark' || (!currentTheme && systemPrefersDark)) {
        setDarkMode(true);
    } else {
        setDarkMode(false);
    }
    
    // Toggle button event listener
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const isDark = document.documentElement.style.colorScheme === 'dark';
            toggleTheme(!isDark);
        });
    }
    
    // Sistem tema değişikliklerini dinle
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
        if (!localStorage.getItem('theme')) {
            setDarkMode(e.matches);
        }
    });
}

function toggleTheme(isDark) {
    setDarkMode(isDark);
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
}

function setDarkMode(isDark) {
    const html = document.documentElement;
    
    if (isDark) {
        html.style.colorScheme = 'dark';
    } else {
        html.style.colorScheme = 'light';
    }
    
    // Toggle button icon'unu güncelle
    updateToggleIcon(isDark);
}

function updateToggleIcon(isDark) {
    const sunIcon = document.querySelector('#theme-toggle .sun-icon');
    const moonIcon = document.querySelector('#theme-toggle .moon-icon');
    
    if (sunIcon && moonIcon) {
        if (isDark) {
            sunIcon.style.display = 'block';
            moonIcon.style.display = 'none';
        } else {
            sunIcon.style.display = 'none';
            moonIcon.style.display = 'block';
        }
    }
}

// Tema durumunu öğrenmek için global fonksiyon
window.getCurrentTheme = function() {
    return document.documentElement.style.colorScheme === 'dark' ? 'dark' : 'light';
}