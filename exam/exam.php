<?php
$data = file_get_contents("dataset.json");
$data = json_decode($data, true);

echo "People whose mother's name contains Maria:<br><br>";

foreach ($data as $person) {
    if (stripos($person['mother_name'], 'maria') !== false) {
        echo $person['name'] . " (Mother: " . $person['mother_name'] . ")<br>";
    }
}
?>
