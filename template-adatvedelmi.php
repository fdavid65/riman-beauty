<?php
/**
 * Template Name: Adatkezelési Tájékoztató
 * Description: GDPR-kompatibilis, többnyelvűsítésre előkészített Adatkezelési Tájékoztató sablon.
 *
 * --- HASZNÁLATI ÚTMUTATÓ ---
 * 1. Töltsd ki a lenti "FONTOS BEÁLLÍTÁSOK" szekciót a saját adataiddal (ezek megegyeznek az impresszum sablonéval).
 * 2. Cseréld le a '$text_domain' változó értékét a saját WordPress témád text domain-jére.
 * 3. Töltsd fel ezt a fájlt az aktív WordPress témád mappájába.
 * 4. Hozz létre egy új oldalt a WordPressben (pl. "Adatkezelési Tájékoztató"), válaszd ki sablonnak ezt a fájlt, majd tedd közzé.
 * 5. Fordítsd le a szövegeket a Loco Translate segítségével.
 * 6. Ellenőrizd és egészítsd ki a "Konkrét adatkezelési tevékenységek" részt a saját weboldalad funkcióinak megfelelően!
 */

// === FONTOS BEÁLLÍTÁSOK: Itt add meg a saját adataidat! ===
$data_controller_details = [
    'name'           => '[Vállalkozó Teljes Neve]',
    'address'        => '[Irányítószám, Város, Utca, Házszám]',
    'reg_number'     => '[Egyéni Vállalkozó Nyilvántartási Száma]',
    'tax_id'         => '[Adószámod]',
    'email'          => '[email@cim.hu]',
    'phone'          => '[+36 20 123 4567]',
    'website_url'    => get_site_url(),
    'effective_date' => '2025. 10. 12.' // A tájékoztató hatálybalépésének dátuma
];

// A fordításokhoz szükséges text domain. CSERÉLD LE a saját témád text domain-jére!
$text_domain = 'riman-beauty';
// =============================================================

get_header(); ?>

<header class="page-header text-center">
    <div class="container">
        <h1 class="display-4"><?php esc_html_e( 'Privacy Policy', $text_domain ); ?></h1>
        <p class="lead text-muted">
            <?php 
                printf(
                    esc_html__( 'Effective: %s', $text_domain ),
                    esc_html( $data_controller_details['effective_date'] )
                ); 
            ?>
        </p>
    </div>
</header>

