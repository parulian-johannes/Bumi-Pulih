<?php
/**
 * Footer template backup.
 */
?>
</div>

<div class="site-footer-band">
<footer class="site-footer">
	<div class="site-footer__container">
		<div class="site-footer__inner">
		<div class="site-footer__brand">
			<div class="site-footer__logo"><?php echo esc_html( bpl_get_company_name() ); ?></div>
			<p><?php echo esc_html( bpl_get_company_tagline() ); ?></p>
			<a class="btn btn--small btn--whatsapp" href="<?php echo esc_url( bpl_get_whatsapp_link( 'Halo Bumi Pulih Lestari, saya ingin konsultasi.' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Konsultasi Sekarang', 'bumi-pulih-lestari' ); ?></a>
		</div>

		<div class="site-footer__nav">
			<h3><?php esc_html_e( 'Navigasi', 'bumi-pulih-lestari' ); ?></h3>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => 'bpl_footer_menu_fallback',
				)
			);
			?>
		</div>

		<div class="site-footer__contact">
			<h3><?php esc_html_e( 'Kontak', 'bumi-pulih-lestari' ); ?></h3>
			<p><?php echo esc_html( bpl_get_setting( 'office_address' ) ); ?></p>
			<p><a href="mailto:<?php echo esc_attr( bpl_get_contact_email() ); ?>"><?php echo esc_html( bpl_get_contact_email() ); ?></a></p>
			<p><a href="tel:<?php echo esc_attr( bpl_get_setting( 'office_phone' ) ); ?>"><?php echo esc_html( bpl_get_setting( 'office_phone' ) ); ?></a></p>
		</div>

		<div class="site-footer__social">
			<h3><?php esc_html_e( 'Terhubung', 'bumi-pulih-lestari' ); ?></h3>
			<a href="<?php echo esc_url( bpl_get_setting( 'linkedin_url' ) ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
			<a href="<?php echo esc_url( bpl_get_setting( 'instagram_url' ) ); ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
			<a href="<?php echo esc_url( bpl_get_setting( 'youtube_url' ) ); ?>" target="_blank" rel="noopener noreferrer">YouTube</a>
		</div>
		</div>

		<div class="site-footer__bottom">
		<p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( bpl_get_company_name() ); ?>. <?php esc_html_e( 'All rights reserved.', 'bumi-pulih-lestari' ); ?></p>
		<p><a href="#"><?php esc_html_e( 'Privacy Policy', 'bumi-pulih-lestari' ); ?></a></p>
		</div>
		</div>
	</div>
</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
