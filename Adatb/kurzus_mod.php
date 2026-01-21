<?php
session_start();
include "db_control.php";

global $termek,$hibak;
$hibak=[];
$termek=teremNevek();


global $kurzus;
$kurzus=kurzusById($_POST["rkod"],$_POST["rszem"]);

if(!$_SESSION["user"]){
    header("location:login.php");
}

if(!$_SESSION["statusz"] == "hallgato"){
    header("location:index.php");
}


if(isset($_POST["vissza"])){
    header("location:kurzus_jel.php");
}

if(isset($_POST["Delete"])){
    $sql="Delete from Kurzus WHERE kod=:kod AND szemeszter=:szem";
    $param=[':kod'=>$kurzus[0],':szem'=>$kurzus[1]];
    db_query($sql,$param);
    header("location:kurzus_jel.php");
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

    if (!isset($_POST["cim"]) || empty(trim($_POST["cim"]))) {
        $hibak["cim"] = "A cím megadása kötelező";
    }

    if (!isset($_POST["ferohely"]) || empty(trim($_POST["ferohely"]))) {
        $hibak["ferohely"] = "A férőhely megadása kötelező";
    }else{
        if ($_POST["ferohely"]<=0){
            $hibak["ferohely"] = "A minimum kurzus létszám 1";
        }
    }

    if (!isset($_POST["jelleg"]) || empty(trim($_POST["jelleg"]))) {
        $hibak["jelleg"] = "A jelleg megadása kötelező";
    }

    if (!isset($_POST["oraszam"]) || empty(trim($_POST["oraszam"]))) {
        $hibak["oraszam"] = "A óraszam megadása kötelező";
    }

    if (!isset($_POST["terem"]) || empty(trim($_POST["terem"]))) {
        $hibak["terem"] = "A terem megadása kötelező";
    }

    if(count($hibak) == 0){
        $kod = $_POST["kod"];
        $szemeszter = $_POST["szemeszter"];
        $cim = $_POST["cim"];
        $ferohely = $_POST["ferohely"];
        $jelleg=$_POST["jelleg"];
        $oraszam = $_POST["oraszam"];
        $terem = $_POST["terem"];

        if(!letezikKurzus($kod,$szemeszter) || ($kod==$kurzus[0] && $szemeszter==$kurzus[1])){
            $sql="UPDATE Kurzus k SET kod=:kod, szemeszter=:szem , cim=:cim , ferohely=:fero ,jelleg=:jell, heti_oraszam=:oraszam ,terem_nev=:terem WHERE kod=:regk AND szemeszter=:regsz";
            $param=[':kod'=>$kod,':szem'=>$szemeszter,':cim'=>$cim,':fero'=>$ferohely,':jell'=>$jelleg,':oraszam'=>$oraszam,':terem'=>$terem,':regk'=>$kurzus[0],':regsz'=>$kurzus[1]];
            db_query($sql,$param);
            header("location:kurzus_jel.php");
        }else{
            $hibak["letezik"]="A kurzust már meghirdeték ebben a szemeszterben";
        }

    }


}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurzus hirdetés</title>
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
        }
        #delete {
            background-color: red;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        #delete:hover {
            background-color: darkred;
    </style>
</head>
<body>

<form action="kurzus_mod.php" method="POST">
    <h2 style="text-align: center">Kurzus hirdetés</h2>

    <label for="kod">Kód</label>
    <input type="text" id="kod" value="<?php echo $kurzus[0]?>" name="kod">

    <label for="szemeszter">Szemeszter</label>
    <input type="text" id="szemeszter" placeholder="(pl:2024/2025-1)" value="<?php echo $kurzus[1]?>" name="szemeszter" >

    <label for="cim">Cím</label>
    <input type="text" id="cim" value="<?php echo $kurzus[2]?>" name="cim">

    <label for="jelleg">Jelleg</label>
    <input type="text" id="jelleg" value="<?php echo $kurzus[4]?>" name="jelleg">

    <label for="ferohely">Férőhely</label>
    <input type="number" id="ferohely" value="<?php echo $kurzus[3]?>" name="ferohely" >

    <label for="oraszam">Heti óraszám</label>
    <input type="number" id="oraszam" value="<?php echo $kurzus[5]?>" name="oraszam" >

    <label for="terem">Terem</label>
    <select id="terem" name="terem">
        <?php
        global $termek;
        echo "<option value='".$kurzus[6]."'>".$kurzus[6]."</option>";
        foreach ($termek as $term) {
            if($term!=$kurzus[6])
            echo "<option value='".$term."'>".$term."</option>";
        }
        ?>
    </select>

    <input type="hidden" name="rkod" value="<?php echo $kurzus[0]?>">
    <input type="hidden" name="rszem" value="<?php echo $kurzus[1]?>">

    <input type="submit" value="Módosít!" name="gomb" id="gomb">

    <input type="submit" value="Vissza a kurzusokohoz" id="ujra" name="vissza">

    <input type="submit"  name="Delete" id="delete" value="Kurzus törlése">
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