<section id="privacy-policy">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">

                <h2>1. <?php esc_html_e( 'Introduction', $text_domain ); ?></h2>
                <p><?php printf( esc_html__( 'This Privacy Policy outlines how %s ("we", "us", "our") collects, uses, and protects your personal data when you visit our website (%s). We are committed to protecting your privacy in accordance with the General Data Protection Regulation (EU) 2016/679 (GDPR) and relevant Hungarian legislation.', $text_domain ), esc_html( $data_controller_details['name'] ), esc_html( $data_controller_details['website_url'] ) ); ?></p>

                <hr class="my-5">

                <h2>2. <?php esc_html_e( 'Data Controller Information', $text_domain ); ?></h2>
                <p><?php esc_html_e( 'The entity responsible for processing your data is:', $text_domain ); ?></p>
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th scope="row" style="width: 30%;"><?php esc_html_e( 'Name', $text_domain ); ?></th>
                            <td><?php echo esc_html( $data_controller_details['name'] ); ?> <?php esc_html_e( '(sole proprietor)', $text_domain ); ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Registered Seat', $text_domain ); ?></th>
                            <td><?php echo esc_html( $data_controller_details['address'] ); ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Email (for data protection inquiries)', $text_domain ); ?></th>
                            <td><a href="mailto:<?php echo esc_attr( $data_controller_details['email'] ); ?>"><?php echo esc_html( $data_controller_details['email'] ); ?></a></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Phone', $text_domain ); ?></th>
                            <td><a href="tel:<?php echo esc_attr( str_replace(' ', '', $data_controller_details['phone']) ); ?>"><?php echo esc_html( $data_controller_details['phone'] ); ?></a></td>
                        </tr>
                    </tbody>
                </table>

                <hr class="my-5">

                <h2>3. <?php esc_html_e( 'Specific Data Processing Activities', $text_domain ); ?></h2>
                <p><?php esc_html_e( 'Below we detail the specific purposes for which we process your data, the legal basis for doing so, the types of data involved, and the duration of storage.', $text_domain ); ?></p>

                <h3>3.1. <?php esc_html_e( 'Contact Form', $text_domain ); ?></h3>
                <ul>
                    <li><strong><?php esc_html_e( 'Purpose:', $text_domain ); ?></strong> <?php esc_html_e( 'To respond to your inquiries and provide you with the information you requested.', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Legal Basis:', $text_domain ); ?></strong> <?php esc_html_e( 'Your explicit consent, given by ticking the checkbox and submitting the form (GDPR Art. 6(1)(a)).', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Data Processed:', $text_domain ); ?></strong> <?php esc_html_e( 'Name, email address, message content, and IP address.', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Duration:', $text_domain ); ?></strong> <?php esc_html_e( 'Until the inquiry is fully resolved, or for a maximum of 1 year after the last communication.', $text_domain ); ?></li>
                </ul>

                <h3>3.2. <?php esc_html_e( 'Cookies', $text_domain ); ?></h3>
                <p><?php esc_html_e( 'Our website uses cookies. Cookies are small text files that your browser stores on your device. We use them to ensure the basic functionality of the site (essential cookies) and, with your consent, to analyze website traffic (analytics cookies).', $text_domain ); ?></p>
                <ul>
                    <li><strong><?php esc_html_e( 'Essential Cookies:', $text_domain ); ?></strong> <?php esc_html_e( 'These are necessary for the website to function. The legal basis is our legitimate interest in providing a functional website (GDPR Art. 6(1)(f)).', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Analytics/Marketing Cookies:', $text_domain ); ?></strong> <?php esc_html_e( 'These are used only with your explicit consent, typically granted via a cookie consent banner (GDPR Art. 6(1)(a)).', $text_domain ); ?></li>
                </ul>
                <p><?php esc_html_e( 'You can manage or delete cookies at any time through your browser settings.', $text_domain ); ?></p>
                
                <?php /* FONTOS: Ha használsz pl. Google Analytics-et, ezt a részt ne töröld, hanem egészítsd ki!
                <h3>3.3. <?php esc_html_e( 'Website Analytics', $text_domain ); ?></h3>
                <p><?php esc_html_e( 'We use Google Analytics to collect anonymous statistics about website usage. This helps us improve our services.', $text_domain ); ?></p>
                <ul>
                    <li><strong><?php esc_html_e( 'Purpose:', $text_domain ); ?></strong> <?php esc_html_e( 'To understand user behavior and improve website performance.', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Legal Basis:', $text_domain ); ?></strong> <?php esc_html_e( 'Your explicit consent, given via our cookie consent banner (GDPR Art. 6(1)(a)).', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Data Processed:', $text_domain ); ?></strong> <?php esc_html_e( 'Anonymized IP address, browser type, device type, pages visited, time spent on site.', $text_domain ); ?></li>
                </ul>
                */ ?>

                <hr class="my-5">

                <h2>4. <?php esc_html_e( 'Data Processors', $text_domain ); ?></h2>
                <p><?php esc_html_e( 'We use third-party services (Data Processors) to operate our website. These processors are contractually bound to protect your data.', $text_domain ); ?></p>
                <ul>
                    <li>
                        <strong><?php esc_html_e( 'Hosting Provider:', $text_domain ); ?></strong>
                        <ul>
                            <li><?php esc_html_e( 'Name: Rackhost Zrt.', $text_domain ); ?></li>
                            <li><?php esc_html_e( 'Address: 6722 Szeged, Tisza Lajos körút 41., Hungary', $text_domain ); ?></li>
                            <li><?php esc_html_e( 'Activity: Website hosting and server maintenance.', $text_domain ); ?></li>
                        </ul>
                    </li>
                    <?php /* Itt add meg a többi adatfeldolgozódat, pl. Google Analytics, Mailchimp, stb.
                    <li>
                        <strong><?php esc_html_e( 'Analytics Provider:', $text_domain ); ?></strong>
                        <ul>
                            <li><?php esc_html_e( 'Name: Google LLC', $text_domain ); ?></li>
                            <li><?php esc_html_e( 'Address: 1600 Amphitheatre Parkway, Mountain View, CA 94043, USA', $text_domain ); ?></li>
                            <li><?php esc_html_e( 'Activity: Website traffic analysis.', $text_domain ); ?></li>
                        </ul>
                    </li>
                    */ ?>
                </ul>

                <hr class="my-5">

                <h2>5. <?php esc_html_e( 'Your Rights Regarding Your Data', $text_domain ); ?></h2>
                <p><?php esc_html_e( 'Under the GDPR, you have the following rights:', $text_domain ); ?></p>
                <ul>
                    <li><strong><?php esc_html_e( 'Right of Access:', $text_domain ); ?></strong> <?php esc_html_e( 'You can request a copy of the personal data we hold about you.', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Right to Rectification:', $text_domain ); ?></strong> <?php esc_html_e( 'You can request to correct any inaccurate or incomplete data.', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Right to Erasure ("Right to be Forgotten"):', $text_domain ); ?></strong> <?php esc_html_e( 'You can request the deletion of your personal data under certain conditions.', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Right to Restrict Processing:', $text_domain ); ?></strong> <?php esc_html_e( 'You can request that we limit the processing of your data.', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Right to Data Portability:', $text_domain ); ?></strong> <?php esc_html_e( 'You can request to receive your data in a machine-readable format.', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Right to Object:', $text_domain ); ?></strong> <?php esc_html_e( 'You can object to the processing of your data, especially for direct marketing purposes.', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Right to Withdraw Consent:', $text_domain ); ?></strong> <?php esc_html_e( 'You can withdraw your consent at any time where processing is based on consent.', $text_domain ); ?></li>
                </ul>
                <p><?php printf( esc_html__( 'To exercise any of these rights, please contact us at %s.', $text_domain ), '<a href="mailto:'.esc_attr($data_controller_details['email']).'">'.esc_html($data_controller_details['email']).'</a>' ); ?></p>

                <hr class="my-5">

                <h2>6. <?php esc_html_e( 'Legal Remedies', $text_domain ); ?></h2>
                <p><?php esc_html_e( 'If you believe your data protection rights have been violated, you have the right to lodge a complaint with the supervisory authority.', $text_domain ); ?></p>
                <ul>
                    <li><strong><?php esc_html_e( 'Authority:', $text_domain ); ?></strong> <?php esc_html_e( 'National Authority for Data Protection and Freedom of Information (NAIH)', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Address:', $text_domain ); ?></strong> <?php esc_html_e( '1055 Budapest, Falk Miksa utca 9-11., Hungary', $text_domain ); ?></li>
                    <li><strong><?php esc_html_e( 'Website:', $text_domain ); ?></strong> <a href="http://www.naih.hu" target="_blank" rel="noopener noreferrer">www.naih.hu</a></li>
                </ul>

            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>