<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<?php
// Step 1: Define the categories and services
$subscriptions = [
    "Clothing Subscriptions" => ["Stitch Fix", "Trunk Club", "Le Tote", "Rent the Runway"],
    "Toy Subscriptions" => ["KiwiCo", "Lovevery", "ToyLibrary", "Pley"],
    "Food Subscriptions" => ["HelloFresh", "Blue Apron", "Sun Basket", "Home Chef"],
    "Wine Subscriptions" => ["Winc", "Vinebox", "Firstleaf", "The California Wine Club"],
    "Coffee Subscriptions" => ["Blue Bottle Coffee", "Atlas Coffee Club", "Trade Coffee", "MistoBox"]
];
?>

<section class="subscriptions-page">
    <h1>Explore Popular Subscriptions</h1>
    <p>Discover and share your favorite subscription services with others. Find a category that interests you and start sharing!</p>

    <div class="subscription-categories">
        <?php foreach ($subscriptions as $category => $services): ?>
            <div class="subscription-category">
                <h2><?= htmlspecialchars($category) ?></h2>
                <ul>
                    <?php foreach ($services as $service): ?>
                        <li><a href="#"><?= htmlspecialchars($service) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
