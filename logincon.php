 <?php
 session_start();
 include("dbconnect.php");
 if($_SERVER["REQUEST_METHOD"] === "POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $pass=md5($password);
    $sql = "SELECT * FROM customer WHERE email='$email'AND password='$pass'";
    $result = mysqli_query($con,$sql);
    if (mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
         $_SESSION['name'] = $user['name'];
        header("Location: dashboard.php");
        exit();
    }else{
        echo "Invalid email or pasword";
    }
 }
 ?>




    
 