<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$message = '';

// Handle water level submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_level'])) {
    $location = $_POST['location'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $current_level = $_POST['current_level'];
    $normal_level = $_POST['normal_level'];
    $measurement_date = $_POST['measurement_date'];
    
    // Determine status
    $percentage = ($current_level / $normal_level) * 100;
    if ($percentage < 50) {
        $status = 'critical';
    } elseif ($percentage < 80) {
        $status = 'low';
    } else {
        $status = 'normal';
    }
    
    $stmt = $pdo->prepare("INSERT INTO water_levels (user_id, location, latitude, longitude, current_level, normal_level, measurement_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$user_id, $location, $latitude, $longitude, $current_level, $normal_level, $measurement_date, $status])) {
        $message = '<div class="alert alert-success">Water level reported successfully!</div>';
    }
}

// Get user's water level history
$stmt = $pdo->prepare("SELECT * FROM water_levels WHERE user_id = ? ORDER BY measurement_date DESC");
$stmt->execute([$user_id]);
$history = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5>Report Groundwater Level</h5>
            </div>
            <div class="card-body">
                <?php echo $message; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label>Location *</label>
                        <input type="text" name="location" class="form-control" placeholder="e.g., Village Name, District" required>
                    </div>
                    <div class="mb-3">
                        <label>Latitude</label>
                        <input type="text" name="latitude" class="form-control" step="any" placeholder="e.g., 28.6139">
                    </div>
                    <div class="mb-3">
                        <label>Longitude</label>
                        <input type="text" name="longitude" class="form-control" step="any" placeholder="e.g., 77.2090">
                    </div>
                    <div class="mb-3">
                        <label>Current Water Level (meters below ground) *</label>
                        <input type="number" name="current_level" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label>Normal Water Level (meters below ground) *</label>
                        <input type="number" name="normal_level" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label>Measurement Date *</label>
                        <input type="date" name="measurement_date" class="form-control" required>
                    </div>
                    <button type="submit" name="submit_level" class="btn btn-primary w-100">Submit Report</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h5>Your Water Level History</h5>
            </div>
            <div class="card-body">
                <?php if(count($history) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Location</th>
                                    <th>Current Level</th>
                                    <th>Normal Level</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($history as $record): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($record['measurement_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($record['location']); ?></td>
                                    <td><?php echo $record['current_level']; ?> m</td>
                                    <td><?php echo $record['normal_level']; ?> m</td>
                                    <td>
                                        <?php
                                        $badge_class = $record['status'] == 'critical' ? 'danger' : ($record['status'] == 'low' ? 'warning' : 'success');
                                        ?>
                                        <span class="badge bg-<?php echo $badge_class; ?>">
                                            <?php echo ucfirst($record['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No water level reports yet. Use the form to submit your first report.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>