<?php
if ( ! defined( 'ABSPATH' ) ) { exit; } // Biztonsági okokból

// =========================================================================
// 1. FÜGGŐSÉGEK ÉS BEÁLLÍTÁSOK
// =========================================================================

// NavWalker osztály betöltése a legördülő menühöz
require_once get_template_directory() . '/inc/class-wp-bootstrap-navwalker.php';

// Ellenőrizzük, hogy az ACF plugin aktív-e, és figyelmeztetünk, ha nem
function riman_check_required_plugins() {
    if ( ! class_exists('ACF') ) {
        echo '<div class="notice notice-error is-dismissible"><p><strong>Riman Beauty Sablon Hiba:</strong> Ez a sablon az <strong>Advanced Custom Fields (ACF)</strong> bővítményt igényli a termékek megjelenítéséhez. Kérjük, <a href="' . esc_url( admin_url( 'plugin-install.php?s=advanced+custom+fields&tab=search&type=term' ) ) . '">telepítsd és aktiváld</a> a bővítményt a weboldal megfelelő működéséhez.</p></div>';
    }
}
add_action('admin_notices', 'riman_check_required_plugins');

// Alapvető sablon beállítások (Theme Support)
function riman_theme_setup() {
    // Ez a sor a legfontosabb a fordításhoz!
    load_theme_textdomain( 'riman-beauty', get_template_directory() . '/languages' );
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    register_nav_menus([
        'primary' => __('Primary Menu', 'riman-beauty'),
        'footer_sitemap' => __('Footer Sitemap', 'riman-beauty') // <-- ÚJ SOR HOZZÁADVA
    ]);
}
add_action('after_setup_theme', 'riman_theme_setup');


// =========================================================================
// 2. ÖSSZES ACF MEZŐCSOPORT REGISZTRÁLÁSA PHP-BÓL
// =========================================================================

