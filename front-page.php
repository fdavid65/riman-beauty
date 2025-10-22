<?php get_header(); ?>

<!-- === HERO SZEKCIÓ (DINAMIKUS VERZIÓ) === -->
<?php
// --- Hero adatok lekérése ---
$hero_focim = get_field('hero_focim');
$hero_alcim = get_field('hero_alcim');
$hero_gomb_szoveg = get_field('hero_gomb_szoveg');
$hero_gomb_link = get_field('hero_gomb_link');
$hero_kep_1_url = get_field('hero_kep_1');
$hero_kep_2_url = get_field('hero_kep_2');
$hero_kep_3_url = get_field('hero_kep_3');

// --- Hero alapértelmezett (fallback) adatok ---
$fallback_focim = __( 'Pure beauty, tailored to your skin.', 'riman-beauty' );
$fallback_alcim = __( 'Discover the perfect harmony of science and nature in our premium cosmetics.', 'riman-beauty' );
$fallback_gomb_szoveg = __( 'Our Products', 'riman-beauty' );
$fallback_gomb_link = '#featured-products';
$fallback_kep_1_url = get_template_directory_uri() . '/assets/img/TL_AquaProtectionSunGel_24_DFLT.png';
$fallback_kep_2_url = get_template_directory_uri() . '/assets/img/TL_CleansingPowderWash_DFLT.png';
$fallback_kep_3_url = get_template_directory_uri() . '/assets/img/TL_MoistureCleansingOil_DFLT.png';
?>
<header class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5">
                <h1 class="display-3 fw-bold" data-aos="fade-up"><?php echo $hero_focim ? esc_html($hero_focim) : esc_html($fallback_focim); ?></h1>
                <p class="lead my-4" data-aos="fade-up" data-aos-delay="100"><?php echo $hero_alcim ? esc_html($hero_alcim) : esc_html($fallback_alcim); ?></p>
                <a href="<?php echo $hero_gomb_link ? esc_url($hero_gomb_link) : esc_url($fallback_gomb_link); ?>" class="btn btn-primary btn-lg rounded-pill px-4" data-aos="fade-up" data-aos-delay="200"><?php echo $hero_gomb_szoveg ? esc_html($hero_gomb_szoveg) : esc_html($fallback_gomb_szoveg); ?></a>
            </div>
            <div class="col-lg-7">
                <div class="hero-images-container" data-aos="fade-left" data-aos-delay="300">
                    <img src="<?php echo $hero_kep_1_url ? esc_url($hero_kep_1_url) : esc_url($fallback_kep_1_url); ?>" alt="<?php esc_attr_e( 'Incellderm Radiancome 100 product', 'riman-beauty' ); ?>" class="hero-img hero-img-1">
                    <img src="<?php echo $hero_kep_2_url ? esc_url($hero_kep_2_url) : esc_url($fallback_kep_2_url); ?>" alt="<?php esc_attr_e( 'Dermatology Booster and Serum', 'riman-beauty' ); ?>" class="hero-img hero-img-2">
                    <img src="<?php echo $hero_kep_3_url ? esc_url($hero_kep_3_url) : esc_url($fallback_kep_3_url); ?>" alt="<?php esc_attr_e( 'Botalab body wash', 'riman-beauty' ); ?>" class="hero-img hero-img-3">
                </div>
            </div>
        </div>
    </div>
</header>

