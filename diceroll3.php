<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dice Roll Game</title>

<style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }

    body{
        font-family: Arial, Helvetica, sans-serif;
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        background:
            radial-gradient(circle at top, #3fa34d, #1f5f2c);
        color:white;
        padding:20px;
    }

    .game-container{
        width:100%;
        max-width:700px;
        background:rgba(0,0,0,0.25);
        border-radius:20px;
        padding:40px;
        text-align:center;
        box-shadow:0 10px 30px rgba(0,0,0,0.35);
        backdrop-filter: blur(5px);
    }

    h1{
        font-size:3rem;
        margin-bottom:10px;
        letter-spacing:1px;
    }

    .subtitle{
        opacity:0.9;
        margin-bottom:35px;
    }

    .dice-wrapper{
        display:flex;
        justify-content:center;
        gap:40px;
        margin:30px 0;
        flex-wrap:wrap;
    }

    .die{
        width:140px;
        height:140px;
        background:white;
        color:black;
        border-radius:20px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:5rem;

        box-shadow:
            inset 0 4px 10px rgba(255,255,255,0.8),
            0 8px 20px rgba(0,0,0,0.3);

        transform-style: preserve-3d;
    }

    /* Only animate AFTER rolling */

    .rolled{
        animation: rollDice 0.9s ease;
    }

    .die-one{
        animation-delay:0s;
    }

    .die-two{
        animation-delay:0.15s;
    }

    .double-roll{
        animation:
            rollDice 0.9s ease,
            doubleGlow 1.5s ease infinite alternate;
    }

    @keyframes rollDice{

        0%{
            transform:
                rotate(0deg)
                scale(0.6);
            opacity:0;
        }

        20%{
            transform:
                rotate(180deg)
                scale(1.1);
        }

        40%{
            transform:
                rotate(360deg)
                scale(0.8);
        }

        60%{
            transform:
                rotate(540deg)
                scale(1.08);
        }

        80%{
            transform:
                rotate(720deg)
                scale(0.95);
        }

        100%{
            transform:
                rotate(720deg)
                scale(1);
            opacity:1;
        }
    }

    @keyframes doubleGlow{

        from{
            box-shadow:
                0 0 10px rgba(255,255,255,0.5),
                0 0 20px rgba(255,215,0,0.4);
        }

        to{
            box-shadow:
                0 0 25px rgba(255,255,255,0.9),
                0 0 40px rgba(255,215,0,0.9);
        }
    }

    .score-box{
        background:rgba(255,255,255,0.12);
        border-radius:15px;
        padding:20px;
        margin-top:20px;
        min-height:140px;
        display:flex;
        flex-direction:column;
        justify-content:center;
    }

    .score{
        font-size:2rem;
        margin-bottom:10px;
        font-weight:bold;
    }

    .message{
        font-size:1.2rem;
        margin-top:10px;
    }

    .roll-btn{
        margin-top:35px;
    }

    .roll-btn button{
        background:#ffd447;
        color:#222;
        border:none;
        padding:16px 40px;
        font-size:1.2rem;
        border-radius:50px;
        cursor:pointer;
        font-weight:bold;
        transition:all 0.2s ease;
        box-shadow:0 5px 15px rgba(0,0,0,0.3);
    }

    .roll-btn button:hover{
        background:#ffea8a;
        transform:scale(1.05);
    }

    .roll-btn button:active{
        transform:scale(0.98);
    }

    .special{
        margin-top:15px;
        font-size:1.4rem;
        color:#ffe27a;
        font-weight:bold;
    }

    .welcome-message{
        font-size:1.2rem;
        line-height:1.8;
        opacity:0.95;
    }

</style>
</head>

<body>

<div class="game-container">

    <h1>🎲 Dice Roll Game</h1>
    <p class="subtitle">Click the button and test your luck!</p>

<?php

    // Dice graphics
    $diceGraphics = array(
        1 => "⚀",
        2 => "⚁",
        3 => "⚂",
        4 => "⚃",
        5 => "⚄",
        6 => "⚅"
    );

    // Global Variables
    $faceNamesSingular = array("one", "two", "three", "four", "five", "six");
    $faceNamesPlural = array("ones", "twos", "threes", "fours", "fives", "sixes");

    // Definition of the checkForDoubles() function
    function checkForDoubles($die1, $die2, $faceNamesSingular, $faceNamesPlural) {

        if ($die1 === $die2) {
            return "The roll was double " . $faceNamesPlural[$die1 - 1] . "!";
        } else {
            return "The roll was a " .
                $faceNamesSingular[$die1 - 1] .
                " and a " .
                $faceNamesSingular[$die2 - 1];
        }
    }

    // Definition of the displayScoreText() function
    function displayScoreText($score) {

        switch($score) {

            case 2:
                return "🐍 You rolled snake eyes!";

            case 3:
                return "🎯 You rolled a loose deuce!";

            case 4:
                return "You rolled a core four!";

            case 5:
                return "🔥 You rolled a fever five!";

            case 6:
                return "You rolled a pick six!";

            case 7:
                return "⭐ You rolled a natural!";

            case 8:
                return "You rolled a great eight!";

            case 9:
                return "🎉 You rolled a nina!";

            case 10:
                return "You rolled a Ben 10!";

            case 11:
                return "🚀 You rolled a yo!";

            case 12:
                return "🚂 You rolled boxcars!";

            default:
                return "";
        }
    }

    // Default page state
    $gamePlayed = false;

    $die1 = 1;
    $die2 = 1;

    $total = 0;

    $doubleClass = "";
    $rolledClass = "";

    // Only roll AFTER button click

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $gamePlayed = true;

        $die1 = rand(1, 6);
        $die2 = rand(1, 6);

        $total = $die1 + $die2;

        $rolledClass = "rolled";

        if($die1 === $die2){
            $doubleClass = "double-roll";
        }
    }

?>

    <div class="dice-wrapper">

        <div class="die die-one <?php echo $rolledClass; ?> <?php echo $doubleClass; ?>">
            <?php echo $diceGraphics[$die1]; ?>
        </div>

        <div class="die die-two <?php echo $rolledClass; ?> <?php echo $doubleClass; ?>">
            <?php echo $diceGraphics[$die2]; ?>
        </div>

    </div>

    <div class="score-box">

        <?php if($gamePlayed){ ?>

            <div class="score">
                Total Score: <?php echo $total; ?>
            </div>

            <div class="message">
                <?php
                    echo checkForDoubles(
                        $die1,
                        $die2,
                        $faceNamesSingular,
                        $faceNamesPlural
                    );
                ?>
            </div>

            <?php

                $specialMessage = displayScoreText($total);

                if($specialMessage != ""){
                    echo "<div class='special'>$specialMessage</div>";
                }

            ?>

        <?php } else { ?>

            <div class="welcome-message">
                🎲 Welcome to the Dice Roll Game!<br><br>
                Press the <strong>Roll Dice</strong> button below to begin your first roll.
            </div>

        <?php } ?>

    </div>

    <form method="post" class="roll-btn">
        <button type="submit">
            Roll Dice
        </button>
    </form>

</div>

</body>
</html>