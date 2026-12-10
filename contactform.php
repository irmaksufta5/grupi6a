<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="CSS/contactus.css">  
    <title>Contact Form</title>
</head>
<body>
    <div class="container">
        <h2>Na kontaktoni</h2>
        <form action="" method="post">
            <label for="name">Emri</label>
            <input type="text" id="name" name="name" placeholder="Emri juaj.." required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Email-i juaj.." required>

            <label for="message">Mesazhi</label>
            <textarea id="message" name="message" placeholder="Shkruani mesazhin tuaj.." style="height:200px" required></textarea>

            <input type="submit" value="Dërgo">
        </form>
    </div>
</body>
</html>

