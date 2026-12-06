document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.destination-save-btn');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  buttons.forEach(button => button.addEventListener('click', async event => {
    event.preventDefault(); event.stopPropagation();
    if (button.disabled) return;
    button.disabled = true;
    const body = new URLSearchParams({destination_id: button.dataset.destinationId});
    try {
      const response = await fetch('/Cebu/pages/account/toggle-save.php', {method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded','X-CSRF-Token':csrf},body,credentials:'same-origin'});
      const data = await response.json();
      if (response.status === 401 && data.login_url) { window.location.href = data.login_url; return; }
      if (!response.ok || !data.ok) throw new Error(data.message || 'Unable to update saved destination.');
      button.dataset.saved = data.saved ? '1' : '0';
      button.classList.toggle('is-saved', data.saved);
      button.setAttribute('aria-pressed', data.saved ? 'true' : 'false');
      button.setAttribute('aria-label', data.saved ? 'Remove from your saves' : 'Save to your saves');
      button.title = data.saved ? 'Remove from your saves' : 'Save destination';
      button.querySelector('span').textContent = data.saved ? '♥' : '♡';
      if (window.showToast) window.showToast(data.message); else alert(data.message);
    } catch (error) { alert(error.message); }
    finally { button.disabled = false; }
  }));
});
