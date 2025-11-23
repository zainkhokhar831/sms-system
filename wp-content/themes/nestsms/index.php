<!-- begin header here -->
 <?php get_header(); ?>
<!-- end header here -->

    <div id="body">
		<section id="content">
	    <article>
			<h2>Introduction to AFA Bulk SMS</h2>
			<p>Lorem ipsum, dolor sit amet consectetur adipisicing, elit. Commodi inventore necessitatibus distinctio dolore placeat sunt, eaque animi beatae minus odio eveniet ipsa suscipit nemo magni magnam excepturi minima assumenda odit repellendus aliquam, id? Doloremque consequatur rem eum sequi officiis aspernatur voluptatibus eius sunt vel possimus, </p>		
		</article>

		<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post() ?>
			<article class="expanded">
				<h2><?php the_title(); ?></h2>
				<div class="article-info">
					Posted on <time datetime="2013-05-14"><?php the_time('F jS Y'); ?></time> 
					Posted by <a href="#" rel="author"><?php the_author(); ?></a>
					Posted in <a href="#" rel="author"><?php the_category(', ')?></a>
					Comments <?php comments_number( 'No comment', 'One Comment', '% comments' ); ?>
				</div>
				<p><?php the_excerpt(); ?></p>
				<a href="<?php echo the_permalink(); ?>" class="button">Read more</a>
			</article>
		<?php endwhile ?>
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