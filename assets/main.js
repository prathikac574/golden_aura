(function () {
  var nav = document.getElementById('mainNav');
  if (!nav) return;

  function handleScroll() {
    if (window.scrollY > 40) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
  }

  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();
})();

(function () {
  var checkinInput = document.getElementById('bar-checkin');
  var checkoutInput = document.getElementById('bar-checkout');

  if (!checkinInput || !checkoutInput) return;

  var today = new Date();
  var tomorrow = new Date(today);
  tomorrow.setDate(today.getDate() + 1);

  function formatDate(date) {
    return date.toISOString().split('T')[0];
  }

  if (!checkinInput.value) checkinInput.value = formatDate(today);
  if (!checkoutInput.value) checkoutInput.value = formatDate(tomorrow);
})();
