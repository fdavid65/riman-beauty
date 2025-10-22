<?php
/*
 * Template Name: Termékek Oldal (Szűrhető)
 */

get_header(); ?>

<header class="page-header text-center">
    <div class="container">
        <h1 class="display-4">Termékeink</h1>
        <p class="lead text-muted">Fedezd fel a Riman Beauty & Body teljes kínálatát.</p>
    </div>
</header>

<section id="termekek" class="py-5">
    <div class="container py-5">
        
        <?php
        // Lekérdezzük az összes kategóriát, az üreseket is, hogy minden gomb megjelenjen.
        $terms = get_terms(['taxonomy' => 'termekkategoria', 'hide_empty' => false]);
        
        if (!empty($terms) && !is_wp_error($terms)): ?>
        <div class="row mb-5">
            <div class="col text-center filter-btn-group">
                <button class="btn btn-outline-secondary active" data-filter="*">Összes</button>
                <?php foreach ($terms as $term): ?>
                    <button class="btn btn-outline-secondary" data-filter=".<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 product-grid">
            
            <?php
            // Egyedi lekérdezés, ami az összes publikált 'termek'-et lekéri.
            $args = array(
                'post_type'      => 'termek',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'lang'           => '' // <-- Add hozzá ezt a sort!
            );
            $all_products_query = new WP_Query($args);

            if ( $all_products_query->have_posts() ): while ( $all_products_query->have_posts() ): $all_products_query->the_post();
                // Lekérdezzük a termékhez tartozó kategóriák slug-jait CSS osztályként való használatra.
                $product_terms = get_the_terms(get_the_ID(), 'termekkategoria');
                $term_classes = !empty($product_terms) ? implode(' ', wp_list_pluck($product_terms, 'slug')) : '';
            ?>
            
            <div class="col product-item <?php echo esc_attr($term_classes); ?>" data-bs-toggle="modal" data-bs-target="#productModal" 
                 data-title="<?php the_title_attribute(); ?>" 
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

            <?php 
            endwhile; 
            // Visszaállítjuk az eredeti WordPress lekérdezést.
            wp_reset_postdata();
            endif; 
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>