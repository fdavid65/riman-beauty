<div class="card post-card mb-5">
    <?php if(has_post_thumbnail()): ?>
    <a href="<?php the_permalink(); ?>">
        <?php the_post_thumbnail('large', ['class' => 'card-img-top']); ?>
    </a>
    <?php endif; ?>
    <div class="card-body">
        <div class="post-meta text-muted small mb-2">
            <span><?php the_date(); ?></span> &middot; 
            <span>Írta: <?php the_author(); ?></span> &middot; 
            <?php the_category(', '); ?>
        </div>
        <h2 class="card-title h3"><a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none"><?php the_title(); ?></a></h2>
        <div class="card-text">
            <?php the_excerpt(); ?>
        </div>
        <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm rounded-pill px-3">Tovább olvasom</a>
    </div>
</div>