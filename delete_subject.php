<?php require_once("includes/session.php");?>
<?php require_once("includes/connection.php");?>
<?php require_once("includes/functions.php");?>
<?php confirm_logged_in(); ?>

<?php 
if (intval($_GET['subj']) == 0) {
    redirect_to("content.php");        
}
$id = mysql_prep($connection, $_GET['subj']);

if ($subject = get_subject_by_id($id, $connection)) {
    // Step 1: Delete pages under this subject
    $query = "DELETE FROM pages WHERE subject_id = {$id}";
    $result = mysqli_query($connection, $query);
    if (!$result) {
        echo "<p>Pages deletion failed</p>";
        echo "<p>" . mysqli_error($connection) . "</p>";
        echo "<a href=\"content.php\">Return to Main Page</a>";
        exit;
    }

    // Step 2: Delete the subject itself
    $query2 = "DELETE FROM subjects WHERE id = {$id} LIMIT 1";
    $result2 = mysqli_query($connection, $query2);

    if ($result2 && mysqli_affected_rows($connection) == 1) {
        // Success
        redirect_to("content.php");
    } else {
        // Failure
        echo "<p>Subject deletion failed</p>";
        echo "<p>" . mysqli_error($connection) . "</p>";
        echo "<a href=\"content.php\">Return to Main Page</a>";
        exit;
    }
} else {
    // Subject didn't exist in database
    redirect_to("content.php");
}
?>

<?php mysqli_close($connection); ?>
