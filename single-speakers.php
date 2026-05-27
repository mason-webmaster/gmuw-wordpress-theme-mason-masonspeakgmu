<?php
/**
 * Single speaker template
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
if (has_post_thumbnail() ) {
	$large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
	echo '<a href="' . $large_image_url[0] . '" title="' . the_title_attribute( 'echo=0' ) . '">';
	the_post_thumbnail( 'medium', array( 'class' => 'alignleft' ) ); 
	echo '</a>';
}
?>

  <p><?php the_content(); ?></p>
<?php 

$talks = get_posts(array(
	'post_type' => 'talks',
	'posts_per_page' => '-1',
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
  <?php endwhile; // end of the loop. ?>

<?php get_sidebar(); ?>

       </div>
     </div>
  </div>  
<?php get_footer(); ?>