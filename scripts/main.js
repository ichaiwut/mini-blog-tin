// Header dropdown toggle logic
    (function () {
    // Mark page as loaded to trigger CSS entry animations
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            if (document.body) document.body.classList.add('page-loaded');
        });
    } else if (document.body) {
        document.body.classList.add('page-loaded');
    }

    const dropdown = document.querySelector('.user-dropdown');
    if (!dropdown) return;
    const btn = dropdown.querySelector('.user-btn');

    const close = () => {
        dropdown.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
    };

    btn.addEventListener('click', e => {
        e.stopPropagation();
        dropdown.classList.toggle('open');
        btn.setAttribute('aria-expanded', dropdown.classList.contains('open'));
    });


    document.addEventListener('click', e => {
        if (!dropdown.contains(e.target)) close();
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') close();
    });
    })();

