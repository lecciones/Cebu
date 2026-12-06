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
(()=>{
  const b=document.getElementById('accountAvatar'),m=document.getElementById('accountDropdown');
  if(!b||!m)return;
  b.addEventListener('click',()=>{m.hidden=!m.hidden;b.setAttribute('aria-expanded',String(!m.hidden));});
  document.addEventListener('click',e=>{if(!e.target.closest('.account-nav')){m.hidden=true;b.setAttribute('aria-expanded','false');}});
})();
</script>
<?php else: ?>
<button class="header-cta stn-open-signin" type="button" data-open-signin>Sign In <span aria-hidden="true">↗</span></button>
<div class="stn-auth-backdrop" id="stnAuthModal" aria-hidden="true">
  <section class="stn-auth-dialog" role="dialog" aria-modal="true" aria-labelledby="stnAuthTitle">
    <button class="stn-auth-close" type="button" aria-label="Close sign in" data-close-signin>×</button>
    <button class="stn-auth-back" type="button" id="stnAuthBack" aria-label="Back to sign-in options" hidden><span aria-hidden="true">←</span></button>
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
      <label for="stnLoginIdentity">Email or username</label>
      <input id="stnLoginIdentity" name="identity" type="text" autocomplete="username" required placeholder="Enter your email or username">
      <label for="stnLoginPassword">Password</label>
      <input id="stnLoginPassword" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password">
      <button class="stn-auth-submit" type="submit">Sign In</button>
      <p class="stn-auth-switch">Don't have an account? <button type="button" id="stnShowRegister">Create account</button></p>
    </form>
    <form class="stn-auth-email-form" id="stnRegisterForm" hidden>
      <?= csrf_field() ?>
      <h3 class="stn-auth-form-title">Create your account</h3>
      <label for="stnRegisterName">Full name</label>
      <input id="stnRegisterName" name="full_name" type="text" maxlength="120" autocomplete="name" required placeholder="Enter your full name">
      <label for="stnRegisterUsername">Username</label>
      <input id="stnRegisterUsername" name="username" type="text" minlength="3" maxlength="40" pattern="[A-Za-z0-9_.-]{3,40}" autocomplete="username" required placeholder="Choose a username">
      <label for="stnRegisterEmail">Email address</label>
      <input id="stnRegisterEmail" name="email" type="email" maxlength="190" autocomplete="email" required placeholder="Enter your email address">
      <label for="stnRegisterPassword">Password</label>
      <input id="stnRegisterPassword" name="password" type="password" minlength="8" autocomplete="new-password" required placeholder="At least 8 characters">
      <label for="stnRegisterConfirm">Confirm password</label>
      <input id="stnRegisterConfirm" name="password_confirm" type="password" minlength="8" autocomplete="new-password" required placeholder="Re-enter your password">
      <button class="stn-auth-submit" type="submit">Create Account</button>
      <p class="stn-auth-switch">Already have an account? <button type="button" id="stnBackToLogin">Sign in</button></p>
    </form>
    <div class="stn-auth-message" id="stnAuthMessage" role="alert" hidden></div>
    <p class="stn-auth-legal">By continuing, you agree to our Terms of Use and acknowledge our Privacy Policy.</p>
  </section>
