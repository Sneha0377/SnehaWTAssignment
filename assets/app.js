(() => {
  const forms = document.querySelectorAll('form[data-validate]');
  if (!forms.length) return;

  const setError = (input, message) => {
    input.setAttribute('aria-invalid', message ? 'true' : 'false');
    const name = input.getAttribute('name');
    const slot = name ? document.querySelector(`[data-error-for="${CSS.escape(name)}"]`) : null;
    if (slot) slot.textContent = message || '';
  };

  const validateInput = (input) => {
    const v = input.value || '';
    const name = input.getAttribute('name');

    if (input.hasAttribute('required') && v.trim() === '') {
      setError(input, 'This field is required.');
      return false;
    }
    if (input.type === 'email' && v.trim() !== '') {
      const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim());
      if (!ok) {
        setError(input, 'Enter a valid email.');
        return false;
      }
    }
    if (input.hasAttribute('minlength')) {
      const min = parseInt(input.getAttribute('minlength'), 10);
      if (!Number.isNaN(min) && v.length < min) {
        setError(input, `Must be at least ${min} characters.`);
        return false;
      }
    }
    if (name === 'confirm_password') {
      const pass = input.form?.querySelector('input[name="password"]');
      if (pass && v !== pass.value) {
        setError(input, 'Passwords do not match.');
        return false;
      }
    }

    setError(input, '');
    return true;
  };

  forms.forEach((form) => {
    const inputs = form.querySelectorAll('input, textarea, select');
    inputs.forEach((input) => {
      input.addEventListener('blur', () => validateInput(input));
      input.addEventListener('input', () => {
        if (input.getAttribute('aria-invalid') === 'true') validateInput(input);
      });
    });

    form.addEventListener('submit', (e) => {
      let ok = true;
      inputs.forEach((input) => {
        ok = validateInput(input) && ok;
      });
      if (!ok) e.preventDefault();
    });
  });
})();

