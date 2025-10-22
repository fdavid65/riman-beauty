<?php
/**
 * Template Name: Impresszum Oldal
 * Description: Egy többnyelvűsítésre előkészített, jogilag megfelelő impresszum oldal sablon, amely a Polylang és Loco Translate beépülőkkel is működik.
 *
 * --- HASZNÁLATI ÚTMUTATÓ ---
 * 1. Töltsd ki a lenti "FONTOS BEÁLLÍTÁSOK" szekciót a saját adataiddal.
 * 2. Cseréld le a '$text_domain' változó értékét a saját WordPress témád text domain-jére. (Ezt a style.css fájlban találod.)
 * 3. Töltsd fel ezt a fájlt az aktív WordPress témád mappájába (/wp-content/themes/sajat-tema-neve/).
 * 4. Hozz létre egy új oldalt a WordPressben, válaszd ki sablonnak az "Impresszum Oldal"-t, majd tedd közzé.
 * 5. A fordításhoz használd a Loco Translate beépülőt, hogy létrehozd a magyar (.po/.mo) fordítási fájlokat a témádhoz.
 */

// === FONTOS BEÁLLÍTÁSOK: Itt add meg a saját adataidat! ===
$provider_details = [
    'name'           => '[Vállalkozó Teljes Neve]',
    'address'        => '[Irányítószám, Város, Utca, Házszám]',
    'reg_number'     => '[Egyéni Vállalkozó Nyilvántartási Száma]',
    'tax_id'         => '[Adószámod]',
    'vat_id'         => '[EU Adószámod, ha van, egyébként hagyd üresen]', // Ha nincs, hagyd üresen: ''
    'email'          => '[email@cim.hu]',
    'phone'          => '[+36 20 123 4567]',
    'privacy_url'    => '/adatkezelesi-tajekoztato/', // Az adatkezelési tájékoztató oldalad URL-je (slug-ja)
    'effective_date' => '2025. 10. 12.' // Az impresszum hatálybalépésének dátuma
];

// A fordításokhoz szükséges text domain. CSERÉLD LE a saját témád text domain-jére!
$text_domain = 'riman-beauty';
// =============================================================

get_header(); ?>

<header class="page-header text-center">
    <div class="container">
        <h1 class="display-4"><?php esc_html_e( 'Legal Notice / Impressum', $text_domain ); ?></h1>
        <p class="lead text-muted">
            <?php 
                // A 'printf' segít beilleszteni a változót a lefordítható szövegbe.
                printf(
                    esc_html__( 'Effective: %s', $text_domain ),
                    esc_html( $provider_details['effective_date'] )
                ); 
            ?>
        </p>
    </div>
</header>

<section id="impress">
    <div class="container py-5">

        <div class="row">
            <div class="col-lg-10 mx-auto">

                <h2><?php esc_html_e( 'Service Provider Information', $text_domain ); ?></h2>
                <p><?php esc_html_e( 'The following information is provided in accordance with Hungarian and EU regulations (primarily Act CVIII of 2001 on electronic commerce services).', $text_domain ); ?></p>
                
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th scope="row" style="width: 30%;"><?php esc_html_e( 'Name', $text_domain ); ?></th>
                            <td><?php echo esc_html( $provider_details['name'] ); ?> <?php esc_html_e( '(sole proprietor)', $text_domain ); ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Registered Seat', $text_domain ); ?></th>
                            <td><?php echo esc_html( $provider_details['address'] ); ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Registration Number', $text_domain ); ?></th>
                            <td><?php echo esc_html( $provider_details['reg_number'] ); ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Registering Authority', $text_domain ); ?></th>
                            <td><?php esc_html_e( 'National Tax and Customs Administration (NAV)', $text_domain ); ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Tax ID', $text_domain ); ?></th>
                            <td><?php echo esc_html( $provider_details['tax_id'] ); ?></td>
                        </tr>
                        <?php if ( ! empty( $provider_details['vat_id'] ) ) : // Ez a sor csak akkor jelenik meg, ha ki van töltve a VAT ID. ?>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'EU VAT ID', $text_domain ); ?></th>
                            <td><?php echo esc_html( $provider_details['vat_id'] ); ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Email', $text_domain ); ?></th>
                            <td><a href="mailto:<?php echo esc_attr( $provider_details['email'] ); ?>"><?php echo esc_html( $provider_details['email'] ); ?></a></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Phone', $text_domain ); ?></th>
                            <td><a href="tel:<?php echo esc_attr( str_replace(' ', '', $provider_details['phone']) ); ?>"><?php echo esc_html( $provider_details['phone'] ); ?></a></td>
                        </tr>
                    </tbody>
                </table>

                <hr class="my-5">

                <h2><?php esc_html_e( 'Hosting Provider Information', $text_domain ); ?></h2>
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th scope="row" style="width: 30%;"><?php esc_html_e( 'Provider Name', $text_domain ); ?></th>
                            <td>Rackhost Zrt.</td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Provider Address', $text_domain ); ?></th>
                            <td>6722 Szeged, Tisza Lajos körút 41., Hungary</td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Provider Email', $text_domain ); ?></th>
                            <td><a href="mailto:info@rackhost.hu">info@rackhost.hu</a></td>
                        </tr>
                         <tr>
                            <th scope="row"><?php esc_html_e( 'Provider Website', $text_domain ); ?></th>
                            <td><a href="https://rackhost.hu" target="_blank" rel="noopener noreferrer">rackhost.hu</a></td>
                        </tr>
                    </tbody>
                </table>

                <hr class="my-5">

                <h2><?php esc_html_e( 'Data Protection', $text_domain ); ?></h2>
                <p>
                    <?php 
                        printf(
                            // Itt az %s helyére kerül a linkelt, lefordítható "Privacy Policy" szöveg.
                            wp_kses_post( __( 'For detailed information about how we handle your data, please read our <a href="%s">Privacy Policy</a>.', $text_domain ) ),
                            esc_url( site_url( $provider_details['privacy_url'] ) )
                        );
                    ?>
                </p>

                <hr class="my-5">

                <h2><?php esc_html_e( 'Dispute Resolution', $text_domain ); ?></h2>
                <p><?php esc_html_e( 'For any complaints, please contact us at the email address provided above.', $text_domain ); ?></p>
                <p>
                    <?php esc_html_e( 'In case of a consumer dispute, you may turn to the competent conciliation body. The Online Dispute Resolution (ODR) platform, provided by the European Commission, is also available for resolving disputes online.', $text_domain ); ?>
                </p>
                <ul>
                    <li><strong><?php esc_html_e( 'ODR Platform Link:', $text_domain ); ?></strong> <a href="https://ec.europa.eu/consumers/odr/" target="_blank" rel="noopener noreferrer">https://ec.europa.eu/consumers/odr/</a></li>
                    <li><strong><?php esc_html_e( 'Our email for ODR purposes:', $text_domain ); ?></strong> <?php echo esc_html( $provider_details['email'] ); ?></li>
                </ul>

            </div>
        </div>

    </div>
</section>

<?php get_footer(); ?>