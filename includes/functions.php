<?php
    // This file is the place to store all basic functions.
    function mysql_prep($connection , $value) {
       return mysqli_real_escape_string( $connection ,$value);
    } // end function mysql_prep()
    function redirect_to($location){
        if($location != NULL){
            header("Location: {$location}");
            exit;
        }
    }
    function confirm_query($result_set, $connection) {
        if(!$result_set){
            die("Database query failed: " . mysqli_error($connection));
        }
    }
    function get_all_subjects($connection,$public=true) {
        $query = "SELECT * 
                    FROM subjects "; 
                    if($public){
                        $query .= "WHERE visible = 1 ";
                    }
                    $query .= "ORDER BY position ASC";
        $subject_set = mysqli_query($connection, $query);
        confirm_query($subject_set, $connection);
        return $subject_set;
    }
    function get_pages_for_subject($subject_id, $connection,$public=true){
        $subject_id = mysqli_real_escape_string($connection, $subject_id);
        $query = "SELECT * 
                FROM pages ";
                $query .= "WHERE subject_id = '{$subject_id}'"; 
                if($public){
                    $query .= "AND visible = 1 ";
                }
                $query .="ORDER BY position ASC";
        $page_set = mysqli_query($connection, $query);
        confirm_query($page_set, $connection);
        return $page_set;
    }
    function get_subject_by_id($subject_id, $connection){
        $subject_id = mysqli_real_escape_string($connection, $subject_id);
        $query = "SELECT * ";
        $query .= "FROM subjects ";
        $query .= "WHERE id = '{$subject_id}' ";
        $query .= "LIMIT 1";
        $result_set = mysqli_query($connection, $query);
        confirm_query($result_set, $connection);
        //if no rows are returned, fetch array will return false.
        if($subject = mysqli_fetch_array($result_set)) {
            // Ensure position is set to a valid value
            if(!isset($subject['position']) || $subject['position'] === null) {
                $subject['position'] = 1;
            }
            return $subject;
        } else {
            return NULL;
        }
    }
    function get_page_by_id($page_id,$connection){
        $page_id = mysqli_real_escape_string($connection, $page_id);
        $query = "SELECT * ";
        $query .= "FROM pages ";
        $query .= "WHERE id = '{$page_id}' ";
        $query .= "LIMIT 1";
        $result_set = mysqli_query($connection,$query);
        confirm_query($result_set,$connection);
        if($page = mysqli_fetch_array($result_set)){
            // Ensure position is set to a valid value
            if(!isset($page['position']) || $page['position'] === null) {
                $page['position'] = 1;
            }
            return $page;
        } else{
            return NULL;
        }
    }
    function get_default_page($subject_id,$connection){
        // Get all visible pages ordered by position
        $subject_id = mysqli_real_escape_string($connection, $subject_id);
        $query = "SELECT * FROM pages 
                  WHERE subject_id = '{$subject_id}' 
                  AND visible = 1 
                  ORDER BY position ASC, id ASC 
                  LIMIT 1";
        $page_set = mysqli_query($connection, $query);
        confirm_query($page_set, $connection);
        
        if($first_page = mysqli_fetch_array($page_set)){
            // Ensure position is set to a valid value
            if(!isset($first_page['position']) || $first_page['position'] === null) {
                $first_page['position'] = 1;
            }
            return $first_page;
        } else{
            return NULL;
        }
    }
    function find_selected_page($connection){
        global $sel_subject;
        global $sel_page;
        
        if(isset($_GET['subj'])){
            $sel_subject = get_subject_by_id($_GET['subj'],$connection);
            if($sel_subject) {
                // If no specific page is selected, get the default page for this subject
                if(!isset($_GET['page'])) {
                    $sel_page = get_default_page($sel_subject['id'], $connection);
                } else {
                    $sel_page = get_page_by_id($_GET['page'],$connection);
                }
            } else {
                $sel_page = NULL;
            }
        } elseif (isset($_GET['page'])){
            $sel_page = get_page_by_id($_GET['page'],$connection);
            if($sel_page) {
                // Get the subject for this page
                $sel_subject = get_subject_by_id($sel_page['subject_id'],$connection);
            } else {
                $sel_subject = NULL;
            }
        } else {
            $sel_page = NULL;
            $sel_subject = NULL;
        }
    }
    function navigation($sel_subject,$sel_page,$connection,$public=false){ 
         $output =  "<ul class=\"subjects\">";
            $subject_set = get_all_subjects($connection,$public);
            // 4. Use Returned data
            while($subject = mysqli_fetch_array($subject_set)){
               $output .=  "<li";
               if($sel_subject && $subject['id'] == $sel_subject['id']){
               $output .= " class=\"selected\"";                
               }
               $output .= "><a href=\"edit_subject.php?subj=". urlencode($subject["id"]) . "\">{$subject["menu_name"]}</a></li>";
               $output .= "<ul class=\"pages\">";
               $page_set = get_pages_for_subject($subject["id"],$connection,$public=false);
                while($page = mysqli_fetch_array($page_set)){
                    $output .= "<li";
                    if($sel_page && $page['id'] == $sel_page['id']){
                        $output .= " class=\"selected\"";
                    }
                    $output .= "><a href=\"content.php?page=" . urlencode($page["id"]) . "&subj=" . urlencode($subject["id"]) . "\">{$page["menu_name"]}</a></li>";
                }  
                $output .= "</ul>";  
            }    
       $output .=  "</ul>";

       return $output;
    }

    function public_navigation($sel_subject,$sel_page,$connection,$public=true){
         $output =  "<ul class=\"subjects\">";
            $subject_set = get_all_subjects($connection,$public);
            // 4. Use Returned data
            while($subject = mysqli_fetch_array($subject_set)){
               $output .=  "<li";
               if($sel_subject && $subject['id'] == $sel_subject['id']){
               $output .= " class=\"selected\"";                
               }
               $output .= "><a href=\"index.php?subj=". urlencode($subject["id"]) . "\">{$subject["menu_name"]}</a></li>";
               $page_set = get_pages_for_subject($subject["id"],$connection,$public=true);
               $output .= "<ul class=\"pages\">";
                while($page = mysqli_fetch_array($page_set)){
                    $output .= "<li";
                    if($sel_page && $page['id'] == $sel_page['id']){
                        $output .= " class=\"selected\"";
                    }
                    $output .= "><a href=\"index.php?page=" . urlencode($page["id"]) . "&subj=" . urlencode($subject["id"]) . "\">{$page["menu_name"]}</a></li>";
                }  
                $output .= "</ul>";  
            }    
       $output .=  "</ul>";

       return $output;
    }

    // Mysql commands.
    // 1. mysqli_connect
    // 2. mysqli_select_db
    // 3. mysqli_error
    // 4. mysqli_query
    // 5. mysqli_close
    // 6. mysqli_fetch_array
    // 7. mysqli_num_rows
    // 8. mysqli_insert_id
    // 9. mysqli_affected_rows
    // 10.mysqli_real_escapre_string

    // Php Pitfalls
    // 1. display_errors/error_reporting
    // 2.typos,semicolons,closing braces
    // 3. = vs == 
    // 4. headers already sent
    // 5. ecnoding values/ input/output
    // 6. form validation
    // 7. SQL escape character handling
    // 8. badly crafted sql

    // Text Encoding and transformation 
    // GET : urlencode / rawurldecode
    // links: htmlspecialchars 
    // SQL : addslashes / stripcslashes 
    // HTML : htmlentities 
    //         strip_tags
    //         nl2br
?>

