<?php
$username = "root";
$password = "";

function db_connect(){
    global $servername, $username, $password;
    try {
        $conn = new PDO("mysql:host=127.0.0.1;port=3306;dbname=tanulmany", $username, $password);
    } catch (PDOException $e) {
        echo "Csatlakozási hiba: " . $e->getMessage();
    }
    return $conn;
}

function db_query($sql,$param=[]){
    $conn=db_connect();
    $stmt = $conn->prepare($sql);
    $stmt->execute($param);
    $conn=null;
    return $stmt;
}
function letezikFelhasznalo($username){
    $sql = "SELECT felhasznalonev FROM Felhasznalo WHERE felhasznalonev = :username";
    $param=[':username' => $username];
    $ress=db_query($sql,$param);
    if ($ress->rowCount() == 0) {
        return false;
    }
    return true;
}

function teremNevek(){
    $sql="SELECT Terem.nev FROM Terem";
    $ress=db_query($sql);
    $eredmeny=[];
    $sor=$ress->rowCount();

    for($i=0;$i<$sor;$i++){
        $temp=$ress->fetch();
        $eredmeny[$i]=$temp["nev"];
    }
    return $eredmeny;
}

function letezikKurzus($kod,$szemeszter){
    $sql = "SELECT kod,szemeszter FROM Kurzus WHERE kod = :kod and szemeszter = :szemeszter";
    $param=[':kod'=>$kod,':szemeszter'=>$szemeszter];
    $ress=db_query($sql,$param);
    if ($ress->rowCount() == 0) {
        return false;
    }
    return true;
}

function kurzus(){
    $sql = "SELECT * FROM Kurzus";
    $ress=db_query($sql);
    return $ress;
}

function kurzusById($kod,$szemeszter){
    $sql = "SELECT * FROM Kurzus WHERE kod = :kod AND szemeszter = :szemeszter";
    $param=[':kod'=>$kod,':szemeszter'=>$szemeszter];
    $ress=db_query($sql,$param);
    if ($ress->rowCount() == 0) {
        return false;
    }
    return $ress->fetch();
}

function vizsgaById($kod,$szemeszter,$idopont){
    $sql = "SELECT * FROM Vizsga WHERE kod = :kod AND szemeszter = :szemeszter and idopont = :idopont";
    $param=[':kod'=>$kod,':szemeszter'=>$szemeszter,':idopont'=>$idopont];
    $ress=db_query($sql,$param);
    if ($ress->rowCount() == 0) {
        return false;
    }
    return $ress->fetch();
}

function vizsgaBy($ki){
    $sql="SELECT * FROM Vizsga WHERE meghirdeto_felhasznalonev = :ki";
    $param=[':ki'=>$ki];
    $ress=db_query($sql,$param);
    if ($ress->rowCount() == 0) {
        return false;
    }
    return $ress;
}

function vizsga($felhasznalonev){
    $sql = "SELECT * FROM Vizsga v WHERE (v.kod,v.szemeszter) IN (SELECT kj.kod,kj.szemeszter FROM Kurzusra_jar kj WHERE kj.felhasznalonev= :user )";
    $param=[':user'=>$felhasznalonev];
    $ress=db_query($sql,$param);
    return $ress;
}

function kurzus_kod(){
    $sql = "SELECT kod FROM Kurzus";
    $ress=db_query($sql);
    $sor=$ress->rowCount();

    for($i=0;$i<$sor;$i++){
        $temp=$ress->fetch();
        $eredmeny[$i]=$temp[0];
    }
    return $eredmeny;
}

function jelentkezetKurzus($username,$kod,$szemeszter){
    $sql = "SELECT felhasznalonev,kod,szemeszter FROM Kurzusra_jar WHERE kod = :kod and szemeszter = :szem and felhasznalonev = :user ";
    $param=[':kod'=>$kod,':szem'=>$szemeszter,':user'=>$username];
    $ress=db_query($sql,$param);
    if ($ress->rowCount() == 0) {
        return false;
    }
    return true;
}

