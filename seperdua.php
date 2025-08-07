<?php
/*
Plugin Name: Fungsi Tambahan
Plugin URI: https://wppagebuilders.com
Description: Custom Plugin for adding custom code
Version: 1.0.0
Author: WPPagebuilders
Author URI: https://wppagebuilders.com/
License: GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/
add_shortcode('currentuser','wpp_current_user');
function wpp_current_user(){
	$current_user= wp_get_current_user();
	$first_name = $current_user-> first_name;
	return $first_name;
}

//Remove Divi Projects Post Type

add_action( 'init', 'remove_divi_project_post_type' );

if ( ! function_exists( 'remove_divi_project_post_type' ) ) {
  function remove_divi_project_post_type(){
    unregister_post_type( 'project' );
    unregister_taxonomy( 'project_category' );
    unregister_taxonomy( 'project_tag' );
  }
}

//Remove Divi Projects Post Type End

//Display comment count
add_shortcode('totalcomments','wpp_totalcomment');
function wpp_totalcomment() {
    $gettotalcomments = get_comments_number();
    
    return $gettotalcomments;
}
//Display comment count end

//Remove website field on comment
add_filter('comment_form_default_fields', 'website_remove');
  function website_remove($fields)
       {
         if(isset($fields['url']))
         unset($fields['url']);
         return $fields;
       }

/*Hide pages from searc results. 
The following snippet displays only
the default post type on the search results page*/

if (!is_admin()) {
  function search_filter_pages($query) {
    if ($query->is_search) {
  $query->set('post_type', 'post');
}
  return $query;
}
  add_filter('pre_get_posts','search_filter_pages');
}

/* remove Patterns */

function example_theme_support() {
    remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'example_theme_support' );

/* Gutenberg Editor Text Size */

function wpb_gutenberg_editor_styles() {
    echo '
        <style>
            .edit-post-visual-editor, .edit-post-visual-editor p,
            .editor-rich-text__tinymce.mce-content-body {
	      font-size: 18px;
		  font-family: Inter, Times, serif;
		  font-weight: 400;
	      line-height:1.4;
          }
		  
		  .block-editor-block-list__block, .wp-block, .is-selected, .wp-block-list-item, .block-editor-block-list__layout
		  
		  {
	      font-size: 18px;
		  font-family: Inter, Times, serif;
		  font-weight: 400;
	      line-height:1.4;
          }
		  
		  .edit-post-visual-editor, .edit-post-visual-editor h1,
            .editor-rich-text__tinymce.mce-content-body {
	      font-size: 34px;
		  font-weight: 700;
	      line-height: 1.4;
          }
		  
		  .edit-post-visual-editor, .edit-post-visual-editor h2,
            .editor-rich-text__tinymce.mce-content-body {
	      font-size: 30px;
		  font-weight: 700;
	      line-height: 1.4;
          }
		  
		  .edit-post-visual-editor, .edit-post-visual-editor h3,
            .editor-rich-text__tinymce.mce-content-body {
	      font-size: 26px;
		  font-weight: 700;
	      line-height: 1.4;
          }
		  
		  .edit-post-visual-editor, .edit-post-visual-editor h4,
            .editor-rich-text__tinymce.mce-content-body {
	      font-size: 22px;
		  font-weight: 700;
	      line-height: 1.4;
          }
		  
		  .editor-visual-editor__post-title-wrapper, .edit-post-visual-editor__post-title-wrapper {
line-height:1.4;
}
        </style>
    ';
}
add_action( 'admin_head', 'wpb_gutenberg_editor_styles' );

/* Gutenberg Editor Text Size End*/

/* Display the last updated date of posts. Use the shortcode [last_modified] */

function last_modified_shortcode() {
    $last_modified = get_post_modified_time( 'M j, Y', false );
    return "Last updated on " . $last_modified;
}

add_shortcode('last_modified', 'last_modified_shortcode');

/* Display the last updated date of posts. Use the shortcode [last_modified] End */

/* Display estimated reading time */

function reading_time() {
$content = get_post_field( 'post_content', $post->ID );
$word_count = str_word_count( strip_tags( $content ) );
$readingtime = ceil($word_count / 260);

if ($readingtime == 1) {
$timer = " minute read";
} else {
$timer = " minutes read";
}
$totalreadingtime = $readingtime . $timer;

return $totalreadingtime;
}
add_shortcode('wpbread', 'reading_time');

/* Display estimated reading time end*/

/* Pin Comment*/

function wpp_pin_comment() {
    add_meta_box(
        'pin_comment_meta_box',
        __('Pin Comment', 'textdomain'),
        'wpp_render_meta_box',
        'comment',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes_comment', 'wpp_pin_comment');

function wpp_render_meta_box($comment) {
    $is_pinned = get_comment_meta($comment->comment_ID, '_pin_comment', true);
    wp_nonce_field('save_pin_comment_meta_box', 'pin_comment_meta_box_nonce');
    ?>
    <p>
        <label for="pin-comment"><?php _e('Pin this comment:', 'textdomain'); ?></label>
        <input type="checkbox" name="pin-comment" id="pin-comment" <?php checked($is_pinned, '1'); ?> value="1" />
    </p>
    <?php
}

function save_pin_comment_meta_box($comment_id) {
    if (!isset($_POST['pin_comment_meta_box_nonce']) || !wp_verify_nonce($_POST['pin_comment_meta_box_nonce'], 'save_pin_comment_meta_box')) {
        return;
    }

    if (isset($_POST['pin-comment'])) {
        update_comment_meta($comment_id, '_pin_comment', '1');
    } else {
        delete_comment_meta($comment_id, '_pin_comment');
    }
}
add_action('edit_comment', 'save_pin_comment_meta_box');
add_action('wp_insert_comment', 'save_pin_comment_meta_box');

function wpp_comments_order($comments) {
    $pinned_comments = [];
    $regular_comments = [];

    foreach ($comments as $comment) {
        if (get_comment_meta($comment->comment_ID, '_pin_comment', true) == '1') {
            $pinned_comments[] = $comment;
        } else {
            $regular_comments[] = $comment;
        }
    }

    return array_merge($pinned_comments, $regular_comments);
}
add_filter('comments_array', 'wpp_comments_order', 10, 2);

function add_pinned_comment_class($classes, $class, $comment_id) {
    if (get_comment_meta($comment_id, '_pin_comment', true) == '1') {
        $classes[] = 'pinned-comment';
    }
    return $classes;
}
add_filter('comment_class', 'add_pinned_comment_class', 10, 3);

/* Pin Comment End*/

function my_custom_password_form_no_label() {
	global $post;
	$label = 'pwbox-' . ( empty( $post->ID ) ? rand() : $post->ID );
	$output = '
	<div class="password-protected-section">
		<div class="password_protected_form_container">
			<form action="' . esc_url( site_url( 'wp-login.php?action=postpass', 'login_post' ) ) . '" class="form-inline post-password-form" method="post">
				<p>' . __( 'Enter your password below to view the content. You can get it <a href="https://utilizewp.com/gumroad/seo-foundation/">here</a>.' ) . '</p>
				<input name="post_password" id="' . $label . '" type="password" class="form-control" placeholder="' . esc_attr__( 'Password' ) . '" />
				<button type="submit" name="Submit" class="button-primary">' . esc_attr_x( 'View content', 'post password form' ) . '</button>
			</form>
		</div>
	</div>';
return $output;
}
add_filter('the_password_form', 'my_custom_password_form_no_label', 99);