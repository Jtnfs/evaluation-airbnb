<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $city = $_POST['city']; // Correspond au champ 'neighbourhood_group_cleansed'
    $price = $_POST['price'];
    $host_name = $_POST['host_name'];
    $picture_url = $_POST['picture_url'];

    $sql = "INSERT INTO listings (name, neighbourhood_group_cleansed, price, host_name, picture_url) VALUES (:name, :city, :price, :host_name, :picture_url)";
    
    try {
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':city', $city);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':host_name', $host_name);
        $stmt->bindParam(':picture_url', $picture_url);
        
        $stmt->execute();
        
        header('Location: index.php?message=success');
        exit();

    } catch (PDOException $e) {
        $error_message = 'Erreur lors de l\'ajout : ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Logement</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
         /* J'ai ajouté le CSS ici aussi pour que le formulaire soit joli immédiatement */
        :root { --primary-color: #ff385c; --primary-hover: #e00b41; --text-dark: #222222; --bg-light: #ffffff; }
        body { font-family: 'Roboto', sans-serif; background-color: #f7f7f7; color: var(--text-dark); line-height: 1.4; margin: 0; padding: 0; }
        .main-header { background: var(--bg-light); border-bottom: 1px solid #ddd; padding: 15px 24px; }
        .header-content { max-width: 1280px; margin: 0 auto; }
        .logo { color: var(--primary-color); font-weight: 800; font-size: 24px; text-decoration: none; display: flex; align-items: center; }
        .main-container { max-width: 600px; margin: 40px auto; padding: 20px; }
        .btn-primary { background-color: var(--primary-color); color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; border:none; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-primary:hover { background-color: var(--primary-hover); }
        input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; margin-bottom: 15px; font-size: 16px; box-sizing: border-box; }
        label { font-weight: 600; margin-bottom: 8px; display: block; }
        form { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 6px 16px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="header-content">
            <a href="index.php" class="logo">
                <svg width="30" height="30" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" style="display:block;fill:currentcolor"><path d="M16 1c2.008 0 3.463.963 4.751 3.269l.533 1.025c1.954 3.832 6.18 12.45 6.18 17.57 0 4.73-3.673 8.136-8.136 8.136-3.78 0-6.453-2.251-7.334-4.187l-.594 1.39c-1.288-2.306-2.743-3.269-4.751-3.269-.802 0-1.55.15-2.216.425l-1.099.521-.113-.078c.009-1.502.674-4.435 2.465-8.734L9.401 9.02c1.046-2.07 2.108-3.924 3.33-5.752C13.948 1.963 15.008 1 16 1zm0 2c-.802 0-1.55.15-2.216.425l-1.099.521-.113-.078c.009-1.502.674-4.435 2.465-8.734L9.401 9.02c1.046-2.07 2.108-3.924 3.33-5.752C13.948 1.963 15.008 1 16 1zM16 1zm0 2C15 3 13.9 3.9 12.7 5.7L9.4 12.2c-1.8 4.3-2.5 7.2-2.5 8.7l.1.1 1.1-.5c.7-.3 1.4-.4 2.2-.4 2 0 3.5 1 4.8 3.3l.6-1.4C16.9 24 19.6 26.3 23.4 26.3c4.5 0 8.1-3.4 8.1-8.1 0-5.1-4.2-13.7-6.2-17.6L20.8 4.3C19.5 2 18 1 16 1z"></path></svg>
                &nbsp;airbnb
            </a>
        </div>
    </header>

    <main class="main-container">
        <h1 style="text-align:center; margin-bottom: 20px;">Ajouter un nouveau logement</h1>

        <?php if (isset($error_message)): ?>
            <p style="color: red; text-align: center;"><?= $error_message ?></p>
        <?php endif; ?>

        <form method="POST" action="add_listing.php">
            <div>
                <label for="name">Nom du logement</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div>
                <label for="city">Ville</label>
                <input type="text" id="city" name="city" required>
            </div>
            
            <div>
                <label for="price">Prix par nuit (€)</label>
                <input type="number" id="price" name="price" step="0.01" required>
            </div>
            
            <div>
                <label for="host_name">Nom du propriétaire</label>
                <input type="text" id="host_name" name="host_name" required>
            </div>
            
            <div>
                <label for="picture_url">URL de l'image</label>
                <input type="url" id="picture_url" name="picture_url" required>
            </div>
            
            <button type="submit" class="btn-primary">Ajouter le logement</button>
        </form>
        <div style="text-align:center; margin-top:20px;">
            <a href="index.php" style="color:#222; font-weight:600;">Retour à la liste</a>
        </div>
    </main>
</body>
</html>