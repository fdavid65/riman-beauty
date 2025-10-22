</main>
<!-- === LÁBLÉC (SOCIAL IKON AZ ELSŐ OSZLOPBAN) === -->
<footer class="footer bg-dark text-white py-5">
    <div class="container">
        <div class="row g-4">

            <!-- 1. OSZLOP: CÉGADATOK (MÓDOSÍTVA SOCIAL SZEKCIÓVAL) -->
            <div class="col-lg-3 col-md-6">
                <h5><?php bloginfo('name'); ?></h5>
                <p class="text-white-50"><?php _e('Your trusted partner in beauty and wellness.', 'riman-beauty'); ?></p>

                <!-- ÚJ: Social media szekció a leírás alatt -->
                <div class="mt-3">
                    <a href="https://www.facebook.com/profile.php?id=61579698142138" class="text-white" aria-label="<?php esc_attr_e( 'Visit our Facebook page', 'riman-beauty' ); ?>">
                        <i data-feather="facebook"></i>
                    </a>
                </div>
            </div>

            <!-- 2. OSZLOP: SITEMAP (DINAMIKUS MENÜVEL) -->
            <div class="col-lg-2 col-md-6">
                <h5><?php _e( 'Sitemap', 'riman-beauty' ); ?></h5>
                <?php
                if ( has_nav_menu( 'footer_sitemap' ) ) {
                    wp_nav_menu([
                        'theme_location' => 'footer_sitemap',
                        'container'      => false,
                        'menu_class'     => 'list-unstyled'
                    ]);
                }
                ?>
            </div>

            <!-- 3. OSZLOP: JOGI DOKUMENTUMOK -->
            <div class="col-lg-3 col-md-6">
                <h5><?php _e( 'Legal', 'riman-beauty' ); ?></h5>
                <ul class="list-unstyled">
                    <li><a href="<?= get_permalink(get_page_by_path('adatvedelmi-tajekoztato')); ?>"><?php _e( 'Impressum', 'riman-beauty' ); ?></a></li>
                    <li><a href="<?= get_permalink(get_page_by_path('aszf')); ?>"><?php _e( 'Privacy Policy', 'riman-beauty' ); ?></a></li>
                </ul>
            </div>

            <!-- 4. OSZLOP: KAPCSOLAT -->
            <div class="col-lg-3 col-md-6">
                <h5><?php _e( 'Contact', 'riman-beauty' ); ?></h5>
                <ul class="list-unstyled">
                    <li><a href="mailto:info@rimanbeautybody.com">info@rimanbeautybody.com</a></li>
                    <li><a href="tel:+36703151573">+36 70 315 1573</a></li>
                </ul>
            </div>

            <!-- 5. OSZLOP: NYELVVÁLASZTÓ -->
            <?php if ( function_exists( 'pll_the_languages' ) ) : ?>
            <div class="col-lg-1 col-md-6">
                <h5><?php _e( 'Language', 'riman-beauty' ); ?></h5>
                <ul class="list-unstyled language-switcher">
                    <?php pll_the_languages( array( 'show_flags' => 1, 'show_names' => 1, 'hide_current' => 1 ) ); ?>
                </ul>
            </div>
            <?php endif; ?>

        </div>

        <!-- MÓDOSÍTOTT COPYRIGHT SZEKCIÓ (VISSZAÁLLÍTVA AZ EREDETI EGYSZERŰ FORMÁRA) -->
        <div class="text-center text-white-50 border-top border-secondary pt-4 mt-4">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?> | <?php _e( 'All rights reserved.', 'riman-beauty' ); ?></p>
            <!-- === INNEN LETT ELTÁVOLÍTVA A SOCIAL IKON SZEKCIÓ === -->
        </div>
    </div>
</footer>


<!-- === TERMÉK MODÁL === -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <!-- Ez a cím JS-ből fog felülíródni, de a fallback szöveg is legyen fordítható -->
        <h5 class="modal-title" id="productModalLabel"><?php _e( 'Product Details', 'riman-beauty' ); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php esc_attr_e( 'Close', 'riman-beauty' ); ?>"></button>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-5 text-center">
            <img id="modal-img" src="" class="img-fluid rounded mb-3" alt="<?php esc_attr_e( 'Product image', 'riman-beauty' ); ?>">
            <p class="text-muted" id="modal-size"></p>
          </div>

          <div class="col-md-7">
            <!-- MÓDOSÍTOTT DESCRIPTION SZEKCIÓ (WRAPPERREL) -->
            <div id="modal-description-wrapper" style="display: none;">
                <h6><?php _e( 'Description', 'riman-beauty' ); ?></h6>
                <p id="modal-description"></p>
            </div>

            <!-- MÓDOSÍTOTT BENEFITS SZEKCIÓ (WRAPPERREL) -->
            <div id="modal-benefits-wrapper" style="display: none;">
                <h6><?php _e( 'Benefits', 'riman-beauty' ); ?></h6>
                <ul id="modal-benefits" class="list-unstyled"></ul>
            </div>

            <div class="accordion mt-4" id="ingredientAccordion">
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                    <?php _e( 'Full ingredient list (INCI)', 'riman-beauty' ); ?>
                  </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#ingredientAccordion">
                  <div class="accordion-body small" id="modal-ingredients"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer d-flex justify-content-between">
        <div>
            <!-- EZ AZ ÚJ GOMB, ALAPBÓL REJTVE VAN -->
            <button type="button" class="btn btn-outline-secondary me-2" id="modal-back-button" style="display: none;">
                <i data-feather="arrow-left" class="me-1" style="width: 16px; height: 16px; vertical-align: text-bottom;"></i>
                <?php _e( 'Back to Package', 'riman-beauty' ); ?>
            </button>
            <a href="mailto:info@rimanbeautybody.com" class="btn btn-primary">
              <?php _e( 'Contact us', 'riman-beauty' ); ?>
            </a>
        </div>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php _e( 'Close', 'riman-beauty' ); ?></button>
      </div>

    </div>
  </div>
</div>


<!-- === CSOMAG MODÁL (ÚJ DIZÁJN) === -->
<div class="modal fade" id="packageModal" tabindex="-1" aria-labelledby="packageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="packageModalLabel"><?php _e( 'Package Details', 'riman-beauty' ); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php esc_attr_e( 'Close', 'riman-beauty' ); ?>"></button>
            </div>
            <div class="modal-body pt-0">

                <!-- Ár és Pontérték kiemelve -->
                <div class="package-modal-header text-center p-3 mb-4 bg-light rounded">
                    <h3 id="package-modal-price" class="display-5 fw-bold text-primary mb-1"></h3>
                    <p id="package-modal-points" class="lead text-muted mb-0"></p>
                </div>

                <!-- Csomag tartalma -->
                <h6><?php _e( 'Package contents:', 'riman-beauty' ); ?></h6>
                <div id="package-modal-content" class="list-group list-group-flush mb-4">
                    <!-- Dinamikusan töltődik JS-ből -->
                </div>

                <!-- Ajándék szekció (csak ha van) -->
                <div id="package-modal-gift-wrapper" class="mt-4" style="display: none;">
                     <div class="alert alert-success d-flex align-items-center">
                        <i data-feather="gift" class="me-2"></i>
                        <span id="package-modal-gift"></span>
                    </div>
                </div>

            </div>
            <div class="modal-footer justify-content-between border-0 pt-0">
              <a href="<?php echo esc_url( home_url( '/kapcsolat' ) ); ?>" class="btn btn-primary">
                <?php _e( 'Contact us', 'riman-beauty' ); ?>
              </a>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php _e( 'Close', 'riman-beauty' ); ?></button>
            </div>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>