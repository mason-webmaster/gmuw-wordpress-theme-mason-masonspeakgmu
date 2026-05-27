<?php
/**
 * Template Name: Topics List
 *
 */

get_header(); ?>

<div id="content">

  <div class="section-container">

<div id="content-left" class="homepage-no-widgets">
	<h2 class="post-title"><?php echo get_the_title($post->ID) ?></h2>
<?php

$talks = array(
  'post_type' => 'talks',
  'orderby' => 'title',
  'order' => 'ASC'
  );

  $all_talks = new WP_Query( $talks );

?>

<?php if( $all_talks->have_posts() ): ?>

    <?php while ( $all_talks->have_posts() ) : $all_talks->the_post(); ?>
      
      <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
      <p><?php the_content(); ?></p>
      <?php 

$posts = get_field('speakers');

if( $posts ): ?>
	<?php foreach( $posts as $p ): // variable must NOT be called $post (IMPORTANT) ?>
	    <p>
	    	<a href="<?php echo get_permalink( $p->ID ); ?>"><?php echo get_the_title( $p->ID ); ?></a>
	    </p>
	<?php endforeach; ?>
						<?php endif; ?>			  
      <hr>

      <?php endwhile ?>

  <?php endif; ?> 


<?php get_sidebar(); ?>
</div>
</div>
</div>
<?php get_footer(); ?>