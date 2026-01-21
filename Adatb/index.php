<?php
	session_start();

    if(!$_SESSION["user"]){
        header("location:login.php");
    }
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fóoldal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            width: 60%;
        }
        .card {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            font-size: 18px;
        }
        h2 {
            text-align: center;
            margin-bottom: 40px;
            font-size: 32px;
        }
        .card h3 {
            margin-bottom: 30px;
            font-size: 24px;
        }
        .card a {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
            width: 95%;
            font-size: 18px;
        }
        .card a:hover {
            background-color: #45a049;
        }
        #backButton {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: large;
        }
        #backButton:hover {
            background-color: darkgreen;
        }
    </style>
</head>
<body>
<a href="profil.php">
    <button id="backButton">Profil</button>
</a>

<div class="container">
    <div class="card">
        <h3><?php if($_SESSION["statusz"] == "oktato"){echo "Kurzust tartok";} else{echo "Kurzus jelentkezés";}?></h3>
        <a href="kurzus_jel.php">Lista</a>
    </div>

    <?php
    if ($_SESSION["statusz"] == "hallgato"){
        echo "<div class='card'>
                    <h3>Vizsgára jelentkezés</h3>
                    <a href='vizsga_jel.php'>Lista</a>
                  </div>
                  <div class='card'>
                    <h3>Még szükséges vizsgák</h3>
                    <a href='vizsga_nincs.php'>Lista</a>
                  </div>";
    }
    ?>
    <?php
        if ($_SESSION["statusz"] == "oktato"){
            echo "<div class='card'>
                    <h3>Kurzus hirdetés</h3>
                    <a href='kurzus_hir.php'>Hirdetés!</a>
                  </div>
                    <div class='card'>
                    <h3>Vizsga hirdetés</h3>
                    <a href='vizsga_hir.php'>Hirdetés!</a>
                   </div>
                    <div class='card'>
                    <h3>Vizsga modosítás</h3>
                    <a href='vizsga_jel.php'>Lista</a>
                   </div>
                   <div class='card'>
                    <h3>Hallgatok száma</h3>
                    <a href='hallgato_szama.php'>Lekérdezés</a>
                  </div>
                   <div class='card'>
                    <h3>Oktatok kurzus száma</h3>
                    <a href='oktato_oraszam.php'>Lekérdezés</a>
                  </div>";

        }
    ?>

    <div class="card">
        <h3>Kijelentkezés</h3>
        <a href="logout.php" style="background-color: red">Kijelentkezés!</a>
    </div>
</div>

</body>
</html>


