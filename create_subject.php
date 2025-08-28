<?php require_once("includes/session.php");?>
<?php require_once("includes/connection.php");?>
<?php require_once("includes/functions.php");?>
<?php confirm_logged_in(); ?>
<?php 
    $errors = array();
    // Form Validation.
    $required_fields = array('menu_name', 'position', 'visible');
    foreach($required_fields as $fieldname){
        if(!isset($_POST[$fieldname]) || (empty($_POST[$fieldname]) && $_POST[$fieldname] != 0)){
            $errors[] = $fieldname;
        }
    }

    $fields_with_lengths = array('menu_name' => 30);
    foreach($fields_with_lengths as $fieldname => $maxlength){
        if(strlen(trim(mysql_prep($connection,$_POST[$fieldname]))) > $maxlength){
            $errors[] = $fieldname;
        }
    }
?>
<?php 
    $menu_name = mysql_prep($connection,$_POST['menu_name']);    
    $position =  mysql_prep($connection,$_POST['position']);    
    $visible =  mysql_prep($connection,$_POST['visible']); 
?>
<?php
    $query = "INSERT INTO subjects (
        menu_name, position, visible
    ) VALUES (
        '{$menu_name}', {$position}, {$visible}    
    )";

    if(mysqli_query($connection, $query)){
        // Success
        header("Location: content.php");
        exit;
    } else {
        // Display error message
        echo "<p>Subject creation failed.</p>";
        echo "<p>" . mysqli_error($connection) . "</p>";
    }
?>

<?php 
mysqli_close($connection);
?>