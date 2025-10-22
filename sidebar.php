<aside class="col-lg-4">

    <!-- Keresés Widget -->
    <div class="card widget mb-4">
        <div class="card-header"><?php _e( 'Search', 'riman-beauty' ); ?></div>
        <div class="card-body">
            <?php get_search_form(); ?>
        </div>
    </div>

    <!-- Kategóriák Widget -->
    <?php
    $categories = get_categories([
        'orderby' => 'name',
        'order'   => 'ASC',
        'hide_empty' => true,
        'lang'       => function_exists('pll_current_language') ? pll_current_language() : '',
    ]);
    if ( ! empty( $categories ) ) :
    ?>
    <div class="card widget mb-4">
        <div class="card-header"><?php _e( 'Categories', 'riman-beauty' ); ?></div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <?php foreach ( $categories as $category ) : ?>
                    <li class="list-group-item">
                        <?php // A kategória neve és linkje tartalom, a Polylang kezeli őket. ?>
                        <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
                            <?php echo esc_html( $category->name ); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <!-- Legutóbbi bejegyzések Widget (Polylang-kompatibilis verzió) -->
    <?php
    // A wp_get_recent_posts() helyett WP_Query-t használunk, mert az megbízhatóan
    // figyelembe veszi az aktuális nyelvet, amit a Polylang beállított.
    $recent_posts_args = [
        'posts_per_page' => 5,
        'post_status'    => 'publish',
        'post_type'      => 'post', // Biztosítjuk, hogy csak bejegyzéseket kérjen le
    ];
    $recent_posts_query = new WP_Query( $recent_posts_args );

    if ( $recent_posts_query->have_posts() ) :
    ?>
    <div class="card widget mb-4">
        <div class="card-header"><?php _e( 'Recent Posts', 'riman-beauty' ); ?></div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <?php while ( $recent_posts_query->have_posts() ) : $recent_posts_query->the_post(); ?>
                    <li class="list-group-item">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>
    <?php 
    // Fontos: Minden egyedi WP_Query után vissza kell állítani az eredeti lekérdezést.
    wp_reset_postdata(); 
    endif; 
    ?>

</aside>