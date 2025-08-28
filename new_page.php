<?php require_once("includes/session.php");?>
<?php require_once("includes/connection.php");?>
<?php require_once("includes/functions.php");?>
<?php confirm_logged_in(); ?>
<?php include_once("includes/form_functions.php"); ?>

<?php 
if (intval($_GET['subj']) == 0) {
    redirect_to("content.php");        
}

// Start form processing
if (isset($_POST['submit'])) {
    $errors = array();

    $required_fields = array('menu_name', 'position', 'visible');
    $errors = array_merge($errors, check_required_fields($required_fields));

    $fields_with_lengths = array('menu_name' => 30);
    $errors = array_merge($errors, check_max_field_lengths($fields_with_lengths));

    $subject = mysql_prep($connection, $_GET['subj']);
    $menu_name = trim(mysql_prep($connection, $_POST['menu_name']));
    $position = mysql_prep($connection, $_POST['position']);
    $visible = mysql_prep($connection, $_POST['visible']);
    $content = mysql_prep($connection, $_POST['content']);

    if (empty($errors)) {
        $query = "INSERT INTO pages (subject_id, menu_name, position, visible, content) 
                  VALUES ({$subject}, '{$menu_name}', {$position}, {$visible}, '{$content}')";
        $result = mysqli_query($connection, $query);

        if (mysqli_affected_rows($connection) == 1) {
            $message = "The page was successfully created.";
        } else {
            $message = "The page could not be created.";
            $message .= "<br />" . mysqli_error($connection);
        }
    } else {
        $message = "There were " . count($errors) . " errors in the form.";
    }
} else {
    $message = "";
}
?>
<?php find_selected_page($connection); ?>
<?php include("includes/header.php"); ?>
<table id="structure">
    <tr>
        <td id="navigation">
            <?php echo navigation($sel_subject, $sel_page, $connection); ?>
            <br />
            <a href="new_subject.php">+ Add a new subject</a>
        </td>
        <td id="page">
           <h2>Adding a new Page</h2>
           <?php if (!empty($message)) {echo "<p class=\"message\">" . $message . "</p>";} ?>
           <?php if (!empty($errors)) {display_errors($errors);} ?>
           <form action="new_page.php?subj=<?php echo urlencode($sel_subject['id']); ?>" method="post">
                <?php $new_page = true; ?>
                <?php include "page_form.php"; ?>
                <input type="submit" name="submit" value="Create Page" />
            </form>
            <br/>
            <a href="edit_subject.php?subj=<?php echo $sel_subject['id']; ?>">Cancel</a>
        </td>
    </tr>
</table>
<?php require("includes/footer.php"); ?>
