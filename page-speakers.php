<?php
/**
 * Template Name: Speakers List
 *
 */

get_header(); ?>

<div id="content">

  <div class="section-container">

<div id="content-left" class="homepage-no-widgets">
	<h2 class="post-title"><?php echo get_the_title($post->ID) ?></h2>
<?php

$speakers = array(
  'post_type' => 'speakers',
  'orderby' => 'meta_value',
  'meta_key' => 'last_name',
  'order' => 'ASC'
  );

  $all_speakers = new WP_Query( $speakers );

?>

<?php if( $all_speakers->have_posts() ): ?>

    <?php while ( $all_speakers->have_posts() ) : $all_speakers->the_post(); ?>
      
      <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
      <div class="speaker">
      <?php 
if (has_post_thumbnail() ) {
	$small_image_url = wp_get_attachment_image_src( get_post_thumbnail_id(), 'small' );
	echo '<div class="headshot"><a href="' . $small_image_url[0] . '" title="' . the_title_attribute( 'echo=0' ) . '">';
	the_post_thumbnail( 'thumbnail', array( 'class' => 'alignleft' ) ); 
	echo '</a></div>';
}
?>
<div class="bio">
      <p><?php the_content(); ?></p>
      <?php 

$talks = get_posts(array(
								'post_type' => 'talks',
								'meta_query' => array(
									array(
										'key' => 'speakers', // name of custom field
										'value' => '"' . get_the_ID() . '"', // matches exaclty "123", not just 123. This prevents a match for "1234"
										'compare' => 'LIKE',
									)
								)
							));

							?>
							<?php if( $talks ): ?>
								<ul>
								<?php foreach( $talks as $talk ): ?>
									<li>
										<a href="<?php echo get_permalink( $talk->ID ); ?>">
											<?php echo get_the_title( $talk->ID ); ?>
										</a>
									</li>
								<?php endforeach; ?>
								</ul>
						<?php endif; ?>			  
</div>
</div>
      <hr>

      <?php endwhile ?>

  <?php endif; ?> 

<?php get_sidebar(); ?>
</div>
</div>
</div>
<?php get_footer(); ?>