<!-- === KIEMELT TERMÉKEK === -->
<section id="featured-products" class="py-5">
    <div class="container py-5">
        <h2 class="section-title" data-aos="fade-up"><?php _e( 'Featured Products', 'riman-beauty' ); ?></h2>
        
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 product-grid">
            <?php
            $args = [
                'post_type' => 'termek',
                'posts_per_page' => 4,
                'meta_query' => [
                    [
                        'key' => 'kiemelt_termek',
                        'value' => '1',
                        'compare' => '=='
                    ]
                ]
            ];
            $featured_products_query = new WP_Query($args);
            $delay_counter = 0;

            if ($featured_products_query->have_posts()): while ($featured_products_query->have_posts()): $featured_products_query->the_post();
            ?>
            <div class="col product-item show" data-aos="fade-up" data-aos-delay="<?php echo $delay_counter * 150; ?>" data-bs-toggle="modal" data-bs-target="#productModal" 
                 data-title="<?php the_title_attribute(); ?>"
                 data-slug="<?php echo $post->post_name; ?>" 
                 data-size="<?php the_field('meret'); ?>" 
                 data-img="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" 
                 data-description="<?php echo esc_attr(get_field('leiras')); ?>"
                 data-benefits="<?php echo esc_attr(get_field('elonyok')); ?>"
                 data-ingredients="<?php echo esc_attr(get_field('osszetevok')); ?>">
                <div class="card h-100 product-card">
                    <?php the_post_thumbnail('medium_large', ['class' => '', 'alt' => get_the_title()]); ?>
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php the_title(); ?></h5>
                        <p class="card-text text-muted"><?php the_field('alcim'); ?></p>
                    </div>
                </div>
            </div>
            <?php $delay_counter++;
            endwhile; wp_reset_postdata(); endif; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?php echo get_post_type_archive_link('termek'); ?>" class="btn btn-outline-secondary rounded-pill px-4"><?php _e( 'View All Products', 'riman-beauty' ); ?></a>
        </div>

    </div>
</section>

