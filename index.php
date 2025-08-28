<?php require_once("includes/session.php");?>
<?php require_once("includes/connection.php");?>
<?php require_once("includes/functions.php");?>
<?php confirm_logged_in(); ?>
<?php
   find_selected_page($connection);
?>
<?php include("includes/header.php");?>
<table id="structure">
    <tr>
        <td id="navigation">
           <?php echo public_navigation($sel_subject,$sel_page,$connection); ?>
        </td>
        <td id="page"> 
           <?php if($sel_subject) { ?>
                <h2><?php echo $sel_subject['menu_name'];?></h2>
                <?php if($sel_page) { ?>
                    <div class="page-content">
                        <h3><?php echo htmlentities($sel_page['menu_name']);?></h3>
                        <?php echo strip_tags($sel_page['content']); ?>
                    </div>
                <?php } else { ?>
                    <p>No pages available for this subject.</p>
                <?php } ?>
            <?php } elseif($sel_page) { ?>
                <h2><?php echo htmlentities($sel_page['menu_name']);?></h2>
                <div class="page-content">
                    <?php echo strip_tags($sel_page['content']); ?>
                </div>
            <?php } else { ?>
                <h2>Welcome to Widget Corp</h2>
                <p>Please select a subject from the navigation menu to view content.</p>
            <?php } ?>
        </td>
    </tr>
</table>

<?php include("includes/footer.php");?>