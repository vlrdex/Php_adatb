<?php
include "db_control.php";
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
    <title>Vizsga jelentkezés</title>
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
        <th>Időpont</th>
        <th>Férőhely</th>
        <th>Jelleg</th>
        <th>Kod</th>
        <th>Szemeszter</th>
        <th>Terem név</th>
        <?php
            if($_SESSION["statusz"]=="hallgato"){
                echo " <th>Jelentkezem</th>";
            }else{
                echo " <th>Modosít</th>";
            }
        ?>

    </tr>
    </thead>
    <tbody>
    <?php
    if ($_SESSION["statusz"]!="hallgato"){
        $vizsgak=vizsgaBy($_SESSION["user"]);
    }else{
        $vizsgak=vizsga($_SESSION["user"]);
    }
    ob_start();
    if ($vizsgak==false){
        header("location:index.php");
    }
    while($vizsga=$vizsgak->fetch()){
        $ferohely=vizsgaLetszam($vizsga[3],$vizsga[4],$vizsga[0]);
        echo "<tr>";
        for($i=0;$i<6 ;$i++){
            if ($i==1){
                echo "<td>".$ferohely." / ".$vizsga[$i]."</td>";
                $megtelt=$ferohely>=$vizsga[$i];
            }else{
                echo "<td>".$vizsga[$i]."</td>";
            }
        }
        if($megtelt && $_SESSION["statusz"]=="hallgato"){
            echo "<td style='text-align: center'>A vizsga megtelt</td>";
        }else if(jelentkezetVizsga($_SESSION["user"],$vizsga[0],$vizsga[3],$vizsga[4])){
            //le jelentkezés
            if (isset($_POST[str_replace(" ","_",$vizsga[0].$vizsga[3].$vizsga[4])])){
                $sql="DELETE FROM Vizsgara_jelentkezett WHERE felhasznalonev= :user and kod= :kod and idopont= :idopont and szemeszter= :szem ";
                $param= [':user'=>$_SESSION["user"],':kod'=>$vizsga[3],':idopont'=>$vizsga[0],':szem'=>$vizsga[4]];
                db_query($sql,$param);
                header("location:vizsga_jel.php");

            }
            //gomb
            $gomb="Lejelentkezek!";
            echo "<td style='text-align: center'><form action='vizsga_jel.php' method='post'><input type='submit' class='button1' name='".$vizsga[0].$vizsga[3].$vizsga[4]."' value='".$gomb."''></form></td>";

        }else{
            //jelentkezés
            if (isset($_POST[str_replace(" ","_",$vizsga[0].$vizsga[3].$vizsga[4])])){
                $sql="INSERT INTO Vizsgara_jelentkezett VALUES (:user , :kod , :szem , :idopont)";
                $param= [':user'=>$_SESSION["user"],':kod'=>$vizsga[3],':idopont'=>$vizsga[0],':szem'=>$vizsga[4]];
                db_query($sql,$param);
                header("location:vizsga_jel.php");
            }
            //gomb
            if ($_SESSION["statusz"]!="hallgato"){
                echo "<td>
                            <form action='vizsga_mod.php' method='post'>
                            <input type='hidden' name='rkod' value='".$vizsga[3]."'>
                                <input type='hidden' name='rszem' value='".$vizsga[4]."'>
                                <input type='hidden' name='rip' value='".$vizsga[0]."'>
                                <input type='submit' class='button2' name='mod' value='Modosít!'>
                            </form>
                      </td>";
            }else{
                $gomb="Jelentkezek!";
                echo "<td style='text-align: center'><form action='vizsga_jel.php' method='post'><input type='submit' class='button2' name='".$vizsga[0].$vizsga[3].$vizsga[4]."' value='".$gomb."''></form></td>";
            }
        }
        echo "</tr>";
    }
    ob_end_flush();
    ?>
    </tbody>
</table>
</body>
</html>