<!-- === CSOMAGAJÁNLATOK SZEKCIÓ === -->
<section id="packages" class="py-5 bg-beige">
    <div class="container py-5">
        <h2 class="section-title" data-aos="fade-up"><?php _e( 'Featured Package Deals', 'riman-beauty' ); ?></h2>
        <p class="text-center lead mb-5" data-aos="fade-up" data-aos-delay="100"><?php _e( 'Start your journey to radiant skin with our carefully curated starter sets.', 'riman-beauty' ); ?></p>
        <div class="row g-4 justify-content-center">
            <?php
            $args = [
                'post_type' => 'csomag',
                'posts_per_page' => 3,
                'orderby' => 'menu_order',
                'order' => 'ASC',
            ];
            $packages_query = new WP_Query($args);
            $package_delay_counter = 0;

            if ($packages_query->have_posts()): while ($packages_query->have_posts()): $packages_query->the_post();
                // --- ÚJ RÉSZ: Termékadatok előkészítése JSON formátumhoz ---
                $products_data = [];
                $related_products = get_field('csomag_termekek'); // Az új ACF mező neve

                if ($related_products) {
                    foreach ($related_products as $product_post) {
                        // Minden termékhez összegyűjtjük a szükséges adatokat
                        $products_data[] = [
                            'title'        => esc_attr($product_post->post_title),
                            'size'         => esc_attr(get_field('meret', $product_post->ID)),
                            'img'          => esc_url(get_the_post_thumbnail_url($product_post->ID, 'large')),
                            'description'  => get_field('leiras', $product_post->ID), // esc_attr helyett sima, mert a JS kezeli majd
                            'benefits'     => get_field('elonyok', $product_post->ID),
                            'ingredients'  => get_field('osszetevok', $product_post->ID),
                        ];
                    }
                }
            ?>
            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="<?php echo $package_delay_counter * 150; ?>">
                <div class="card package-card text-center w-100">
                    <div class="card-header"><?php the_title(); ?></div>
                    <?php if(has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('medium_large', ['class' => 'card-img-top p-3']); ?>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php the_field('csomag_alcim'); ?></h5>
                        
                        <?php if(get_field('csomag_ajandek')): ?>
                            <p class="gift-text text-success fw-bold mt-3"><i data-feather="gift" class="me-1"></i> <?php the_field('csomag_ajandek'); ?></p>
                        <?php endif; ?>
                        
                        <div class="mt-auto pt-3">
                            <!-- EZ A GOMB A LÉNYEG! Módosított data attribútumokkal. -->
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#packageModal"
                                data-title="<?php the_title_attribute(); ?>"
                                data-slug="<?php echo $post->post_name; ?>"
                                data-price="<?php echo esc_attr(get_field('csomag_ar')); ?>"
                                data-points="<?php echo esc_attr(get_field('csomag_pontertek')); ?>"
                                data-gift="<?php echo esc_attr(get_field('csomag_ajandek')); ?>"
                                data-products='<?php echo json_encode($products_data, JSON_HEX_APOS | JSON_HEX_QUOT); ?>'>
                                <?php _e( 'Details', 'riman-beauty' ); ?>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
            <?php $package_delay_counter++;
            endwhile; wp_reset_postdata(); endif; ?>
        </div>
    </div>
</section>

<!-- === KIEMELT SZEKCIÓ (PARALLAX) - ÉLMÉNY FÓKUSZÚ === -->
<?php
// --- Itt már nem szükséges a régi, felülírt parallax adatokat lekérni, az új szekció statikusabb. ---
?>
<section class="featured-section py-5 text-white" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('<?php echo get_template_directory_uri(); ?>/assets/img/GiantBYoungpool.webp');">
    <div class="container py-5 text-center">
        <h2 class="display-4" data-aos="fade-up"><?php _e( 'Begin your journey to radiance.', 'riman-beauty' ); ?></h2>
        <p class="lead my-4" data-aos="fade-up" data-aos-delay="100"><?php _e( 'We offer not just products, but a complete experience that helps you discover your skin\'s true potential. Join us and experience the confidence that healthy skin gives.', 'riman-beauty' ); ?></p>
        <a href="#packages" class="btn btn-light btn-lg rounded-pill px-4" data-aos="fade-up" data-aos-delay="200"><?php _e( 'First Steps', 'riman-beauty' ); ?></a>
    </div>
</section>

<!-- === VIDEÓ SZEKCIÓ (ÚJ, KÉTOSZLOPOS ELRENDEZÉS) === -->
<section id="plant-video" class="py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <!-- Bal oszlop: Szöveg -->
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="display-5"><?php _e( 'The Art of K-Beauty', 'riman-beauty' ); ?></h2>
                <p class="mt-4 lead"><?php _e( 'The philosophy of Korean beauty is rooted in prevention and nourishment. It\'s not about quick fixes, but a long-term commitment to skin health using gentle, layered routines. The goal is to achieve "glass skin"—luminous, hydrated, and clear from within.', 'riman-beauty' ); ?></p>
                <a href="#our-philosophy" class="btn btn-outline-secondary rounded-pill px-4 mt-3"><?php _e( 'Our Philosophy', 'riman-beauty' ); ?></a>
            </div>

            <!-- Jobb oszlop: Videó -->
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                <div class="video-mockup">
                    <video 
                        playsinline 
                        autoplay 
                        muted 
                        loop 
                        poster="<?php echo get_template_directory_uri(); ?>/assets/img/video-poster.jpg" 
                        class="video-element">
                        <source src="<?php echo get_template_directory_uri(); ?>/assets/video/riman-farm-video.mp4" type="video/mp4">
                        <?php _e( 'Your browser does not support the video tag.', 'riman-beauty' ); ?>
                    </video>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- === FILOZÓFIA SZEKCIÓ (K-BEAUTY VERZIÓ) === -->
<section id="our-philosophy" class="py-5 bg-beige">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/koreai-szepsegapolas-filozofia.jpg" class="img-fluid rounded shadow-lg" alt="<?php esc_attr_e( 'Hands holding a Korean cosmetic product', 'riman-beauty' ); ?>">
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2 class="display-5"><?php _e( 'Where tradition meets innovation.', 'riman-beauty' ); ?></h2>
                <p class="mt-4 lead"><?php _e( 'Korean skincare is more than a routine; it is a philosophy that focuses on preserving and nourishing the skin\'s health. We combine centuries-old traditions based on natural ingredients with the latest scientific innovations. Our goal is not to cover up imperfections, but to strengthen the skin\'s natural protective barrier, achieve deep hydration, and attain timeless radiance.', 'riman-beauty' ); ?></p>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>