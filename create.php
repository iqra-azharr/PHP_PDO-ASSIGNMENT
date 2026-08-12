<?php

include("connection.php");

try {

    if (isset($_POST["backbtn"])) {

        $Astronaut_Name = $_POST["Astronaut_Name"];
        $Spaceship_Name = $_POST["Spaceship_Name"];

        $insertQuery = "INSERT INTO `astronaut_data`
        (`Astronaut_Name`, `Spaceship_Name`)
        VALUES (:Astronaut_Name, :Spaceship_Name)";

        $insertPrepare = $connection->prepare($insertQuery);

        $insertPrepare->bindParam(
            ":Astronaut_Name",
            $Astronaut_Name,
            PDO::PARAM_STR
        );

        $insertPrepare->bindParam(
            ":Spaceship_Name",
            $Spaceship_Name,
            PDO::PARAM_STR
        );

        if ($insertPrepare->execute()) {

            echo "<script>
                    alert('Data inserted successfully!');
                    location.href='addname.php';
                  </script>";

        }

    }

} catch (Throwable $th) {

    echo "Error: " . $th->getMessage();

}

?>


<!doctype html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>Add Astronaut</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body>

<div class="container mt-5">

    <h1 class="text-center mb-4">
        ADD ASTRONAUT DATA
    </h1>

    <form method="post">

        <div class="mb-3">

            <label class="form-label">
                Astronaut Name
            </label>

            <input
                type="text"
                name="Astronaut_Name"
                class="form-control"
                required
            >

        </div>


        <div class="mb-3">

            <label class="form-label">
                Spaceship Name
            </label>

            <input
                type="text"
                name="Spaceship_Name"
                class="form-control"
                required
            >

        </div>


        <button
            type="submit"
            name="backbtn"
            class="btn btn-primary"
        >
            Add Astronaut
        </button>


        <a
            href="addname.php"
            class="btn btn-secondary"
        >
            View Data
        </a>

    </form>

</div>

</body>

</html>