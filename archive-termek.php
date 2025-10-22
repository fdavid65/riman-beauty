<?php get_header(); ?>

<header class="page-header text-center">
    <div class="container">
        <?php the_archive_title( '<h1 class="display-4">', '</h1>' ); ?>
        <?php the_archive_description( '<p class="lead text-muted">', '</p>' ); ?>
    </div>
</header>

<section id="termekek" class="py-5">
    <div class="container py-5">
        
        <?php
        $args = [
            'taxonomy'   => 'termekkategoria',
            'hide_empty' => true,
            'lang'       => pll_current_language(),
        ];
        $terms = get_terms($args);

        if (!empty($terms) && !is_wp_error($terms)): ?>
        <div class="row mb-5">
            <div class="col text-center filter-btn-group" data-base-url="<?php echo esc_url(get_post_type_archive_link('termek')); ?>">
                <button class="btn btn-outline-secondary active" data-filter="*"><?php _e( 'All', 'riman-beauty' ); ?></button>
                <?php foreach ($terms as $term): ?>
                    <button class="btn btn-outline-secondary" data-filter=".<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- === ÚJ SZEKCIÓ: TIMELINE-OK KONTÉNERE (BŐVÍTETT VERZIÓ) === -->
        <div id="category-timelines-wrapper" class="mb-5">
            <?php
            if (!empty($terms) && !is_wp_error($terms)) {
                foreach ($terms as $term) {
                    $show_timeline = get_field('timeline_megjelenitese', $term);
                    if ($show_timeline) {
                        $timeline_products = get_field('timeline_termekek', $term);
                        
                        // Csak akkor jelenítjük meg a konténert, ha vannak termékek
                        if ($timeline_products) {
                            $timeline_cim = get_field('timeline_cim', $term);
                            $timeline_leiras = get_field('timeline_leiras', $term);
                            $timeline_gomb = get_field('timeline_gomb', $term);
                            ?>
                            <div class="product-timeline-container" data-timeline-for="<?php echo esc_attr($term->slug); ?>" style="display: none;">
                                
                                <?php if($timeline_cim || $timeline_leiras): ?>
                                <div class="timeline-header text-center mb-5">
                                    <?php if($timeline_cim): ?>
                                        <h2 class="section-title"><?php echo esc_html($timeline_cim); ?></h2>
                                    <?php endif; ?>
                                    <?php if($timeline_leiras): ?>
                                        <div class="timeline-description lead"><?php echo wp_kses_post($timeline_leiras); ?></div>
                                    <?php endif; ?>
                                    <?php if($timeline_gomb && !empty($timeline_gomb['url'])): ?>
                                        <div class="timeline-button-wrapper mt-4">
                                            <a href="<?php echo esc_url($timeline_gomb['url']); ?>" target="<?php echo esc_attr($timeline_gomb['target'] ? $timeline_gomb['target'] : '_self'); ?>" class="btn btn-primary rounded-pill px-4">
                                                <?php echo esc_html($timeline_gomb['title']); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>

                                <ol class="product-timeline">
                                    <?php foreach ($timeline_products as $post): setup_postdata($post); ?>
                                        <li class="timeline-step" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#productModal"
                                            data-slug="<?php echo esc_attr($post->post_name); ?>"
                                            data-title="<?php the_title_attribute(); ?>"
                                            data-size="<?php the_field('meret'); ?>" 
                                            data-img="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" 
                                            data-description="<?php echo esc_attr(get_field('leiras')); ?>"
                                            data-benefits="<?php echo esc_attr(get_field('elonyok')); ?>"
                                            data-ingredients="<?php echo esc_attr(get_field('osszetevok')); ?>">
                                            <div class="timeline-step-number"></div>
                                            <div class="timeline-step-title"><?php the_title(); ?></div>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            </div>
                            <?php
                            wp_reset_postdata();
                        }
                    }
                }
            }
            ?>
        </div>
        <!-- === TIMELINE SZEKCIÓ VÉGE === -->
        
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 product-grid">
            
            <?php
            // <<< ÚJ, EGYEDI LEKÉRDEZÉS KEZDETE
            // Ezzel felülbíráljuk a WordPress alapértelmezett, hibás lekérdezését.
            $product_archive_args = array(
                'post_type'      => 'termek',
                'posts_per_page' => -1, // Jelenítsen meg mindent
                'lang'           => pll_current_language(), // EZ A LÉNYEG: Kényszerítjük a nyelv szerinti szűrést
                'orderby'        => 'menu_order', // Rendezzük a menü sorrend szerint
                'order'          => 'ASC',
            );
            $products_query = new WP_Query( $product_archive_args );

            if ( $products_query->have_posts() ): while ( $products_query->have_posts() ): $products_query->the_post();
            // >>> ÚJ, EGYEDI LEKÉRDEZÉS VÉGE

                if ( has_post_thumbnail() ) :

                    $product_terms_args = [ 'lang' => pll_current_language() ];
                    $product_terms = get_the_terms(get_the_ID(), 'termekkategoria', $product_terms_args);
                    
                    $term_slugs = !empty($product_terms) ? implode(' ', wp_list_pluck($product_terms, 'slug')) : '';
            ?>
            <div class="col product-item" data-category="<?php echo esc_attr($term_slugs); ?>" data-bs-toggle="modal" data-bs-target="#productModal" 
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
            <?php 
                endif; 
            
            endwhile; 
            wp_reset_postdata(); // Fontos: Visszaállítjuk a lekérdezést a ciklus után
            else: ?>
                <div class="col-12">
                    <p><?php _e( 'Sorry, no products were found in this category.', 'riman-beauty' ); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>