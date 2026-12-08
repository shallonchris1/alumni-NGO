(() => {
  const revealTargets = document.querySelectorAll(
    'body > section, body > main, body > article, body > footer, body > .container, ' +
    'body > .admin-main > .admin-topbar, .admin-content > *, ' +
    'section, .panel, .card, .stat-card, .quick-action, .project-card, .card-premium, ' +
    '.contact-card, .profile-card, .chat-card, .welcome-card, .login-card, .signup-card, ' +
    '.admin-login-card, .legal-card, .alumni-card'
  );

  if (!revealTargets.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return;
  }

  if (!('IntersectionObserver' in window)) {
    return;
  }

  const observer = new IntersectionObserver((entries, currentObserver) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('motion-visible');
        currentObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0, rootMargin: '0px 0px -32px 0px' });

  revealTargets.forEach((target, index) => {
    target.setAttribute('data-motion-reveal', '');
    target.style.setProperty('--motion-delay', `${(index % 4) * 80}ms`);
    observer.observe(target);
  });

  document.documentElement.classList.add('motion-ready');
})();
