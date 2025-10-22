<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <div class="input-group">
        <input 
            type="search" 
            class="form-control" 
            placeholder="<?php echo esc_attr_x( 'Keresés a blogon…', 'placeholder', 'riman-beauty' ); ?>" 
            value="<?php echo get_search_query(); ?>" 
            name="s" 
        >
        <button class="btn btn-outline-secondary" type="submit">OK</button>
    </div>
</form>