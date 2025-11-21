<?php
require_once 'db_connect.php';

$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$allowed_sorts = ['name', 'neighbourhood_group_cleansed', 'price', 'host_name'];
$sort_by = isset($_GET['sort']) && in_array($_GET['sort'], $allowed_sorts) ? $_GET['sort'] : 'name';
$order_direction = 'ASC';

$order_clause = "ORDER BY $sort_by $order_direction";

$sql = "SELECT * FROM listings $order_clause LIMIT :limit OFFSET :offset";
$stmt = $dbh->prepare($sql);
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$listings = $stmt->fetchAll();

$total_query = $dbh->query("SELECT COUNT(*) FROM listings");
$total_results = $total_query->fetchColumn();
$total_pages = ceil($total_results / $limit);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">
    
    <title>Locations de vacances</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #ff385c;
            --primary-hover: #e00b41;
            --text-dark: #222222;
            --text-light: #717171;
            --bg-light: #ffffff;
            --bg-secondary: #f7f7f7;
            --border-color: #dddddd;
            --card-radius: 12px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background-color: var(--bg-light); color: var(--text-dark); line-height: 1.4; }

        .main-header { position: sticky; top: 0; background: var(--bg-light); border-bottom: 1px solid var(--border-color); padding: 15px 24px; z-index: 100; }
        .header-content { max-width: 1280px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .logo { color: var(--primary-color); font-weight: 800; font-size: 24px; text-decoration: none; display: flex; align-items: center; }
        .btn-primary { background-color: var(--primary-color); color: white; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; }

        .filters-container { max-width: 1280px; margin: 20px auto 0; padding: 0 24px; }
        .sort-form { display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 30px; font-size: 14px; }
        .sort-form select { border: none; background: transparent; font-weight: 600; cursor: pointer; outline: none; }

        .main-container { max-width: 1280px; margin: 0 auto; padding: 24px; }
        
        .listings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px 24px;
        }

        .listing-card {
            cursor: pointer;
            position: relative;
            width: 100%;
            max-width: 350px;
            margin: 0 auto;
        }

        .listing-image-container {
            position: relative;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            border-radius: var(--card-radius);
            margin-bottom: 12px;
            background-color: var(--bg-secondary);
        }

        .listing-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .listing-info { display: flex; flex-direction: column; gap: 2px; font-size: 15px; }
        .listing-header { display: flex; justify-content: space-between; font-weight: 600; }
        .listing-title { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .listing-details { color: var(--text-light); font-size: 14px; }
        .listing-price .price-amount { font-weight: 800; color: var(--text-dark); }

        .pagination-container { margin-top: 40px; display: flex; justify-content: center; gap: 10px; }
        .page-link { display: flex; justify-content: center; align-items: center; width: 35px; height: 35px; border-radius: 50%; text-decoration: none; color: var(--text-dark); font-weight: 600; }
        .page-link:hover { background-color: var(--bg-secondary); }
        .page-link.active { background-color: black; color: white; }
        .page-nav { font-weight: 600; text-decoration: none; color: black; padding: 8px; }

    </style>
</head>
<body>

    <header class="main-header">
        <div class="header-content">
            <a href="index.php" class="logo">
                <svg width="30" height="30" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" style="display:block;fill:currentcolor"><path d="M16 1c2.008 0 3.463.963 4.751 3.269l.533 1.025c1.954 3.832 6.18 12.45 6.18 17.57 0 4.73-3.673 8.136-8.136 8.136-3.78 0-6.453-2.251-7.334-4.187l-.594 1.39c-1.288-2.306-2.743-3.269-4.751-3.269-.802 0-1.55.15-2.216.425l-1.099.521-.113-.078c.009-1.502.674-4.435 2.465-8.734L9.401 9.02c1.046-2.07 2.108-3.924 3.33-5.752C13.948 1.963 15.008 1 16 1zm0 2c-.802 0-1.55.15-2.216.425l-1.099.521-.113-.078c.009-1.502.674-4.435 2.465-8.734L9.401 9.02c1.046-2.07 2.108-3.924 3.33-5.752C13.948 1.963 15.008 1 16 1zM16 1zm0 2C15 3 13.9 3.9 12.7 5.7L9.4 12.2c-1.8 4.3-2.5 7.2-2.5 8.7l.1.1 1.1-.5c.7-.3 1.4-.4 2.2-.4 2 0 3.5 1 4.8 3.3l.6-1.4C16.9 24 19.6 26.3 23.4 26.3c4.5 0 8.1-3.4 8.1-8.1 0-5.1-4.2-13.7-6.2-17.6L20.8 4.3C19.5 2 18 1 16 1z"></path></svg>
                &nbsp;airbnb
            </a>
            <a href="add_listing.php" class="btn-primary">Mettre mon logement en ligne</a>
        </div>
    </header>

    <div class="filters-container">
        <form method="get" action="index.php" class="sort-form">
            <label for="sort">Trier par</label>
            <select name="sort" id="sort" onchange="this.form.submit()">
                <option value="name" <?= $sort_by == 'name' ? 'selected' : '' ?>>Nom</option>
                <option value="neighbourhood_group_cleansed" <?= $sort_by == 'neighbourhood_group_cleansed' ? 'selected' : '' ?>>Ville</option>
                <option value="price" <?= $sort_by == 'price' ? 'selected' : '' ?>>Prix</option>
                <option value="host_name" <?= $sort_by == 'host_name' ? 'selected' : '' ?>>Hôte</option>
            </select>
            <input type="hidden" name="page" value="<?= $page ?>">
        </form>
    </div>

    <main class="main-container">
        <div class="listings-grid">
            <?php foreach ($listings as $listing): ?>
            <?php 
                $display_city = $listing['neighbourhood_group_cleansed'] ?? 'Ville inconnue';
            ?>
            <div class="listing-card">
                <div class="listing-image-container">
                    <img src="<?= htmlspecialchars($listing['picture_url'] ?? '') ?>" 
                         alt="<?= htmlspecialchars($listing['name']) ?>"
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1568605114967-8130f3a36994?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60';">
                </div>
                <div class="listing-info">
                    <div class="listing-header">
                        <div class="listing-title"><?= htmlspecialchars($display_city) ?></div>
                        <div class="listing-rating">★ 4.9</div>
                    </div>
                    <div class="listing-details">Hôte : <?= htmlspecialchars($listing['host_name']) ?></div>
                    <div class="listing-details"><?= htmlspecialchars($listing['name']) ?></div>
                    <div class="listing-price">
                        <span class="price-amount"><?= number_format((float)$listing['price'], 0) ?> €</span> par nuit
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="pagination-container">
            <?php if ($page > 1): ?>
                <a href="index.php?page=<?= $page - 1 ?>&sort=<?= $sort_by ?>" class="page-nav">‹ Précédent</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == 1 || $i == $total_pages || ($i >= $page - 1 && $i <= $page + 1)): ?>
                    <a href="index.php?page=<?= $i ?>&sort=<?= $sort_by ?>" 
                       class="page-link <?= $i == $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php elseif ($i == $page - 2 || $i == $page + 2): ?>
                    <span>...</span>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="index.php?page=<?= $page + 1 ?>&sort=<?= $sort_by ?>" class="page-nav">Suivant ›</a>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>