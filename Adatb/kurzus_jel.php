<?php
include "db_control.php";
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


if(!$_SESSION["user"]){
    header("location:login.php");
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurzus jelentkezés</title>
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
        table {
            width: 80%;
            margin: 20px;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .button1{
            margin-left:30px;
            font-size: large;
            background-color: red;
            border: none;
            border-radius: 5px;
        }
        .button1:hover {
            background-color: darkred;
        }
        .button2{
            margin-left:30px;
            font-size: large;
            background-color: #4CAF50;
            border: none;
            border-radius: 5px;
        }
        .button2:hover {
            background-color: darkgreen;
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
<a href="index.php">
    <button id="backButton">Főoldal</button>
</a>
<table>
    <thead>
    <tr>
        <th>Kód</th>
        <th>Szemeszter</th>
        <th>Cím</th>
        <th>Férőhely</th>
        <th>Jelleg</th>
        <th>Heti óraszám</th>
        <th>Terem név</th>
        <th><?php
            if($_SESSION["statusz"]=="hallgato"){
                echo "Jelentkezem";
            }else{
                echo "Tartom";
            }
            ?></th>
        <?php
        if($_SESSION["statusz"]=="oktato"){
            echo "<th>Módosítás</th>";
        }
        ?>
    </tr>
    </thead>
    <tbody>
        <?php
        $kurzusok=kurzus();
        ob_start();
        while($kurzus=$kurzusok->fetch()){
            $letszam=kurzusLetszam($kurzus[0],$kurzus[1]);
            echo "<tr>";
            for($i=0;$i<7;$i++){
                if($i==3){
                    echo "<td>".$letszam." / ".$kurzus[$i]."</td>";
                    $megtelt=$letszam>=$kurzus[$i];
                }else{
                    echo "<td>".$kurzus[$i]."</td>";
                }
            }
            if($megtelt && $_SESSION["statusz"]=="hallgato"){
                echo "<td style='text-align: center'><span>A kurzus megtelt</span></td>";
            }else if(jelentkezetKurzus($_SESSION["user"],$kurzus[0],$kurzus[1])){
                //le jelentkezés
                if (isset($_POST[$kurzus[0].$kurzus[1]])){
                    $sql="DELETE FROM Kurzusra_jar WHERE felhasznalonev= :user and kod= :kod and szemeszter= :szem ";
                    $param=[':user'=>$_SESSION["user"],':kod'=>$kurzus[0],':szem'=>$kurzus[1]];
                    db_query($sql,$param);
                    header("location:kurzus_jel.php");
                }
                //gomb szöveg
                if($_SESSION["statusz"]=="hallgato"){
                    $gomb="Lejelentkezek!";
                }else{
                    $gomb="Nem tartom!";
                }
                //gomb
                echo "<td style='text-align: center'><form action='kurzus_jel.php' method='post'><input type='submit' class='button1' name='".$kurzus[0].$kurzus[1]."' value='".$gomb."''></form></td>";
            }else{
                //jelentkezés
                if (isset($_POST[$kurzus[0].$kurzus[1]])){
                    $sql="INSERT INTO Kurzusra_jar VALUES ( :user , :kod , :szem )";
                    $param=[':user'=>$_SESSION["user"],':kod'=>$kurzus[0],':szem'=>$kurzus[1]];
                    db_query($sql,$param);
                    header("location:kurzus_jel.php");
                }
                //gomb szoveg
                if($_SESSION["statusz"]=="hallgato"){
                    $gomb="Jelentkezek!";
                }else{
                    $gomb="Tartom!";
                }
                //gomb
                echo "<td style='text-align: center'><form action='kurzus_jel.php' method='post'><input type='submit' class='button2' name='".$kurzus[0].$kurzus[1]."' value='".$gomb."''></form></td>";
            }
            if($_SESSION["statusz"]=="oktato"){
                echo "<td style='text-align: center'>
                        <form action='kurzus_mod.php' method='post'>
                            <input type='hidden' name='rkod' value='".$kurzus[0]."'>
                            <input type='hidden' name='rszem' value='".$kurzus[1]."'>
                            <input type='submit' class='button2' name='Modosit' value='Modosit'>
                        </form>
                        </td>";

            }
            echo "</tr>";
        }
        ob_end_flush();
        ?>
    </tbody>
</table>
</body>
</html>

