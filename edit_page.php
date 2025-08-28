<?php require_once("includes/session.php");?>
<?php require_once("includes/connection.php"); ?>
<?php require_once("includes/functions.php"); ?>
<?php confirm_logged_in(); ?>

<?php 
    include_once("includes/form_functions.php");

    //Start form processing.
    // only execute the form processing if the form has been submitted
    if (isset($_POST['submit'])) {
        //Form was submitted
        $errors = array();
        //perform validations on the form data
        $required_fields = array('menu_name', 'position', 'visible');
        $errors = array_merge($errors, check_required_fields($required_fields));

        $fields_with_lengths = array('menu_name' => 30);
        $errors = array_merge($errors, check_max_field_lengths($fields_with_lengths));

        $page = mysql_prep($connection, $_GET['page']);
        $subject = mysql_prep($connection, $_GET['subj']);
        $menu_name = trim(mysql_prep($connection, $_POST['menu_name']));
        $position = mysql_prep($connection, $_POST['position']);
        $visible = mysql_prep($connection, $_POST['visible']);
        $content = mysql_prep($connection, $_POST['content']);

        if (empty($errors)) {
            $query = "UPDATE pages SET 
                      menu_name = '{$menu_name}',
                      position = {$position},
                      visible = {$visible},
                      content = '{$content}'
                      WHERE id = {$page}";
            $result = mysqli_query($connection, $query);
            // test to see if the updated occured
           if(mysqli_affected_rows($connection) == 1) {
                //Success
                $message = "The page was successfully updated.";
            } else {
                //Display error
                $message = "The page could not be updated.";
                $message .= "<br />" . mysqli_error($connection);
            }
        } else {
            if (count($errors) == 1) {
                $message = "There was 1 error in the form.";
            } else {
                $message = "There were " . count($errors) . " errors in the form.";
            }
        }
    } else {
        //Form was not submitted
        $message = "";
    }
?>
<?php find_selected_page($connection); ?>

<?php 
// Debug information
if(isset($sel_page)) {
    $debug_info = "Debug: Page ID=" . $sel_page['id'] . 
                  ", Position=" . (isset($sel_page['position']) ? $sel_page['position'] : 'NULL') . 
                  ", Subject ID=" . (isset($sel_page['subject_id']) ? $sel_page['subject_id'] : 'NULL');
} else {
    $debug_info = "Debug: No page selected";
}
?>

<?php include("includes/header.php"); ?>
<table id="structure">
    <tr>
        <td id="navigation">
            <?php echo navigation($sel_subject, $sel_page, $connection);?>
            <br />
            <a href="new_subject.php">+ Add a new subject</a>
        </td>
        <td id="page">
            <h2>Edit Page: <?php echo $sel_page['menu_name'];?></h2>
            <?php if (!empty($message)) {echo "<p class=\"message\">" . $message . "</p>";} ?>
            <?php if (!empty($errors)) {display_errors($errors);} ?>
            <p style="color: #666; font-size: 12px;"><?php echo $debug_info; ?></p>
            <form action="edit_page.php?page=<?php echo $sel_page['id']; ?>&subj=<?php echo $sel_subject['id']; ?>" method="post">
            <?php include "page_form.php" ?>
            <input type="submit" name="submit" value="Update Page" />
            &nbsp;&nbsp;
            <a href="delete_page.php?page=<?php echo $sel_page['id']; ?>&subj=<?php echo $sel_subject['id']; ?>" onClick= "return confirm('Are you sure want to delete this page?');">Delete page</a>
            </form>
            <br />
            <a href="content.php?page=<?php echo $sel_page['id']; ?>&subj=<?php echo $sel_subject['id']; ?>">Cancel</a>
        </td>
    </tr>
</table>
<?php require("includes/footer.php");?>