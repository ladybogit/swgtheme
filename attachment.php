<?php
get_header();
?>
<section class="page-wrap">
	<div class="container">
		<section class="row">
			<div class="col-lg-12">
				<h1 class="head1"><?php the_title(); ?></h1>
				<?php
				while ( have_posts() ) :
					the_post();
					echo wp_get_attachment_image( get_the_ID(), 'large', false, array( 'class' => 'img-fluid mb-3' ) );
					if ( has_excerpt() ) {
						echo '<div class="entry-caption">' . wp_kses_post( get_the_excerpt() ) . '</div>';
					}
				endwhile;
				?>
			</div>
		</section>
	</div>
</section>
<?php get_footer(); ?>
