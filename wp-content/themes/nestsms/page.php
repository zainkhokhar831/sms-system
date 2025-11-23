<!-- begin header here -->
 <?php get_header(); ?>
<!-- end header here -->

    <div id="body">
		<section id="content">
		<?php if ( have_posts() ) : the_post() ?>
			<article class="expanded">
				<h2><?php the_title(); ?></h2>
				<p><?php the_content(); ?></p>
			</article>
		<?php else: ?>
			<h2>Nothing found!</h2>
			<p>Sorry, but you are looking for something that isn't here.</p>
			<p><a href="<?php echo get_option( 'home' ); ?>">Back to Home</a></p>
		<?php endif; ?>

	</section>
        
        <!-- begin sidebar here -->
         <?php get_sidebar(); ?>
        <!-- end sidebar here -->
    </div>
    <!-- begin footer here -->
     <?php get_footer();?>
    <!-- end footer here -->