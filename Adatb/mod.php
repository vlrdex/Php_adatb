<?php
include "db_control.php";
session_start();

if(isset($_POST["profil"])){
    header("location:profil.php");
}

$hibak=[];
if(isset($_POST["gomb"])){
    global $hibak;
    if (!isset($_POST["felhasznalonev"]) || empty(trim($_POST["felhasznalonev"]))) {
        $hibak["felhasznalonev"] = "A felhasználónév megadása kötelező";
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


    if (letezikFelhasznalo($_POST["felhasznalonev"]) && $_POST["felhasznalonev"] != $_SESSION["user"]) {
        $hibak["foglaltt"] = "Foglalt felhasználó név";
    }

    if(isset($_POST["regi_jelszo"]) && !empty(trim($_POST["regi_jelszo"]))){
        if ($_POST["jelszo"]!=$_POST["jelszo2"]){
            $hibak["nemjo"]="A jelszó és ellenörző jelszó nem egyeszik";
        }
        if (!password_verify($_POST["regi_jelszo"],$_SESSION["jelszo"])){
            $hibak["regi_jelszo"]="A régi jelszó nem jó";
        }
        if (count($hibak)==0){
            $jelszo=password_hash($_POST["jelszo"], PASSWORD_DEFAULT);
        }

    }else{
        $jelszo=$_SESSION["jelszo"];
    }

    if(count($hibak)==0){
        $felhasznalonev = $_POST["felhasznalonev"];
        $nev = $_POST["nev"];
        $hely = $_POST["szuletesi_hely"];
        $datum = $_POST["szuletesi_datum"];



        $sql="UPDATE Felhasznalo SET Felhasznalo.felhasznalonev= :user , Felhasznalo.jelszo= :jelszo , Felhasznalo.nev= :nev , Felhasznalo.szuletesi_hely= :hely , Felhasznalo.szuletesi_datum= :datum WHERE Felhasznalo.felhasznalonev= :regi";
        $param=[':user'=>$felhasznalonev,':jelszo'=>$jelszo,':nev'=>$nev,':hely'=>$hely,':datum'=>$datum,':regi'=>$_SESSION["user"]];
        db_query($sql,$param);
        $_SESSION["user"] = $felhasznalonev;
        $_SESSION["jelszo"] = $jelszo;
        $_SESSION["nev"] = $nev;
        $_SESSION["hely"] = $hely;
        $_SESSION["szDatum"] = $datum;
        header("location:profil.php");
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil modositás</title>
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

<form action="mod.php" method="POST">
    <h2 style="text-align: center">Regisztráció</h2>

    <label for="felhasznalonev">Felhasználónév</label>
    <input type="text" id="felhasznalonev" value="<?php echo $_SESSION["user"]?>" name="felhasznalonev">

    <label for="jelszo">Régi jelszó</label>
    <input type="password" id="jelszo"  name="regi_jelszo" >

    <label for="jelszo">Jelszó</label>
    <input type="password" id="jelszo"  name="jelszo" >

    <label for="jelszo2">Ellenörző jelszó</label>
    <input type="password" id="jelszo2" name="jelszo2">

    <label for="nev">Név</label>
    <input type="text" id="nev" value="<?php echo $_SESSION["nev"] ?>" name="nev" >

    <label for="szuletesi_hely">Születési hely</label>
    <input type="text" id="szuletesi_hely" value="<?php echo $_SESSION["hely"] ?>" name="szuletesi_hely" >

    <label for="szuletesi_datum">Születési dátum</label>
    <input type="date" id="szuletesi_datum" value="<?php echo $_SESSION["szDatum"] ?>" name="szuletesi_datum" >

    <input type="submit" value="Modositom!" name="gomb" id="gomb">

    <input type="submit" value="Vissza" id="ujra" name="profil">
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

