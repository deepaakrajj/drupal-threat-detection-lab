/* Hero pause button and scroll reveal. Text stays visible if JS fails. */
(function () {
  document.documentElement.classList.add('de-js');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('.hero__pause').forEach(function (btn) {
    var hero = btn.closest('.hero');
    btn.addEventListener('click', function () {
      var paused = hero.classList.toggle('is-paused');
      btn.textContent = paused ? 'Play animation' : 'Pause animation';
    });
  });

  var items = document.querySelectorAll('.reveal, .panel');
  if (reduce || !('IntersectionObserver' in window)) {
    items.forEach(function (el) { el.classList.add('is-visible'); });
    return;
  }
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
    });
  }, { threshold: 0.25 });
  items.forEach(function (el) { io.observe(el); });
})();
