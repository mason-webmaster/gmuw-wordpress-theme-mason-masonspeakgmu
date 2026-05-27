<?php
/**
 * Single topic template
 *
 */

get_header(); ?>

<div id="content">

<div class="section-container">

<div id="content-left" class="homepage-no-widgets">

  <?php while ( have_posts() ) : the_post(); ?>


<div class="post-<?php the_ID(); ?>" <?php post_class(); ?>>
  <h2 class="post-title"><?php echo get_the_title($post->ID) ?></h2>
            <?php 

$posts = get_field('speakers');

if( $posts ): ?>
	<?php foreach( $posts as $p ): // variable must NOT be called $post (IMPORTANT) ?>
	    <p>
	    	<a href="<?php echo get_permalink( $p->ID ); ?>"><?php echo get_the_title( $p->ID ); ?></a>
	    </p>
	<?php endforeach; ?>
<?php endif; ?>
          <p><?php the_content(); ?></p>
          <p>A/V requirements: <?php the_field( 'av_requirements' ); ?></p>
</div>
  <?php endwhile; // end of the loop. ?>

<?php get_sidebar(); ?>

       </div>
     </div>
  </div>  
<?php get_footer(); ?>