<?php require_once("includes/session.php");?>
<?php require_once("includes/connection.php");?>
<?php require_once("includes/functions.php");?>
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
  $hashed_password = sha1($password);
    if (empty($errors)) {
        // Check database to see if username and the hashed password exist there.
       $query  = "SELECT id, username ";
        $query .= "FROM users ";
        $query .= "WHERE username = '{$username}' ";
        $query .= "AND hashed_password = '{$hashed_password}' ";
        $query .= "LIMIT 1";

        $result_set = mysqli_query($connection, $query);
        confirm_query($result_set, $connection); 

        if (mysqli_num_rows($result_set) == 1) {
            // Username/password authenticated
            $found_user = mysqli_fetch_array($result_set);
            $_SESSION['user_id'] = $found_user['id'];
            $_SESSION['username'] = $found_user['username'];
            redirect_to("staff.php");
        } else {
            $message = "Username/password combination incorrect.<br/>
            Please make sure your caps lock key is off and try again.";
        }

    } else {
        // Errors occurred
        $message = "There were " . count($errors) . " errors in the form.";
    }
   }else{
    if(isset($_GET['logout']) && $_GET['logout'] == 1){
        $message = "You have been logged out.";
    }
    $username = "";
    $password = ""; 
   }
?>
<?php include("includes/header.php");?>
<table id="structure">
    <tr>
        <td id="navigation">
           <a href="staff.php">Return to Menu</a><br/>
           <br/>
        </td>
        <td id="page">
            <h2>Staff Login</h2>
            <form action="login.php" method="post">
                <p>Username: <input type="text" name="username" value="" /></p>
                <p>Password: <input type="password" name="password" value="" /></p>
                <p><input type="submit" name="submit" value="Login" /></p>
            </form>
        </td>
    </tr>
</table>
<?php include("includes/footer.php");?>