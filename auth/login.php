<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrimitiveWebMail</title>
    <link rel="stylesheet" href="../css/index.css">
</head>
<body>

    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="../img/logo.jpg" alt="webmail-logo">
                    <h1>Primitive Web Mail</h1>
                </div>
                
                <ul class="link">
                    <li><a href="../index.php">Accueil</a></li>
                    <li><a href="signup.php">Signup</a></li>
                </ul>
            </div>
        </div>
    </header>
    <main class="main">
        <form method="POST" action="">
            <div class="form-login">
            <h2>Se connecter</h2>
            <label>Email</label>
            <input type="email" name="email" placeholder="Email">
            <label>Password</label>
            <input type="password" name="password" placeholder="Password">
            &nbsp;
            <input type="submit">
            </div>
        </form>
    
<?php
    //Debut de la session
        session_start();
?>

<?php
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        if(isset($_POST['email']) && isset($_POST['password'])){
            if(!empty($_POST['email']) && !empty($_POST['password'])){
                extract($_POST);
                require_once "../utils/functions.php";
                //echo verifyPassword($email,$password);
                if(isEmailExists($email) && verifyPassword($email,$password)){
                    // Mise en memoire de l'user
                    $_SESSION['user'] = $email;

                    // redirection vers le dashboard
                    if(isset($_SESSION['user'])){
                        header("Location: ../primitive/users/dashboard.php");
                        exit;
                    }
                }
                else {
                    echo "<pre>  This login or password is incorrect.Please choose another one !</pre>";                        
                }
               
            }
        }
    }
?>  
    </main>
    <footer class="footer">
        <div class="usefull">
            <div class="utilities">
                <ul class="utility">
                    <li><img src="../img/image_f0c2e935.jpg" width="60px">Ultra-fast</li>
                    <li><img src="../img/image_f0c2e935 (1).jpg" width="60px">Confidential</li>
                    <li><img src="../img/image_f0c2e935 (2).jpg" width="70px">Without distraction</li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>


