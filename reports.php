<?php




$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM customers"))['total'];
$total_vendors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM vendor_requests"))['total'];
$total_users = $total_customers + $total_vendors;

$new_customers = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total FROM customers 
    WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) 
    AND YEAR(created_at) = YEAR(CURRENT_DATE())
"))['total'];

$new_vendors = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total FROM vendor_requests
    WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) 
    AND YEAR(created_at) = YEAR(CURRENT_DATE())
"))['total'];

$new_this_month = $new_customers + $new_vendors;


$role_labels = ['Customers', 'Vendor'];
$role_counts = [$total_customers, $total_vendors];
?>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container ">
    <h2 class="mb-4">Reports and Analytics</h2>

    <div class="row g-4">
        
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h6>Total Customers</h6>
                    <h2><?= $total_customers ?></h2>
                </div>
            </div>
        </div>

        
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <h6>Total Vendors</h6>
                    <h2><?= $total_vendors ?></h2>
                </div>
            </div>
        </div>

        
        <div class="col-md-3">
            <div class="card text-white bg-info shadow">
                <div class="card-body">
                    <h6>Total Users</h6>
                    <h2><?= $total_users ?></h2>
                </div>
            </div>
        </div>

        
        <div class="col-md-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h6>New This Month</h6>
                    <h2><?= $new_this_month ?></h2>
                </div>
            </div>
        </div>
    </div>


    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">👥 User Distribution</h5>
                    <canvas id="roleChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    const roleLabels = <?= json_encode($role_labels) ?>;
    const roleCounts = <?= json_encode($role_counts) ?>;

    const ctx = document.getElementById('roleChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: roleLabels,
            datasets: [{
                label: 'User Distribution',
                data: roleCounts,
                backgroundColor: ['#007bff', '#ffc107'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                title: {
                    display: true,
                    text: 'Customers vs Vendors'
                }
            }
        }
    });
</script>
