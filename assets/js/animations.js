/**
 * Golden Eye - GSAP & ScrollTrigger Luxury Motion Choreography
 */
document.addEventListener('DOMContentLoaded', () => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || typeof gsap === 'undefined') {
        return;
    }

    if (typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    const isDesktop = window.matchMedia('(min-width: 992px)').matches;

    // Hero entrance animation
    gsap.from('.ge-hero-anim', {
        y: 28,
        opacity: 0,
        duration: 0.9,
        stagger: 0.12,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
    });

    // Scroll-triggered section reveals
    document.querySelectorAll('.ge-reveal-section').forEach((section) => {
        gsap.from(section, {
            y: 34,
            opacity: 0,
            duration: 0.85,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: section,
                start: 'top 84%',
                once: true,
            },
        });
    });

    // Staggered bento / grid items
    const staggerItems = document.querySelectorAll('.ge-stagger-item');
    if (staggerItems.length) {
        gsap.from(staggerItems, {
            y: 26,
            opacity: 0,
            duration: 0.7,
            stagger: 0.08,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: staggerItems[0].parentElement,
                start: 'top 82%',
                once: true,
            },
        });
    }

    // Desktop-only heavy motion: parallax & magnetic buttons
    if (isDesktop) {
        // Statement banner parallax
        document.querySelectorAll('[data-parallax="true"]').forEach((bg) => {
            gsap.to(bg, {
                yPercent: 14,
                ease: 'none',
                scrollTrigger: {
                    trigger: bg.parentElement,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: true,
                },
            });
        });

        // Mouse parallax on hero visuals
        const hero = document.querySelector('.ge-hero');
        if (hero) {
            hero.addEventListener('mousemove', (e) => {
                const rect = hero.getBoundingClientRect();
                const relX = (e.clientX - rect.left) / rect.width - 0.5;
                const relY = (e.clientY - rect.top) / rect.height - 0.5;

                hero.querySelectorAll('.ge-parallax-mouse').forEach((el) => {
                    const depth = Number(el.dataset.depth || 20);
                    gsap.to(el, {
                        x: relX * depth,
                        y: relY * depth,
                        duration: 0.6,
                        ease: 'power2.out',
                    });
                });
            });
        }

        // Magnetic CTA buttons
        document.querySelectorAll('.ge-magnetic').forEach((btn) => {
            btn.addEventListener('mousemove', (e) => {
                const r = btn.getBoundingClientRect();
                const dx = (e.clientX - (r.left + r.width / 2)) * 0.18;
                const dy = (e.clientY - (r.top + r.height / 2)) * 0.18;
                gsap.to(btn, { x: dx, y: dy, duration: 0.3, ease: 'power2.out' });
            });
            btn.addEventListener('mouseleave', () => {
                gsap.to(btn, { x: 0, y: 0, duration: 0.4, ease: 'elastic.out(1, 0.5)' });
            });
        });
    }
});
