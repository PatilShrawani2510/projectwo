<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

</head>

<body>
    <div id="first">
        <div id="innerform">
            <form id="formstyle" action="getinfo.php" method="post">
                <h5 id="heading">Add New Contact</h5><br><br>
                <label for="name" id="info">Name:</label><br>
                <input type="text" id="s" name="name" required><br>

                <label for="" id="info">Email Address:</label><br>
                <input type="email" id="s" name="email" required><br>

                <label for="" id="info">Phone Number:</label>
                <input type="tel" id="s" name="phone" required><br>

                <label for="" id="info">Company/Organization:</label>
                <input type="text" id="s" name="company" required><br><br>

                <input id="button" type="submit" value="submit">
            </form>
        </div>
        <div id="second">
            <h3 id="us">Contact us</h3><br><br>

            <p><i class="ri-mail-unread-fill"></i> hello12@gmail.com</p><br><br>
            <p><i class="ri-phone-fill"></i> +2325 5624 4896</p><br><br>
            <p><i class="ri-instagram-fill"></i> @yourinstagram</p><br><br>
            <p><i class="ri-map-pin-fill"></i> B-12, Green Avenue, Sector 36, Chandigarh – 160036, Punjab</p><br>
        </div>
    </div>
</body>

</html>