<?php get_header(); ?>

<header class="page-header text-center">
    <div class="container">
        <h1 class="display-4"><?php _e( 'Blog', 'riman-beauty' ); ?></h1>
        <p class="lead text-muted"><?php _e( 'Tips, tricks, and news from the world of natural beauty care.', 'riman-beauty' ); ?></p>
    </div>
</header>

<section class="blog-content py-5">
    <div class="container py-4">
        <div class="row">
            <!-- Blogbejegyzések oszlopa -->
            <div class="col-lg-8">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                    
                    <!-- Egyetlen blogbejegyzés (loop eleme) -->
                    <div class="card post-card mb-5">
                        <?php if(has_post_thumbnail()): ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('large', ['class' => 'card-img-top']); ?>
                            </a>
                        <?php endif; ?>
                        <div class="card-body">
                            <div class="post-meta text-muted small mb-2">
                                <span><?php echo get_the_date(); ?></span> &middot; 
                                <span>Írta: <?php the_author_posts_link(); ?></span> &middot; 
                                <?php the_category(', '); ?>
                            </div>
                            <h2 class="card-title h3"><a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none"><?php the_title(); ?></a></h2>
                            <p class="card-text"><?php the_excerpt(); ?></p>
                            <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm rounded-pill px-3">Tovább olvasom</a>
                        </div>
                    </div>

                <?php endwhile; ?>
                    
                    <!-- Oldallapozás -->
                    <nav aria-label="Blog posts navigation">
                        <?php 
                        the_posts_pagination([
                            'mid_size'  => 2,
                            'prev_text' => 'Előző',
                            'next_text' => 'Következő',
                            'screen_reader_text' => ' ',
                        ]);
                        ?>
                    </nav>

                <?php else: ?>
                    <p>Nincsenek megjeleníthető bejegyzések.</p>
                <?php endif; ?>
            </div>

            <!-- Oldalsáv -->
            <?php get_sidebar(); ?>

        </div>
    </div>
</section>

<?php get_footer(); ?>