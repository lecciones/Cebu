<?php
require_once __DIR__ . '/auth.php';
$navUser = current_user();
// Load only the private configuration so the Google Web Client ID can be used
// without opening a database connection on every page view.
$privateConfig = dirname(__DIR__) . '/private-config.php';
if (is_file($privateConfig)) require_once $privateConfig;
?>
<?php if ($navUser): ?>
<div class="account-nav">
  <button class="account-avatar" id="accountAvatar" type="button" aria-expanded="false" aria-label="Open account menu">
    <span><?= e(mb_strtoupper(mb_substr($navUser['full_name'] ?: $navUser['username'],0,1))) ?></span>
  </button>
  <div class="account-dropdown" id="accountDropdown" hidden>
    <div class="account-dropdown-head"><strong><?= e($navUser['full_name']) ?></strong><small><?= e($navUser['email']) ?></small></div>
    <a href="/Cebu/pages/account/saves.php">♡ Your saves</a>
    <a href="/Cebu/pages/profile.php">♙ Profile</a>
    <a href="/Cebu/pages/account/bookings.php">▣ Bookings</a>
    <a href="/Cebu/pages/account/messages.php">✉ Messages</a>
    <a href="/Cebu/pages/account/account-info.php">⚙ Account info</a>
    <a class="account-signout" href="/Cebu/pages/logout.php">↪ Sign out</a>
  </div>
</div>
<script>
(()=>{const b=document.getElementById('accountAvatar'),m=document.getElementById('accountDropdown');if(!b||!m)return;
b.addEventListener('click',()=>{m.hidden=!m.hidden;b.setAttribute('aria-expanded',String(!m.hidden));});
document.addEventListener('click',e=>{if(!e.target.closest('.account-nav')){m.hidden=true;b.setAttribute('aria-expanded','false');}});
})();
</script>
<?php else: ?>
<button class="header-cta stn-open-signin" type="button" data-open-signin>Sign In <span aria-hidden="true">↗</span></button>
<div class="stn-auth-backdrop" id="stnAuthModal" aria-hidden="true">
  <section class="stn-auth-dialog" role="dialog" aria-modal="true" aria-labelledby="stnAuthTitle">
    <button class="stn-auth-close" type="button" aria-label="Close sign in" data-close-signin>×</button>
    <div class="stn-auth-brand" aria-hidden="true">✦</div>
    <h2 id="stnAuthTitle">Sign in to unlock the<br>best of Cebu.</h2>
    <div class="stn-auth-google-wrap">
      <?php if (defined('GOOGLE_CLIENT_ID') && GOOGLE_CLIENT_ID !== ''): ?>
        <div id="stnGoogleButton" class="stn-google-button"></div>
      <?php else: ?>
        <button class="stn-auth-option" type="button" disabled>Continue with Google</button>
        <p class="stn-auth-note">Google Sign-In is not configured yet.</p>
      <?php endif; ?>
    </div>
    <button class="stn-auth-option stn-email-choice" type="button" id="stnShowEmail">
      <span class="stn-auth-option-icon" aria-hidden="true">✉</span>Continue with email
    </button>
    <form class="stn-auth-email-form" id="stnEmailLoginForm" hidden>
      <?= csrf_field() ?>
      <label for="stnLoginIdentity">Email</label>
      <input id="stnLoginIdentity" name="identity" type="email" autocomplete="email" required placeholder="Enter your email address">
      <label for="stnLoginPassword">Password</label>
      <input id="stnLoginPassword" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password">
      <button class="stn-auth-submit" type="submit">Sign In</button>
    </form>
    <div class="stn-auth-message" id="stnAuthMessage" role="alert" hidden></div>
    <p class="stn-auth-legal">By continuing, you agree to our Terms of Use and acknowledge our Privacy Policy.</p>
  </section>
</div>
<script>
(()=>{
 const modal=document.getElementById('stnAuthModal'); if(!modal)return;
 // Keep the fixed overlay directly under body so header transforms/stacking contexts
 // cannot pin it to the top of the header or clip it.
 document.body.appendChild(modal);
 const openers=document.querySelectorAll('[data-open-signin]'),closers=modal.querySelectorAll('[data-close-signin]');
 const emailChoice=document.getElementById('stnShowEmail'),form=document.getElementById('stnEmailLoginForm'),msg=document.getElementById('stnAuthMessage');
 const open=()=>{modal.classList.add('is-open');modal.setAttribute('aria-hidden','false');document.body.classList.add('stn-auth-lock');};
 const close=()=>{modal.classList.remove('is-open');modal.setAttribute('aria-hidden','true');document.body.classList.remove('stn-auth-lock');};
 openers.forEach(b=>b.addEventListener('click',open)); closers.forEach(b=>b.addEventListener('click',close));
 modal.addEventListener('click',e=>{if(e.target===modal)close();});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&modal.classList.contains('is-open'))close();});
 emailChoice?.addEventListener('click',()=>{form.hidden=false;emailChoice.hidden=true;document.getElementById('stnLoginIdentity').focus();});
 form?.addEventListener('submit',async e=>{
   e.preventDefault(); msg.hidden=false;msg.className='stn-auth-message';msg.textContent='Signing you in…';
   try{const response=await fetch('/Cebu/pages/login-modal.php',{method:'POST',body:new FormData(form),credentials:'same-origin',headers:{'X-Requested-With':'XMLHttpRequest'}});const data=await response.json();
     if(data.success){msg.textContent='Signed in successfully. Reloading…';window.location.href=data.redirect||window.location.href;}
     else{msg.classList.add('is-error');msg.textContent=data.message||'Unable to sign in. Please try again.';}
   }catch(err){msg.classList.add('is-error');msg.textContent='Connection error. Please try again.';}
 });
 <?php if (defined('GOOGLE_CLIENT_ID') && GOOGLE_CLIENT_ID !== ''): ?>
 const clientId=<?= json_encode(GOOGLE_CLIENT_ID) ?>;
 const loadGoogle=()=>{if(!window.google?.accounts?.id)return false;google.accounts.id.initialize({client_id:clientId,callback:async response=>{
   const token=form.querySelector('[name="csrf_token"]')?.value || <?= json_encode($_SESSION['csrf_token'] ?? '') ?>;
   const body=new URLSearchParams({credential:response.credential,csrf_token:token});
   msg.hidden=false;msg.className='stn-auth-message';msg.textContent='Verifying your Google account…';
   try{const r=await fetch('/Cebu/pages/google-login.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body,credentials:'same-origin'});const d=await r.json();if(d.success){window.location.href=d.redirect||window.location.href;}else{msg.classList.add('is-error');msg.textContent=d.message||'Google sign-in failed.';}}catch(e){msg.classList.add('is-error');msg.textContent='Unable to connect to Google sign-in.';}
 }});google.accounts.id.renderButton(document.getElementById('stnGoogleButton'),{theme:'outline',size:'large',text:'continue_with',shape:'pill',width:360});return true;};
 const googleScript=document.createElement('script');googleScript.src='https://accounts.google.com/gsi/client';googleScript.async=true;googleScript.defer=true;googleScript.onload=loadGoogle;document.head.appendChild(googleScript);
 <?php endif; ?>
 if(new URLSearchParams(location.search).has('signin')){open();history.replaceState({},'',location.pathname+location.hash);}
})();
</script>
<?php endif; ?>
