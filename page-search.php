<?php
/**
 * Template Name: Search Page
 *
 */

get_header(); ?>

<div id="content">

  <div class="section-container">

<div id="content-left" class="homepage-no-widgets">
<?php

$talks = array(
  'post_type' => 'talks',
  'orderby' => 'title',
  'order' => 'ASC'
  );

  $all_talks = new WP_Query( $talks );

?>
<h2 class="post-title"><?php echo get_the_title($post->ID) ?></h2>
<?php echo $post->post_content; ?>
<p>Choose from categories or speakers then click the "submit" button. As an alternative, you may use keyword search below.</p>
<p>Categories: 
<?php $customPostTaxonomies = get_object_taxonomies('talks');
if(count($customPostTaxonomies) > 0)
{
     foreach($customPostTaxonomies as $tax)
     { $something = array(
	'orderby'            => 'NAME',
	'name'				=> 'categories', 
	'order'              => 'ASC',
	'show_count'         => 0,
	'hide_empty'         => 1, 
	'exclude'            => '',
	'echo'               => 1,
	'selected'           => 0,
	'hierarchical'       => 1, 
	'id'                 => 'talkselect',
	'tab_index'          => 0,
	'taxonomy'           => $tax,
	'hide_if_empty'      => false,
	'walker'			=> new SH_Walker_TaxonomyDropdown(),
	'value'				=> 'slug'
); }
}?>

	

	<form id="searchCategories" action="<?php bloginfo('url'); ?>" method="get" class="searchandfilter">
	<ul><li><a id="searchCategoriesViewAll" href="../topics">View All Topics</a> or
	<?php wp_dropdown_categories( $something ); ?>
	<input type="submit" />
	</li></ul>
	</form>
	</li>
</p>
<p>Speakers: 

<?php
	$args = array( 'post_type' => 'speakers', 'meta_key' => 'last_name', 'orderby' => 'meta_value', 'posts_per_page' => -1, 'order'=> 'ASC' );
	$mypostype = get_posts($args);
	if($mypostype) : ?>
	<form id="searchSpeakers" action="<?php bloginfo('url'); ?>" method="get" class="searchandfilter">
	<ul>
	<li><a id="searchSpeakersViewAll" href="../speakers">View All</a> or <select id="myselect" name="name" class"postform">
	<?php foreach ( $mypostype as $mypost  ) : ?>
	<option value="<?php echo $mypost->post_name; ?>"><?php echo $mypost->last_name; ?>, <?php echo $mypost->first_name; ?> </option>
	<?php endforeach; ?>
	 </select></li>
	 <li><input type="submit"/></li>
	</ul>
	</form>
<?php endif ?>
</p>

<p>Keyword Search: <div id="searchKeywords"><?php echo do_shortcode('[searchandfilter fields="search" post_types="speakers,talks"]'); ?></div></p>

<?php get_sidebar(); ?>
</div>
</div>
</div>
<?php get_footer(); ?>