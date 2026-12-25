<?php
    session_start();
    if(!isset($_SESSION['user'])){
        header("Location : ../../auth/login.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrimitiveWebMail</title>
    <link rel="stylesheet" href="../../css/index.css">
</head>
<body>

    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="../../img/logo.jpg" alt="webmail-logo">
                    <h1>Primitive Web Mail</h1>
                </div>
                
                <ul class="link">
                    <li><a href="../../auth/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>
    
    <main class="main">
        Dashboard
    </main>
    
    <footer class="footer">
        <div class="usefull">
            <div class="utilities">
                <ul class="utility">
                    <li><img src="../../img/image_f0c2e935.jpg" width="60px">Ultra-fast</li>
                    <li><img src="../../img/image_f0c2e935 (1).jpg" width="60px">Confidential</li>
                    <li><img src="../../img/image_f0c2e935 (2).jpg" width="70px">Without distraction</li>
                </ul>
            </div>
        </div>
    </footer>

</body>
</html>

