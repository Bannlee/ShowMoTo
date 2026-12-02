// Set to false once the PHP handlers exist, so the forms really submit.
const DEMO = false;

const tabLogin = document.getElementById('tab-login');
const tabRegister = document.getElementById('tab-register');
const panelLogin = document.getElementById('panel-login');
const panelRegister = document.getElementById('panel-register');
const formAlert = document.getElementById('formAlert');

function showAlert(type, msg) {
  formAlert.className = 'alert ' + (type === 'ok' ? 'alert-ok' : 'alert-error');
  formAlert.textContent = msg;
  formAlert.hidden = false;
}
function clearAlert() { formAlert.hidden = true; }

function showTab(which) {
  const isLogin = which === 'login';
  tabLogin.setAttribute('aria-selected', String(isLogin));
  tabRegister.setAttribute('aria-selected', String(!isLogin));
  panelLogin.hidden = !isLogin;
  panelRegister.hidden = isLogin;
  clearAlert();
  history.replaceState(null, '', isLogin ? '#login' : '#register');
}
tabLogin.addEventListener('click', () => showTab('login'));
tabRegister.addEventListener('click', () => showTab('register'));
showTab(location.hash === '#register' ? 'register' : 'login');

// Show / hide password
document.querySelectorAll('.toggle').forEach(btn => {
  btn.addEventListener('click', () => {
    const input = document.getElementById(btn.dataset.target);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.textContent = show ? 'Hide' : 'Show';
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });
});

// Validation helpers
function setError(inputId, msg) {
  const input = document.getElementById(inputId);
  const err = document.getElementById(inputId + '-err');
  err.textContent = msg || '';
  input.setAttribute('aria-invalid', msg ? 'true' : 'false');
}
function firstInvalid(form) { return form.querySelector('[aria-invalid="true"]'); }

document.getElementById('loginForm').addEventListener('submit', e => {
  const id = document.getElementById('l-id').value.trim();
  const pw = document.getElementById('l-pw').value;
  setError('l-id', id ? '' : 'Enter your email or username.');
  setError('l-pw', pw ? '' : 'Enter your password.');
  const bad = firstInvalid(e.target);
  if (bad) { e.preventDefault(); bad.focus(); return; }
  if (DEMO) { e.preventDefault(); showAlert('ok', 'Demo only: the form is valid. PHP will check the account later.'); }
});

document.getElementById('registerForm').addEventListener('submit', e => {
  const name = document.getElementById('r-name').value.trim();
  const user = document.getElementById('r-user').value.trim();
  const email = document.getElementById('r-email').value.trim();
  const pw = document.getElementById('r-pw').value;
  setError('r-name', name.length >= 2 ? '' : 'Enter your full name.');
  setError('r-user', /^[A-Za-z0-9_]{3,30}$/.test(user) ? '' : 'Use 3 to 30 letters, numbers or underscores.');
  setError('r-email', /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ? '' : 'Enter a valid email address.');
  setError('r-pw', pw.length >= 8 ? '' : 'Use at least 8 characters.');
  const bad = firstInvalid(e.target);
  if (bad) { e.preventDefault(); bad.focus(); return; }
  if (DEMO) { e.preventDefault(); showAlert('ok', 'Demo only: the form is valid. PHP will create the account later.'); }
});

// Mobile menu
const menuBtn = document.getElementById('menuBtn');
const navLinks = document.getElementById('navLinks');
menuBtn.addEventListener('click', () => {
  const open = navLinks.classList.toggle('open');
  menuBtn.setAttribute('aria-expanded', String(open));
});