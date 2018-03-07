jQuery(document).ready(function ($) {
    
    
    
    //make tabs tabs
    $( "#tabs" ).tabs();
    
    
    //make the accordion an accordion
    $("#accordion").accordion({
        collapsible: true,
        autoHeight: false,
        heightStyle: "content",
        active: false,
        speed: "fast"
    });
    
    
    //make links go to particular tabs
    $('.wrap').on("click",".open-tab", function(){
        var tab = $(this).attr('href');
        var index = $(tab).index()-1;        
        $('#tabs').tabs({active: index});
        $('#idea_push_tab_memory').val(tab);
    });
    
    
    //add link to hidden link setting when a tab is clicked
    $('.wrap').on("click", ".nav-tab", function () {
        var tab = $(this).attr('href');
        $('#idea_push_tab_memory').val(tab);
    });
    
    
    
    //load previous tab when opening settings page
    if($('#idea_push_tab_memory').val().length > 1) {
        
    var tab = $('#idea_push_tab_memory').val();  
            
    var index = $(tab).index() - 1;
    $('#tabs').tabs({
        active: index
    });
    }
    
    
    
    //makes shortcode buttons push values over
    $('.ideapush_append_buttons').click(function() { 
        $(this).parent().next().children().val($(this).parent().next().children().val() + $(this).attr("value")); 
        $(this).parent().next().children().focus();      
    });
    
    
    //make subject and email dissapear on change
    $( '.wrap' ).on( 'change' ,'.enable-email-notification-checkbox input' ,function () {
        
        if(this.checked){            
            $(this).parent().parent().parent().next().next().show();
            $(this).parent().parent().parent().next().next().next().next().show();
        } else {            
            $(this).parent().parent().parent().next().next().hide();
            $(this).parent().parent().parent().next().next().next().next().hide();   
        } 
    });
    
    
    //make subject and email dissapear on initial load
    $( ".enable-email-notification-checkbox input" ).each(function( index ) {
        
        if(this.checked){            
            $(this).parent().parent().parent().next().next().show();
            $(this).parent().parent().parent().next().next().next().next().show();
        } else {            
            $(this).parent().parent().parent().next().next().hide();
            $(this).parent().parent().parent().next().next().next().next().hide();   
        } 
    });
    
    

    //hides and then shows on click help tooltips
    $(".hidden").hide();
    
    
    $('#ideapush_settings_form').on("click", ".ideapush_settings_row i", function (event) {
//        console.log('I was clicked');        
        event.preventDefault();
        $(this).next(".hidden").slideToggle();
    });

    //instantiates the Wordpress colour picker
    $('.my-color-field').wpColorPicker();

    
    

    //save settings using ajax    
    $('#ideapush_settings_form').submit(function(event) {
        
        event.preventDefault();
        //we need to check whether the boards tab is active and if it is we are going to do some magic first
        
        var activeTab = $('.ui-tabs-active a').text();
        
        if(activeTab == "Boards "){
            runBoardSaveRoutine();
        }
        
  
        
        
        $('<div class="notice notice-warning is-dismissible settings-loading-message"><p><i class="fa fa-spinner" aria-hidden="true"></i> Please wait while we save the settings...</p></div>').insertAfter('.ideapush-save-all-settings-button');

        tinyMCE.triggerSave();

        $(this).ajaxSubmit({
            success: function(){

                $('.settings-loading-message').remove();

                $('<div class="notice notice-success is-dismissible settings-saved-message"><p>The settings have been saved.</p></div>').insertAfter('.ideapush-save-all-settings-button');

                setTimeout(function() {
                    $('.settings-saved-message').slideUp();
                }, 3000);

            }
        });

        return false; 

        $('.settings-loading-message').remove();

    });

    
    
    //creates taxonomy item when add button is clicked
    
    $("#idea_push_create_board_button").click(function (event) {
        event.preventDefault();
        
        var boardName = $('#idea_push_create_board').val();
        
        if(boardName.length>0){
        
            var data = {
                'action': 'add_taxonomy_item',
                'boardName': boardName,
            };

            jQuery.post(ajaxurl, data, function (response) {
                
//                console.log(response);
                
                if(response == "TERM-EXISTS") {
                    
                    $('<div class="notice notice-error"><p>The board name already exists, please enter a unique value.</p></div>').insertAfter('#idea_push_create_board_button');

                    setTimeout(function() {
                        $('.notice-error').slideUp();
                    }, 3000);
                    
                } else if(response == "NOT-PRO"){
                    
                    $('<div class="notice notice-warning"><p>Please upgrade to <a href="https://northernbeacheswebsites.com.au/ideapush" target="_blank">Pro</a> to create multiple boards. If you have already purchased the pro version, please activate the plugin by entering your details in the <a class="open-tab" href="#ideapush_pro">Licence Activation</a> tab.</p></div>').insertAfter('#idea_push_create_board_button');
                    
                    
                    
                    
                    setTimeout(function() {
                        $('.notice-warning').slideUp();
                    }, 7000);
                    
                } else {
                
                    $('<div class="notice notice-success"><p>The board has been created. Please feel free to change the settings of the board below and then click the save settings button.</p></div>').insertAfter('#idea_push_create_board_button');

                    setTimeout(function() {
                        $('.notice-success').slideUp();
                    }, 7000);
                    
                    $('#idea_push_create_board').val('');
                    
                    
                    //lets push the line item into the ul
                    $( "#board-settings" ).append( createBoardSettingLineItem(response,boardName,100,'Yes','Yes','Yes','Yes','Yes','Yes','No','No','-1','-1','No','Everyone') );
                    
                    
                    
                    //run the presave routine
                    runBoardSaveRoutine();


                    //lets also save the settings
                    $('#ideapush_settings_form').ajaxSubmit({
                        success: function(){

                            $('.settings-loading-message').remove();

                            $('<div class="notice notice-success is-dismissible settings-saved-message"><p>The settings have been saved.</p></div>').insertAfter('.ideapush-save-all-settings-button');

                            setTimeout(function() {
                                $('.settings-saved-message').slideUp();
                            }, 3000);

                        }
                    });

                    return false; 
                    
                    
         
                    
                    
                    
                }
                
            });
 
        }
    });
 
    
    
    function createBoardSettingLineItem(termId,boardName,voteThreshold,holdIdeas,comments,tags,attachments,boardTitle,voteTarget,guestAccess,downVoting,maxVotes,maxIdeas,hideFromSearch,showTo){
        
        function yesNoSelectElement(defaultValue,selectClass){
            
            var selectOption = '<td><select class="'+selectClass+'" style="width:150px;">';
            
            if(defaultValue == 'Yes'){
                selectOption += '<option value="Yes" selected="selected">Yes</option>';
                selectOption += '<option value="No">No</option>';  
            } else {
                selectOption += '<option value="Yes">Yes</option>';
                selectOption += '<option value="No" selected="selected">No</option>';
            }
            
            selectOption += '</select></td>';
            
            return selectOption  
        }
        
        
        var listItem = '<li data="'+termId+'">';
        
            listItem += '<table>';    
        
        
                //board name
                listItem += '<tr class="board-name">';
                listItem += '<td><label>Board Name</label></td>';
                listItem += '<td><input type="text" class="regular-text board-name-input" style="width: 150px;" value="'+boardName+'"></td>';
                listItem += '</tr>';

                //vote threshold
                listItem += '<tr class="vote-threshold">';
                listItem += '<td><label>Vote Threshold</label></td>';    
                listItem += '<td><input type="number" min="0" class="regular-text vote-threshold-input" style="width: 150px;" value="'+voteThreshold+'"></td>';
                listItem += '</tr>';    

                //hold ideas
                listItem += '<tr class="hold-ideas">';
                listItem += '<td><label>Hold Ideas</label></td>';
                listItem += yesNoSelectElement(holdIdeas,'hold-ideas-select');    
                listItem += '</tr>';    

                //comments
                listItem += '<tr class="comments">';
                listItem += '<td><label>Show Comments</label></td>';
                listItem += yesNoSelectElement(comments,'comments-select');
                listItem += '</tr>';

                //tags
                listItem += '<tr class="tags">';
                listItem += '<td><label>Show Tags</label></td>';
                listItem += yesNoSelectElement(tags,'tags-select');
                listItem += '</tr>';

                //attachments
                listItem += '<tr class="attachments">';
                listItem += '<td><label>Show Attachments</label></td>';
                listItem += yesNoSelectElement(attachments,'attachments-select');
                listItem += '</tr>';

                //show board title
                listItem += '<tr class="board-title">';
                listItem += '<td><label>Show Board Title</label></td>';
                listItem += yesNoSelectElement(boardTitle,'board-title-select');
                listItem += '</tr>';
        
                //show vote target
                listItem += '<tr class="vote-target">';
                listItem += '<td><label>Show Vote Target</label></td>';
                listItem += yesNoSelectElement(voteTarget,'vote-target-select');
                listItem += '</tr>';
        
                //enable guess access
                listItem += '<tr class="guest-access">';
                listItem += '<td><label>Guest Votes/Ideas</label></td>';
                listItem += yesNoSelectElement(guestAccess,'guest-access-select');
                listItem += '</tr>';
        
                //enable down voting
                listItem += '<tr class="down-voting">';
                listItem += '<td><label>Enable Down Voting</label></td>';
                listItem += yesNoSelectElement(downVoting,'down-voting-select');
                listItem += '</tr>';
        
                //max votes per a day
                listItem += '<tr class="max-votes">';
                listItem += '<td><label>Max Votes Per Day</label></td>';    
                listItem += '<td><input type="number" min="-1" class="regular-text max-votes-input" style="width: 150px;" value="'+maxVotes+'"></td>';
                listItem += '</tr>'; 
        
                //max ideas per a day
                listItem += '<tr class="max-ideas">';
                listItem += '<td><label>Max Ideas Per Day</label></td>';    
                listItem += '<td><input type="number" min="-1" class="regular-text max-ideas-input" style="width: 150px;" value="'+maxIdeas+'"></td>';
                listItem += '</tr>'; 
                
                //sitewide search
                listItem += '<tr class="hide-from-search">';
                listItem += '<td><label>Hide From Search</label></td>';
                listItem += yesNoSelectElement(hideFromSearch,'hide-from-search-select');
                listItem += '</tr>';
                
                //showTo
                //show only to   
                //get user roles
                var userRoles = $('#idea-push-user-roles').attr('data');
        
                var userRolesToArray = userRoles.split('||');
        
                
                
                listItem += '<tr class="show-board-to">';
                listItem += '<td><label>Show Board To</label></td>';
                listItem += '<td><select style="width:150px;" class="show-board-to-select">';
        
                if(showTo == 'Everyone'){
                    listItem += '<option value="Everyone" selected="selected">Everyone</option>';    
                } else {
                    listItem += '<option value="Everyone">Everyone</option>';       
                }
                        
        
                for (var i = 0; i < userRolesToArray.length; i++) {
                    
                    
                    var userRoleArray = userRolesToArray[i];
                    var userRoleArrayFurtherSplit = userRoleArray.split('|');
                    
                    if(userRoleArray.length > 0){
                        
                        if(showTo == userRoleArrayFurtherSplit[0]){
                            listItem += '<option value="'+userRoleArrayFurtherSplit[0]+'" selected="selected">'+userRoleArrayFurtherSplit[1]+'</option>';    
                        } else {
                            listItem += '<option value="'+userRoleArrayFurtherSplit[0]+'">'+userRoleArrayFurtherSplit[1]+'</option>';    
                        }
                            
                            
                    }
 
                }
        
        
                
        
        
        
                listItem += '</select></td>';
                listItem += '</tr>';

                //copy shortcode and delete board
                listItem += '<tr class="board-action-buttons">';
                listItem += '<td colspan="2"><button style="margin-right:6px;" class="copy-board-shortcode button-secondary" data-clipboard-text="[ideapush board=&quot;'+termId+'&quot;]" data="'+termId+'">Copy Shortcode</button><button class="delete-board button-secondary-red" data="'+termId+'">Delete Board</button></td>';
                listItem += '</tr>';
        
            listItem += '</table>'; 
        listItem += '</li>';
        
        return listItem;
        
        
    }
    

    
    //deletes a board
    $('.wrap').on("click",".delete-board",function(event) {
        event.preventDefault();
        
        var deleteBoardButton = $(this);
        
        //hide existing dialog
        $('.ui-dialog').hide();
                
        function myalert(title, text) {
        var div = $('<div>').html(text).dialog({
            title: title,
            closeOnEscape: true,
            modal: true,
            close: function() {
                $(this).dialog('destroy').remove();
            },

            buttons: [{
                text: "Yes",
                click: function() {
                    deleteBoardButton.parent().parent().parent().parent().parent().remove();
                    $(this).dialog('destroy').remove();
                }},{
                text: "No",
                click: function() {
                    $(this).dialog('destroy').remove();
                },
                class: 'close-button'
                }     
                ]
            })
        };

        myalert($('#dialog-delete-board-confirmation').attr('data'), '');
        
    

    });
    
    
    
    
    
    //clipboard function
    new Clipboard('.copy-board-shortcode');
    $('.wrap').on("click",".copy-board-shortcode",function(event) {
        event.preventDefault(); 
        
        var shortcodeData = $(this).attr('data-clipboard-text');
        
//        alert("The shortcode has now been copied to your clipboard. Or you can copy the following shortcode: "+shortcodeData+". Now just put this shortcode into any post or page. It is strongly recommended that you put this in a post or page which is full width and doesn't have a sidebar.");
        
        
        function myalert(title, text) {
            var div = $('<div>').html(text).dialog({
                title: title,
                closeOnEscape: true,
                modal: true,
                close: function() {
                    $(this).dialog('destroy').remove();
                },
                buttons: [{
                    text: "CLOSE",
                    click: function() {
                        $(this).dialog("close");
                    }}]
                })
            };

        myalert("Shortcode Copied!", 'The shortcode has now been copied to your clipboard. Or you can copy the following shortcode: <code style="font-weight: bold;">"'+shortcodeData+'</code>. Now just put this shortcode onto any post or page (page recommended). It is recommended that you put this onto a page which is full width and doesn\'t have a sidebar.');

    });

    
    
    
    
    function runBoardSaveRoutine(){
        
        var data = '';
        var comparisonData = '';
        //we need to cycle through each list item
        
        //we need to get the respective values and separate by | and separate the arrays by ||
        
        $('#board-settings li').each(function () {
            
            var boardId = $(this).attr('data');
            var boardName = $(this).find('.board-name-input').val();
            var voteThreshold = $(this).find('.vote-threshold-input').val();
            var holdIdeas = $(this).find('.hold-ideas-select option:selected').text();
            var showComments = $(this).find('.comments-select option:selected').text();
            var showTags = $(this).find('.tags-select option:selected').text();
            var showAttachments = $(this).find('.attachments-select option:selected').text();
            var showBoardTitle = $(this).find('.board-title-select option:selected').text();
            var showVoteTarget = $(this).find('.vote-target-select option:selected').text();
            var guestAccess = $(this).find('.guest-access-select option:selected').text();
            var downVoting = $(this).find('.down-voting-select option:selected').text();
            var maxVotes = $(this).find('.max-votes-input').val();
            var maxIdeas = $(this).find('.max-ideas-input').val();
            var hideFromSearch = $(this).find('.hide-from-search-select option:selected').text();
            var showTo = $(this).find('.show-board-to-select').val();
            

            
            var singleBoardSetting = boardId+'|'+boardName+'|'+voteThreshold+'|'+holdIdeas+'|'+showComments+'|'+showTags+'|'+showAttachments+'|'+showBoardTitle+'|'+showVoteTarget+'|'+guestAccess+'|'+downVoting+'|'+maxVotes+'|'+maxIdeas+'|'+hideFromSearch+'|'+showTo+'||';
            
            data += singleBoardSetting;
            
            var singleComparisonData = boardId+'|'+boardName+'||';
            
            comparisonData += singleComparisonData;
            
        });
        
        $('#idea_push_board_configuration').val(data);  
        
        //lets send off the comparison data to see if we need to delete any existing terms or rename them
        var data = {
            'action': 'taxonomy_save_routine',
            'comparisonData': comparisonData,
        };

        jQuery.post(ajaxurl, data, function (response) {
            //there's no need to do anything in the response
//            console.log(response);
        });
          
    }
    
    
    
    
    function turnSettingIntoListItems(){
        
        var boardConfiguration = $('#idea_push_board_configuration').val();
        
        var dataToAppend = '';
        
        //turn the value into array
        var boardConfigurationArray = boardConfiguration.split('||');
        
        //loop through array
        for(var i =0; i<boardConfigurationArray.length;i++){
            
            //turn this value into array
            var furtherSplit = boardConfigurationArray[i].split('|');
            
            //only append the data if the board has a name
            
            if(furtherSplit[0].length > 0){
            
                dataToAppend += createBoardSettingLineItem(furtherSplit[0],furtherSplit[1],furtherSplit[2],furtherSplit[3],furtherSplit[4],furtherSplit[5],furtherSplit[6],furtherSplit[7],furtherSplit[8],furtherSplit[9],furtherSplit[10],furtherSplit[11],furtherSplit[12],furtherSplit[13],furtherSplit[14]);
            }
            
        }
        
        //append data
        $( "#board-settings" ).append(dataToAppend);
        
    }
    //run on load
    turnSettingIntoListItems();
    
    
    
    
    
    //adds shortcode button text to tinymce area  
    $('.ideapush_append_buttons_advanced').click(function () {
        
        var attributeValue = $(this).attr('value');
                
        var id = $(this).attr('data');
        
        var attributeValueWrapped = '<p>'+attributeValue+'</p>';
        
        $('#'+id+'_ifr').contents().find("#tinymce p").html( $('#'+id+'_ifr').contents().find("#tinymce p").html() + attributeValueWrapped);
        
        $('#'+id+'-editor-container').find("textarea").html( $('#'+id+'-editor-container').find("textarea").html() + attributeValueWrapped);
        

        
    });
    
    

    
});