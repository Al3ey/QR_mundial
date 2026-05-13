document.addEventListener('DOMContentLoaded', () => {
    const mobileToggle = document.getElementById('mobileToggle');
    const mobileClose = document.getElementById('mobileClose');
    const mobileOverlay = document.getElementById('mobileOverlay');
    const mobileLinks = document.querySelectorAll('.navigation-mobile-link');

    function openMenu() {
        if (!mobileOverlay) return;
        mobileOverlay.classList.add('is-active');
        document.body.style.overflow = 'hidden';

        if (mobileToggle) {
            mobileToggle.setAttribute('aria-expanded', 'true');
        }
    }

    function closeMenu() {
        if (!mobileOverlay) return;
        mobileOverlay.classList.remove('is-active');
        document.body.style.overflow = '';

        if (mobileToggle) {
            mobileToggle.setAttribute('aria-expanded', 'false');
        }
    }

    if (mobileToggle) mobileToggle.addEventListener('click', openMenu);
    if (mobileClose) mobileClose.addEventListener('click', closeMenu);

    mobileLinks.forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;

            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            revealObserver.unobserve(entry.target);
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px',
    });

    document
        .querySelectorAll('.step-card, .rule-item, .point-card, .notif-card, .leaderboard-item')
        .forEach((el) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
            revealObserver.observe(el);
        });

    const scores = [
        { t1: 'ARG', t2: 'BRA', s: '2 - 1' },
        { t1: 'ESP', t2: 'FRA', s: '0 - 0' },
        { t1: 'MEX', t2: 'USA', s: '1 - 2' },
    ];

    let scoreIndex = 0;
    const scoreMain = document.querySelector('.scoreboard-main');

    if (scoreMain) {
        setInterval(() => {
            scoreIndex = (scoreIndex + 1) % scores.length;
            const current = scores[scoreIndex];

            scoreMain.innerHTML = `
                <div class="team">${current.t1}</div>
                <div class="score">${current.s}</div>
                <div class="team">${current.t2}</div>
            `;
        }, 5000);
    }

    const playerRevealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;

            entry.target.classList.add('is-visible');
            playerRevealObserver.unobserve(entry.target);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px',
    });

    document.querySelectorAll('.player-reveal').forEach((el) => {
        playerRevealObserver.observe(el);
    });

    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;

            const counter = entry.target;
            const target = Number(counter.dataset.count || counter.textContent || 0);

            if (!Number.isFinite(target)) {
                counterObserver.unobserve(counter);
                return;
            }

            const duration = 900;
            const startedAt = performance.now();

            function tick(now) {
                const progress = Math.min((now - startedAt) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                counter.textContent = Math.round(target * eased);

                if (progress < 1) {
                    requestAnimationFrame(tick);
                }
            }

            requestAnimationFrame(tick);
            counterObserver.unobserve(counter);
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-count]').forEach((counter) => {
        counterObserver.observe(counter);
    });

    const teamFilter = document.querySelector('[data-team-filter]');
    const teamCards = document.querySelectorAll('[data-team-card]');

    if (teamFilter && teamCards.length) {
        teamFilter.addEventListener('input', () => {
            const search = teamFilter.value.trim().toLowerCase();

            teamCards.forEach((card) => {
                const name = card.dataset.teamName || '';
                const isVisible = name.includes(search);

                card.style.display = isVisible ? '' : 'none';
            });
        });
    }

    document.querySelectorAll('[data-glow-card]').forEach((card) => {
        card.addEventListener('mouseenter', () => card.classList.add('is-glowing'));
        card.addEventListener('mouseleave', () => card.classList.remove('is-glowing'));
    });

    document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const target = document.querySelector(anchor.getAttribute('href'));

            if (!target) return;

            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const field = toggle.closest('.auth-password-wrapper') || toggle.closest('.password-field');
            const input = field ? field.querySelector('[data-password-input]') : null;

            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            toggle.textContent = isPassword ? 'Ocultar' : 'Ver';
        });
    });

    document.querySelectorAll('[data-auth-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[data-submit-button]');
            const text = form.querySelector('[data-submit-text]');

            if (!button) return;

            button.classList.add('is-loading');
            button.setAttribute('aria-busy', 'true');

            if (text && !text.dataset.originalText) {
                text.dataset.originalText = text.textContent;
                text.textContent = 'Procesando';
            }
        });
    });

    document.querySelectorAll('[data-phone-input]').forEach((input) => {
        const validatePhone = () => {
            const value = input.value.trim();

            input.classList.remove('is-valid', 'is-invalid');

            if (!value) return;

            if (/^[67][0-9]{7}$/.test(value)) {
                input.classList.add('is-valid');
            } else {
                input.classList.add('is-invalid');
            }
        };

        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '').slice(0, 8);
            validatePhone();
        });

        validatePhone();
    });

    document.querySelectorAll('[data-onboarding-check]').forEach((card) => {
        const input = card.querySelector('input[type="checkbox"]');

        if (!input) return;

        const refresh = () => {
            card.classList.toggle('is-selected', input.checked);
        };

        input.addEventListener('change', refresh);
        refresh();
    });

    document.querySelectorAll('[data-onboarding-search]').forEach((search) => {
        const targetSelector = search.dataset.target;
        const targets = targetSelector ? document.querySelectorAll(targetSelector) : [];

        search.addEventListener('input', () => {
            const term = search.value.trim().toLowerCase();

            targets.forEach((target) => {
                const text = target.dataset.searchText || target.textContent.toLowerCase();
                target.style.display = text.includes(term) ? '' : 'none';
            });
        });
    });

    document.querySelectorAll('[data-onboarding-form]').forEach((form) => {
        const steps = [...form.querySelectorAll('[data-onboarding-step]')];
        const bar = document.querySelector('.onboarding-progress-bar');

        if (!steps.length || !bar) return;

        const refreshProgress = () => {
            const touched = steps.filter((step) => {
                const fields = [...step.querySelectorAll('input, select')];
                return fields.some((field) => {
                    if (field.type === 'checkbox') return field.checked;
                    return Boolean(field.value);
                });
            }).length;

            bar.style.width = `${Math.max(20, Math.round((touched / steps.length) * 100))}%`;
        };

        form.addEventListener('input', refreshProgress);
        form.addEventListener('change', refreshProgress);
        refreshProgress();
    });
});
