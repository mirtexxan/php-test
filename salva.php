<?php

$nome = $_POST["nome"];
$messaggio = $_POST["messaggio"];

$riga = $nome . ": " . $messaggio . "\n";

file_put_contents("messaggi.txt", $riga, FILE_APPEND);

echo "<h2>Messaggio salvato!</h2>";

echo "<a href='form.html'>Torna al form</a>";

echo "<h3>Messaggi:</h3>";

$contenuto = file_get_contents("messaggi.txt");

echo nl2br($contenuto);

?>