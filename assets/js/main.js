document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.js-advantage-card');
    const heroButton = document.querySelector('.js-hero-button');
    const advantagesSection = document.querySelector('.advantages');

    let endScrollingSent = false;
    let timeEventSent = false;

    if (cards.length > 0) {
        const cardObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.2,
        });

        cards.forEach((card) => {
            cardObserver.observe(card);
        });
    }

    if (heroButton) {
        heroButton.addEventListener('click', () => {
            if (typeof window.gtag === 'function') {
                window.gtag('event', 'Hero_block_button_click', {
                    event_category: 'engagement',
                    event_label: 'Hero CTA',
                });
            }
        });
    }

    if (advantagesSection) {
        const sectionObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting || endScrollingSent) {
                    return;
                }

                endScrollingSent = true;

                if (typeof window.gtag === 'function') {
                    window.gtag('event', 'end_scrolling', {
                        event_category: 'scroll',
                        event_label: 'Advantages section reached',
                    });
                }

                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.9,
        });

        sectionObserver.observe(advantagesSection);
    }

    window.setTimeout(() => {
        if (timeEventSent) {
            return;
        }

        timeEventSent = true;

        if (typeof window.gtag === 'function') {
            window.gtag('event', '30sec_event', {
                event_category: 'engagement',
                event_label: 'User stayed 30 seconds',
                value: 30,
            });
        }
    }, 30000);
});
