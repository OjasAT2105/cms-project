<?php require_once("includes/session.php");?>
<?php require_once("includes/functions.php");?>
<?php confirm_logged_in(); ?>
<?php require_once("includes/header.php");?>
<table id="structure">
    <tr>
        <td id="navigation">
            &nbsp;
        </td>
        <td id="page">
            <h2>Staff Menu</h2>
            <p>Welcome to the staff area, <?php echo $_SESSION['username']; ?></p>
            <ul>
                <li><a href="content.php">Manage Content</a></li>
                <li><a href="new_user.php">Manage Users</a></li>
                <li><a href="logout.php">Log Out</a></li>
            </ul>
        </td>
    </tr>
</table>
<?php include("includes/footer.php");?> 