<?php

function idea_push_form_render_output($boardNumber){
    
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
    
    $html = '';

    $html .= '<div class="ideapush-form-inner">';

    //lets get the users info if they exist


        if($currentUserId !== false){

            $userObject = get_user_by('id',$currentUserId);

            $html .= '<div class="user-profile-container">';
            
                
                $html .= '<div class="user-profile-image-container">';
                    $html .= '<img class="user-profile-image" src="'.esc_url(idea_push_get_user_avatar($currentUserId)).'" />';

                    //do admin star            
                    if(idea_push_is_user_admin($currentUserId)){
                        $html .= '<span class="admin-star-outer-large"><i class="fa fa-star admin-star-icon-large" aria-hidden="true"></i></span>';    
                    }
                
                $html .= '</div>';
            
                $html .= '<div class="user-profile-detail">';
                
                    $html .= '<a class="user-profile-name" href="'.esc_url(get_site_url()).'/author/'.$userObject->user_login.'/?post_type=idea">'.esc_html($userObject->first_name).'</a>'; 

                    //edit link
                    $html .= '<a class="user-profile-edit" href="#">'.__( 'Edit', 'ideapush' ).'</a>'; 
            
                $html .= '</div>';
            
            
                $html .= '<div class="user-profile-edit-form">';
                    //first name
                    $html .= '<input type="text" class="ideapush-form-first-name-edit" value="'.esc_html($userObject->first_name).'" maxlength="100" required>';     

                    //last name
                    $html .= '<input type="text" class="ideapush-form-last-name-edit"  maxlength="100" value="'.esc_html($userObject->last_name).'" required>'; 

                    //email
                    $html .= '<input type="email" class="ideapush-form-email-edit" value="'.esc_html($userObject->user_email).'" maxlength="150" required>'; 
            
                    //image
                    $html .= '<input class="ideapush-user-profile-attachment" type="file" name="fileToUpload" id="userProfileImage" accept=".jpg, .jpeg, .png, .gif">';
            
                    $html .= '<label class="ideapush-user-profile-attachment-label" for="userProfileImage"><i class="fa fa-picture-o" aria-hidden="true"></i> Update image</label>';
            
                    //submit
                    $html .= '<button class="update-user-profile">'.__( 'Update', 'ideapush' ).' <i class="fa fa-hand-o-right" aria-hidden="true"></i></button>';
                $html .= '</div>';
            
                    //display loading
//                    $html .= '<span class="user-profile-loading" style="display:none;">'.__( 'Hold on', 'ideapush' ).' <i class="fa fa-spinner idea-publish-loading-icon" aria-hidden="true"></i></span>';
            
            
            
            
            
            $html .= '</div>';

        }
    
        
           
    
    
        //form title
        if(strlen($options['idea_push_form_title'])>0){
            $formTitle = $options['idea_push_form_title'];    
        } else {
            $formTitle = 'Push your idea';
        }
        $html .= '<span class="ideapush-form-title">'.esc_html($formTitle).'</span>';        

        //if guess access is enabled lets show the name and email field if the user isnt a known user
        if($guestAccess == 'Yes'){


            //check if person is a guest
            if($currentUserId == false){

                //first name
                $html .= '<input type="text" class="ideapush-form-first-name" placeholder="'.__( 'First name', 'ideapush' ).'" maxlength="100" required>';     

                //last name
                $html .= '<input type="text" class="ideapush-form-last-name" placeholder="'.__( 'Last name', 'ideapush' ).'" maxlength="100" required>'; 

                //email
                $html .= '<input type="email" class="ideapush-form-email" placeholder="'.__( 'Email', 'ideapush' ).'" maxlength="150" required>'; 
                
                
                

            }


    


        }


        //idea suggestion
        if(isset($options['idea_push_suggested_idea'])){
            $html .= '<div class="suggested-idea"></div>';    
        }

        //idea title
        if(strlen($options['idea_push_idea_title'])>0){
            $ideaTitlePlaceholder = esc_html($options['idea_push_idea_title']);    
        } else {
            $ideaTitlePlaceholder = 'Idea title';
        }


        $html .= '<input type="text" class="ideapush-form-idea-title" placeholder="'.$ideaTitlePlaceholder.'" maxlength="250" required>'; 

        //idea description
        if(strlen($options['idea_push_idea_description'])>0){
            $ideaDescriptionPlaceholder = esc_html($options['idea_push_idea_description']);    
        } else {
            $ideaDescriptionPlaceholder = 'Add additional details';
        }
        $html .= '<textarea class="ideapush-form-idea-description" placeholder="'.$ideaDescriptionPlaceholder.'" maxlength="2000" rows="8" required="required"></textarea>';

        //show character count here
        $html .= '<span class="ideapush-form-idea-description-counter"><span class="counter-number">0</span>/2000</span>';

    
    
    
        //idea tags
        if($showTags == 'Yes'){
            if(strlen($options['idea_push_idea_tags'])>0){
                $ideaTagsPlaceholder = esc_html($options['idea_push_idea_tags']);    
            } else {
                $ideaTagsPlaceholder = 'Tags';
            }
    
            if(isset($options['idea_push_enable_tag_suggestion'])){
                $html .= '<div class="suggested-tags"></div>';    
            }

            
            
            $html .= '<div dataError="'.__( 'You can\'t enter custom tags', 'ideapush' ).'" dataDuplicateError="'.__( 'Enter a unique value', 'ideapush' ).'" class="ideapush-form-idea-tags" >';
            $html .= '<input placeholder="'.$ideaTagsPlaceholder.'" class="ideapush-form-idea-tags-input"></input>';
            $html .= '</div>';    
        }

    
    
    
    
    
    
    
        //idea attachment
        if($showAttachments == 'Yes'){

       
            
            if(strlen($options['idea_push_attachment_text'])>0){
                $attachmentText = esc_html($options['idea_push_attachment_text']);    
            } else {
                $attachmentText = 'Attach image';
            }

            
            
            
            $html .= '<input class="ideapush-form-idea-attachment" type="file" name="fileToUpload" id="fileToUpload" accept=".jpg, .jpeg, .png, .gif">';
            
            $html .= '<label class="ideapush-form-idea-attachment-label" for="fileToUpload"><i class="fa fa-picture-o" aria-hidden="true"></i> '.$attachmentText.'</label>';
            
            


        }
    
    
    
    
    
    
    
    


        //button
        if(strlen($options['idea_push_submit_button'])>0){
            $ideaButtonText = esc_html($options['idea_push_submit_button']);    
        } else {
            $ideaButtonText = 'Push';
        }
        
    
    
    
        //enhanced bot protection
        if(isset($options['idea_push_enable_bot_protection']) && $options['idea_push_enable_bot_protection'] == 1){
            
            
            function randonNumberBetweenOneAndTen(){
                return rand(1,10);     
            }
            
            function randomSigngenerator(){
                
                $randomNumber = rand(1,3);   
                
                if($randomNumber==1){
                    return "+"; 
                }
                
                if($randomNumber==2){
                    return "-"; 
                }
                
                if($randomNumber==3){
                    return "x"; 
                }
                
            }
            
            
            
            $firstNumber = randonNumberBetweenOneAndTen();
            $secondNumber = randonNumberBetweenOneAndTen();    
            $sign = randomSigngenerator();
            
            $html .= '<input data-number-one="'.$firstNumber.'" data-number-two="'.$secondNumber.'" data-sign="'.$sign.'" type="number" class="ideapush-form-math-problem" placeholder="'.$firstNumber.' '.$sign.' '.$secondNumber.'" required>';    
            
            
            $html .= '<input type="text" class="ideapush-form-extended-description" placeholder="Please enter an extended description of the idea" required>'; 
        }
        
        
    
    
    
    
        $html .= '<button class="submit-new-idea">'.$ideaButtonText.' <i class="fa fa-hand-o-right" aria-hidden="true"></i></button>';
        
    
        //display loading
        $html .= '<span class="idea-publish-loading" style="display:none;">'.__( 'Hold on', 'ideapush' ).' <i class="fa fa-spinner idea-publish-loading-icon" aria-hidden="true"></i></span>';
    
    
    $html .= '</div>'; //end inner
    
    
    
    

    return $html;
    
}

?>