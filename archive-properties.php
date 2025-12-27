
<?php
/**
 * The template for displaying properties archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package coates-sowards
 */

get_header();
?>

<?php
	$background_image = get_field('background_image', 'option') ? 'background-image: url(' . get_field('background_image', 'option') . ');' : '';
	$masthead_height = get_field('masthead_height', 'option') ? 'height: ' . get_field('masthead_height', 'option') . ';' : '';
	$heading = get_field('heading', 'option');
?>

<section class="masthead" style="<?php echo $background_image . $masthead_height . $background_color; ?> background-size: cover; background-repeat: no-repeat; background-position: center; position: relative;">
		<div class="masthead-heading-container overlay d-flex justify-content-center align-items-center">
			<h1 class="text-white text-center" style="font-size: 50px;"><?php echo $heading; ?></h1>
		</div>
	</div>
</section>
<section class="properties-subnav">
	<menu class="subnav container">
	<p>Featured Commercial Properties  |  <a href="http://coatesandsowards.com/properties/complete-listings/">Complete Listings</a></p>
	</menu>
	<hr class="full-hr">
</section>
	<main id="primary" class="site-main">
		<section class="properties mt-5 mt-lg-3">

			<?php if ( have_posts() ) : ?>

				<header class="page-header">
				<h1 class="properties-archive-title py-4">Featured Commercial Properties</h1>
					<?php
					the_archive_description( '<div class="archive-description">', '</div>' );
					?>
				</header><!-- .page-header -->
				<div class="properties-post-container container row">
					<?php
					/* Start the Loop */
					while ( have_posts() ) :
						the_post(); 

						/*
						* Include the Post-Type-specific template for the content.
						* If you want to override this in a child theme, then include a file
						* called content-___.php (where ___ is the Post Type name) and that will be used instead.
						*/

						get_template_part( 'template-parts/content-properties', get_post_format() ); 

					endwhile; 

					the_posts_navigation();

				else :

					get_template_part( 'template-parts/content', 'none' );

				endif;
				?>
			</div>
			<div class="properties-cta d-flex justify-content-center align-items-center">
				<a class="btn-cta btn-solid-blue" href="https://www.loopnet.com/company/coates-sowards-inc/campbell-ca/85cgb21/" target="_blank">SEE MORE PROPERTIES ON LOOPNET</a>
			</div>
		</section>
	</main><!-- #main -->

<?php
get_footer();
