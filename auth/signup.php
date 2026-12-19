<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrimitiveWebMail</title>
</head>
<body>
    <h1>Primitive Web Mail - SignUp</h1>
    <form method="POST" action="">
        <input type="text" name="firstName">
        <input type="text" name="lastName">
        <input type="number" name="age">
        <input type="email">
        <input type="password">
    </form>
</body>
</html>

<?php
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        if(isset($_POST['firstName']) && isset($_POST['lastName']) && isset($_POST['age']) && isset($_POST['email']) && isset($_POST['password'])){
            if(!empty($_POST['firstName']) && !empty($_POST['lastName']) && !empty($_POST['age']) && !empty($_POST['email']) && !empty($_POST['password'])){
                extract($_POST);
                require_once "../utils/functions.php";
                if(!emailExists($email)){
                    $insert = database()->prepare("insert into users values(?,?,?,?)");
                    $insert->execute([$firstName,$lastName,$email,$age]);
                }
                else {
                    echo "Ce login Existe deja , Veuillez en trouver un autre !";
                }
            }
        }
    }
?>
