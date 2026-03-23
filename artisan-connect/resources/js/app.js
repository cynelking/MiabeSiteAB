import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
  const rotatingInput = document.querySelector('.js-rotating-placeholder');
  const revealItems = document.querySelectorAll('[data-reveal]');
  const metricNumbers = document.querySelectorAll('.metric-number[data-count]');

  if (rotatingInput) {
    const placeholders = [
      'Rechercher un artisan plombier',
      'Rechercher une boutique locale',
      'Rechercher un produit disponible',
    ];

    let index = 0;
    window.setInterval(() => {
      index = (index + 1) % placeholders.length;
      rotatingInput.setAttribute('placeholder', placeholders[index]);
    }, 2600);
  }

  if (revealItems.length) {
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });

    revealItems.forEach((item) => revealObserver.observe(item));
  }

  if (metricNumbers.length) {
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        const el = entry.target;
        const target = Number(el.dataset.count || 0);
        const duration = 900;
        const start = performance.now();

        const tick = (now) => {
          const progress = Math.min((now - start) / duration, 1);
          const value = Math.round(target * progress);
          el.textContent = new Intl.NumberFormat('fr-FR').format(value);
          if (progress < 1) {
            requestAnimationFrame(tick);
          }
        };

        requestAnimationFrame(tick);
        counterObserver.unobserve(el);
      });
    }, { threshold: 0.4 });

    metricNumbers.forEach((item) => counterObserver.observe(item));
  }
});
