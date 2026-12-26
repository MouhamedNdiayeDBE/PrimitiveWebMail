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
    
    <main class="dash-main">
        <section class="dash-func">
            <ul>
                <?php
                    if(!isset($_GET['action']) || empty($_GET['action'])){
                        $_GET['action'] = "box";
                    }
                ?>
                <li><a href="?action=box" class="box-link"><?php if ($_GET['action'] == "box") echo "=>"."<style>.box-link {background-color : gold; }</style>" ?>Box</a></li>
                <li><a href="?action=docs" class="docs-link"><?php if ($_GET['action'] == "docs") echo "=>"."<style>.docs-link {background-color : gold; }</style>" ?>Docs</a></li>
                <li><a href="?action=market" class="market-link"><?php if( $_GET['action'] == "market") echo "=>"."<style>.market-link {background-color : gold; }</style>" ?>Market</a></li>
                <li><a href="?action=restaurant" class="restaurant-link"><?php if($_GET['action'] == "restaurant") echo "=>"."<style>.restaurant-link {background-color : gold; }</style>" ?>Restaurant</a></li>
                <li><a href="?action=help" class="help-link"><?php if($_GET['action'] == "help") echo "=>"."<style>.help-link {background-color : gold;}</style>"?>Help</a></li>
            </ul>
        </section>
        <hr/>
        <section class="dash-msg">
            <?php
                switch($_GET['action']){
                    case "box": 
                        require_once "../../config/database.php";
                        
                        ///////////////Fetch Message
                        $prep = database()->prepare("select content,isRead from message where 
                        receiverID in (select userID from users where email=?) 
                        order by timestamp limit 5");
                        $prep->execute([$_SESSION['user']]);
                        $res = $prep->fetchAll();
                        if(isset($res) && !empty($res)){
                                foreach($res as $v){
                                echo "<br/><p/><hr/>".$v['content']." | Message ";
                                echo ($v['isRead']==1) ? "lu" : "non lu"."<hr/>";
                                }
                        }
                        ///////////////////////

                        break;
                    case "docs":
                        for($i=1;$i<=3;$i++){
                            echo "<br/><p/><hr/>docs ".$i."<hr/>";
                        }
                        break;
                    case "market": 
                        for($i=1;$i<=3;$i++){
                            echo "<br/><p/><hr/>market ".$i."<hr/>";
                        }
                        break;
                    case "restaurant":
                        for($i=1;$i<=3;$i++){
                            echo "<br/><p/><hr/>restaurant ".$i."<hr/>";
                        }
                        break;
                    case "help": 
                        for($i=1;$i<=3;$i++){
                            echo "<br/><p/><hr/>help ".$i."<hr/>";
                        }
                        break;
                }

            ?>
        </section>
    </main>

</body>
</html>

