<?php
require_once 'config/database.php';
include 'includes/header.php';

// Fetch conservation tips
$stmt = $pdo->query("SELECT * FROM conservation_tips ORDER BY RAND() LIMIT 3");
$tips = $stmt->fetchAll();
?>

<div class="jumbotron bg-light p-5 rounded-lg mb-4">
    <h1 class="display-4">Combat Groundwater Over-Extraction</h1>
    <p class="lead">Groundwater depletion is a serious crisis affecting millions. Join us in implementing sustainable water recharge solutions.</p>
    <hr class="my-4">
    <p>Learn about innovative recharge mechanisms and contribute to water conservation.</p>
    <a class="btn btn-primary btn-lg" href="register.php" role="button">Join the Movement</a>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-tint fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Critical Situation</h5>
                <p class="card-text">60% of India's districts face groundwater depletion. Act now!</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-leaf fa-3x text-success mb-3"></i>
                <h5 class="card-title">Sustainable Solutions</h5>
                <p class="card-text">Implement rainwater harvesting and artificial recharge systems</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                <h5 class="card-title">Track Progress</h5>
                <p class="card-text">Monitor water levels and community impact in real-time</p>
            </div>
        </div>
    </div>
</div>

<h3 class="mb-4">Water Conservation Tips</h3>
<div class="row">
    <?php foreach($tips as $tip): ?>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($tip['title']); ?></h5>
                <p class="card-text"><?php echo htmlspecialchars($tip['description']); ?></p>
                <small class="text-muted">Saves up to <?php echo number_format($tip['estimated_savings_liters']); ?> liters/year</small>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>