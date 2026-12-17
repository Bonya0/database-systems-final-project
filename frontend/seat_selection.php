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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lumen Cinema - Seat Selection</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        /* ---------- Page layout ---------- */

        .seat-page {
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            padding: 40px;
            box-sizing: border-box;
        }

        .breadcrumb {
            color: var(--grey-text);
            margin-bottom: 30px;
        }

        /* ---------- Movie information ---------- */

        .movie {
            margin-bottom: 30px;
        }

        .movie h2 {
            margin: 0;
        }

        .movie p {
            color: var(--grey-text);
            margin-bottom: 0;
        }

        /* ---------- Cinema layout ---------- */

        .container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            align-items: start;
        }

        .cinema {
            min-width: 0;
            overflow-x: auto;
        }

        .screen {
            width: 70%;
            height: 10px;
            background: var(--border);
            margin: auto;
            border-radius: 0 0 10px 10px;
        }

        .screen-text {
            text-align: center;
            color: var(--grey-text);
            font-size: 13px;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        /* ---------- Seats ---------- */

        .seat-plan {
            min-width: 740px;
        }

        .row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 5px;
            margin-bottom: 5px;
        }

        .letter {
            width: 20px;
            color: var(--grey-text);
            font-size: 14px;
        }

        .seat {
            width: 35px;
            height: 35px;
            background: var(--input);
            color: var(--text);
            border: 1px solid var(--grey-text);
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }

        .seat:hover {
            background: var(--yellow);
            color: var(--header);
        }

        .aisle {
            margin-left: 30px;
        }

        /* ---------- Booking summary ---------- */

        .summary h2 {
            margin-top: 0;
            font-size: 21px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            color: var(--grey-text);
            margin-bottom: 12px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .summary hr {
            border: none;
            border-top: 1px solid var(--border);
            margin: 25px 0;
        }

        .checkout {
            width: 100%;
            padding: 15px;
            margin-bottom: 10px;
        }

        /* ---------- Mobile phones ---------- */

        @media (max-width: 1000px) {

            .seat-page {
                padding: 20px;
            }

            .container {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>

    <!-- Header -->

    <header>

        <div class="logo">

            <div class="logo-box"></div>

            Lumen Cinema

        </div>

    </header>

    <main class="seat-page">

        <!-- Navigation -->

        <div class="breadcrumb">

            Movies / <?php echo $movie; ?> / Seats

        </div>

        <!-- Movie information -->

        <div class="card movie">

            <h2><?php echo $movie; ?></h2>

            <p>
                <?php echo $date; ?> ·
                <?php echo $time; ?> ·
                <?php echo $hall; ?>
            </p>

        </div>

        <div class="container">

            <!-- Cinema room -->

            <div class="card cinema">

                <div class="screen"></div>

                <p class="screen-text">SCREEN</p>

                <div class="seat-plan">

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

            </div>

            <!-- Booking summary -->

            <div class="card summary">

                <h2>Your selection</h2>

                <p class="small-text">No seat selected</p>

                <hr>

                <div class="price-row">

                    <span>0 tickets</span>
                    <span>CHF 0.00</span>

                </div>

                <div class="price-row">

                    <span>Booking fee</span>
                    <span>CHF <?php echo number_format($bookingFee, 2); ?></span>

                </div>

                <div class="total">

                    <span>Total</span>
                    <span>CHF 0.00</span>

                </div>

                <button class="button button-yellow checkout" disabled>

                    Continue to checkout

                </button>

                <p class="small-text">

                    Student and child discounts are applied at checkout.

                </p>

            </div>

        </div>

    </main>

    <footer>
        <span>Lumen Cinema · Zürich</span>
        <span><a href="#">Imprint</a> · <a href="#">Privacy</a> · <a href="#">Terms</a></span>
    </footer>
</body>

</html>