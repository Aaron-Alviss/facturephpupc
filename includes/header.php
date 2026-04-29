<!DOCTYPE html>
<html>
<head>
    <title>City Market</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
        }

        .header {
            position: relative;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            height: 150px;

            background-image: url("/facture/img/me.jpg"); /* MET TON IMAGE */
            background-size: cover;
            background-position: center;

            color: white;
            text-align: center;
        }

        /* couche sombre */
        .header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
        }

        /* contenu au-dessus */
        .header * {
            position: relative;
            z-index: 1;
        }
    </style>

</head>

<body>
<header class="header">
    <h1>🛒 City Market</h1>
    <p>Système de caisse moderne</p>
</header>

</body>
</html>
