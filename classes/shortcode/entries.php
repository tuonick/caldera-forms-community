<?php
/**
 * Shortcode [cf_entries form_id="..."] : tableau public allégé des entrées d'un formulaire (quelques champs choisis,
 * sans les colonnes techniques de la liste d'admin : date de soumission, numéro d'entrée...) + fenêtre de détail.
 *
 * Écrit pour ce fork ; d'abord utilisé comme extension de site « Caldera Entries Shortcode (table + modal) » 1.0.6.
 * Mêmes shortcode et action AJAX : les pages existantes ne changent pas.
 * Différences avec cette extension :
 *  - le jeton (nonce) est lié au formulaire affiché : la fenêtre de détail ne peut plus lire les entrées
 *    d'un autre formulaire (avant, n'importe quel form_id était accepté, y compris pour les visiteurs anonymes) ;
 *  - unserialize() sans objets (allowed_classes => false).
 * Chargé par caldera-core.php ; ne s'active pas si l'ancienne extension est encore active.
 */

if (!defined('ABSPATH')) { exit; }

class Caldera_Forms_Shortcode_Entries {

  const NONCE_PREFIX = 'cf_entries_nonce_';

  const SHORTCODE = 'cf_entries';
  const AJAX_ACTION = 'cf_entries_get_entry';

  public function __construct() {
    add_shortcode(self::SHORTCODE, [$this, 'render_shortcode']);
    add_action('wp_ajax_' . self::AJAX_ACTION, [$this, 'ajax_get_entry']);
    add_action('wp_ajax_nopriv_' . self::AJAX_ACTION, [$this, 'ajax_get_entry']); // if the page is public
  }

  private function table_name($suffix) {
    global $wpdb;
    return $wpdb->prefix . $suffix;
  }

