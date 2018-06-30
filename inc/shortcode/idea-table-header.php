<?php

function idea_push_header_render_output($boardNumber,$showing){
    
    global $ideapush_is_pro;
    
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
        $defaultShowing = 'popular';    
    }
    
    if(isset($_GET['status'])){
        $defaultStatus = sanitize_text_field($_GET['status']);
    } else {
        $defaultStatus = $options['idea_push_change_open_status'];    
    }
    
    if(isset($_GET['tag'])){

        $defaultTag = sanitize_text_field($_GET['tag']);

        if($defaultTag == 'All'){
            $defaultTag = 'all'; 
        } else {
            if(get_term_by( 'name', $defaultTag, 'tags') == false){
                $defaultTag = get_term_by( 'name', 'BoardTag-'.$boardNumber.'-'.$defaultTag, 'tags');
            } else {
                $defaultTag = get_term_by( 'name', $defaultTag, 'tags');
            }
            $defaultTag = $defaultTag->term_id;
        }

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


            $html .= '<option value="popular" '.idea_push_check_default_showing('popular',$defaultShowing).'>'.__( 'Popular', 'ideapush' ).'</option>';
            $html .= '<option value="recent" '.idea_push_check_default_showing('recent',$defaultShowing).'>'.__( 'Recent', 'ideapush' ).'</option>';
            $html .= '<option value="trending" '.idea_push_check_default_showing('trending',$defaultShowing).'>'.__( 'Trending', 'ideapush' ).'</option>';

            //only show this option if logged in
            if($currentUserId !== false){
                $html .= '<option value="'.$currentUserId.'" '.idea_push_check_default_showing('my',$defaultShowing).'>'.__( 'My', 'ideapush' ).'</option>';
                
                $html .= '<option value="my-voted" '.idea_push_check_default_showing('my-voted',$defaultShowing).'>'.__( 'My Voted', 'ideapush' ).'</option>';
            }



        $html .= '</select>';
        


        $html .= ' '.__( 'ideas that are', 'ideapush' );
        $html .= '<select class="ideapush-status-filter">';

    
            //declare the standard statuses    
            $statusOptions = array('open','reviewed','approved','declined','in-progress','completed');
            
    
            //lets remove statuses if elected in the settings
            if(isset($options['idea_push_disable_approved_status'])){
                $key = array_search('approved',$statusOptions); 
                unset($statusOptions[$key]);
            }
    
            if(isset($options['idea_push_disable_declined_status'])){
                $key = array_search('declined',$statusOptions); 
                unset($statusOptions[$key]);
            }
    
            if(isset($options['idea_push_disable_inprogress_status'])){
                $key = array_search('in-progress',$statusOptions); 
                unset($statusOptions[$key]);
            }
    
            if(isset($options['idea_push_disable_completed_status'])){
                $key = array_search('completed',$statusOptions); 
                unset($statusOptions[$key]);
            }
            
    
    
            //here we are going to see if theres settings saying these statuses need to be renamed
            //common function to check setting and return either default or setting
            function idea_push_check_status_names($statusOption,$defaultName){
                
                $options = get_option('idea_push_settings');
                
                $statusOption = str_replace("-","_",$statusOption);
                
                $statusRenameSetting = $options['idea_push_change_'.$statusOption.'_status'];
                
                if(strlen($statusRenameSetting)>0){
                    return $statusRenameSetting;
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
    
    
    
            //now lets cycle through each item in the array
            foreach($statusOptions as $statusOption){
                
                $statusDisplayName = ucwords(str_replace("-"," ",$statusOption));
                
                $translatedName = idea_push_check_status_names($statusOption,$statusDisplayName);
                
                $optionSelected = idea_push_check_default_status($translatedName,$defaultStatus,$statusOption);
                
                $html .= '<option value="'.$statusOption.'" '.$optionSelected.'>'.esc_html($translatedName).'</option>';       
            }
    
 

        $html .= '</select>';
    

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

                    //if tag contains BoardTag, remove it from the tag name
                    if(strpos($tagTerm->name, 'BoardTag-') !== false){

                        $positionOfSecondHyphen = strpos($tagTerm->name, '-', strpos($tagTerm->name, '-') + 1);

                        $tagName = substr($tagTerm->name,$positionOfSecondHyphen+1,strlen($tagTerm->name)-$positionOfSecondHyphen);

                    } else {
                        $tagName = $tagTerm->name;
                    }


                    if($tagTerm->term_id == $defaultTag){

                        $html .= '<option value="'.esc_attr($tagTerm->term_id).'" selected="selected">'.esc_html($tagName).'</option>';

                        // $tagMatch = $tagTerm->term_id;

                    } else {
                        $html .= '<option value="'.esc_attr($tagTerm->term_id).'">'.esc_html($tagName).'</option>';    

                    }




                }    

            $html .= '</select>';
    
        }

    $html .= '</div>';

    //search
    $html .= '<div class="ideapush-idea-search">';
        $html .= '<input class="ideapush-search-input" placeholder="Search"><i class="fa fa-search search-icon" aria-hidden="true"></i></input>';
    $html .= '</div>';




    //output suggested tags for pro users
    //we are going to output this here as that way when new ideas are created those tags can be used in new ideas created
    //because when we publish an idea we rerender the header
    //here is where we will output tags
    if($ideapush_is_pro == 'YES'){

        //we need to get the actual existings tags    
        $tagScope = $individualBoardSetting[22]; //can be either Board or Global

        if(!isset($tagScope)){
            $tagScope = 'Global';
        }
        
        //output suggested tags
        $html .= idea_push_output_suggested_tags($tagScope,$boardId);

        //output suggested tags
        //temporarily lets make the ideascope 'Board'
        $ideaScope = $individualBoardSetting[24];
        if(!isset($ideaScope)){
            $ideaScope = 'Board';
        }

        $html .= idea_push_output_suggested_ideas($ideaScope,$boardId);

    }
    
    return $html;
    
}



?>