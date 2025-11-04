<?php
use function sanitize as e;
?>
<meta name="robots" content="noindex, nofollow">

<style>
.auth-wrapper {
  min-height: calc(100dvh - 120px);
  display: grid;
  place-items: center;
  padding: 24px 16px;
}
.auth-card {
  width: min(440px, 100%);
  padding: 20px 18px;
}
.auth-card h1 { margin: 0 0 8px; font-size: 20px; }
.auth-sub { margin: 0 0 16px; color: #6b7280; font-size: 13px; }

.form-row { display: grid; gap: 6px; margin-bottom: 12px; }
.form-row label { font-weight: 600; color: #0f172a; font-size: 13px; }
.input {
  width: 100%; padding: 10px 12px; border-radius: 10px;
  border: 1px solid #e6e9ef; background: #fff;
}
.input:focus { outline: none; border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(147, 197, 253, .25); }

.pw-wrap { position: relative; }
.pw-toggle {
  position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
  border: 0; background: transparent; cursor: pointer;
  color: #6b7280; padding: 6px; border-radius: 8px;
}
.pw-toggle:hover { color: #374151; background: #f3f4f6; }

.actions { display: flex; gap: 10px; align-items: center; justify-content: space-between; margin-top: 6px; }
.btn.wide { width: 100%; }

.small-links { display: flex; justify-content: space-between; margin-top: 8px; font-size: 12px; }
.small-links a { color: #1d4ed8; text-decoration: none; }
.small-links a:hover { text-decoration: underline; }

.hp { position: absolute !important; left: -10000px !important; width: 1px; height: 1px; overflow: hidden; }
</style>

<div class="auth-wrapper">
  <form method="post" class="card auth-card" action="/login.php<?= $next ? ('?next=' . urlencode($next)) : ''; ?>" novalidate>
    <h1>Punch List Login</h1>
    <p class="auth-sub">Sign in to continue.</p>

    <?php if (!empty($error)): ?>
      <div class="flash flash-error" role="alert"><?= e($error); ?></div>
    <?php elseif (!empty($_GET['msg'])): ?>
      <div class="flash"><?= e((string)$_GET['msg']); ?></div>
    <?php elseif (!empty($cooldownActive) && $cooldownActive): ?>
      <div class="flash flash-warning" role="alert">Too many failed attempts. Try again soon.</div>
    <?php endif; ?>

    <div class="form-row">
      <label for="email">Email</label>
      <input
        id="email"
        class="input"
        type="email"
        name="email"
        required
        autocomplete="username"
        autofocus
        value="<?= e($prefillEmail ?? ''); ?>">
    </div>

    <div class="form-row">
      <label for="password">Password</label>
      <div class="pw-wrap">
        <input
          id="password"
          class="input"
          type="password"
          name="password"
          required
          autocomplete="current-password">
        <button class="pw-toggle" type="button" aria-label="Show password" title="Show password" id="pwToggle">👁</button>
      </div>
    </div>

    <div class="hp" aria-hidden="true">
      <label for="company">Company</label>
      <input id="company" type="text" name="company" tabindex="-1" autocomplete="off">
    </div>

    <input type="hidden" name="<?= e(CSRF_TOKEN_NAME); ?>" value="<?= e(csrf_token()); ?>">
    <?php if (!empty($next)): ?>
      <input type="hidden" name="next" value="<?= e($next); ?>">
    <?php endif; ?>

    <div class="actions">
      <button type="submit" class="btn primary wide">Login</button>
    </div>

    <div class="small-links">
      <span></span>
      <span class="muted">Need help? Contact your admin.</span>
    </div>
  </form>
</div>

<script>
(function(){
  const t = document.getElementById('pwToggle');
  const p = document.getElementById('password');
  if(!t || !p) return;
  t.addEventListener('click', () => {
    const type = p.getAttribute('type') === 'password' ? 'text' : 'password';
    p.setAttribute('type', type);
    t.textContent = type === 'password' ? '👁' : '🙈';
  });
})();
</script>
