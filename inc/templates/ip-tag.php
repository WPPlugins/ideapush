<?php
/**
 * The template for displaying ip-tag archive pages
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">

		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<?php
					the_archive_title( '<h1 class="page-title">', '</h1>' );
					the_archive_description( '<div class="taxonomy-description">', '</div>' );
				?>
			</header><!-- .page-header -->
            
            
            
            

			<?php
            
            //get options
            $options = get_option('idea_push_settings');            
            
            $primaryColor = esc_html($options['idea_push_primary_link_colour']);
            
            //lets output some css
            echo '<style>
            
            .ideapush-container i {color: '.$primaryColor.';}
            
            .ideapush-container a {color: '.$primaryColor.';}
            
            .submit-new-idea,.submit-new-idea:hover,.submit-new-idea:focus  {background: '.$primaryColor.';}
            
            .ideapush-container .idea-item-tag:hover, .ideapush-container .idea-item-file:hover {color: '.$primaryColor.'; border-color: '.$primaryColor.';}
            
            .ideapush-dialog .ui-button,.ideapush-dialog .ui-button:hover,.ideapush-dialog .ui-button:focus  {background: '.$primaryColor.'; border-color: '.$primaryColor.';}
            
            .ideapush-dialog .close-button {color: '.$primaryColor.';, border-color: '.$primaryColor.';}
            
            .admin-star-outer,.admin-star-outer-large {background: '.$primaryColor.';}
            
            
            </style>';
            
            
            
            
            
            
            
            echo '<div class="ideapush-container">';
//            echo '<div class="ideapush-container-ideas">';
            echo '<ul class="dynamic-idea-listing">';
            
			// Start the Loop.
			while ( have_posts() ) : the_post();

                $ideaPost = get_post();
            
            
            
                $getTerms = get_the_terms($ideaPost->ID, 'status' );  
          
                foreach($getTerms as $term) {
                    $status = $term->name;    
                } 
                $status = strtolower(str_replace(" ","-",$status));
                
 
                $boardSettings = idea_push_get_board_settings(idea_push_get_board_id_from_post_id($ideaPost->ID));
                
                
            
                
            
            
            
                $html = '<li class="idea-item">';
            
                //left side
                $html .= '<div class="idea-item-left">';
            
                    $html .= idea_push_vote_part($ideaPost->ID,$status,$boardSettings);
           
                $html .= '</div>'; //end left side
                
            
                //right side
                $html .= '<div class="idea-item-right">';
                
                    $html .= '<div class="idea-item-right-inner">';
                    
                        //title
                        $html .= '<a href="'.esc_url(get_post_permalink($ideaPost->ID)).'" class="idea-title">'.get_the_title().'</a>';
                
                        
                        //get the meta
                        $html .= idea_push_get_idea_meta($ideaPost,$status,$boardSettings);
                        
                
                        
                        //get the content
                        $html .= '<div class="idea-item-content-container">';
                            if(strlen($ideaPost->post_content)>200){
                                $readMore = '... <a class="idea-read-more" href="'.esc_url(get_post_permalink($ideaPost->ID)).'">'.__('Read more','ideapush').'...</a>';
                            } else {
                                $readMore = '';   
                            }
    
                            $html .= '<span class="idea-item-content">'.substr(esc_html($ideaPost->post_content),0,200).'</span>'.$readMore;
                        $html .= '</div>';
    
                
                        //get attachment and tags
                        $html .=  idea_push_get_tags_and_attachments($ideaPost->ID);
                    
                    $html .= '</div>';
                $html .= '</div>';
            
            $html .= '</li>';  
            
            echo $html;
            
            
            
			// End the loop.
			endwhile;
            
            echo '</ul></div>';
            
            
			// Previous/next page navigation.
			the_posts_pagination( array(
				'prev_text'          => __( 'Previous page', 'ideapush' ),
				'next_text'          => __( 'Next page', 'ideapush' ),
				'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( 'Page', 'ideapush' ) . ' </span>',
			) );

		// If no content, include the "No posts found" template.
		else :
			echo '<div>'.__( 'There are no ideas found for this tag.', 'ideapush' ).'</div>';
		endif;
		?>

		</main><!-- .site-main -->
	</div><!-- .content-area -->

<?php get_sidebar(); ?>
<?php get_footer(); ?>
