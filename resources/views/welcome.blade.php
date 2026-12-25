<!DOCTYPE html>
<html langb="th">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Anuphan:wght@100..700&display=swap');

        body {
            font-family: "Anuphan", sans-serif;
            margin: 30px;
            background-color: rgb(154, 241, 209)
        }

        h1,
        h3,
        h4 {
            text-align: center;
        }

        ul {
            width: 400px;
            display: table;
            margin: 0 auto 20px;
            padding-left: 25px;
            box-sizing: border-box;
            text-align: left;
        }

        li {
            padding: 3px 0;

        }

        .shake {
            display: block;
            width: 400px;
            margin: 20px auto;
            cursor: pointer;
        }

        .shake-animation {
            animation: shake 0.4s;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-10px);
            }

            50% {
                transform: translateX(10px);
            }

            75% {
                transform: translateX(-10px);
            }
        }
    </style>

    <title>My profile</title>
</head>

<body>
    <h1><u>Profile </u></h1>
    <h4 style="font-size: 30px"> + Waralee Pimpak + </h4>
    <h4>About me</h4>
    <ul>
        <li>Born in 5 NOV 2006</li>
        <li>20 years old</li>
        <li>Nationality : Thai</li>
        <li>Currently studying at Burapha University</li>

    </ul>
    <h4>Contact</h4>
    <ul>
        <li>Tel : 092-901-6010</li>
        <li>Line ID : waralee_pimpak</li>
        <li>Discord : yangmaidainon69</li>
        <li>Fackbook : Waralee Pimpsk</li>

    </ul>
    <h4>Trivial</h4>
    <ul>
        <li>Good at suggested an idea, bad at taking action :( </li>
        <li>Favorite food : Salmon Sashimi</li>
        <li>Favorite ice cream flavor : Mango sorbet</li>
        <li>Favorite color : Teal</li>
        <li>Favorite food : Salmon Sashimi</li>
        <li>Favorite album : In Rainbows from Radiohead</li>

    </ul>


    <img src="{{ asset('images/Tiber.png') }}" class="shake"
        onclick="this.classList.remove('shake-animation');
     void this.offsetWidth;
     this.classList.add('shake-animation');"
        width="400">

</body>

</html>
