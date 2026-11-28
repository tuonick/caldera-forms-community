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
    $page   = isset($_GET['cfpage']) ? max(1, intval($_GET['cfpage'])) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only pagination parameter, cast to int.
    $offset = ($page - 1) * $per_page;

    global $wpdb;
    $entries_table = $this->table_name('cf_form_entries');
    $values_table  = $this->table_name('cf_form_entry_values');

    // PHP84-FIX : bloc « date de l'entrée » retiré ici (copié par erreur depuis ajax_get_entry() : $entry_id indéfini,
    // 2 requêtes SQL inutiles à chaque affichage). La date reste affichée dans la fenêtre de détail.

    // Total for pagination (table names are internal: $wpdb->prefix + constant suffix, passed as %i identifiers)
    // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Caldera Forms custom tables, no WP API; entries must be live.
    $total = (int) $wpdb->get_var(
      $wpdb->prepare(
        "SELECT COUNT(*) FROM %i e
         WHERE e.form_id = %s AND (e.status IS NULL OR e.status <> 'trash')",
        $entries_table,
        $form_id
      )
    );

    // Pivot values by slug (two literal queries: the ORDER BY direction cannot be a placeholder)
    $rows = ($order === 'ASC')
      ? $wpdb->get_results($wpdb->prepare(
        "SELECT
        e.id AS entry_id,
        MAX(CASE WHEN v.slug='first_name' THEN v.value END) AS first_name,
        MAX(CASE WHEN v.slug='last_name'  THEN v.value END) AS last_name,
        MAX(CASE WHEN v.slug='dpart'      THEN v.value END) AS dpart,
        MAX(CASE WHEN v.slug='arme'       THEN v.value END) AS arme,
        MAX(CASE WHEN v.slug='discipline' THEN v.value END) AS discipline
      FROM %i e
      LEFT JOIN %i v ON v.entry_id = e.id
      WHERE e.form_id = %s
        AND (e.status IS NULL OR e.status <> 'trash')
      GROUP BY e.id
      ORDER BY e.id ASC
      LIMIT %d OFFSET %d",
        $entries_table, $values_table, $form_id, $per_page, $offset
      ), ARRAY_A)
      : $wpdb->get_results($wpdb->prepare(
        "SELECT
        e.id AS entry_id,
        MAX(CASE WHEN v.slug='first_name' THEN v.value END) AS first_name,
        MAX(CASE WHEN v.slug='last_name'  THEN v.value END) AS last_name,
        MAX(CASE WHEN v.slug='dpart'      THEN v.value END) AS dpart,
        MAX(CASE WHEN v.slug='arme'       THEN v.value END) AS arme,
        MAX(CASE WHEN v.slug='discipline' THEN v.value END) AS discipline
      FROM %i e
      LEFT JOIN %i v ON v.entry_id = e.id
      WHERE e.form_id = %s
        AND (e.status IS NULL OR e.status <> 'trash')
      GROUP BY e.id
      ORDER BY e.id DESC
      LIMIT %d OFFSET %d",
        $entries_table, $values_table, $form_id, $per_page, $offset
      ), ARRAY_A);
    // phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

    // Inline CSS + JS (enqueue safe "virtual" handles)
    $nonce = wp_create_nonce(self::NONCE_PREFIX . $form_id); // lié au formulaire affiché
    $this->enqueue_inline_assets($form_id, $nonce);

    ob_start();
    ?>
    <div class="cfet-wrap entry-content" data-form-id="<?php echo esc_attr($form_id); ?>" data-nonce="<?php echo esc_attr($nonce); ?>">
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

      <?php echo wp_kses_post($this->render_pagination($total, $per_page, $page)); ?>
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

  private function enqueue_inline_assets($form_id, $nonce) {
    $ajax_url = admin_url('admin-ajax.php');

    wp_register_style('cfet-inline-style', CFCORE_URL . 'assets/css/cf-entries-shortcode.css', [], CFCORE_VER);
    wp_enqueue_style('cfet-inline-style');

    wp_register_script('cfet-inline-script', CFCORE_URL . 'assets/js/cf-entries-shortcode.js', [], CFCORE_VER, true);
    wp_enqueue_script('cfet-inline-script');
    wp_add_inline_script(
      'cfet-inline-script',
      'window.cfetConfig = ' . wp_json_encode([
        'ajaxUrl' => $ajax_url,
        'nonce'   => $nonce,
        'formId'  => $form_id,
      ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';',
      'before'
    );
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
    // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Caldera Forms custom tables, no WP API; entries must be live.
    $cols = $wpdb->get_col($wpdb->prepare('SHOW COLUMNS FROM %i', $entries_table), 0);
    $date_col = '';
    if (is_array($cols)) {
      if (in_array('datestamp', $cols, true)) {
        $date_col = 'datestamp';
      } elseif (in_array('created_at', $cols, true)) {
        $date_col = 'created_at';
      }
    }
    if ($date_col) {
      $raw = $wpdb->get_var($wpdb->prepare('SELECT %i FROM %i WHERE id = %d', $date_col, $entries_table, $entry_id));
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
      "SELECT COUNT(*) FROM %i
       WHERE id = %d AND form_id = %s AND (status IS NULL OR status <> 'trash')",
      $entries_table, $entry_id, $form_id
    ));
    if ((int)$ok !== 1) {
      wp_send_json_error(['message' => 'Entrée introuvable'], 404);
    }

    $values = $wpdb->get_results($wpdb->prepare(
      "SELECT slug, value FROM %i WHERE entry_id = %d ORDER BY id ASC",
      $values_table, $entry_id
    ), ARRAY_A);
    // phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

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
          $val = print_r($un, true); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_print_r -- Return mode: formats a stored array for display, nothing is logged.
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
