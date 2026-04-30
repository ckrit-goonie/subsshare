<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'database.php';
include 'header.php';
include 'nav.php';

$user_id = $_SESSION['user_id'];

// Logged-in user's subscriptions
$stmt = $db->prepare("
    SELECT *
    FROM subscriptions
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$subscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Requests on logged-in user's subscriptions
$requestStmt = $db->prepare("
    SELECT 
        requests.id AS request_id,
        requests.created_at AS request_created_at,
        requests.subscription_id,
        requests.user_id,
        subscriptions.name AS subscription_name,
        subscriptions.type AS subscription_type,
        subscriptions.price_per_seat,
        subscriptions.frequency,
        users.name AS requester_name,
        users.email AS requester_email
    FROM requests
    INNER JOIN subscriptions ON requests.subscription_id = subscriptions.id
    LEFT JOIN users ON requests.user_id = users.id
    WHERE subscriptions.user_id = ?
    ORDER BY requests.created_at DESC
");
$requestStmt->execute([$user_id]);
$requests = $requestStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="dashboard-page">
    <h1>Your Dashboard</h1>
    <p class="welcome-message">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>.</p>

    <?php if (isset($_GET['shared']) && $_GET['shared'] === 'success'): ?>
        <p class="success-message">Subscription added successfully.</p>
    <?php endif; ?>

    <div class="dashboard-grid">
        <div class="dashboard-panel">
            <h2>My Listings</h2>

            <?php if (count($subscriptions) > 0): ?>
                <?php foreach ($subscriptions as $sub): ?>
                    <div class="card">
                        <h3><?= ucfirst(htmlspecialchars($sub['name'])) ?></h3>
                        <p><strong>Type:</strong> <?= htmlspecialchars($sub['type']) ?></p>
                        <p><strong>Price:</strong> $<?= number_format($sub['price_per_seat'], 2) ?>/<?= htmlspecialchars($sub['frequency']) ?></p>
                        <p><strong>Seats:</strong> <?= (int)$sub['available_seats'] ?> available / <?= (int)$sub['total_seats'] ?> total</p>

                        <?php if (!empty($sub['location'])): ?>
                            <p><strong>Location:</strong> <?= htmlspecialchars($sub['location']) ?></p>
                        <?php endif; ?>

                        <?php if (!empty($sub['details'])): ?>
                            <p><?= nl2br(htmlspecialchars($sub['details'])) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>You have not listed any subscriptions yet.</p>
            <?php endif; ?>
        </div>

        <div class="dashboard-panel">
            <h2>Requests on My Listings</h2>

            <?php if (count($requests) > 0): ?>
    <?php foreach ($requests as $request): ?>
        <div class="card">
            <h3><?= ucfirst(htmlspecialchars($request['subscription_name'])) ?></h3>

            <p><strong>Requested by:</strong>
                <?= !empty($request['requester_name']) ? htmlspecialchars($request['requester_name']) : 'Unknown User' ?>
            </p>

            <?php if (!empty($request['requester_email'])): ?>
                <p><strong>Email:</strong> <?= htmlspecialchars($request['requester_email']) ?></p>
            <?php endif; ?>

            <p><strong>Requested on:</strong> <?= htmlspecialchars($request['request_created_at']) ?></p>

            <form action="handle-request.php" method="POST" style="display:inline;">
                <input type="hidden" name="request_id" value="<?= $request['request_id'] ?>">
                <button type="submit" name="action" value="accept">Accept</button>
            </form>

            <form action="handle-request.php" method="POST" style="display:inline;">
                <input type="hidden" name="request_id" value="<?= $request['request_id'] ?>">
                <button type="submit" name="action" value="deny">Deny</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No requests yet.</p>
<?php endif; ?>

            

          
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<style>
.dashboard-page {
    max-width: 1100px;
    margin: 0 auto;
    padding: 2rem;
    font-family: Arial, sans-serif;
}

.dashboard-page h1 {
    margin-bottom: 0.5rem;
}

.welcome-message {
    margin-bottom: 1.5rem;
    font-weight: bold;
}

.success-message {
    color: green;
    font-weight: bold;
    margin-bottom: 1rem;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.dashboard-panel h2 {
    margin-bottom: 1rem;
    border-bottom: 2px solid #000;
    padding-bottom: 0.5rem;
}

.card {
    border: 2px solid #000;
    padding: 1rem;
    margin-bottom: 1rem;
    background: #fff;
}

.card h3 {
    margin-top: 0;
    margin-bottom: 0.75rem;
}

.card p {
    margin: 0.4rem 0;
}

@media (max-width: 900px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}
</style>