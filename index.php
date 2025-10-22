<?php get_header(); ?>

<header class="page-header text-center">
    <div class="container">
        <?php
        if ( is_home() && ! is_front_page() ) : ?>
            <h1 class="display-4"><?php _e( 'Blog', 'riman-beauty' ); ?></h1>
            <p class="lead text-muted"><?php _e( 'Tips, tricks, and news from the world of natural beauty care.', 'riman-beauty' ); ?></p>
        <?php else :
            the_archive_title( '<h1 class="display-4">', '</h1>' );
            the_archive_description( '<p class="lead text-muted">', '</p>' );
        endif;
        ?>
    </div>
</header>

<section class="blog-content py-5">
    <div class="container py-4">
        <div class="row">
            <div class="col-lg-8">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                    
                    <div class="card post-card mb-5">
                        <?php if(has_post_thumbnail()): ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('large', ['class' => 'card-img-top']); ?>
                            </a>
                        <?php endif; ?>
                        <div class="card-body">
                            <div class="post-meta text-muted small mb-2">
                                <span><?php echo get_the_date(); ?></span> &middot; 
                                <span><?php printf( _x( 'Written by: %s', 'post meta', 'riman-beauty' ), get_the_author_posts_link() ); ?></span> &middot; 
                                <?php the_category(', '); ?>
                            </div>
                            <h2 class="card-title h3"><a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none"><?php the_title(); ?></a></h2>
                            <p class="card-text"><?php the_excerpt(); ?></p>
                            <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm rounded-pill px-3"><?php _e( 'Read more', 'riman-beauty' ); ?></a>
                        </div>
                    </div>

                <?php endwhile; ?>
                    
                    <nav aria-label="Blog posts navigation">
                        <?php 
                        the_posts_pagination([
                            'mid_size'  => 2,
                            'prev_text' => __( 'Previous', 'riman-beauty' ),
                            'next_text' => __( 'Next', 'riman-beauty' ),
                            'screen_reader_text' => ' ',
                        ]);
                        ?>
                    </nav>

                <?php else: ?>
                    <p><?php _e( 'No posts found.', 'riman-beauty' ); ?></p>
                <?php endif; ?>
            </div>

            <?php get_sidebar(); ?>

        </div>
    </div>
</section>

<?php get_footer(); ?>