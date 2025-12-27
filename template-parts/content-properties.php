<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package coates-sowards
 */

?>
			
			
			<?php if(is_archive('archive-properties') ) : ?>
			<div class="each-property-post col-sm-6 col-lg-4 card-cont d-flex align-items-stretch ">
			<?php else : '';
			endif; ?>
			<div class="card">
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<div class="property-image-container">
				<?php coates_sowards_post_thumbnail(); ?>
			</div>
			<div class="card-body property-description-container">
				<header class="entry-header">
					<?php
					if ( is_singular() ) :
						the_title( '<h1 class="entry-title pt-2 property-card-title-font">', '</h1>' );
					else :
						the_title( '<h2 class="entry-title pt-2 property-card-title-font"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
					endif;

					if ( 'post' === get_post_type() ) :
						?>
						<div class="entry-meta">
							<?php
							coates_sowards_posted_on();
							coates_sowards_posted_by();
							?>
						</div><!-- .entry-meta -->
					<?php endif; ?>
				</header><!-- .entry-header -->

				<div class="entry-content">
					<?php
					$city = get_field('city');
					$state = get_field('state');
					$zip_code = get_field('zip_code');
					$space_available = get_field('space_available');
					$gross_lease = get_field('gross_lease');
					$type = get_field('type');
					$description = get_field('description');
					$loopnet_link = get_field('loopnet_link') ? get_field('loopnet_link') : '';

			?>

			<section class="property-card-description">	
					<ul class="property-card-container property-card-font ps-0">
						<li class="pb-2"><?php echo $city; ?>, <?php echo $state; ?> <?php echo $zip_code; ?></li>
						<li><span class="fw-bold">Space Available:  </span><span><?php echo $space_available; ?> SF</span></li>
						
						<li><span class="fw-bold">Gross Lease:  </span><span><?php echo $gross_lease; ?></span> SF</li>
						
						<li><span class="fw-bold">Type:  </span><span><?php echo $type; ?></span></li>
						
						<li><span class="fw-bold">Description:  </span><span><?php echo $description; ?></span></li>
					</ul>
					<a class="properties-view-details" href="<?php echo $loopnet_link['url']; ?>" target="<?php echo $loopnet_link['target']; ?>"><?php echo $loopnet_link['title']; ?></a>
						
			</section>



					<?php
					the_content(
						sprintf(
							wp_kses(
								/* translators: %s: Name of current post. Only visible to screen readers */
								__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'coates-sowards' ),
								array(
									'span' => array(
										'class' => array(),
									),
								)
							),
							wp_kses_post( get_the_title() )
						)
					);

					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'coates-sowards' ),
							'after'  => '</div>',
						)
					);
					?>
				</div><!-- .entry-content -->

				<footer class="entry-footer">
					<?php coates_sowards_entry_footer(); ?>
				</footer><!-- .entry-footer -->
				</article><!-- #post-<?php the_ID(); ?> -->
				</div> <!-- .card -->
			<?php if(is_archive('archive-properties') ) : ?>
			</div>
			<?php else : '';
			endif; ?>
			
			
		
	
