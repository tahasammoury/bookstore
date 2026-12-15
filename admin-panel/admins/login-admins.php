<?php require "../layouts/header.php" ; ?> 
 
<?php

  if(isset($_SESSION['adminname'])){
   header("location: ".ADMINURL."");
}
if (isset($_POST['submit'])){
    // Check fields
    if(
     empty($_POST['email']) OR
      empty($_POST['password']) )
    {
        echo "<script>alert('one or more input are empty ');</script>";
    }
    else{
       
        $email    = $_POST['email'];
        $password = $_POST['password'];
        
        // Fetch admin
        $login = $conn->prepare("SELECT * FROM admins WHERE email=:email");
        $login->execute([':email' => $email]);
        $fetch =$login->fetch(PDO::FETCH_ASSOC);

        // Verify credentials
        if($login->rowCount() > 0){
            // Verify password
            if(password_verify($password,$fetch['mypassword'])){
                // Set session
               $_SESSION['adminname'] = $fetch['adminname'];
                $_SESSION['admin_id'] = $fetch['id'];
                
               header("location:".ADMINURL."");
               echo "<script>alert('login success');</script>";
            }
            else{
                echo "<script>alert('password or email are wrong');</script>";
            }
        }
        else{
                echo "<script>alert('password or email are wrong');</script>";
            }
    }

}
?>
    
    <div class="login-container">
        <div class="card">
            <div class="card-body">
              <h2 class="text-center mb-4" style="color: var(--primary-color); font-weight: bold;">Admin Login</h2>
              <form method="POST" action="login-admins.php">
                  <!-- Email input -->
                  <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@example.com" />
                  </div>

                  <!-- Password input -->
                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Your Password" />
                  </div>

                  <!-- Submit button -->
                  <button type="submit" name="submit" class="btn btn-primary w-100 mt-4">Login to Dashboard</button>
              </form>
            </div>
       </div>
    </div>

<?php require "../layouts/footer.php" ; ?> 