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
                    <li><a href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </header>
    <main class="main">
        <form method="POST" action="">
            <div class="form-signup">
            <h2>Creer un compte</h2>
            <label>First Name</label>
            <input type="text" name="firstName" placeholder="First Name">
            <label>Last Name</label>
            <input type="text" name="lastName" placeholder="Last Name">
            <label>Age</label>
            <input type="number" name="age" placeholder="Age">
            <label>Email</label>
            <input type="email" name="email" placeholder="Email">
            <label>Password</label>
            <input type="password" name="password" placeholder="Password">
            &nbsp;
            <input type="submit">
            </div>
        </form>
    

<?php
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        if(isset($_POST['firstName']) && isset($_POST['lastName']) && isset($_POST['age']) && isset($_POST['email']) && isset($_POST['password'])){
            if(!empty($_POST['firstName']) && !empty($_POST['lastName']) && !empty($_POST['age']) && !empty($_POST['email']) && !empty($_POST['password'])){
                extract($_POST);
                require_once "../utils/functions.php";
                if(!isEmailExists($email)){
                    $insert = database()->prepare("insert into users (firstName,lastName,email,hash,age) values(?,?,?,?,?);");
                    $insert->execute([$firstName,$lastName,$email,password_hash($password,PASSWORD_DEFAULT),$age]);
                }
                else {
                    echo "<pre>  This login already exists.Please choose another one !</pre>";                        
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