</div>
<script>
(()=>{
 const modal=document.getElementById('stnAuthModal'); if(!modal)return;
 document.body.appendChild(modal);
 const openers=document.querySelectorAll('[data-open-signin]'),closers=modal.querySelectorAll('[data-close-signin]');
 const emailChoice=document.getElementById('stnShowEmail'),form=document.getElementById('stnEmailLoginForm');
 const registerForm=document.getElementById('stnRegisterForm'),msg=document.getElementById('stnAuthMessage');
 const googleWrap=modal.querySelector('.stn-auth-google-wrap'),title=document.getElementById('stnAuthTitle');
 const showMessage=(message,isError=false)=>{msg.hidden=false;msg.className='stn-auth-message'+(isError?' is-error':'');msg.textContent=message;};
 const clearMessage=()=>{msg.hidden=true;msg.textContent='';msg.className='stn-auth-message';};
 const backButton=document.getElementById('stnAuthBack');
 const showMain=()=>{form.hidden=true;registerForm.hidden=true;emailChoice.hidden=false;if(googleWrap)googleWrap.hidden=false;title.innerHTML='Sign in to unlock the<br>best of Cebu.';if(backButton)backButton.hidden=true;clearMessage();};
 const showLogin=()=>{form.hidden=false;registerForm.hidden=true;emailChoice.hidden=true;if(googleWrap)googleWrap.hidden=true;title.textContent='Welcome back.';if(backButton)backButton.hidden=false;clearMessage();};
 const showRegister=()=>{form.hidden=true;registerForm.hidden=false;emailChoice.hidden=true;if(googleWrap)googleWrap.hidden=true;title.textContent='Create your account';if(backButton)backButton.hidden=false;clearMessage();document.getElementById('stnRegisterName').focus();};
 const open=()=>{modal.classList.add('is-open');modal.setAttribute('aria-hidden','false');document.body.classList.add('stn-auth-lock');};
 const close=()=>{modal.classList.remove('is-open');modal.setAttribute('aria-hidden','true');document.body.classList.remove('stn-auth-lock');};
 openers.forEach(b=>b.addEventListener('click',open)); closers.forEach(b=>b.addEventListener('click',close));
 modal.addEventListener('click',e=>{if(e.target===modal)close();});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&modal.classList.contains('is-open'))close();});
 emailChoice?.addEventListener('click',()=>{showLogin();document.getElementById('stnLoginIdentity').focus();});
 backButton?.addEventListener('click',showMain);
 document.getElementById('stnShowRegister')?.addEventListener('click',showRegister);
 document.getElementById('stnBackToLogin')?.addEventListener('click',()=>{showLogin();document.getElementById('stnLoginIdentity').focus();});
 form?.addEventListener('submit',async e=>{
   e.preventDefault(); msg.hidden=false;msg.className='stn-auth-message';msg.textContent='Signing you in…';
   try{const response=await fetch('/Cebu/pages/login-modal.php',{method:'POST',body:new FormData(form),credentials:'same-origin',headers:{'X-Requested-With':'XMLHttpRequest'}});const data=await response.json();
     if(data.success){msg.textContent='Signed in successfully. Reloading…';window.location.href=data.redirect||window.location.href;}
     else{msg.classList.add('is-error');msg.textContent=data.message||'Unable to sign in. Please try again.';}
   }catch(err){msg.classList.add('is-error');msg.textContent='Connection error. Please try again.';}
 });
 registerForm?.addEventListener('submit',async e=>{
   e.preventDefault();
   const password=registerForm.querySelector('[name="password"]').value;
   const confirm=registerForm.querySelector('[name="password_confirm"]').value;
   if(password!==confirm){showMessage('Your passwords do not match.',true);return;}
   showMessage('Creating your account…');
   try{
     const response=await fetch('/Cebu/pages/register-modal.php',{method:'POST',body:new FormData(registerForm),credentials:'same-origin',headers:{'X-Requested-With':'XMLHttpRequest'}});
     const data=await response.json();
     if(data.success){showMessage('Account created. Signing you in…');window.location.href=data.redirect||window.location.href;}
     else{showMessage(data.message||'Unable to create your account. Please try again.',true);}
   }catch(err){showMessage('Connection error. Please try again.',true);}
 });
 <?php if (defined('GOOGLE_CLIENT_ID') && GOOGLE_CLIENT_ID !== ''): ?>
 const clientId=<?= json_encode(GOOGLE_CLIENT_ID) ?>;
 const loadGoogle=()=>{if(!window.google?.accounts?.id)return false;google.accounts.id.initialize({client_id:clientId,callback:async response=>{
   const token=form.querySelector('[name="csrf_token"]')?.value || <?= json_encode($_SESSION['csrf_token'] ?? '') ?>;
   const body=new URLSearchParams({credential:response.credential,csrf_token:token});
   msg.hidden=false;msg.className='stn-auth-message';msg.textContent='Verifying your Google account…';
   try{const r=await fetch('/Cebu/pages/google-login.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body,credentials:'same-origin'});const d=await r.json();if(d.success){window.location.href=d.redirect||window.location.href;}else{msg.classList.add('is-error');msg.textContent=d.message||'Google sign-in failed.';}}catch(e){msg.classList.add('is-error');msg.textContent='Unable to connect to Google sign-in.';}
 }});
 const googleTarget=document.getElementById('stnGoogleButton');
 const renderGoogleButton=()=>{
   if(!googleTarget || !googleWrap)return;
   const availableWidth=Math.max(180,Math.min(400,googleWrap.clientWidth-8));
   googleTarget.innerHTML='';
   google.accounts.id.renderButton(googleTarget,{theme:'outline',size:'large',text:'continue_with',shape:'pill',width:Math.floor(availableWidth)});
 };
 renderGoogleButton();
 if('ResizeObserver' in window){new ResizeObserver(()=>renderGoogleButton()).observe(googleWrap);}
 else{window.addEventListener('resize',renderGoogleButton);}
 return true;};
 const googleScript=document.createElement('script');googleScript.src='https://accounts.google.com/gsi/client';googleScript.async=true;googleScript.defer=true;googleScript.onload=loadGoogle;document.head.appendChild(googleScript);
 <?php endif; ?>
 if(new URLSearchParams(location.search).has('signin')){open();history.replaceState({},'',location.pathname+location.hash);}
})();
</script>
<?php endif; ?>

<!-- 1. Logout Confirmation Modal (Available Globally) -->
<div class="stn-modal-backdrop" id="logoutModal">
    <div class="stn-modal-dialog" style="max-width: 400px; text-align: center;">
        <div class="stn-modal-icon">👋</div>
        <h2>Ready to leave?</h2>
        <p style="color: #657786; margin-bottom: 24px;">Are you sure you want to log out of your account?</p>
        <div style="display: flex; gap: 12px; justify-content: center;">
            <button type="button" class="stn-btn stn-btn-secondary" id="cancelLogout" style="flex: 1;">Cancel</button>
            <a href="/Cebu/pages/logout.php" class="stn-btn" style="flex: 1; background: #b43b36; color: white;">Yes, log out</a>
        </div>
    </div>
</div>

<!-- 2. Your Saves Modal (Available Globally) -->
<div class="stn-modal-backdrop" id="savesModal">
    <div class="stn-modal-dialog" style="max-width: 420px;">
        <div class="stn-modal-icon" style="color: #0077b6;">♥</div>
        <h2>Your Saves</h2>
        <p style="color: #657786; margin-bottom: 24px;">You are about to view your saved destinations. Do you want to continue?</p>
        <div style="display: flex; gap: 12px; justify-content: center;">
            <button type="button" class="stn-btn stn-btn-secondary" id="cancelSaves" style="flex: 1;">Cancel</button>
            <a href="/Cebu/pages/account/saves.php" class="stn-btn" style="flex: 1;">View My Saves</a>
        </div>
    </div>
</div>