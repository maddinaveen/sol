<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Get recharge solutions
$stmt = $pdo->query("SELECT * FROM recharge_structures");
$recharge_solutions = $stmt->fetchAll();

// Handle solution submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_solution'])) {
    $solution_type = $_POST['solution_type'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    
    $stmt = $pdo->prepare("INSERT INTO user_solutions (user_id, solution_type, description, location) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $solution_type, $description, $location]);
    
    $success = "Solution suggested successfully!";
}

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <h3>Groundwater Recharge Solutions</h3>
        <p>Implement these proven methods to combat groundwater depletion</p>
        
        <?php foreach($recharge_solutions as $solution): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($solution['name']); ?></h5>
                <span class="badge bg-info mb-2"><?php echo str_replace('_', ' ', $solution['type']); ?></span>
                <p class="card-text"><?php echo htmlspecialchars($solution['description']); ?></p>
                <div class="row">
                    <div class="col-md-4">
                        <small class="text-muted">Estimated Cost: ₹<?php echo number_format($solution['estimated_cost']); ?></small>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Water Saved/Year: <?php echo number_format($solution['water_saved_per_year']); ?> L</small>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Implementation: <?php echo $solution['implementation_time_days']; ?> days</small>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5>Suggest Your Solution</h5>
            </div>
            <div class="card-body">
                <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label>Solution Type</label>
                        <input type="text" name="solution_type" class="form-control" placeholder="e.g., Rainwater Harvesting" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Location</label>
                        <input type="text" name="location" class="form-control" required>
                    </div>
                    <button type="submit" name="submit_solution" class="btn btn-success w-100">Submit Solution</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>