function riman_register_acf_field_groups() {
    // Biztonsági ellenőrzés, hogy az ACF aktív-e
    // if( !function_exists('acf_add_local_field_group') ) {
    //     return;
    // }

    // --- Termék Adatok Mezőcsoport ---
    acf_add_local_field_group(array(
        'key' => 'group_riman_termek_adatok',
        'title' => 'Termék Adatok',
        // ... (a termék mezőid itt változatlanul maradnak)
        'fields' => array(
            array(
                'key' => 'field_riman_kiemelt_termek',
                'label' => 'Kiemelt termék',
                'name' => 'kiemelt_termek',
                'type' => 'true_false',
                'instructions' => 'Jelöld be, ha ez a termék megjelenjen a Főoldalon a kiemelt termékek között.',
                'required' => 0,
                'ui' => 1,
                'ui_on_text' => 'Igen',
                'ui_off_text' => 'Nem',
            ),
            array(
                'key' => 'field_riman_alcim',
                'label' => 'Alcím',
                'name' => 'alcim',
                'type' => 'text',
                'instructions' => 'Rövid, figyelemfelkeltő alcím a termék neve alá (pl. "Hidratáló sampon").',
                'required' => 0,
            ),
            array(
                'key' => 'field_riman_meret',
                'label' => 'Méret',
                'name' => 'meret',
                'type' => 'text',
                'instructions' => 'A termék kiszerelése (pl. "50 ml").',
                'required' => 0,
            ),
            array(
                'key' => 'field_riman_leiras',
                'label' => 'Leírás',
                'name' => 'leiras',
                'type' => 'wysiwyg',
                'instructions' => 'Részletes leírás a termékről, ami a felugró ablakban jelenik meg.',
                'required' => 0,
            ),
            array(
                'key' => 'field_riman_elonyok',
                'label' => 'Előnyök',
                'name' => 'elonyok',
                'type' => 'wysiwyg',
                'instructions' => 'A termék legfőbb előnyei, listaként. Minden előnyt egy új sorba írj, és válaszd el őket egy | jellel.',
                'required' => 0,
            ),
            array(
                'key' => 'field_riman_osszetevok',
                'label' => 'Összetevők (INCI)',
                'name' => 'osszetevok',
                'type' => 'wysiwyg',
                'instructions' => 'A termék teljes összetevőlistája (INCI).',
                'required' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'termek',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
    ));

    // --- Főoldal Szekciók Mezőcsoport ---
    // (Összevontam a kettőt, hogy átláthatóbb legyen)
    acf_add_local_field_group(array(
        'key' => 'group_riman_frontpage_sections',
        'title' => 'Főoldali Szekciók Tartalma',
        'fields' => array(
            // Hero Szekció Fül
            array(
                'key' => 'field_riman_tab_hero',
                'label' => 'Hero Szekció',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            array(
                'key' => 'field_riman_hero_focim',
                'label' => 'Főcím',
                'name' => 'hero_focim',
                'type' => 'text',
                'instructions' => 'A hero szekció nagy, kiemelt címe. Ha üresen hagyod, az alapértelmezett szöveg jelenik meg.',
                'placeholder' => 'Tiszta szépség, a te bőrödre szabva.',
            ),
            array(
                'key' => 'field_riman_hero_alcim',
                'label' => 'Alcím / Leírás',
                'name' => 'hero_alcim',
                'type' => 'textarea',
                'instructions' => 'A főcím alatti bevezető szöveg. Ha üresen hagyod, az alapértelmezett szöveg jelenik meg.',
                'placeholder' => 'Fedezd fel a tudomány és a természet tökéletes harmóniáját prémium kozmetikumainkban.',
                'rows' => 3,
            ),
            array(
                'key' => 'field_riman_hero_gomb_szoveg',
                'label' => 'Gomb Szövege',
                'name' => 'hero_gomb_szoveg',
                'type' => 'text',
                'wrapper' => array('width' => '50'),
                'placeholder' => 'Kínálatunk',
            ),
            array(
                'key' => 'field_riman_hero_gomb_link',
                'label' => 'Gomb Linkje',
                'name' => 'hero_gomb_link',
                'type' => 'url',
                'wrapper' => array('width' => '50'),
                'placeholder' => '#kiemelt-termekek',
            ),
            array(
                'key' => 'field_riman_hero_kep_1',
                'label' => 'Hero Kép 1 (bal)',
                'name' => 'hero_kep_1',
                'type' => 'image',
                'return_format' => 'url',
                'preview_size' => 'thumbnail',
                'wrapper' => array('width' => '33.33'),
            ),
            array(
                'key' => 'field_riman_hero_kep_2',
                'label' => 'Hero Kép 2 (középső)',
                'name' => 'hero_kep_2',
                'type' => 'image',
                'return_format' => 'url',
                'preview_size' => 'thumbnail',
                'wrapper' => array('width' => '33.33'),
            ),
            array(
                'key' => 'field_riman_hero_kep_3',
                'label' => 'Hero Kép 3 (jobb)',
                'name' => 'hero_kep_3',
                'type' => 'image',
                'return_format' => 'url',
                'preview_size' => 'thumbnail',
                'wrapper' => array('width' => '33.33'),
            ),

            // Kiemelt (Parallax) Szekció Fül
            array(
                'key' => 'field_riman_tab_featured',
                'label' => 'Kiemelt Szekció (Parallax)',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            // --- ÚJ MEZŐ HOZZÁADVA ---
            array(
                'key' => 'field_riman_featured_bg_image',
                'label' => 'Háttérkép',
                'name' => 'featured_bg_image',
                'type' => 'image',
                'instructions' => 'Válassz ki egy képet a parallax szekció hátterének. Ha nem választasz, a sablon alapértelmezett képe jelenik meg.',
                'return_format' => 'url',
                'preview_size' => 'medium',
            ),
            // --- EDDIG TART AZ ÚJ MEZŐ ---
            array(
                'key' => 'field_riman_featured_title',
                'label' => 'Főcím',
                'name' => 'featured_title',
                'type' => 'text',
                'instructions' => 'A parallax szekció címe. Ha üresen hagyod, az alapértelmezett szöveg jelenik meg.',
                'placeholder' => 'Radiansome™ 100',
            ),
            array(
                'key' => 'field_riman_featured_description',
                'label' => 'Leírás',
                'name' => 'featured_description',
                'type' => 'textarea',
                'instructions' => 'A parallax szekció leírása. Ha üresen hagyod, az alapértelmezett szöveg jelenik meg.',
                'rows' => 3,
                'placeholder' => 'Tapasztald meg a mikrofluidizált technológia erejét...',
            ),
            array(
                'key' => 'field_riman_featured_button_text',
                'label' => 'Gomb Szövege',
                'name' => 'featured_button_text',
                'type' => 'text',
                'wrapper' => array('width' => '50'),
                'placeholder' => 'Tudj meg többet',
            ),
            array(
                'key' => 'field_riman_featured_button_link',
                'label' => 'Gomb Linkje',
                'name' => 'featured_button_link',
                'type' => 'url',
                'wrapper' => array('width' => '50'),
                'placeholder' => '#',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'menu_order' => 1,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
    ));

    // --- Csomag Adatok Mezőcsoport ---
    acf_add_local_field_group(array(
        'key' => 'group_riman_csomag_adatok',
        'title' => 'Csomag Adatok',
        'fields' => array(
            array(
                'key' => 'field_riman_csomag_alcim',
                'label' => 'Alcím',
                'name' => 'csomag_alcim',
                'type' => 'text',
                'instructions' => 'Rövid leírás a csomag címe alá (pl. "Arcápoló termékek + kollagén maszk").',
            ),
            array(
                'key' => 'field_riman_csomag_ar',
                'label' => 'Ár (opcionális)',
                'name' => 'csomag_ar',
                'type' => 'text',
                'instructions' => 'A csomag ára, pl. "1,370 Eur". Akkor is töltsd ki, ha nem jeleníted meg, későbbi felhasználásra jó lehet.',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_riman_csomag_pontertek',
                'label' => 'Pontérték (opcionális)',
                'name' => 'csomag_pontertek',
                'type' => 'text',
                'instructions' => 'A csomaghoz tartozó pontérték, pl. "1.500 pontérték".',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_riman_csomag_termekek',
                'label' => 'Csomagban szereplő termékek',
                'name' => 'csomag_termekek',
                'type' => 'relationship',
                'instructions' => 'Válaszd ki azokat a termékeket, amelyek a csomag részét képezik. A sorrendet húzással változtathatod.',
                'post_type' => array(
                    0 => 'termek',
                ),
                'filters' => array(
                    0 => 'search',
                ),
                'return_format' => 'object',
            ),
             array(
                'key' => 'field_riman_csomag_ajandek',
                'label' => 'Ajándék',
                'name' => 'csomag_ajandek',
                'type' => 'text',
                'instructions' => 'Ha tartozik ajándék a csomaghoz, itt add meg a leírását (pl. "Ajándék kozmetikai táskával").',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'csomag',
                ),
            ),
        ),
        'menu_order' => 2, // Legyen a Főoldali Szekciók után
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
    ));

    acf_add_local_field_group(array(
    'key' => 'group_riman_kategoria_timeline',
    'title' => 'Kategória Bővítmények',
    'fields' => array(
        array(
            'key' => 'field_riman_timeline_megjelenitese',
            'label' => 'Termék Idővonal (Timeline) megjelenítése',
            'name' => 'timeline_megjelenitese',
            'type' => 'true_false',
            'instructions' => 'Pipáld be, ha ennél a kategóriánál szeretnél egy interaktív, sorrendbe rakott termék-idővonalat megjeleníteni.',
            'message' => 'Idővonal aktív',
            'ui' => 1,
        ),
        // --- ÚJ MEZŐK KEZDETE ---
        array(
            'key' => 'field_riman_timeline_cim',
            'label' => 'Idővonal Főcíme',
            'name' => 'timeline_cim',
            'type' => 'text',
            'instructions' => 'Ez a cím jelenik meg az idővonal felett (pl. "Reggeli Arcápolási Rutin"). Hagyhatod üresen is.',
            'conditional_logic' => array(
                array(
                    array('field' => 'field_riman_timeline_megjelenitese', 'operator' => '==', 'value' => '1'),
                ),
            ),
        ),
        array(
            'key' => 'field_riman_timeline_leiras',
            'label' => 'Idővonal Leírása',
            'name' => 'timeline_leiras',
            'type' => 'wysiwyg',
            'instructions' => 'Egy rövid, formázható leírás a cím alá, ami bemutatja a rutint vagy a termékcsaládot.',
            'tabs' => 'visual',
            'media_upload' => 0,
            'toolbar' => 'basic',
            'conditional_logic' => array(
                array(
                    array('field' => 'field_riman_timeline_megjelenitese', 'operator' => '==', 'value' => '1'),
                ),
            ),
        ),
        array(
            'key' => 'field_riman_timeline_gomb',
            'label' => 'Idővonal Gomb',
            'name' => 'timeline_gomb',
            'type' => 'link',
            'instructions' => 'Opcionális gomb a leírás alatt, ami egy kapcsolódó cikkre vagy oldalra mutathat.',
            'return_format' => 'array',
            'conditional_logic' => array(
                array(
                    array('field' => 'field_riman_timeline_megjelenitese', 'operator' => '==', 'value' => '1'),
                ),
            ),
        ),
        // --- ÚJ MEZŐK VÉGE ---
        array(
            'key' => 'field_riman_timeline_termekek',
            'label' => 'Idővonal Termékei',
            'name' => 'timeline_termekek',
            'type' => 'relationship',
            'instructions' => 'Válaszd ki azokat a termékeket, amik megjelenjenek az idővonalon. A sorrendet húzással (drag & drop) tudod beállítani.',
            'post_type' => array('termek'),
            'filters' => array('search'),
            'return_format' => 'object',
            'conditional_logic' => array(
                array(
                    array('field' => 'field_riman_timeline_megjelenitese', 'operator' => '==', 'value' => '1'),
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param' => 'taxonomy',
                'operator' => '==',
                'value' => 'termekkategoria',
            ),
        ),
    ),
    'menu_order' => 3,
    'position' => 'normal',
    'style' => 'default',
));
}
add_action('acf/init', 'riman_register_acf_field_groups');


// =========================================================================
// 3. ERŐFORRÁSOK BETÖLTÉSE (CSS & JS)
// =========================================================================
function riman_enqueue_assets() {
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Montserrat:wght@300;400;600;700&display=swap', [], null);
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css', [], '5.3.2');
    wp_enqueue_style('riman-main-css', get_template_directory_uri() . '/assets/css/main.css', ['bootstrap-css'], filemtime(get_template_directory() . '/assets/css/main.css'));
    
    wp_enqueue_script('feather-icons', 'https://unpkg.com/feather-icons', [], null, true);
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js', [], '5.3.2', true);
    wp_enqueue_script('riman-custom-js', get_template_directory_uri() . '/assets/js/custom.js', ['bootstrap-js'], filemtime(get_template_directory() . '/assets/js/custom.js'), true);

    // AOS CSS betöltése
    wp_enqueue_style( 'aos-css', 'https://unpkg.com/aos@2.3.1/dist/aos.css', array(), '2.3.1' );

    // AOS JavaScript betöltése
    wp_enqueue_script( 'aos-js', 'https://unpkg.com/aos@2.3.1/dist/aos.js', array(), '2.3.1', true );

    // Saját szkript az AOS inicializálásához
    // (Feltételezzük, hogy van egy 'js' mappád a témában egy 'aos-init.js' fájllal)
    wp_enqueue_script( 'aos-init', get_template_directory_uri() . '/assets/js/aos-init.js', array( 'aos-js' ), '1.0', true );
}
add_action('wp_enqueue_scripts', 'riman_enqueue_assets');


// =========================================================================
// 4. EGYEDI TARTALOMTÍPUSOK (CPT & TAXONOMY)
// =========================================================================
function riman_register_product_cpt() {
    // A labels tömb maradhat magyarul, ezek az admin felületen jelennek meg.
    $labels = [
        'name'          => __( 'Products', 'riman-beauty' ), // Fordíthatóvá tettük
        'singular_name' => __( 'Product', 'riman-beauty' ),  // Fordíthatóvá tettük
        'add_new_item'  => 'Új termék hozzáadása',
        'edit_item'     => 'Termék szerkesztése',
        'all_items'     => 'Összes termék',
    ];
    $args = [
        'labels'        => $labels,
        'public'        => true,
        'has_archive'   => true, // Archív oldal engedélyezése
        'menu_icon'     => 'dashicons-products',
        'supports'      => ['title', 'thumbnail', 'page-attributes'],
        'rewrite'       => ['slug' => 'products'], // <-- EZ A LÉNYEG! Átírtuk angolra.
    ];
    register_post_type('termek', $args);
}
add_action('init', 'riman_register_product_cpt'); // <<< EZ A SOR HIÁNYZOTT!

function riman_register_product_taxonomy() {
    $labels = [ 'name' => 'Termék Kategóriák', 'singular_name' => 'Termék Kategória' ];
    $args = [ 'labels' => $labels, 'public' => true, 'hierarchical' => true, 'rewrite' => array('slug' => 'termekkategoria', 'with_front' => false) ];
    register_taxonomy('termekkategoria', 'termek', $args);
}
add_action('init', 'riman_register_product_taxonomy');

function riman_register_package_cpt() {
    $labels = [
        'name'          => __( 'Csomagok', 'riman-beauty' ),
        'singular_name' => __( 'Csomag', 'riman-beauty' ),
        'add_new_item'  => __( 'Új csomag hozzáadása', 'riman-beauty' ),
        'edit_item'     => __( 'Csomag szerkesztése', 'riman-beauty' ),
        'all_items'     => __( 'Összes csomag', 'riman-beauty' ),
    ];
    $args = [
        'labels'        => $labels,
        'public'        => true,
        'has_archive'   => false, // Csomagoknak általában nincs gyűjtőoldala
        'menu_icon'     => 'dashicons-archive', // Egy illő ikon
        'supports'      => ['title', 'thumbnail', 'page-attributes'], // A 'page-attributes' kell a sorrendezéshez (menu_order)
        'rewrite'       => ['slug' => 'packages'], // <-- Módosítva angolra
    ];
    register_post_type('csomag', $args);
}
add_action('init', 'riman_register_package_cpt');


// =========================================================================
// 5. KOMMENTEK
// =========================================================================

function riman_bootstrap_comment_form_fields($fields) {
    $commenter = wp_get_current_commenter();
    $req = get_option('require_name_email');
    $aria_req = ($req ? " aria-required='true'" : '');
    $fields['author'] = '<div class="col-md-6 mb-3"><label for="author" class="form-label">' . __('Name') . ($req ? ' <span class="required">*</span>' : '') . '</label><input id="author" name="author" type="text" class="form-control" value="' . esc_attr($commenter['comment_author']) . '"' . $aria_req . '></div>';
    $fields['email'] = '<div class="col-md-6 mb-3"><label for="email" class="form-label">' . __('Email') . ($req ? ' <span class="required">*</span>' : '') . '</label><input id="email" name="email" type="email" class="form-control" value="' . esc_attr($commenter['comment_author_email']) . '"' . $aria_req . '></div>';
    $fields['url'] = '';
    return $fields;
}
add_filter('comment_form_default_fields', 'riman_bootstrap_comment_form_fields');

function riman_bootstrap_comment_form_defaults($defaults) {
    $defaults['comment_field'] = '<div class="mb-3"><label for="comment" class="form-label">' . _x('Comment', 'noun') . '</label><textarea id="comment" name="comment" class="form-control" rows="4" aria-required="true"></textarea></div>';
    $defaults['class_submit'] = 'btn btn-primary';
    $defaults['fields'] = '<div class="row">' . implode('', $defaults['fields']) . '</div>';
    return $defaults;
}
add_filter('comment_form_defaults', 'riman_bootstrap_comment_form_defaults');

// INNEN SEMMI MÁS NEM KELL, AZ ÖSSZES WIDGETTEL KAPCSOLATOS KÓD TÖRÖLVE LETT.

// =========================================================================
// EGYEDI HOZZÁSZÓLÁS MEGJELENÍTŐ FÜGGVÉNY (CALLBACK)
// =========================================================================
function riman_custom_comment_callback( $comment, $args, $depth ) {
    ?>
    <div <?php comment_class( 'd-flex mb-4' ); ?> id="comment-<?php comment_ID(); ?>">
        <div class="flex-shrink-0 me-3">
            <?php if ( 0 != $args['avatar_size'] ) echo get_avatar( $comment, $args['avatar_size'], '', '', ['class' => 'rounded-circle'] ); ?>
        </div>
        <div class="flex-grow-1">
            <strong><?php echo get_comment_author_link(); ?></strong>
            <?php if ( $comment->user_id === $comment->post_author ) : ?>
                <span class="badge bg-primary ms-1">Szerző</span>
            <?php endif; ?>
            
            <p class="small text-muted mb-1">
                <a href="<?php echo esc_url( get_comment_link( $comment->comment_ID, $args ) ); ?>">
                    <?php printf( esc_html__( '%1$s', 'riman-beauty' ), get_comment_date() ); ?>
                </a>
            </p>

            <?php if ( '0' == $comment->comment_approved ) : ?>
                <p class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'riman-beauty' ); ?></p>
            <?php endif; ?>

            <div class="comment-content">
                <?php comment_text(); ?>
            </div>

            <?php
            comment_reply_link( array_merge( $args, array(
                'add_below' => 'div-comment',
                'depth'     => $depth,
                'max_depth' => $args['max_depth'],
                'before'    => '<p class="reply small">',
                'after'     => '</p>'
            ) ) );
            ?>
        </div>
    </div>
    <?php
}

// =========================================================================
// POLYLANG INTEGRÁCIÓ
// =========================================================================
// Ez a kód "megmondja" a Polylang-nek, hogy kezelje az egyedi tartalomtípusokat.
// A kódnak köszönhetően a Nyelvek -> Beállítások menüpontban bepipálhatóak lesznek.
function riman_add_cpt_to_polylang( $post_types, $is_settings ) {
    if ( $is_settings ) {
        $post_types['termek'] = 'termek';
        $post_types['csomag'] = 'csomag';
    }
    return $post_types;
}
add_filter( 'pll_get_post_types', 'riman_add_cpt_to_polylang', 10, 2 );

function riman_add_tax_to_polylang( $taxonomies, $is_settings ) {
    if ( $is_settings ) {
        $taxonomies['termekkategoria'] = 'termekkategoria';
    }
    return $taxonomies;
}
add_filter( 'pll_get_taxonomies', 'riman_add_tax_to_polylang', 10, 2 );

// =========================================================================
// MEGOLDÁS A /TERMEKEK MAGYAR ARCHÍVUM URL-RE (3 LÉPÉSBEN) - VÉGLEGES JAVÍTÁS
// =========================================================================

/**
 * 1. PILLÉR: Átírási szabály, hogy a /termekek URL betöltse a termék archívumot.
 * (Ez a rész mindvégig helyes volt.)
 */
function riman_add_hungarian_product_archive_rewrite_rule() {
    add_rewrite_rule('^termekek/?$', 'index.php?post_type=termek', 'top');
}
add_action('init', 'riman_add_hungarian_product_archive_rewrite_rule');


/**
 * 2. PILLÉR: A menüben és más generált linkekben a magyar URL a /termekek legyen.
 * (Ez a rész most már helyes.)
 */
function riman_change_product_archive_link_for_hungarian( $link, $post_type ) {
    if ( function_exists('pll_current_language') && $post_type === 'termek' ) {
        if ( pll_current_language() === 'hu' ) {
            return home_url( '/termekek/' );
        }
    }
    return $link;
}
add_filter('post_type_archive_link', 'riman_change_product_archive_link_for_hungarian', 10, 2);


/**
 * 3. PILLÉR: Megmondjuk a Polylang nyelvváltónak, hogy a két URL egymás párja.
 * VÉGLEGESEN JAVÍTVA!
 */
function riman_fix_product_archive_language_switcher_urls( $url, $lang_slug ) {
    // Csak akkor módosítsunk, ha a termék archívum oldalon vagyunk és a Polylang létezik.
    // JAVÍTVA: A második paraméter a $lang_slug (string), nem a $language (objektum).
    if ( is_post_type_archive('termek') && function_exists('pll_default_language') ) {

        // Ha a magyar nyelvű linket generálja...
        if ( $lang_slug === 'hu' ) {
            return home_url( '/hu/termekek/' );
        }

        // Ha az alapértelmezett (angol) nyelvű linket generálja...
        $default_lang_slug = pll_default_language();
        if ( $lang_slug === $default_lang_slug ) {
            return home_url( '/products/' );
        }
    }
    // Minden más oldalon hagyjuk az eredeti URL-t.
    return $url;
}
add_filter('pll_the_language_link', 'riman_fix_product_archive_language_switcher_urls', 10, 2);

// =========================================================================
// ARCHÍV OLDAL CÍMÉNEK TISZTÍTÁSA
// =========================================================================
// Eltávolítja az "Archives:", "Category:", stb. előtagokat az archív oldalak címéből.
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

// Add x-default hreflang for English as default
add_action('wp_head', function() {
    // Only add once on frontend
    if (!is_admin()) {
        echo '<link rel="alternate" hreflang="x-default" href="https://rimanbeautybody.com/" />' . "\n";
    }
});

// =========================================================================
// EGYSÉGES SZÉP URL KEZELÉS A TERMÉKARCHÍVUMHOZ
// =========================================================================
// Ez az egyetlen funkció felelős azért, hogy a /products/valami és /termekek/valami
// URL-ek mindig a termékarchívum sablont töltsék be. A 'valami' feldolgozása
// (hogy az kategória vagy termék) a JavaScript feladata lesz.
function riman_custom_rewrite_rules() {
    // Kezeli a /products/valami és a /termekek/valami URL-eket (kategóriát és terméket is)
    add_rewrite_rule('^products/([^/]+)/?$', 'index.php?post_type=termek', 'top');
    add_rewrite_rule('^termekek/([^/]+)/?$', 'index.php?post_type=termek', 'top');

    // A csomagok szabályai változatlanok maradnak
    add_rewrite_rule('^csomagok/([^/]+)/?$', 'index.php', 'top');
    add_rewrite_rule('^packages/([^/]+)/?$', 'index.php', 'top');
}
add_action('init', 'riman_custom_rewrite_rules');