function jelentkezetVizsga($username,$idopont,$kod,$szemeszter){
    $sql = "SELECT felhasznalonev,kod,szemeszter,idopont FROM Vizsgara_jelentkezett WHERE kod = :kod and szemeszter = :szem and felhasznalonev = :user and idopont = :idopont ";
    $param=[':kod'=>$kod,':szem'=>$szemeszter,':user'=>$username,':idopont'=>$idopont];
    $ress=db_query($sql,$param);
    if ($ress->rowCount() == 0) {
        return false;
    }
    return true;
}

function foglalttVizsga($idopont,$terem){
    $sql="SELECT * FROM Vizsga v WHERE v.terem_nev=:terem AND v.idopont=:idopont";
    $param=[':terem'=>$terem,':idopont'=>$idopont];
    $ress=db_query($sql,$param);
    if ($ress->rowCount() == 0) {
        return false;
    }
    return true;
}

function felhasznaloKurzusok(){
    $sql="SELECT kj.kod as kod,kj.szemeszter as szem,COUNT(*) as db FROM Kurzusra_jar kj JOIN Felhasznalo f on kj.felhasznalonev=f.felhasznalonev WHERE f.statusz='hallgato' GROUP BY kj.kod";
    $ress=db_query($sql);
    return $ress;
}

function kurzusLetszam($kod,$szemeszter){
    $sql="SELECT COUNT(*) as db FROM Kurzusra_jar kj 
            JOIN Felhasznalo f ON kj.felhasznalonev=f.felhasznalonev 
            WHERE f.statusz='hallgato' AND kj.kod=:kod AND kj.szemeszter=:szemeszter";

    $param=[':kod'=>$kod,':szemeszter'=>$szemeszter];
    $ress=db_query($sql,$param);
    if ($ress->rowCount() == 0) {
        return 0;
    }else{
        $row=$ress->fetch();
        return $row['db'];
    }
}

function vizsgaLetszam($kod,$szemeszter,$idopont){
    $sql="SELECT COUNT(*) as db FROM Vizsgara_jelentkezett vj 
            JOIN Felhasznalo f ON vj.felhasznalonev=f.felhasznalonev 
            WHERE f.statusz='hallgato' AND vj.kod=:kod AND vj.szemeszter=:szem AND vj.idopont=:idop";
    $param=[':kod'=>$kod,':szem'=>$szemeszter,':idop'=>$idopont];
    $ress=db_query($sql,$param);
    if ($ress->rowCount() == 0) {
        return 0;
    }else{
        $row=$ress->fetch();
        return $row['db'];
    }
}

function oktatoKurzusSzam(){
    $sql="SELECT f.nev as nev,COUNT(*) as db FROM Felhasznalo f JOIN Kurzusra_jar kj on kj.felhasznalonev= f.felhasznalonev WHERE f.statusz='oktato' GROUP by f.nev";
    $ress=db_query($sql);
    return $ress;
}

function vizsgaJell($felhasznalonev){
    $sql="SELECT 
    ku.kod, 
    ku.szemeszter, 
    ku.cim 
FROM 
    Kurzus ku
JOIN 
    Kurzusra_jar kj ON ku.kod = kj.kod AND ku.szemeszter = kj.szemeszter
WHERE 
    kj.felhasznalonev = :username
    AND (ku.kod, ku.szemeszter) NOT IN (
        SELECT v.kod, v.szemeszter 
        FROM Vizsga v 
        JOIN Vizsgara_jelentkezett vz ON v.idopont = vz.idopont AND v.kod=vz.kod AND v.szemeszter=vz.szemeszter
        WHERE vz.felhasznalonev = :username
    );
";
    $param=[':username'=>$felhasznalonev];
    $ress=db_query($sql,$param);
    return $ress;
}

?>

