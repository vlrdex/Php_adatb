<?php
include "db_control.php";

if(isset($_POST["login"])){
    header("location:login.php");
}

$hibak=[];
if(isset($_POST["gomb"])){
    global $hibak;
    if (!isset($_POST["felhasznalonev"]) || empty(trim($_POST["felhasznalonev"]))) {
        $hibak["felhasznalonev"] = "A felhasználónév megadása kötelező";
    }

    if (!isset($_POST["jelszo"]) || empty(trim($_POST["jelszo"]))) {
        $hibak["jelszo"] = "A jelszó megadása kötelező";
    }

    if (!isset($_POST["jelszo2"]) || empty(trim($_POST["jelszo2"]))) {
        $hibak["jelszo"] = "A ellenörző jelszó megadása kötelező";
    }

    if (!isset($_POST["nev"]) || empty(trim($_POST["nev"]))) {
        $hibak["nev"] = "A név megadása kötelező";
    }

    if (!isset($_POST["szuletesi_hely"]) || empty(trim($_POST["szuletesi_hely"]))) {
        $hibak["szuletesi_hely"] = "A születési hely megadása kötelező";
    }

    if (!isset($_POST["szuletesi_datum"]) || empty(trim($_POST["szuletesi_datum"]))) {
        $hibak["szuletesi_datum"] = "A születési dátum megadása kötelező";
    }

    if (!isset($_POST["statusz"]) || empty(trim($_POST["statusz"]))) {
        $hibak["statusz"] = "A státusz kiválasztása kötelező";
    }


    if (letezikFelhasznalo($_POST["felhasznalonev"])){
        $hibak["foglaltt"] = "Foglalt felhasználó név";
    }

    if ($_POST["jelszo"]!=$_POST["jelszo2"]){
        $hibak["nemjo"]="A jelszó és ellenörző jelszó nem egyeszik";
    }

    if(count($hibak)==0){
        $felhasznalonev = $_POST["felhasznalonev"];
        $jelszo = $_POST["jelszo"];
        $nev = $_POST["nev"];
        $hely = $_POST["szuletesi_hely"];
        $datum = $_POST["szuletesi_datum"];
        $statusz = $_POST["statusz"];

        $jelszo=password_hash($_POST["jelszo"], PASSWORD_DEFAULT);


       $sql="INSERT INTO Felhasznalo VALUES( :user , :jelszo , :nev , :hely , :datum , :statusz )";
        $param=[':user'=>$felhasznalonev,':jelszo'=>$jelszo,':nev'=>$nev,':hely'=>$hely,':datum'=>$datum,':statusz'=>$statusz];
       db_query($sql,$param);
       header("location:login.php");
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regisztráció</title>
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

<form action="regist.php" method="POST">
    <h2 style="text-align: center">Regisztráció</h2>

    <label for="felhasznalonev">Felhasználónév</label>
    <input type="text" id="felhasznalonev" name="felhasznalonev">

    <label for="jelszo">Jelszó</label>
    <input type="password" id="jelszo" name="jelszo" >

    <label for="jelszo2">Ellenörző jelszó</label>
    <input type="password" id="jelszo2" name="jelszo2" >

    <label for="nev">Név</label>
    <input type="text" id="nev" name="nev" >

    <label for="szuletesi_hely">Születési hely</label>
    <input type="text" id="szuletesi_hely" name="szuletesi_hely" >

    <label for="szuletesi_datum">Születési dátum</label>
    <input type="date" id="szuletesi_datum" name="szuletesi_datum" >

    <label for="statusz">Státusz</label>
    <select id="statusz" name="statusz" required>
        <option value="hallgato">Hallgató</option>
        <option value="oktato">Oktató</option>
    </select>

    <input type="submit" value="Regisztráció" name="gomb" id="gomb">

    <input type="submit" value="Bejelentkezek" id="ujra" name="login">
    <?php
    global $hibak;
    if(!empty($hibak)){
        foreach($hibak as $hiba){
            echo "<p style='color: red; text-align: center'>".$hiba."</p>";
        }
    }

    ?>
</form>

</body>
</html>

