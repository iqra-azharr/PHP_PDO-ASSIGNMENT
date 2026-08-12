<?php

include("connection.php");

if (isset($_GET["updateid"])) {

    $upId = $_GET["updateid"];

    try {

        $selectQuery = "SELECT * FROM `astronaut_data`
                        WHERE `Astronaut_Id` = :updateid";

        $selectPrepare = $connection->prepare($selectQuery);

        $selectPrepare->bindParam(
            ":updateid",
            $upId,
            PDO::PARAM_INT
        );

        $selectPrepare->execute();

        $assignment = $selectPrepare->fetch(PDO::FETCH_ASSOC);

    } catch (Throwable $th) {

        echo $th->getMessage();

    }
}


if (isset($_POST["updateBtn"])) {

    try {

        $Astronaut_Name = $_POST["Astronaut_Name"];
        $Spaceship_Name = $_POST["Spaceship_Name"];


        $updateQuery = "UPDATE `astronaut_data`

                        SET `Astronaut_Name` = :Astronaut_Name,
                            `Spaceship_Name` = :Spaceship_Name

                        WHERE `Astronaut_Id` = :updateid";


        $updatePrepare = $connection->prepare($updateQuery);


        $updatePrepare->bindParam(
            ":Astronaut_Name",
            $Astronaut_Name,
            PDO::PARAM_STR
        );


        $updatePrepare->bindParam(
            ":Spaceship_Name",
            $Spaceship_Name,
            PDO::PARAM_STR
        );


        $updatePrepare->bindParam(
            ":updateid",
            $upId,
            PDO::PARAM_INT
        );


        if ($updatePrepare->execute()) {

            echo "<script>

                    alert('Astronaut Data Updated Successfully!');

                    location.href='addname.php';

                  </script>";

        }

    } catch (Throwable $th) {

        echo "Error: " . $th->getMessage();

    }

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

    <title>Edit Astronaut</title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>


<body>


<div class="container mt-5">

    <h1 class="text-center mb-4">
        EDIT ASTRONAUT DATA
    </h1>


    <form method="POST">


        <div class="mb-3">

            <label class="form-label">
                Astronaut Name
            </label>

            <input
                type="text"
                name="Astronaut_Name"
                class="form-control"
                value="<?= htmlspecialchars($assignment['Astronaut_Name']) ?>"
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
                value="<?= htmlspecialchars($assignment['Spaceship_Name']) ?>"
                required
            >

        </div>


        <button
            type="submit"
            name="updateBtn"
            class="btn btn-warning"
        >
            Update Astronaut
        </button>


        <a
            href="addname.php"
            class="btn btn-secondary"
        >
            Back
        </a>


    </form>

</div>


</body>

</html>