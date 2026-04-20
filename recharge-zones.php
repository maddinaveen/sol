<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-12">
        <div class="alert alert-info">
            <h4>Groundwater Recharge Zone Identification</h4>
            <p>Identify potential recharge zones based on geological and hydrological factors</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5>Characteristics of Good Recharge Zones</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">✓ High rainfall areas (>800 mm/year)</li>
                    <li class="list-group-item">✓ Permeable soil types (sandy, gravelly)</li>
                    <li class="list-group-item">✓ Shallow water table depth (<10 meters)</li>
                    <li class="list-group-item">✓ Presence of natural depressions or ponds</li>
                    <li class="list-group-item">✓ Areas with runoff concentration</li>
                    <li class="list-group-item">✓ Near streams or drainage lines</li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5>Recommended Actions by Zone Type</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Urban Areas:</strong>
                    <p>Rooftop rainwater harvesting, recharge pits, permeable pavements</p>
                </div>
                <div class="mb-3">
                    <strong>Agricultural Areas:</strong>
                    <p>Farm ponds, check dams, percolation tanks, drip irrigation</p>
                </div>
                <div class="mb-3">
                    <strong>Hilly Regions:</strong>
                    <p>Contour trenches, gully plugs, check dams</p>
                </div>
                <div class="mb-3">
                    <strong>Coastal Areas:</strong>
                    <p>Freshwater recharge barriers, rainwater harvesting</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Step-by-Step Guide to Implement Recharge</h5>
            </div>
            <div class="card-body">
                <ol>
                    <li><strong>Assessment:</strong> Study local hydrogeology and water level trends</li>
                    <li><strong>Identify:</strong> Find suitable locations for recharge structures</li>
                    <li><strong>Design:</strong> Select appropriate recharge method based on conditions</li>
                    <li><strong>Implement:</strong> Construct the recharge structure</li>
                    <li><strong>Monitor:</strong> Track water level changes over time</li>
                    <li><strong>Maintain:</strong> Regular cleaning and desilting of structures</li>
                </ol>
                
                <div class="alert alert-warning mt-3">
                    <strong>Government Support:</strong> Many states offer subsidies for rainwater harvesting and groundwater recharge structures. Check with local agriculture or water resources department.
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>