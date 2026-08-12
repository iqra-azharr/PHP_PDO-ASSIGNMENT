<?php

include("connection.php");

try {

    $viewquery = "SELECT * FROM `astronaut_data`";

    $viewqueryprepare = $connection->prepare($viewquery);

    $viewqueryprepare->execute();

    $Astronautdata = $viewqueryprepare->fetchAll(PDO::FETCH_ASSOC);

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

    <title>Astronaut Data</title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css"
    >

</head>


<body>


<div class="container mt-5">


    <h1 class="text-center mb-4">
        ASTRONAUT DATA
    </h1>


    <table class="table table-bordered table-striped text-center">


        <thead class="table-dark">

            <tr>

                <th>
                    Astronaut Name
                </th>

                <th>
                    Spaceship Name
                </th>

                <th>
                    Edit
                </th>

            </tr>

        </thead>


        <tbody>


            <?php foreach ($Astronautdata as $value) { ?>

                <tr>


                    <td>

                        <?php echo htmlspecialchars($value["Astronaut_Name"]); ?>

                    </td>


                    <td>

                        <?php echo htmlspecialchars($value["Spaceship_Name"]); ?>

                    </td>


                    <td>

                        <a
                            href="editname.php?updateid=<?php echo $value["Astronaut_Id"]; ?>"
                            class="btn btn-warning"
                        >

                            <i class="fa-solid fa-pen-to-square"></i>

                        </a>

                    </td>


                </tr>

            <?php } ?>


        </tbody>


    </table>


    <div class="text-center mt-4">


        <a
            href="create.php"
            class="btn btn-primary"
        >

            ADD NEW ASTRONAUT

        </a>


    </div>


</div>


</body>

</html>