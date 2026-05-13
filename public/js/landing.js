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
});