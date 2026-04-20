<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Get user's water level entries
$stmt = $pdo->prepare("SELECT * FROM water_levels WHERE user_id = ? ORDER BY measurement_date DESC LIMIT 5");
$stmt->execute([$user_id]);
$water_levels = $stmt->fetchAll();

// Get user's solutions
$stmt = $pdo->prepare("SELECT * FROM user_solutions WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$solutions = $stmt->fetchAll();

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
$total_users = $stmt->fetch()['total_users'];

$stmt = $pdo->query("SELECT COUNT(*) as total_solutions FROM user_solutions WHERE implemented = TRUE");
$implemented = $stmt->fetch()['total_solutions'];

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-12">
        <div class="alert alert-info">
            <h4>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h4>
            <p>Together we can combat groundwater depletion. Track water levels and implement recharge solutions.</p>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>Total Community Members</h5>
                <h2><?php echo $total_users; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Solutions Implemented</h5>
                <h2><?php echo $implemented; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5>Your Reports</h5>
                <h2><?php echo count($water_levels); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5>Water Saved (Est.)</h5>
                <h2>50K+ L</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Your Recent Water Level Reports</h5>
            </div>
            <div class="card-body">
                <?php if(count($water_levels) > 0): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Location</th>
                                    <th>Current Level</th>
                                    <th>Normal Level</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($water_levels as $level): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($level['location']); ?></td>
                                    <td><?php echo $level['current_level']; ?> m</td>
                                    <td><?php echo $level['normal_level']; ?> m</td>
                                    <td>
                                        <span class="badge bg-<?php echo $level['status'] == 'critical' ? 'danger' : ($level['status'] == 'low' ? 'warning' : 'success'); ?>">
                                            <?php echo ucfirst($level['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No water level reports yet. <a href="water-levels.php">Add your first report</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="water-levels.php" class="btn btn-primary w-100 mb-2">Report Water Level</a>
                <a href="solutions.php" class="btn btn-success w-100 mb-2">View Solutions</a>
                <a href="recharge-zones.php" class="btn btn-info w-100">Find Recharge Zones</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>