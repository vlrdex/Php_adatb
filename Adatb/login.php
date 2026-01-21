<?php
include "db_control.php";
try{
    session_start();
}catch (\mysql_xdevapi\Exception){

}

if(isset($_POST["regist"])){
    header("location: regist.php");
}

$hibak=[];

if(isset($_POST["login"])){
    global $hibak;
    if (!isset($_POST["felhasznalonev"]) || empty(trim($_POST["felhasznalonev"]))) {
        $hibak["felhasznalonev"] = "A felhasználónév megadása kötelező";
    }

    if (!isset($_POST["jelszo"]) || empty(trim($_POST["jelszo"]))) {
        $hibak["jelszo"] = "A jelszó megadása kötelező";
    }

    if(count($hibak)==0){
        $felhasznalonev = $_POST["felhasznalonev"];
        $jelszo = $_POST["jelszo"];

        $sql=" SELECT * FROM `Felhasznalo` WHERE felhasznalonev = :user ";
        $param=[':user'=>$felhasznalonev];
        $ress=db_query($sql,$param);

        if($ress->rowCount()>0){
            $adatok=$ress->fetch();
            if(!password_verify($jelszo,$adatok["jelszo"])){
                $hibak["nemjo"]="Téves felhasználónév vagy jelszó";
            }else{
                $_SESSION["user"] = $adatok["felhasznalonev"];
                $_SESSION["jelszo"] = $adatok["jelszo"];
                $_SESSION["statusz"] = $adatok["statusz"];
                $_SESSION["nev"] = $adatok["nev"];
                $_SESSION["hely"] = $adatok[3];
                $_SESSION["szDatum"] = $adatok[4];
                header("location: index.php");
            }
        }else{
            $hibak["nemjo"]="Téves felhasználónév vagy jelszó";
        }

    }
}

?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bejelentkezés</title>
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
        form {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 325px;
        }
        input, select {
            width: 93%;
            padding: 10px;
            margin: 10px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        label {
            font-weight: bold;
        }
        #gomb {
            background-color: #4CAF50;
            color: white;
            padding: ;adding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        #gomb:hover {
            background-color: #45a049;
        }
        #ujra {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        #ujra:hover {
            background-color: #45a049;
    </style>
</head>
<body>
<div class="login-container">
    <h2 style="text-align: center">Bejelentkezés</h2>
    <form action="login.php" method="post">
        <label for="felhasznalonev">Felhasználónév</label>
        <input type="text" id="felhasznalonev" name="felhasznalonev">

        <label for="jelszo">Jelszó</label>
        <input type="password" id="jelszo" name="jelszo">

        <input type="submit" value="Bejelentkezés" name="login" id="gomb">
        <input type="submit" value="Regisztrálok!" name="regist" id="ujra">

        <?php
        global $hibak;
        if(!empty($hibak)){
            foreach($hibak as $hiba){
                echo "<p style='color: red; text-align: center'>".$hiba."</p>";
            }
        }

        ?>
    </form>
</div>
</body>
</html>

