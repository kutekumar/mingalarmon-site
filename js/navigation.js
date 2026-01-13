// Navigation Functionality
(function() {
    'use strict';

    const navbar = document.getElementById('navbar');
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');

    // Navbar scroll effect
    function handleScroll() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    // Mobile menu toggle
    function toggleMobileMenu() {
        const isOpen = mobileMenu.classList.contains('opacity-100');
        
        if (isOpen) {
            mobileMenu.classList.remove('opacity-100', 'visible');
            mobileMenu.classList.add('opacity-0', 'invisible');
            document.querySelector('.menu-icon').classList.remove('hidden');
            document.querySelector('.close-icon').classList.add('hidden');
        } else {
            mobileMenu.classList.add('opacity-100', 'visible');
            mobileMenu.classList.remove('opacity-0', 'invisible');
            document.querySelector('.menu-icon').classList.add('hidden');
            document.querySelector('.close-icon').classList.remove('hidden');
        }
    }

    // Close mobile menu when clicking a link
    function closeMobileMenu() {
        mobileMenu.classList.remove('opacity-100', 'visible');
        mobileMenu.classList.add('opacity-0', 'invisible');
        document.querySelector('.menu-icon').classList.remove('hidden');
        document.querySelector('.close-icon').classList.add('hidden');
    }

    // Smooth scroll to anchor links
    function smoothScroll(e) {
        const target = e.currentTarget.getAttribute('href');
        
        if (target.startsWith('#')) {
            e.preventDefault();
            const element = document.querySelector(target);
            
            if (element) {
                const offsetTop = element.offsetTop - 80; // Account for fixed navbar
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        }
    }

    // Event listeners
    window.addEventListener('scroll', handleScroll);
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', toggleMobileMenu);
    }

    // Add smooth scroll to all anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', smoothScroll);
    });

    // Close mobile menu when clicking nav links
    mobileNavLinks.forEach(link => {
        link.addEventListener('click', closeMobileMenu);
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
            if (mobileMenu.classList.contains('opacity-100')) {
                closeMobileMenu();
            }
        }
    });

    // Initialize navbar state
    handleScroll();

})();
