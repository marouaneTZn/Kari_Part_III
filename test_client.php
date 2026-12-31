
<?php

require_once 'classes/Client.php';

// Test 1: Valid client
try{
    $client1 = new Client("Alaoui", "Ibrahim", "0612345678");
    echo "\n". $client1->getNom(). "\n";

}catch (InvalidArgumentException $e){
    echo $e->getMessage();
}
try {
    $client2 = new Client("A", "Karim", "0623456789");
    echo $client2->nomComplet(). "\n";

} catch (InvalidArgumentException $e) {
    echo $e->getMessage(). "\n";
}


try {
    $client3 = new Client("Bennani", "Karim", "1234");

    echo $client3->nomComplet(). "\n";

} catch (InvalidArgumentException $e) {
    echo $e->getMessage(). "\n";
}
