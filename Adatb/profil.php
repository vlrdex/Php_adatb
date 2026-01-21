<?php
include "db_control.php";
session_start();

if (!$_SESSION["user"]) {
    header("location:login.php");
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil oldal</title>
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
            position: relative;
        }
        table {
            width: 50%;
            margin: 20px;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            text-align: left;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .button2, .button1 {
            font-size: large;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            margin-left: 10px;
        }
        .button2 {
            background-color: #4CAF50;
        }
        .button2:hover {
            background-color: darkgreen;
        }
        .button1 {
            background-color: red;
        }
        .button1:hover {
            background-color: darkred;
        }
        #buttonContainer {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            align-items: center;
        }
        #backButton {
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
<div id="buttonContainer">
    <a href="index.php">
        <button id="backButton">Főoldal</button>
    </a>
    <a href="mod.php">
        <button class="button2">Módosítás</button>
    </a>
    <a href="torol.php">
        <button class="button1">Törlés</button>
    </a>
</div>

<table>
    <thead>
    <tr>
        <th colspan="2">Profil információk</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td>Felhasználónév</td>
        <td><?php echo $_SESSION["user"]; ?></td>
    </tr>
    <tr>
        <td>Név</td>
        <td><?php echo $_SESSION["nev"]; ?></td>
    </tr>
    <tr>
        <td>Hely</td>
        <td><?php echo $_SESSION["hely"]; ?></td>
    </tr>
    <tr>
        <td>Születési dátum</td>
        <td><?php echo $_SESSION["szDatum"]; ?></td>
    </tr>
    <tr>
        <td>Státusz</td>
        <td><?php echo $_SESSION["statusz"]; ?></td>
    </tr>
    </tbody>
</table>

</body>
</html>
