<?php get_header(); ?>

<main>
    <!-- === BEJEGYZÉS TARTALMA === -->
    <article class="post-content py-5">
        <div class="container">
            <div class="row pt-5 mt-5">

                <!-- Fő tartalom oszlop -->
                <div class="col-lg-8">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

                    <header class="post-header text-center mb-5">
                        <div class="text-muted text-decoration-none text-uppercase small">
                           <?php the_category(' '); ?>
                        </div>
                        <h1 class="display-5 my-3"><?php the_title(); ?></h1>
                        <div class="post-meta text-muted">
                            <span>Írta: <?php the_author_posts_link(); ?></span> &middot; <span><?php echo get_the_date(); ?></span>
                        </div>
                    </header>

                    <?php if (has_post_thumbnail()) {
                        the_post_thumbnail('large', ['class' => 'img-fluid rounded shadow-sm mb-5', 'alt' => get_the_title()]);
                    } ?>
                    
                    <div class="post-body">
                        <?php the_content(); ?>
                    </div>
                    
                    <hr class="my-5">
                    
                    <?php 
                    // Címkék megjelenítése a minta alapján
                    $post_tags = get_the_tags();
                    if ($post_tags) {
                        echo '<div class="post-tags mb-5"><strong>Címkék:</strong>';
                        foreach($post_tags as $tag) {
                            echo '<a href="' . get_tag_link($tag->term_id) . '" class="ms-2">' . $tag->name . '</a>';
                        }
                        echo '</div>';
                    }
                    ?>
                    
                    <?php if (get_the_author_meta('description')) : ?>
                    <div class="author-box p-4 d-flex align-items-center mb-5">
                        <div class="flex-shrink-0">
                            <?php echo get_avatar(get_the_author_meta('ID'), 80, '', 'Szerző avatar', ['class' => 'rounded-circle']); ?>
                        </div>
                        <div class="ms-4">
                            <h5><?php the_author(); ?></h5>
                            <p class="mb-0 small"><?php the_author_meta('description'); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php
                    // Hozzászólások betöltése
                    if ( comments_open() || get_comments_number() ) :
                        comments_template();
                    endif;
                    ?>

                <?php endwhile; endif; ?>
                </div>

                <!-- Oldalsáv (Sidebar) -->
                <?php get_sidebar(); ?>

            </div>
        </div>
    </article>
</main>

<?php get_footer(); ?>