<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siempre olvido esta parte, Holaaa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <form id = "form1" action="process.php" method="post">
            <h2>Sing in</h2>
            <div class="campo">
                <label for="txtNombre">Name</label>
                <input type="text" name="txtNombre" id="txtNombre">
            </div>
            <div class="campo">
                <label for="txtEmail">Email</label>
                <input type="email" name="txtEmail" id="txtEmail">
            </div>
            <div class="campo">
                <label for="TxtTelefono">Phone</label>
                <input type="tel" name="txtTelefono" id="txtTelefono">
            </div>
            <button type="submit">Send</button>
        </form>
    </main>
</body>
</html>