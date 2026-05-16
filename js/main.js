// ============================================
//  Link Me — Main JavaScript
//  js/main.js  (Landing Page)
// ============================================

document.addEventListener('DOMContentLoaded', () => {

  // ── Smooth scroll for anchor links ─────────
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
    });
  });

  // ── Check if already logged in ─────────────
  checkSession();

});

async function checkSession() {
  try {
    const res  = await fetch('php/auth.php', {
      method: 'POST',
      body: new URLSearchParams({ action: 'check' })
    });
    const data = await res.json();
    if (data.loggedIn) {
      const navLinks = document.querySelector('.nav-links');
      if (navLinks) {
        navLinks.innerHTML = `
          <span style="font-size:.87rem;color:#888">Hi, ${data.username}</span>
          <a href="dashboard.html" class="btn btn-primary">Dashboard</a>`;
      }
    }
  } catch (_) {}
}
