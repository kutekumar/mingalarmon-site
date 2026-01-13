// GSAP Animations and Scroll Animations
(function() {
    'use strict';

    // Register GSAP ScrollTrigger plugin
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                // Optional: Unobserve after animation
                // observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all elements with scroll animation classes
    const animatedElements = document.querySelectorAll(
        '.scroll-animate, .scroll-animate-left, .scroll-animate-right, .scroll-animate-scale'
    );

    animatedElements.forEach(el => observer.observe(el));

    // GSAP Animations (if GSAP is loaded)
    if (typeof gsap !== 'undefined') {
        
        // Hero section animations
        gsap.from('.hero-content', {
            opacity: 0,
            y: 50,
            duration: 1,
            ease: 'power3.out',
            delay: 0.2
        });

        // Feature cards stagger animation - DISABLED to prevent opacity issues
        // gsap.from('.feature-card', {
        //     scrollTrigger: {
        //         trigger: '.feature-card',
        //         start: 'top 80%',
        //         toggleActions: 'play none none none'
        //     },
        //     opacity: 0,
        //     y: 30,
        //     duration: 0.6,
        //     stagger: 0.1,
        //     ease: 'power2.out'
        // });

        // Product cards animation - DISABLED to prevent opacity issues
        // gsap.from('.product-card', {
        //     scrollTrigger: {
        //         trigger: '.product-card',
        //         start: 'top 80%',
        //         toggleActions: 'play none none none'
        //     },
        //     opacity: 0,
        //     scale: 0.95,
        //     duration: 0.8,
        //     stagger: 0.2,
        //     ease: 'power2.out'
        // });

        // Mission and Vision cards - DISABLED to prevent opacity issues
        // gsap.from('.mission-card', {
        //     scrollTrigger: {
        //         trigger: '.mission-card',
        //         start: 'top 80%',
        //         toggleActions: 'play none none none'
        //     },
        //     opacity: 0,
        //     x: -50,
        //     duration: 0.8,
        //     ease: 'power2.out'
        // });

        // gsap.from('.vision-card', {
        //     scrollTrigger: {
        //         trigger: '.vision-card',
        //         start: 'top 80%',
        //         toggleActions: 'play none none none'
        //     },
        //     opacity: 0,
        //     x: 50,
        //     duration: 0.8,
        //     ease: 'power2.out'
        // });

        // Value items animation - DISABLED to prevent opacity issues
        // gsap.from('.value-item', {
        //     scrollTrigger: {
        //         trigger: '.value-item',
        //         start: 'top 85%',
        //         toggleActions: 'play none none none'
        //     },
        //     opacity: 0,
        //     scale: 0.8,
        //     duration: 0.5,
        //     stagger: 0.1,
        //     ease: 'back.out(1.7)'
        // });

        // Floating animation for decorative elements
        gsap.to('.animate-float', {
            y: -20,
            rotation: 2,
            duration: 6,
            ease: 'power1.inOut',
            repeat: -1,
            yoyo: true
        });

        gsap.to('.animate-float-delayed', {
            y: -20,
            rotation: -2,
            duration: 6,
            ease: 'power1.inOut',
            repeat: -1,
            yoyo: true,
            delay: 2
        });

        // Parallax effect for hero background elements
        gsap.to('.hero-section .absolute.w-96', {
            scrollTrigger: {
                trigger: '.hero-section',
                start: 'top top',
                end: 'bottom top',
                scrub: 1
            },
            y: 100,
            ease: 'none'
        });

    }

    // Add hover effect to cards using vanilla JS
    const cards = document.querySelectorAll('.glass-panel, .glass-panel-light');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            if (typeof gsap !== 'undefined') {
                gsap.to(this, {
                    scale: 1.02,
                    duration: 0.3,
                    ease: 'power2.out'
                });
            }
        });

        card.addEventListener('mouseleave', function() {
            if (typeof gsap !== 'undefined') {
                gsap.to(this, {
                    scale: 1,
                    duration: 0.3,
                    ease: 'power2.out'
                });
            }
        });
    });

    // Animate gradient borders on scroll
    const gradientBorders = document.querySelectorAll('.gradient-border');
    
    gradientBorders.forEach(border => {
        border.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s ease';
            this.style.transform = 'translateY(-2px)';
        });

        border.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

})();
