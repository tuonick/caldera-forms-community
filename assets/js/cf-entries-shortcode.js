var cfetConfig = window.cfetConfig || {};
(function(){
  const ajaxUrl = cfetConfig.ajaxUrl;
  const nonce   = cfetConfig.nonce;
  const formId  = cfetConfig.formId;
  const modal   = document.getElementById('cfet-modal');
  const content = document.getElementById('cfet-modal-content');
  const loading = document.getElementById('cfet-loading');
  if(!modal) return;

  function openModal(){
    modal.setAttribute('aria-hidden','false');
    document.documentElement.style.overflow = 'hidden';
  }
  function closeModal(){
    modal.setAttribute('aria-hidden','true');
    document.documentElement.style.overflow = '';
    content.style.display = 'none';
    content.innerHTML = '';
    loading.style.display = 'block';
    loading.textContent = 'Chargement…';
  }

  modal.addEventListener('click', function(e){
    if(e.target && e.target.hasAttribute('data-cfet-close')) closeModal();
  });
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false') closeModal();
  });

  document.addEventListener('click', async function(e){
    const btn = e.target && e.target.closest ? e.target.closest('.cfet-btn') : null;
    if(!btn) return;

    const entryId = btn.getAttribute('data-entry-id');
    if(!entryId) return;

    openModal();
    loading.style.display = 'block';
    content.style.display = 'none';
    content.innerHTML = '';

    try{
      const body = new URLSearchParams();
      body.set('action', 'cf_entries_get_entry');
      // Plusieurs shortcodes par page : form_id et nonce (lié au formulaire) lus sur le conteneur cliqué.
      const wrap = btn.closest('.cfet-wrap');
      body.set('nonce', (wrap && wrap.getAttribute('data-nonce')) || nonce);
      body.set('form_id', (wrap && wrap.getAttribute('data-form-id')) || formId);
      body.set('entry_id', entryId);

      const res = await fetch(ajaxUrl, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'},
        body: body.toString()
      });

      const json = await res.json();
      if(!json || !json.success) {
        const msg = (json && json.data && json.data.message) ? json.data.message : 'Erreur';
        throw new Error(msg);
      }

      const items = json.data.items || [];
      content.innerHTML = items.map(() => (
        '<div class="cfet-kv"><div class="cfet-k"></div><div class="cfet-v"></div></div>'
      )).join('');

      // Safe injection to avoid XSS
      const rows = content.querySelectorAll('.cfet-kv');
      rows.forEach((row, idx) => {
        const it = items[idx] || {};
        row.querySelector('.cfet-k').textContent = (it.label || it.slug || '');
        row.querySelector('.cfet-v').textContent = (it.value ?? '');
      });

      loading.style.display = 'none';
      content.style.display = 'block';
    }catch(err){
      loading.textContent = 'Impossible de charger les détails : ' + (err && err.message ? err.message : err);
    }
  });
})();
