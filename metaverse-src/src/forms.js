// Quotes must use the site's proof-protected receiver, never a third-party fallback.
const QUOTE_URL = '/website-quote/submit.php';
const MAX_PROOF_AGE = 90 * 60 * 1000;
const CONTACT_URL = 'https://api.emailjs.com/api/v1.0/email/send-form';

async function request(url, options, timeout) {
  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), timeout);
  try {
    const response = await fetch(url, {
      ...options, credentials: 'omit', redirect: 'error', signal: controller.signal,
    });
    if (!response.ok) throw new Error('Request failed');
    return url === CONTACT_URL ? await response.text() : await response.json();
  } finally {
    clearTimeout(timer);
  }
}

function collectFields(form) {
  if (!form.reportValidity()) return null;
  const fields = new FormData();
  for (const name of ['formType', 'firstName', 'lastName', 'email', 'phone', 'company', 'service', 'budget', 'timeline', 'message']) {
    const el = form.elements.namedItem(name);
    if (!el || el.disabled) continue;
    const value = el.value.trim();
    if ((el.required && !value) || (el.maxLength > 0 && value.length > el.maxLength) ||
        (name !== 'message' && /[\r\n]/.test(value))) return null;
    fields.set(name, value);
  }
  return ['formType', 'firstName', 'lastName', 'email', 'message'].every((key) => fields.get(key)) ? fields : null;
}

function quoteAnswers(form, fields) {
  const answers = {};
  for (const [name, key] of Object.entries({
    firstName: 'first_name', lastName: 'last_name', email: 'email',
    phone: 'phone', company: 'company', message: 'details',
  })) {
    const value = fields.get(name);
    if (value) answers[key] = value;
  }
  for (const name of ['service', 'budget', 'timeline']) {
    if (fields.get(name)) answers[name] = form.elements.namedItem(name).selectedOptions[0].textContent.trim();
  }
  return answers;
}

async function beginQuote() {
  const state = await request(QUOTE_URL + '?start=1', {
    method: 'POST', headers: { 'Content-Type': 'application/json' }, body: '{}', cache: 'no-store',
  }, 8000);
  if (typeof state?.proof !== 'string' || !state.proof.trim() || state.siteKey || state.available === false ||
      !Number.isInteger(state.delay) || state.delay < 0 || state.delay > 15) {
    throw new Error('Use the full quote page');
  }
  const issued = Date.now();
  return { proof: state.proof, issued, ready: issued + state.delay * 1000 + 100 };
}

export function wireForm(form, kind, email) {
  const status = form.querySelector('.form-status');
  const btn = form.querySelector('button[type="submit"]');
  const original = btn.textContent;
  const setStatus = (msg, type) => { status.textContent = msg; status.dataset.status = type; };
  const quote = kind === 'quote';
  const { emailjsService, emailjsTemplate, emailjsPublicKey, terraForm } = form.dataset;
  const unconfirmed = 'We could not confirm delivery. Please try again or email ' + email + '.';
  let available = false;
  let attempt;
  let grant;

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!available || btn.disabled) return;
    const fields = collectFields(form);
    if (!fields) {
      setStatus('Please fill in all required fields.', 'error');
      return;
    }
    const enabled = [...form.elements].filter((el) => !el.disabled);
    enabled.forEach((el) => { el.disabled = true; });
    btn.textContent = 'Sending...';
    setStatus('Sending...', 'pending');
    try {
      if (quote) {
        const answers = quoteAnswers(form, fields);
        const signature = JSON.stringify(answers);
        if (attempt?.signature !== signature) attempt = { signature, id: crypto.randomUUID() };
        // Check again after each delay in case the tab slept through the proof lifetime.
        for (;;) {
          const now = Date.now();
          if (!grant || now < grant.issued || now - grant.issued >= MAX_PROOF_AGE) {
            grant = await beginQuote();
          } else if (now < grant.ready) {
            await new Promise((resolve) => { setTimeout(resolve, grant.ready - now); });
          } else break;
        }
        const { proof } = grant;
        grant = undefined; // A retry keeps the submission ID but claims a fresh proof.
        const website_check = form.elements.namedItem('website_check').value;
        const result = await request(QUOTE_URL, {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ submissionId: attempt.id, answers, proof, website_check }),
        }, 20000);
        if (result?.received !== true) throw new Error('No acknowledgement');
        attempt = undefined;
      } else {
        fillMetadata(fields);
        fields.set('service_id', emailjsService);
        fields.set('template_id', emailjsTemplate);
        fields.set('user_id', emailjsPublicKey);
        await request(CONTACT_URL, { method: 'POST', body: fields }, 20000);
      }
      form.reset();
      setStatus(form.dataset.successMessage || 'Message sent. We will get back to you soon.', 'success');
    } catch {
      setStatus(unconfirmed, 'error');
    } finally {
      enabled.forEach((el) => { el.disabled = false; });
      btn.textContent = original;
    }
  });

  if (!quote && !terraForm && [emailjsService, emailjsTemplate, emailjsPublicKey].every(
    (id) => id && /^[\w-]+$/.test(id) && !/^YOUR_/i.test(id)
  )) {
    setStatus('', '');
    available = true;
    return;
  }
  const controls = [...form.elements].filter((el) => !el.disabled);
  controls.forEach((el) => { el.disabled = true; });
  const unavailable = 'This form is temporarily unavailable. Please email ' + email + '.';
  if (!quote || terraForm !== QUOTE_URL || !form.elements.namedItem('website_check')) {
    setStatus(unavailable, 'error');
    return;
  }
  setStatus('Checking quote form availability…', 'pending');
  return beginQuote().then((state) => {
    grant = state;
    available = true;
    controls.forEach((el) => { el.disabled = false; });
    setStatus('', '');
  }).catch(() => setStatus(unavailable, 'error'));
}

/** Mirror 2D contact metadata without forwarding query strings or fragments. */
function fillMetadata(fields) {
  const first = fields.get('firstName');
  const last = fields.get('lastName');
  const email = fields.get('email');
  const type = fields.get('formType');
  const full = `${first} ${last}`.trim();
  const now = new Date();
  const subject = full ? `New ${type.toLowerCase()} from ${full}` : `New ${type.toLowerCase()}`;
  const set = (name, value) => fields.set(name, value);
  set('subject', subject);
  set('title', subject);
  set('name', full);
  set('from_name', full);
  set('reply_to', email);
  set('time', now.toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' }));
  set('pageUrl', `${location.origin + location.pathname} (3D hub)`);
  set('submittedAt', now.toISOString());
}
