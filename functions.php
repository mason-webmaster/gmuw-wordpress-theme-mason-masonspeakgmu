<?php

// update the '51' to the ID of your form
add_filter('gform_pre_render_1', 'populate_posts');
function populate_posts($form){
    
    foreach($form['fields'] as &$field){
        
        if($field['type'] != 'select' || strpos($field['cssClass'], 'populate-posts') === false)
            continue;
        
        // you can add additional parameters here to alter the posts that are retreieved
        // more info: http://codex.wordpress.org/Template_Tags/get_posts
        $posts = get_posts('post_type=talks&numberposts=-1&order=ASC&orderby=title');
        
        // update 'Select a Post' to whatever you'd like the instructive option to be
        $choices = array(array('text' => 'Select a Topic', 'value' => ' '));
        
        foreach($posts as $post){
            $choices[] = array('text' => $post->post_title, 'value' => $post->post_title);
        }
        
        $field['choices'] = $choices;
        
    }
    
    return $form;
}

class SH_Walker_TaxonomyDropdown extends Walker_CategoryDropdown{
 
    public function start_el(&$output, $data_object, $depth = 0, $args = [], $current_object_id = 0) {
        // In the parent class, $data_object represents the category/term object
        $category = $data_object;

        $pad = str_repeat('&nbsp;', $depth * 3);
        $cat_name = apply_filters('list_cats', $category->name, $category);
 
        if( !isset($args['value']) ){
            $args['value'] = ( $category->taxonomy != 'category' ? 'slug' : 'id' );
        }
 
        $value = ($args['value']=='slug' ? $category->slug : $category->term_id );
 
        $output .= "\t<option class=\"level-$depth\" value=\"".$value."\"";
        if ( isset($args['selected']) && $value === (string) $args['selected'] ){
            $output .= ' selected="selected"';
        }
        $output .= '>';
        $output .= $pad.$cat_name;
        if ( !empty($args['show_count']) )
            $output .= '&nbsp;&nbsp;('. $category->count .')';
 
        $output .= "</option>\n";
    }
 
}
