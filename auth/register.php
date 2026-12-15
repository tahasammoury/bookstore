<?php require "../includes/header.php" ; ?> 
 
<?php
// Check if user is already logged in
if(isset($_SESSION['username'])){
    header("location: ".APPURL."");
}

// Handle Registration
if (isset($_POST['submit'])){
    
    // Check for empty fields
    if(empty($_POST['username']) OR 
     empty($_POST['email']) OR
      empty($_POST['password']) )
    {
        echo "<script>alert('one or more input are empty ');</script>";
    }
    else{
        $username = $_POST['username'];
        $email    = $_POST['email'];
        $password = $_POST['password'];

        // Check for duplicate email
        $check = $conn->prepare("SELECT email FROM users WHERE email = :email");
        $check->execute([':email' => $email]);

        if($check->rowCount() > 0) {
            echo "<script>alert('Email already taken');</script>";
        } else {
            // Create user
            $insert = $conn->prepare("
                INSERT INTO users(username, email, mypassword)
                VALUES(:username, :email, :mypassword)
            ");

            $insert->execute([
                ':username' => $username,
                ':email'    => $email,
                ':mypassword' => password_hash($password, PASSWORD_DEFAULT)
            ]);

            // Redirect to login
            echo "<script>window.location.href='login.php';</script>";
        }
    }
}


?>


        <div class="row justify-content-center">
            <div class="col-md-6">
                <form class="form-control mt-5" method="POST" action="register.php">
                    <h4 class="text-center mt-3"> Register </h4>
                    <div class="">
                        <label for="" class="col-sm-2 col-form-label">Username</label>
                        <div class="">
                            <input type="text" name="username" class="form-control">
                        </div>
                    </div>
                    <div class="">
                        <label for="staticEmail" class="col-sm-2 col-form-label">Email</label>
                        <div class="">
                            <input type="email" name="email" class="form-control" >
                        </div>
                    </div>
                    <div class="">
                        <label for="inputPassword" class="col-sm-2 col-form-label">Password</label>
                        <div class="">
                            <input type="password" name="password" class="form-control" >
                        </div>
                    </div>
                    <button name="submit" class="w-100 btn btn-lg btn-primary mt-4 mb-4 " type="submit">register</button>

                </form>
            </div>
        </div>
 
   
<?php require "../includes/footer.php" ; ?> 
       