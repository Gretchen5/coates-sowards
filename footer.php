<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package coates-sowards
 */

?>

<footer id="colophon" class="site-footer">
	<div class="row gx-0 footer-container">
		<div class="col-xl-3 col-md-6 footer-branding">
			<a href="https://coatesandsowards.com/"><img src="<?php echo get_template_directory_uri(); ?>/images/logo-cs.svg" alt="Logo"></a>
		</div>
		<div class="col-xl-3 col-md-6">
			<h3>QUICK LINKS</h3>
			<ul>
				<li><a href="https://coatesandsowards.com/commercial-property-management/">Services</a></li>
				<li><a href="https://coatesandsowards.com/about/">About Us</a></li>
				<li><a href="https://coatesandsowards.com/archive-properties/">Properties for Lease</a></li>
				<li><a href="https://coatesandsowards.com/contact-us/">Contact Us</a></li>
			</ul>
		</div>
		<div class="col-xl-3 col-md-6">
			<h3>PROPERTY LOCATIONS</h3>
			<ul>
				<li>San Jose</li>
				<li>San Francisco Bay Area</li>
				<li>Silicon Valley</li>
				<li>Central Valley</li>
				<li>Central Coast</li>
			</ul>
		</div>
		<div class="col-xl-3 col-md-6 footer-col-4-icon">
			<h3>OUR OFFICE</h3>
			<p>1952 Camden Ave., Ste. 104<br>
				San Jose, CA 95124<br>
				(408) 371-8770</p>
			<a href="mailto:jason@coatesandsowards.com">jason@coatesandsowards.com</a>
			<a href="mailto:kevin@coatesandsowards.com">kevin@coatesandsowards.com</a>
			<a href="https://www.linkedin.com/in/kevin-coates-34716743/"><i class="fab fa-linkedin"></i></a>
		</div>
	</div>

</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>
<div class="site-info">
	<p>&copy; <?php echo date("Y"); ?> Coates & Sowards. All Rights Reserved</p>
</div><!-- .site-info -->

<!-- AOS Animate Part 2 - Animate on Scroll https://github.com/michalsnik/aos -->
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
	AOS.init();
</script>
</body>

</html>