<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vastra Store</title>
    <link rel="stylesheet" href="email.css">
</head>
<body>
    <div class="card">
        <div class="card-header">
            <img src="img/vastra.jpg" alt="Profile img" class="profile-img">
        </div>

        <div class="card-body">
            <p class="send-email">Email Berhasil terkirim!!</p>
            <p class="username">Pengirim : <?= $_POST["name"] ?></p>
            <p class="email"><?= $_POST["email"] ?></p>
            <p class="desc">"<?= $_POST["message"] ?>"</p>
        </div>

        <div class="card-footer">     
        <h3 class="pre-title">Vastra Store</h3>
            <div>
                <a href="../vastrahome.html">
                    <button class="btn-category">
                    <i class="ri-share-box-line"></i> Kembali</button>
                </a>
            </div>
        </div>

   

    </div>
</body>
</html>