<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <div class="input-group">
        <input 
            type="search" 
            class="form-control" 
            placeholder="<?php echo esc_attr_x( 'Search the blog…', 'placeholder', 'riman-beauty' ); ?>" 
            value="<?php echo get_search_query(); ?>" 
            name="s" 
        >
        <button class="btn btn-outline-secondary" type="submit" aria-label="<?php esc_attr_e( 'Search', 'riman-beauty' ); ?>">
            <i data-feather="search" style="width: 1rem; height: 1rem;"></i>
        </button>
    </div>
</form>