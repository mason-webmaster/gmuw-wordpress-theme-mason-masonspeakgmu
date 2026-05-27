<?php
/**
 * Template Name: Speakers and Talks Report
 *
 */

//Styles
echo '<style>';
echo 'body {font-family:arial;}';
echo 'body,table {font-size:0.9em;}';
echo 'table {border-collapse:collapse;}';
echo 'th,td {vertical-align:top; border:1px solid black;}';
echo 'ul.talks {padding-left:0; list-style-type:none;}';
echo 'ul.talks ul{margin-bottom:1em;}';
echo '</style>';

//Website title
echo '<h1>Mason Speakers</h1>';
//Page title
echo '<h2>'.get_the_title($post->ID).'</h2>';

//Configure list of speakers
$speakers = array(
  'post_type' => 'speakers', //'speakers' custom post type
  'orderby' => 'meta_value', //order by a certain post meta value
  'meta_key' => 'last_name', //specifically, order by the last_name field
  'order' => 'ASC' //and specically order in ascending order
  );

//Initialize count of speakers
$speaker_count=0;

//Open array of speakers as specified above
$all_speakers = new WP_Query($speakers);

//Begin output

//Output header
echo '<table>';

echo '<thead>';
echo '<tr>';
//echo '<th>#</th>';
//echo '<th>Post ID</th>';
echo '<th>Name</th>';
echo '<th>Image URL</th>';
echo '<th>Bio</th>';
echo '<th>Talks</th>';
echo '</tr>';
echo '</thead>';

echo '<tbody>';

//Do we have speakers?
if($all_speakers->have_posts()) {

	//Loop through speakers
  while ($all_speakers->have_posts()) {

  	//Load (next) post
		$all_speakers->the_post();
  	
  	//Increment speaker count
		$speaker_count++;

    //Store post ID
		$post_id = get_the_ID();

		//Begin speaker output
  	echo '<tr>';

		//echo '<td>'.$speaker_count.'</td>'; //Number in loop
    //echo '<td>'.$post_id.'</td>'; //Speaker post ID
    echo '<td>'.get_the_title().'</td>'; //Speaker post title (name)
		//Speaker post image
		echo '<td>';
			if (has_post_thumbnail() ) {
				$small_image_url = wp_get_attachment_image_src(get_post_thumbnail_id(),'small'); //Get URL of thumbnail size of post image
	    	echo '<a href="'.$small_image_url[0].'">'.$small_image_url[0].'</a>'; //Display link to image
			}	else {
				echo 'No image'; //Display 'no image' message
			}
		echo '</td>';
    echo '<td>'.get_the_content().'</td>'; //Speaker post content (bio)
    //Speaker talks
    echo '<td>';

		//Open array of talks for this speaker
		$talks = get_posts(array(
			'post_type' => 'talks', //'talks' post type
			'meta_query' => array(
				array(
					'key' => 'speakers', // name of custom field
					'value' => '"' . get_the_ID() . '"', // matches exaclty "123", not just 123. This prevents a match for "1234"
					'compare' => 'LIKE',
				)
			)
		));

		//Do we have talks for this speaker?
		if($talks){

			//Loop through talks
			foreach($talks as $talk){

				echo '<strong> '.get_the_title($talk->ID).'</strong><br style="mso-data-placement:same-cell;"/>'; //Talk post title

				echo '<strong>Description:</strong> '.$talk->post_content.'<br style="mso-data-placement:same-cell;"/>'; //Talk description

				echo '<strong>AV Requirements:</strong> ';
				$av_reqs=get_post_meta($talk->ID, 'av_requirements');
				foreach ($av_reqs as $av_req) {
					echo $av_req.'; ';
				}
				echo '<br style="mso-data-placement:same-cell;"/>';
				
				//Categories
				echo '<strong>Categories:</strong> ';
				//echo get_the_term_list($talk->ID,'categories','',', ','').'<br style="mso-data-placement:same-cell;"/>';
				$all_terms = get_the_terms($talk->ID,'categories');
				if($all_terms){
					foreach ($all_terms as $term) {
						echo $term->name.'; ';
					}						
				}
				echo '<br style="mso-data-placement:same-cell;"/>';
				echo '<br style="mso-data-placement:same-cell;"/>';

			}

		} else {
			echo 'No talks'; //Display 'no talks' message
		} 
    echo '</td>';

		//Finish speaker output
  	echo '</tr>';

  }

} 

//Finish output

echo '</tbody>';

echo '</table>';
