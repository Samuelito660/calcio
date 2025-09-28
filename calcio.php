<?php

$squadra1 = $_GET['squadra1'];
$squadra2 = $_GET['squadra2'];
$vittorie1 = $_GET['vinte1'];
$vittorie2 = $_GET['vinte2'];
$pareggi1 = $_GET['pareggi1'];
$pareggi2 = $_GET['pareggi2'];
$sconfitte1 = $_GET['perse1'];
$sconfitte2 = $_GET['perse2'];
$n_partite1 = $vittorie1 + $pareggi1 + $sconfitte1;
$n_partite2 = $vittorie2 + $pareggi2 + $sconfitte2;

echo "<h4>Squadra 1 : " . $squadra1 . "<br><h4>";
echo "vittorie : " . $vittorie1 . "<br>";
echo "pareggi : " . $pareggi1 . "<br>";
echo "sconfitte : " . $sconfitte1 . "<br><br>";
echo "<h4>Squadra 2 : " . $squadra2 . "<br><h4>";
echo "vittorie : " . $vittorie2 . "<br>";
echo "pareggi : " . $pareggi2 . "<br>";
echo "sconfitte : " . $sconfitte2 . "<br><br>";


$punteggio1 = ($vittorie1 * 3) + ($pareggi1 * 1) + ($sconfitte1 * 0);
$punteggio2 = ($vittorie2 * 3) + ($pareggi2 * 1) + ($sconfitte2 * 0);
echo "<h3>------------ CLASIFICA FINALE ----------------<br><h3>";
if($punteggio1 > $punteggio2){
    echo "<h2>Vincitore : " . $squadra1 . " con " . $punteggio1 . " punti<br><h2>";
    echo "<h2>Perdente : " . $squadra2 . " con " . $punteggio2 . " punti<br><h2>";
} elseif($punteggio1 < $punteggio2){
    echo "<h2>Vincitore : " . $squadra2 . " con " . $punteggio2 . " punti<br><h2>";
    echo "<h2>Perdente : " . $squadra1 . " con " . $punteggio1 . " punti<br><h2>";
} else {
    echo "<h2>Le due squadre sono in parita' con " . $punteggio1 . " punti ciascuna<br><h2>";
}

if($n_partite1 > $n_partite2){
    echo "<h3>La squadra che ha giocato di piu' e' : " . $squadra1 . " con " . $n_partite1 . " partite giocate<br><h3>";
} elseif($n_partite1 < $n_partite2){
    echo "<h3>La squadra che ha giocato di piu' e' : " . $squadra2 . " con " . $n_partite2 . " partite giocate<br><h3>";
} else {
    echo "<h3>Le due squadre hanno giocato lo stesso numero di partite : " . $n_partite1 . " partite ciascuna<br><h3>";
}

?>