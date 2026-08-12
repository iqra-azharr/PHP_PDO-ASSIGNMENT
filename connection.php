<?php

try {

    $connection = new PDO(
        "mysql:host=localhost;dbname=assignment",
        "root",
        ""
    );

    $connection->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (Throwable $th) {

    echo "Connection failed: " . $th->getMessage();

}

?>