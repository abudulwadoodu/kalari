/**
 * Client-side validation + AJAX submit for the contact form.
 * Server-side validation still happens in includes/contact-handler.php.
 */
export function initContactForm() {
  const form = document.getElementById('contactForm');
  if (!form) return;

  const statusEl = document.getElementById('contactFormStatus');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    if (!form.checkValidity()) {
      form.classList.add('was-validated');
      return;
    }

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalLabel = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const result = await response.json();

      if (statusEl) {
        statusEl.textContent = result.message;
        statusEl.className = result.success
          ? 'alert alert-success mt-3'
          : 'alert alert-danger mt-3';
        statusEl.classList.remove('d-none');
      }

      if (result.success) {
        form.reset();
        form.classList.remove('was-validated');
      }
    } catch (err) {
      if (statusEl) {
        statusEl.textContent = 'Something went wrong. Please try again or contact us directly by phone.';
        statusEl.className = 'alert alert-danger mt-3';
        statusEl.classList.remove('d-none');
      }
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalLabel;
    }
  });
}
