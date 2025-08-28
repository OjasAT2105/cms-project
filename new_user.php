<?php require_once("includes/session.php");?>
<?php require_once("includes/connection.php");?>
<?php require_once("includes/functions.php");?>
<?php confirm_logged_in(); ?>
<?php
   include_once("includes/form_functions.php");
   // Start Processing
   if(isset($_POST['submit'])) {
    // Form has been submitted
    $errors = array();
    // perform validations on the form data
    $required_fields = array('username','password');
    $errors = array_merge($errors, check_required_fields($required_fields, $_POST));
    $fields_with_lengths = array('username' => 30, 'password' => 30);                   
    $errors = array_merge($errors, check_max_field_lengths($fields_with_lengths, $_POST));
  $username = mysqli_real_escape_string($connection, trim($_POST['username']));
$password = mysqli_real_escape_string($connection, trim($_POST['password']));

    if (empty($errors)) {
            $hashed_password = sha1($password); // not secure, better use password_hash()
            
            $query = "INSERT INTO users (username, hashed_password) 
                    VALUES ('{$username}', '{$hashed_password}')";

            $result = mysqli_query($connection, $query);

            if ($result) {
                // Success
                // header("Location: staff.php");
                exit;
            } else {
                // Display error message
                echo "<p>User creation failed.</p>";
                echo "<p>" . mysqli_error($connection) . "</p>";
            }
        } else {
            // Errors occurred
            $message = "There were " . count($errors) . " errors in the form.";
    }
   }else{
    $username = "";
    $password = ""; 
   }
?>
<?php include("includes/header.php");?>
<table id="structure">
    <tr>
        <td id="navigation">
           <a href="staff.php">Return to Menu</a><br/>
        </td>
        <td id="page">
            <h2>Create New User</h2>
            <form action="new_user.php" method="post">
                <p>Username: <input type="text" name="username" maxlength="30" value="<?php echo htmlentities($username);?>" /></p>
                <p>Password: <input type="password" name="password" maxlength="30" value="<?php echo htmlentities($password);?>" /></p>
                <p><input type="submit" name="submit" value="Create User" /></p>
            </form>
        </td>
    </tr>
</table>
<?php include("includes/footer.php");?>