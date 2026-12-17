<?php

// Default values for testing

$movie = "Nightfall Station";
$date = "20 October";
$time = "17:45";
$hall = "Hall 1";

// Get information from the previous page

if (isset($_POST["movie"], $_POST["date"], $_POST["time"], $_POST["hall"])) {

    $movie = htmlspecialchars($_POST["movie"]);
    $date = htmlspecialchars($_POST["date"]);
    $time = htmlspecialchars($_POST["time"]);
    $hall = htmlspecialchars($_POST["hall"]);

}

// Seat information

$standardPrice = 18;
$bookingFee = 1.50;

$rows = "ABCDEFGHIJ";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <title>Lumen Cinema - Seat Selection</title>

    <style>

        body {
            background-color: #15171d;
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        header {
            background-color: #1b1e25;
            padding: 20px;
        }

        main {
            width: 90%;
            margin: auto;
        }

        .movie {
            background-color: #1b1e25;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
        }

        .container {
            display: flex;
            gap: 20px;
        }

        .cinema {
            background-color: #1b1e25;
            padding: 25px;
            border-radius: 10px;
            width: 70%;
        }

        .screen {
            background-color: grey;
            text-align: center;
            padding: 8px;
            margin-bottom: 30px;
            border-radius: 5px;
        }

        .row {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 5px;
            gap: 5px;
        }

        .letter {
            width: 20px;
        }

        .seat {
            width: 35px;
            height: 35px;
            background-color: #21242c;
            border: 1px solid grey;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .aisle {
            margin-left: 30px;
        }

        .summary {
            background-color: #1b1e25;
            padding: 25px;
            border-radius: 10px;
            width: 30%;
        }

        .checkout {
            background-color: #f6b847;
            color: black;
            border: none;
            border-radius: 8px;
            padding: 15px;
            width: 100%;
            font-weight: bold;
        }

    </style>

</head>

<body>

    <header>
        <h2>Lumen Cinema</h2>
    </header>

    <main>

        <p>Movies / <?php echo $movie; ?> / Seats</p>

        <!-- Movie information -->

        <div class="movie">

            <h2><?php echo $movie; ?></h2>

            <p>
                <?php echo $date; ?> -
                <?php echo $time; ?> -
                <?php echo $hall; ?>
            </p>

        </div>

        <div class="container">

            <!-- Cinema room -->

            <div class="cinema">

                <div class="screen">SCREEN</div>

                <?php

                // Create 10 rows

                for ($i = 0; $i < 10; $i++) {

                    echo '<div class="row">';

                    // Display the row letter

                    echo '<span class="letter">';
                    echo $rows[$i];
                    echo '</span>';

                    // Create 16 seats per row

                    for ($j = 1; $j <= 16; $j++) {

                        $class = "seat";

                        // Create two aisles

                        if ($j == 4 || $j == 14) {
                            $class = "seat aisle";
                        }

                        // Display the seat number

                        echo '<button class="' . $class . '">';
                        echo $j;
                        echo '</button>';

                    }

                    echo '</div>';

                }

                ?>

            </div>

            <!-- Booking summary -->

            <div class="summary">

                <h2>Your selection</h2>

                <p>No seat selected</p>

                <hr>

                <p>Tickets: CHF 0.00</p>

                <p>Booking fee: CHF <?php echo $bookingFee; ?></p>

                <h3>Total: CHF 0.00</h3>

                <button class="checkout" disabled>
                    Continue to checkout
                </button>

            </div>

        </div>

    </main>

</body>

</html>