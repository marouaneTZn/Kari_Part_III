
<?php

require_once 'classes/Client.php';

$client1 = new Client("Maroaune", "Touzani", "065522565");
$client2 = new Client("Yassir", "Ismaili",  "065522565");

echo $client1->nomComplet();

echo "\n";

echo $client2->nomComplet();