  public function render_shortcode($atts) {
    if (!class_exists('Caldera_Forms')) {
      return '<div style="padding:10px;border:1px solid #ccc;border-radius:8px;">Caldera Forms n\'est pas actif.</div>';
    }

    $atts = shortcode_atts([
      'form_id'   => '',
      'per_page'  => 50,
      'order'     => 'DESC',
    ], $atts, self::SHORTCODE);

    $form_id = sanitize_text_field($atts['form_id']);
    if (empty($form_id)) {
      return '<div style="padding:10px;border:1px solid #ccc;border-radius:8px;">Shortcode : ajoute <code>form_id</code> (ex : <code>[cf_entries form_id="..."]</code>).</div>';
    }

    $per_page = max(1, min(200, intval($atts['per_page'])));
    $order    = strtoupper($atts['order']) === 'ASC' ? 'ASC' : 'DESC';

    // Simple pagination via ?cfpage=2
    $page   = isset($_GET['cfpage']) ? max(1, intval($_GET['cfpage'])) : 1;
    $offset = ($page - 1) * $per_page;

    global $wpdb;
    $entries_table = $this->table_name('cf_form_entries');
    $values_table  = $this->table_name('cf_form_entry_values');

    // PHP84-FIX : bloc « date de l'entrée » retiré ici (copié par erreur depuis ajax_get_entry() : $entry_id indéfini,
    // 2 requêtes SQL inutiles à chaque affichage). La date reste affichée dans la fenêtre de détail.

    // Total for pagination
    $total = (int) $wpdb->get_var(
      $wpdb->prepare(
        "SELECT COUNT(*) FROM {$entries_table} e
         WHERE e.form_id = %s AND (e.status IS NULL OR e.status <> 'trash')",
        $form_id
      )
    );

    // Pivot values by slug
    $sql = "
      SELECT
        e.id AS entry_id,
        MAX(CASE WHEN v.slug='first_name' THEN v.value END) AS first_name,
        MAX(CASE WHEN v.slug='last_name'  THEN v.value END) AS last_name,
        MAX(CASE WHEN v.slug='dpart'      THEN v.value END) AS dpart,
        MAX(CASE WHEN v.slug='arme'       THEN v.value END) AS arme,
        MAX(CASE WHEN v.slug='discipline' THEN v.value END) AS discipline
      FROM {$entries_table} e
      LEFT JOIN {$values_table} v ON v.entry_id = e.id
      WHERE e.form_id = %s
        AND (e.status IS NULL OR e.status <> 'trash')
      GROUP BY e.id
      ORDER BY e.id {$order}
      LIMIT %d OFFSET %d
    ";
    $rows = $wpdb->get_results($wpdb->prepare($sql, $form_id, $per_page, $offset), ARRAY_A);

    // Inline CSS + JS (enqueue safe "virtual" handles)
    $nonce = wp_create_nonce(self::NONCE_PREFIX . $form_id); // lié au formulaire affiché
    $this->enqueue_inline_assets($form_id, $nonce);

    ob_start();
    ?>
    <div class="cfet-wrap entry-content" data-form-id="<?php echo esc_attr($form_id); ?>">
      <div class="cfet-table-scroll"><table class="cfet-table" id="cfet-table">
        <thead>
          <tr>
            <th>Prénom</th>
            <th>Nom</th>
            <th>Départ</th>
            <th>Arme</th>
            <th>Discipline</th>
            <th style="width:110px;">&nbsp;</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)) : ?>
            <tr><td colspan="6" class="cfet-empty">Aucune entrée.</td></tr>
          <?php else : ?>
            <?php foreach ($rows as $r) : ?>
              <tr>
                <td data-heading="Prénom"><?php echo esc_html((string) ($r['first_name'] ?? '')); ?></td>
                <td data-heading="Nom"><?php echo esc_html((string) ($r['last_name']  ?? '')); ?></td>
                <td data-heading="Départ"><?php echo esc_html((string) ($r['dpart']      ?? '')); ?></td>
                <td data-heading="Arme"><?php echo esc_html((string) ($r['arme']       ?? '')); ?></td>
                <td data-heading="Discipline"><?php echo esc_html((string) ($r['discipline'] ?? '')); ?></td>
                <td class="cfet-actions" data-heading="Détails">
                  <button type="button" class="cfet-btn" data-entry-id="<?php echo esc_attr($r['entry_id']); ?>">
                    Voir
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table></div>

      <?php echo $this->render_pagination($total, $per_page, $page); ?>
    </div>

    <!-- Modal -->
    <div class="cfet-modal" id="cfet-modal" aria-hidden="true">
      <div class="cfet-modal__backdrop" data-cfet-close></div>
      <div class="cfet-modal__panel" role="dialog" aria-modal="true" aria-labelledby="cfet-modal-title">
        <div class="cfet-modal__head">
          <div class="cfet-modal__title" id="cfet-modal-title">Détails de l’entrée</div>
          <button type="button" class="cfet-modal__close" aria-label="Fermer" data-cfet-close>✕</button>
        </div>
        <div class="cfet-modal__body">
          <div class="cfet-loading" id="cfet-loading">Chargement…</div>
          <div class="cfet-modal__content" id="cfet-modal-content" style="display:none;"></div>
        </div>
      </div>
    </div>
    <?php
    return ob_get_clean();
  }

  private function render_pagination($total, $per_page, $page) {
    if ($total <= $per_page) return '';
    $pages = (int) ceil($total / $per_page);

    $base_url = remove_query_arg('cfpage');
    $out = '<div class="cfet-pagination">';
    for ($p = 1; $p <= $pages; $p++) {
      $url = add_query_arg('cfpage', $p, $base_url);
      $cls = ($p === (int)$page) ? 'cfet-page cfet-page--active' : 'cfet-page';
      $out .= '<a class="'.esc_attr($cls).'" href="'.esc_url($url).'">'.intval($p).'</a>';
    }
    $out .= '</div>';
    return $out;
  }

  private function js_str($s) {
    return wp_json_encode((string)$s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  }

  private function enqueue_inline_assets($form_id, $nonce) {
    $ajax_url = admin_url('admin-ajax.php');

    $css = <<<CSS
.cfet-wrap{margin:14px 0;}
.cfet-wrap table{max-width:100%;}
.cfet-table-scroll{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;}
.cfet-table{min-width:720px;} /* assures horizontal scroll instead of cramped columns */
@media (max-width: 768px){
  /* Neutralize "stacked table" CSS from themes for THIS table only */
  .cfet-wrap table,
  .cfet-wrap thead,
  .cfet-wrap tbody,
  .cfet-wrap tr,
  .cfet-wrap th,
  .cfet-wrap td{display:revert !important;}
  .cfet-table{width:max-content;min-width:720px;}
}

.cfet-table{width:100%;border-collapse:collapse;border:1px solid rgba(0,0,0,.12);border-radius:10px;overflow:hidden;}
.cfet-table th,.cfet-table td{padding:10px 12px;border-bottom:1px solid rgba(0,0,0,.08);text-align:left;vertical-align:top;}
.cfet-table thead th{background:rgba(0,0,0,.03);font-weight:700;}
.cfet-table tbody tr:hover{background:rgba(0,0,0,.02);}
.cfet-empty{text-align:center;color:#666;padding:18px!important;}
.cfet-actions{text-align:right;}
.cfet-btn{padding:8px 12px;border:1px solid rgba(0,0,0,.18);background:#fff;border-radius:10px;cursor:pointer;font-weight:700;}
.cfet-btn:hover{transform:translateY(-1px);}
.cfet-pagination{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;}
.cfet-page{display:inline-block;padding:6px 10px;border:1px solid rgba(0,0,0,.18);border-radius:10px;text-decoration:none;}
.cfet-page--active{font-weight:800;pointer-events:none;opacity:.75;}

.cfet-modal{position:fixed;inset:0;display:none;z-index:99999;}
.cfet-modal[aria-hidden="false"]{display:block;}
.cfet-modal__backdrop{position:absolute;inset:0;background:rgba(0,0,0,.55);}
.cfet-modal__panel{position:relative;max-width:820px;margin:6vh auto;background:#fff;border-radius:16px;box-shadow:0 12px 40px rgba(0,0,0,.25);overflow:hidden;}
.cfet-modal__head{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid rgba(0,0,0,.08);}
.cfet-modal__title{font-weight:800;}
.cfet-modal__close{border:0;background:transparent;font-size:18px;cursor:pointer;line-height:1;}
.cfet-modal__body{padding:14px 16px;max-height:70vh;overflow:auto;}
.cfet-loading{color:#666;}
.cfet-kv{display:grid;grid-template-columns:240px 1fr;gap:10px;padding:10px 0;border-bottom:1px dashed rgba(0,0,0,.12);}
.cfet-kv:last-child{border-bottom:0;}
.cfet-k{font-weight:800;word-break:break-word;}
.cfet-v{word-break:break-word;white-space:pre-wrap;}
@media(max-width:720px){.cfet-kv{grid-template-columns:1fr;gap:6px;}}
CSS;

    $js = <<<JS
(function(){
  const ajaxUrl = {$this->js_str($ajax_url)};
  const nonce   = {$this->js_str($nonce)};
  const formId  = {$this->js_str($form_id)};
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
      body.set('nonce', nonce);
      body.set('form_id', formId);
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
JS;

    wp_register_style('cfet-inline-style', false);
    wp_enqueue_style('cfet-inline-style');
    wp_add_inline_style('cfet-inline-style', $css);

    wp_register_script('cfet-inline-script', '', [], false, true);
    wp_enqueue_script('cfet-inline-script');
    wp_add_inline_script('cfet-inline-script', $js);
  }

  public function ajax_get_entry() {
    $form_id  = isset($_POST['form_id']) ? sanitize_text_field(wp_unslash($_POST['form_id'])) : '';
    $entry_id = isset($_POST['entry_id']) ? intval($_POST['entry_id']) : 0;

    if (!$form_id || !$entry_id) {
      wp_send_json_error(['message' => 'Paramètres manquants'], 400);
    }

    // Jeton propre au formulaire affiché par le shortcode : impossible de lire un autre formulaire.
    if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), self::NONCE_PREFIX . $form_id)) {
      wp_send_json_error(['message' => 'Session expirée : rechargez la page.'], 403);
    }

    // Build slug -> label map from form definition when available
    $labels_by_slug = [];

    $form = Caldera_Forms::get_form($form_id);
    if (is_array($form) && !empty($form['fields']) && is_array($form['fields'])) {
      foreach ($form['fields'] as $field) {
        if (!empty($field['slug'])) {
          $labels_by_slug[$field['slug']] = !empty($field['label']) ? $field['label'] : $field['slug'];
        }
      }
    }

    // Label overrides (after form parsing)
    $labels_by_slug['nom_concours'] = 'Concours';

    global $wpdb;
    $entries_table = $this->table_name('cf_form_entries');
    $values_table  = $this->table_name('cf_form_entry_values');

    // Fetch submission date (depends on Caldera table columns)
    $entry_date_str = '';
    $cols = $wpdb->get_col("SHOW COLUMNS FROM {$entries_table}", 0);
    $date_col = '';
    if (is_array($cols)) {
      if (in_array('datestamp', $cols, true)) {
        $date_col = 'datestamp';
      } elseif (in_array('created_at', $cols, true)) {
        $date_col = 'created_at';
      }
    }
    if ($date_col) {
      $raw = $wpdb->get_var($wpdb->prepare("SELECT {$date_col} FROM {$entries_table} WHERE id = %d", $entry_id));
      if ($raw !== null && $raw !== '') {
        if ($date_col === 'datestamp') {
          $ts = is_numeric($raw) ? (int)$raw : strtotime((string)$raw);
        } else {
          $ts = strtotime((string)$raw);
        }
        if ($ts) {
          $entry_date_str = date_i18n(get_option('date_format') . ' ' . get_option('time_format'), $ts);
        }
      }
    }

    // Ensure entry belongs to form and is not trash
    $ok = $wpdb->get_var($wpdb->prepare(
      "SELECT COUNT(*) FROM {$entries_table}
       WHERE id = %d AND form_id = %s AND (status IS NULL OR status <> 'trash')",
      $entry_id, $form_id
    ));
    if ((int)$ok !== 1) {
      wp_send_json_error(['message' => 'Entrée introuvable'], 404);
    }

    $values = $wpdb->get_results($wpdb->prepare(
      "SELECT slug, value FROM {$values_table} WHERE entry_id = %d ORDER BY id ASC",
      $entry_id
    ), ARRAY_A);

    $items = [];
    // Add submission date first (if available)
    if (!empty($entry_date_str)) {
      $items[] = [
        'slug'  => '__submitted_at',
        'label' => 'Date de soumission',
        'value' => $entry_date_str,
      ];
    }

    foreach ($values as $v) {
      $slug = (string)($v['slug'] ?? '');
      $val  = $v['value'];

      // Skip email field(s)
      $slug_lc = strtolower($slug);
      if ($slug_lc === 'mail' || (strpos($slug_lc, 'email') !== false)) {
        continue;
      }
// Unserialize safely when needed (Caldera can store arrays)
      if (is_string($val) && is_serialized($val)) {
        $un = @unserialize($val, ['allowed_classes' => false]);
        if ($un !== false || $val === 'b:0;') {
          $val = print_r($un, true);
        }
      }

      $items[] = [
        'slug'  => $slug,
        'label' => ($slug === 'nom_concours' ? 'Concours' : ($labels_by_slug[$slug] ?? $slug)),
        'value' => is_string($val) ? $val : (string)$val,
      ];
    }

    wp_send_json_success(['items' => $items]);
  }
}
