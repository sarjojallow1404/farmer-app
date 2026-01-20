
          <?php
include 'connection.php'; // Database connection

// Fetch farmer statistics
$result = $conn->query("SELECT 
    COUNT(*) AS total_farmers,
    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_farmers,
    SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) AS inactive_farmers,
    AVG(age) AS avg_age
FROM farmers");
$stats = $result->fetch_assoc();

// Farmers by region
$regions = $conn->query("SELECT r.region_name, COUNT(f.farmer_id) AS farmer_count 
                        FROM farmers f 
                        JOIN regions r ON f.region_id = r.region_id 
                        GROUP BY f.region_id");

// Age distribution
$ageGroups = $conn->query("SELECT 
    CASE 
        WHEN age < 20 THEN 'Under 20'
        WHEN age BETWEEN 20 AND 29 THEN '20-29'
        WHEN age BETWEEN 30 AND 39 THEN '30-39'
        WHEN age BETWEEN 40 AND 49 THEN '40-49'
        WHEN age >= 50 THEN '50+'
        ELSE 'Not specified'
    END AS age_group,
    COUNT(*) AS count
FROM farmers
GROUP BY age_group
ORDER BY age_group");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmers Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        h2 {
            font-weight: bold;
            color: #333;
        }
        .stat-card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
        .card-title {
            font-size: 1.1rem;
        }
        .card-text {
            font-size: 2rem;
            font-weight: bold;
        }
        .chart-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 25px;
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        .chart-container:hover {
            transform: scale(1.02);
        }
        @media (max-width: 768px) {
            .card-text { font-size: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <h2 class="text-center mb-4">Farmers Dashboard</h2>
        
        <!-- Statistics Cards -->
        <div class="row mb-4 g-3">
            <div class="col-md-3 col-6">
                <div class="card stat-card bg-primary text-white text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Farmers</h5>
                        <h2 class="card-text"><?= $stats['total_farmers'] ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card stat-card bg-success text-white text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title">Active Farmers</h5>
                        <h2 class="card-text"><?= $stats['active_farmers'] ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card stat-card bg-warning text-dark text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title">Inactive Farmers</h5>
                        <h2 class="card-text"><?= $stats['inactive_farmers'] ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card stat-card bg-info text-white text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title">Average Age</h5>
                        <h2 class="card-text"><?= round($stats['avg_age'], 1) ?> yrs</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row">
            <!-- Farmers by Region -->
            <div class="col-md-6">
                <div class="chart-container">
                    <h4 class="text-center mb-3"> Farmers by Region</h4>
                    <canvas id="regionChart"></canvas>
                </div>
            </div>
            
            <!-- Age Distribution -->
            <div class="col-md-6 d-flex justify-content-center align-items-center">
                <div class="chart-container" style="max-width: 350px; margin: auto;">
                    <h4 class="text-center mb-3">👤 Age Distribution</h4>
                    <canvas id="ageChart" style="max-height: 300px;"></canvas>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Farmers by Region Chart
        const regionData = {
            labels: [<?php 
                $regionLabels = [];
                $regionCounts = [];
                while($row = $regions->fetch_assoc()) {
                    $regionLabels[] = "'".$row['region_name']."'";
                    $regionCounts[] = $row['farmer_count'];
                }
                echo implode(',', $regionLabels);
            ?>],
            datasets: [{
                label: 'Number of Farmers',
                data: [<?php echo implode(',', $regionCounts); ?>],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(255, 206, 86, 0.8)',
                    'rgba(153, 102, 255, 0.8)',
                    'rgba(255, 159, 64, 0.8)'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        };

        new Chart(document.getElementById('regionChart'), {
            type: 'bar',
            data: regionData,
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#e9ecef' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Age Distribution Chart
        const ageData = {
            labels: [<?php 
                $ageLabels = [];
                $ageCounts = [];
                while($row = $ageGroups->fetch_assoc()) {
                    $ageLabels[] = "'".$row['age_group']."'";
                    $ageCounts[] = $row['count'];
                }
                echo implode(',', $ageLabels);
            ?>],
            datasets: [{
                data: [<?php echo implode(',', $ageCounts); ?>],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 206, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(153, 102, 255, 0.8)',
                    'rgba(255, 159, 64, 0.8)'
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        };

        new Chart(document.getElementById('ageChart'), {
            type: 'pie',
            data: ageData,
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
