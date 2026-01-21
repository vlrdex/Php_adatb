<?php
include "db_control.php";
session_start();

if(!$_SESSION["user"]){
    header("location:login.php");
}

if(!$_SESSION["statusz"] == "oktato"){
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hallgatok száma</title>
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
        <th>Kod</th>
        <th>Szemeszter</th>
        <th>Hallgatok száma</th>
    </tr>
    </thead>
    <tbody>
    <?php
        $kurzusok=felhasznaloKurzusok();
        foreach($kurzusok as $kurzus){
            echo "<tr>";
            echo "<td>".$kurzus["kod"]."</td>";
            echo "<td>".$kurzus["szem"]."</td>";
            echo "<td>".$kurzus["db"]."</td>";
            echo "</tr>";
        }
    ?>
    </tbody>
</table>
</body>
</html>

