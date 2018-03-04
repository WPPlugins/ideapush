<?php

function idea_push_header_render_output($boardNumber,$showing){
    
    $individualBoardSetting = idea_push_get_board_settings($boardNumber);
    
    //declare standard variables
    $boardId = $individualBoardSetting[0];
    $boardName = $individualBoardSetting[1];
    $voteThreshold = $individualBoardSetting[2];
    $holdIdeas = $individualBoardSetting[3];
    $showComments = $individualBoardSetting[4];
    $showTags = $individualBoardSetting[5];
    $showAttachments = $individualBoardSetting[6];
    $showBoardTitle = $individualBoardSetting[7];
    $showVoteTarget = $individualBoardSetting[8];
    $guestAccess = $individualBoardSetting[9];
    $downVoting = $individualBoardSetting[10];
    
    
    $currentUserId = idea_push_check_if_non_logged_in_user_is_guest();
    
    //get options
    $options = get_option('idea_push_settings');
    
    //get query strings
    if(isset($_GET['showing'])){
        $defaultShowing = sanitize_text_field($_GET['showing']);
    } elseif(strlen($showing) > 0){
        $defaultShowing = $showing;    
    } else {
        $defaultShowing = 'Popular';    
    }
    
    if(isset($_GET['status'])){
        $defaultStatus = sanitize_text_field($_GET['status']);
    } else {
        $defaultStatus = $options['idea_push_change_open_status'];    
    }
    
    if(isset($_GET['tag'])){
        $defaultTag = sanitize_text_field($_GET['tag']);
    } else {
        $defaultTag = 'all';    
    }
    
    
    
    $html = '';
    
    //filter
    $html .= '<div class="ideapush-idea-filter">';

        $html .= __( 'Showing', 'ideapush' );
        $html .= '<select class="ideapush-sort">';



            function idea_push_check_default_showing($optionValue,$defaultShowing){

                if($optionValue == $defaultShowing){
                    return 'selected="selected"';
                } else {
                    return '';
                }

            }

            $html .= '<option value="popular" '.idea_push_check_default_showing('Popular',$defaultShowing).'>Popular</option>';
            $html .= '<option value="recent" '.idea_push_check_default_showing('Recent',$defaultShowing).'>Recent</option>';
            $html .= '<option value="trending" '.idea_push_check_default_showing('Trending',$defaultShowing).'>Trending</option>';

            //only show this option if logged in
            if($currentUserId !== false){
                $html .= '<option value="'.$currentUserId.'" '.idea_push_check_default_showing('My',$defaultShowing).'>My</option>';
                
                $html .= '<option value="my-voted" '.idea_push_check_default_showing('My Voted',$defaultShowing).'>My Voted</option>';
            }



        $html .= '</select>

        <select class="width_select">
         <option class="width_option"></option>
        </select>

        ';

        $html .= ' '.__( 'ideas that are', 'ideapush' );
        $html .= '<select class="ideapush-status-filter">';

            //here we are going to see if theres settings saying these statuses need to be renamed
            //common function to check setting and return either default or setting
            function idea_push_check_status_names($statusOption,$defaultName){
                if(strlen($statusOption)>0){
                    return $statusOption;
                } else {
                    return $defaultName; 
                }   
            }



            function idea_push_check_default_status($optionValue,$defaultStatus,$actualOptionValue){

                if($optionValue == $defaultStatus){

                    global $idea_push_the_value_of_the_status;

                    $idea_push_the_value_of_the_status = $actualOptionValue;


                    return 'selected="selected"';

                } else {
                    return '';
                }

            }

            $openSelected = idea_push_check_default_status(idea_push_check_status_names($options['idea_push_change_open_status'],'Open'),$defaultStatus,'open');

            $reviewedSelected = idea_push_check_default_status(idea_push_check_status_names($options['idea_push_change_reviewed_status'],'Reviewed'),$defaultStatus,'reviewed');

            $approvedSelected = idea_push_check_default_status(idea_push_check_status_names($options['idea_push_change_approved_status'],'Approved'),$defaultStatus,'approved');

            $declinedSelected = idea_push_check_default_status(idea_push_check_status_names($options['idea_push_change_declined_status'],'Declined'),$defaultStatus,'declined');

            $inProgressSelected = idea_push_check_default_status(idea_push_check_status_names($options['idea_push_change_in_progress_status'],'In Progress'),$defaultStatus,'in-progress');

            $completedSelected = idea_push_check_default_status(idea_push_check_status_names($options['idea_push_change_completed_status'],'Completed'),$defaultStatus,'completed');



            $html .= '<option value="open" '.$openSelected.'>'.esc_html(idea_push_check_status_names($options['idea_push_change_open_status'],'Open')).'</option>';

            $html .= '<option value="reviewed" '.$reviewedSelected.'>'.esc_html(idea_push_check_status_names($options['idea_push_change_reviewed_status'],'Reviewed')).'</option>';

            $html .= '<option value="approved" '.$approvedSelected.'>'.esc_html(idea_push_check_status_names($options['idea_push_change_approved_status'],'Approved')).'</option>';

            $html .= '<option value="declined" '.$declinedSelected.'>'.esc_html(idea_push_check_status_names($options['idea_push_change_declined_status'],'Declined')).'</option>';

            $html .= '<option value="in-progress" '.$inProgressSelected.'>'.esc_html(idea_push_check_status_names($options['idea_push_change_in_progress_status'],'In Progress')).'</option>';

            $html .= '<option value="completed" '.$completedSelected.'>'.esc_html(idea_push_check_status_names($options['idea_push_change_completed_status'],'Completed')).'</option>';

        $html .= '</select>
        <select class="width_select">
         <option class="width_option"></option>
        </select>

        ';

        //now conditionally show the tags
        if($showTags == 'Yes'){


            function idea_push_get_tags($boardId){

                $args = array(
                    'post_type' => 'idea',
                    'post_status' => 'publish',
                    'posts_per_page' => -1,
                    'tax_query' => array(
//                                            "relation" => "AND", // important apparently
                        array(
                            'taxonomy' => 'boards',
                            'field'    => 'term_id',
                            'terms'    => array($boardId)
                        ),
                        //if you want to get posts that below to a particular staus we could do that as well by uncommenting below and also adding the status parameter into this function
//                                            array(
//                                                'taxonomy' => 'status',
//                                                'field'    => 'slug',
//                                                'terms'    => array($status)
//                                            ),
                    )
                );

                $ideaPosts = get_posts($args);

                $ideaPostsIds = wp_list_pluck($ideaPosts,'ID');

                $ideaPostsFilter = wp_get_object_terms($ideaPostsIds, 'tags');

                return $ideaPostsFilter;
            }




            $html .= ' '.__( 'with tags', 'ideapush' ); 
            $html .= '<select class="ideapush-tags-filter">';



                $html .= '<option value="all">All</option>';

                $tagTerms = idea_push_get_tags($boardId);

                //lets only grab the top 15 tags otherwise the dropdown will become too big
                foreach($tagTerms as $tagTerm){

                    if($tagTerm->name == $defaultTag){

                        $html .= '<option value="'.esc_attr($tagTerm->term_id).'" selected="selected">'.esc_html($tagTerm->name).'</option>';

                        $tagMatch = $tagTerm->term_id;


                    } else {
                        $html .= '<option value="'.esc_attr($tagTerm->term_id).'">'.esc_html($tagTerm->name).'</option>';    

                    }




                }    

            $html .= '</select>
            <select class="width_select">
             <option class="width_option"></option>
            </select>

            ';     
        }

    $html .= '</div>';

    //search
    $html .= '<div class="ideapush-idea-search">';
        $html .= '<input class="ideapush-search-input" placeholder="Search"><i class="fa fa-search search-icon" aria-hidden="true"></i></input>';
    $html .= '</div>';
    
    return $html;
    
}



?>