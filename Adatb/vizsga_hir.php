<?php
session_start();
include "db_control.php";

global $termek,$hibak;
$hibak=[];
$termek=teremNevek();

if(!$_SESSION["user"]){
    header("location:login.php");
}

if(!$_SESSION["statusz"] == "oktato"){
    header("location:index.php");
}

if(isset($_POST["vissza"])){
    header("location:index.php");
}

function ellenorizSzemeszter($szoveg) {

    $pattern = "/^(\d{4})\/(\d{4})-(1|2)$/";

    if (preg_match($pattern, $szoveg, $matches)) {
        $ev1 = $matches[1];
        $ev2 = $matches[2];

        if ((int)$ev2 === (int)$ev1 + 1) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}


if(isset($_POST["gomb"])) {
    global $hibak;

    if (!isset($_POST["kod"]) || empty(trim($_POST["kod"]))) {
        $hibak["kod"] = "A kód megadása kötelező";
    }

    if (!isset($_POST["szemeszter"]) || empty(trim($_POST["szemeszter"]))) {
        $hibak["szemeszter"] = "A szemeszter megadása kötelező";
    }elseif (!ellenorizSzemeszter($_POST["szemeszter"])){
        $_POST["szemeszter"] = trim($_POST["szemeszter"]);
        $hibak["szemeszter"] = "A szemeszter formátuma nem megfelelő (pl:2024/2025-1)";
    }

    if (!isset($_POST["idopont"]) || empty(trim($_POST["idopont"]))) {
        $hibak["kod"] = "A idopont megadása kötelező";
    }

    if (!isset($_POST["ferohely"]) || empty(trim($_POST["ferohely"]))) {
        $hibak["ferohely"] = "A férőhely megadása kötelező";
    }else{
        if ($_POST["ferohely"]<=0){
            $hibak["ferohely"] = "A minimum vizsga létszám 1";
        }
    }

    if (!isset($_POST["jelleg"]) || empty(trim($_POST["jelleg"]))) {
        $hibak["jelleg"] = "A jelleg megadása kötelező";
    }

    if (!isset($_POST["terem"]) || empty(trim($_POST["terem"]))) {
        $hibak["terem"] = "A terem megadása kötelező";
    }

    if(isset($_POST["terem"]) && isset($_POST["idopont"]) && foglalttVizsga($_POST["idopont"], $_POST["terem"])){
        $hibak["foglaltt"]="A terem foglaltt az időpontban";
    }

    if(count($hibak) == 0){
        $kod = $_POST["kod"];
        $szemeszter = $_POST["szemeszter"];
        $ferohely = $_POST["ferohely"];
        $jelleg=$_POST["jelleg"];
        $terem = $_POST["terem"];
        $idopont = $_POST['idopont'];


        $idopont = str_replace('T', ' ', $idopont);
        $idopont .= ':00';

        if(letezikKurzus($kod,$szemeszter)){
            $sql="INSERT INTO Vizsga VALUES( :idopont , :fero , :jell , :kod , :szem , :terem , :user )";
            $param=[':idopont'=>$idopont,':fero'=>$ferohely,':jell'=>$jelleg,':kod'=>$kod,':szem'=>$szemeszter,':terem'=>$terem,':user'=>$_SESSION["user"]];
            db_query($sql,$param);
            header("location:index.php");
        }else{
            $hibak["letezik"]="Nem létezik a kurzus amihez vizsgát akarsz hirdetni";
        }

    }


}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vizsga hirdetés</title>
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

<form action="vizsga_hir.php" method="POST">
    <h2 style="text-align: center">Vizsga hirdetés</h2>

    <label for="kod">Kód</label>
    <input list="kod"  name="kod" placeholder="Válaszd ki a kurzus kodját">
    <datalist id="kod">
        <?php
            $kodok=kurzus_kod();
            foreach ($kodok as $kod){
                echo '<option value="'.$kod.'">'.$kod.'</option>';
            }
        ?>
    </datalist>


    <label for="szemeszter">Szemeszter</label>
    <input type="text" id="szemeszter" placeholder="(pl:2024/2025-1)" name="szemeszter" >

    <label for="idopont">Vizsga időpontja</label>
    <input type="datetime-local" id="idopont" name="idopont">

    <label for="jelleg">Jelleg</label>
    <input type="text" id="jelleg" name="jelleg">

    <label for="ferohely">Férőhely</label>
    <input type="number" id="ferohely" name="ferohely" >

    <label for="terem">Terem</label>
    <select id="terem" name="terem" required>
        <?php
        global $termek;
        foreach ($termek as $term) {
            echo "<option value='".$term."'>".$term."</option>";
        }
        ?>
    </select>

    <input type="submit" value="Meghirdetés" name="gomb" id="gomb">

    <input type="submit" value="Vissza a főoldalra" id="ujra" name="vissza">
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

