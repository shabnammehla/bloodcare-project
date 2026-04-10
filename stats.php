<?php require_once 'db_connect.php';

// Core counts
$total_donors    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM donor_new"))['c'];
$total_requests  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM blood_request_new"))['c'];
$total_donations = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM donation"))['c'];
$avail_donors    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM donor_new WHERE Availability_Status='Yes'"))['c'];

// Blood group breakdown
$bg_sql = "SELECT bg.Blood_Group, COUNT(d.Donor_ID) AS cnt
           FROM blood_group bg
           LEFT JOIN donor_new d ON d.BG_ID = bg.BG_ID
           GROUP BY bg.BG_ID, bg.Blood_Group
           ORDER BY cnt DESC";
$bg_result = mysqli_query($conn, $bg_sql);

// Top cities
$city_sql = "SELECT c.City_Name, COUNT(d.Donor_ID) AS cnt
             FROM city c
             LEFT JOIN donor_new d ON d.City_ID = c.City_ID
             GROUP BY c.City_ID, c.City_Name
             ORDER BY cnt DESC
             LIMIT 8";
$city_result = mysqli_query($conn, $city_sql);

// Donation status breakdown
$ds_sql = "SELECT Status, COUNT(*) AS cnt FROM donation GROUP BY Status ORDER BY cnt DESC";
$ds_result = mysqli_query($conn, $ds_sql);

// Request status breakdown
$rs_sql = "SELECT 'Active' AS Status, COUNT(*) AS cnt 
           FROM blood_request";
$rs_result = mysqli_query($conn, $rs_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Statistics — BloodCare</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="styles.css"/>
</head>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.html">
      <i class="bi bi-droplet-fill me-1" style="font-size:1.4rem;"></i>BloodCare<span class="brand-dot ms-1"></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto gap-1">
        <li class="nav-item"><a class="nav-link" href="index.html"><i class="bi bi-house me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="donors.php"><i class="bi bi-people me-1"></i>Donors</a></li>
        <li class="nav-item"><a class="nav-link" href="requests.php"><i class="bi bi-clipboard-heart me-1"></i>Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="donations.php"><i class="bi bi-heart me-1"></i>Donations</a></li>
        <li class="nav-item"><a class="nav-link active" href="stats.php"><i class="bi bi-bar-chart me-1"></i>Stats</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="page-header">
  <div class="container">
    <h1><i class="bi bi-bar-chart-fill me-2"></i>Network Statistics</h1>
    <p>Live overview of BloodCare's impact across the network</p>
  </div>
</div>

<section class="section" style="padding-top:3rem;">
  <div class="container">

    <!-- Core Stats -->
    <div class="row g-4 mb-5">
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="icon-circle"><i class="bi bi-people-fill"></i></div>
          <div class="big-num"><?= $total_donors ?></div>
          <div class="big-label">Total Donors</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="icon-circle"><i class="bi bi-check-circle-fill"></i></div>
          <div class="big-num"><?= $avail_donors ?></div>
          <div class="big-label">Available Now</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="icon-circle"><i class="bi bi-clipboard-heart-fill"></i></div>
          <div class="big-num"><?= $total_requests ?></div>
          <div class="big-label">Blood Requests</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="icon-circle"><i class="bi bi-heart-fill"></i></div>
          <div class="big-num"><?= $total_donations ?></div>
          <div class="big-label">Donations Made</div>
        </div>
      </div>
    </div>

    <div class="row g-5">

      <!-- Blood Group Breakdown -->
      <div class="col-lg-6">
        <div class="bc-card h-100">
          <div class="bc-card-accent"></div>
          <div class="bc-card-body">
            <h5 style="font-family:'DM Serif Display',serif;font-size:1.3rem;margin-bottom:1.4rem;">
              <i class="bi bi-droplet-fill text-crimson me-2"></i>Donors by Blood Group
            </h5>
            <?php
              $bg_rows = [];
              while ($r = mysqli_fetch_assoc($bg_result)) $bg_rows[] = $r;
              $max_bg = max(array_column($bg_rows, 'cnt') ?: [1]);
            ?>
            <canvas id="bgChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Top Cities -->
      <div class="col-lg-6">
        <div class="bc-card h-100">
          <div class="bc-card-accent"></div>
          <div class="bc-card-body">
            <h5 style="font-family:'DM Serif Display',serif;font-size:1.3rem;margin-bottom:1.4rem;">
              <i class="bi bi-geo-alt-fill text-crimson me-2"></i>Top Cities by Donors
            </h5>
            <?php
              $city_rows = [];
              while ($r = mysqli_fetch_assoc($city_result)) $city_rows[] = $r;
              $max_city = max(array_column($city_rows, 'cnt') ?: [1]);
              $i = 1;
            ?>
            <canvas id="cityChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Donation Status -->
      <div class="col-md-6">
        <div class="bc-card h-100">
          <div class="bc-card-accent"></div>
          <div class="bc-card-body">
            <h5 style="font-family:'DM Serif Display',serif;font-size:1.3rem;margin-bottom:1.4rem;">
              <i class="bi bi-heart-fill text-crimson me-2"></i>Donations by Status
            </h5>
            <?php if (mysqli_num_rows($ds_result) > 0):
              $ds_rows = [];
              while ($r = mysqli_fetch_assoc($ds_result)) $ds_rows[] = $r;
            ?>
            <div class="bc-table">
              <table>
                <thead><tr><th>Status</th><th>Count</th><th>Share</th></tr></thead>
                <tbody>
                  <?php $total_d_st = array_sum(array_column($ds_rows,'cnt')); ?>
                  <?php foreach ($ds_rows as $r):
                    $st = strtolower($r['Status'] ?? '');
                    $cls = match(true) {
                      str_contains($st,'pending')  => 'status-pending',
                      str_contains($st,'approved') => 'status-approved',
                      str_contains($st,'complete') => 'status-completed',
                      str_contains($st,'reject')   => 'status-rejected',
                      default                      => 'status-pending'
                    };
                    $share = $total_d_st > 0 ? round($r['cnt']/$total_d_st*100) : 0;
                  ?>
                  <tr>
                    <td><span class="status-badge <?= $cls ?>"><?= htmlspecialchars($r['Status']) ?></span></td>
                    <td><strong><?= $r['cnt'] ?></strong></td>
                    <td><?= $share ?>%</td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <?php else: ?>
            <p class="text-muted">No donation data available.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Request Status -->
      <div class="col-md-6">
        <div class="bc-card h-100">
          <div class="bc-card-accent"></div>
          <div class="bc-card-body">
            <h5 style="font-family:'DM Serif Display',serif;font-size:1.3rem;margin-bottom:1.4rem;">
              <i class="bi bi-clipboard-heart-fill text-crimson me-2"></i>Requests by Status
            </h5>
            <?php if (mysqli_num_rows($rs_result) > 0):
              $rs_rows = [];
              while ($r = mysqli_fetch_assoc($rs_result)) $rs_rows[] = $r;
            ?>
            <div class="bc-table">
              <table>
                <thead><tr><th>Status</th><th>Count</th><th>Share</th></tr></thead>
                <tbody>
                  <?php $total_r_st = array_sum(array_column($rs_rows,'cnt')); ?>
                  <?php foreach ($rs_rows as $r):
                    $st = strtolower($r['Status'] ?? '');
                    $cls = match(true) {
                      str_contains($st,'pending')  => 'status-pending',
                      str_contains($st,'approved') => 'status-approved',
                      str_contains($st,'urgent')   => 'status-urgent',
                      str_contains($st,'complete') => 'status-completed',
                      str_contains($st,'reject')   => 'status-rejected',
                      default                      => 'status-pending'
                    };
                    $share = $total_r_st > 0 ? round($r['cnt']/$total_r_st*100) : 0;
                  ?>
                  <tr>
                    <td><span class="status-badge <?= $cls ?>"><?= htmlspecialchars($r['Status']) ?></span></td>
                    <td><strong><?= $r['cnt'] ?></strong></td>
                    <td><?= $share ?>%</td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <?php else: ?>
            <p class="text-muted">No request data available.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>

    </div><!-- /row -->

    <!-- Summary Banner -->
    <div class="mt-5 p-4 p-md-5 text-center" style="background:linear-gradient(135deg,var(--crimson-dark),var(--crimson));border-radius:var(--radius);color:white;">
      <h3 style="font-family:'DM Serif Display',serif;font-size:2rem;margin-bottom:.5rem;">Every Number is a Life</h3>
      <p style="opacity:.85;max-width:500px;margin:0 auto 1.5rem;">Behind every statistic is a real person whose life was touched by the generosity of a donor. Thank you to every donor in our network.</p>
      <a href="index.html#search" class="btn-blood" style="background:white;color:var(--crimson);">
        <i class="bi bi-search"></i> Find a Donor Now
      </a>
    </div>

  </div>
</section>

<footer>
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <div class="brand"><i class="bi bi-droplet-fill me-2" style="color:var(--crimson-mid)"></i>BloodCare</div>
        <div class="mt-1">Connecting donors with those in need — saving lives every day.</div>
      </div>
      <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="donors.php" class="me-3">Donors</a>
        <a href="requests.php" class="me-3">Requests</a>
        <a href="donations.php" class="me-3">Donations</a>
        <a href="stats.php">Stats</a>
        <div class="mt-2" style="font-size:.8rem;color:rgba(255,255,255,.3);">&copy; 2025 BloodCare. All rights reserved.</div>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

// Blood Group Chart
const bgLabels = <?= json_encode(array_column($bg_rows, 'Blood_Group')) ?>;
const bgData = <?= json_encode(array_column($bg_rows, 'cnt')) ?>;

new Chart(document.getElementById('bgChart'), {
    type: 'polarArea',
    data: {
        labels: bgLabels,
        datasets: [{
            data: bgData,
            backgroundColor: [
                '#e63946','#f77f00','#fcbf49','#90be6d',
                '#43aa8b','#577590','#9d4edd','#ff006e'
            ]
        }]
    }
});


// City Chart
const cityLabels = <?= json_encode(array_column($city_rows, 'City_Name')) ?>;
const cityData = <?= json_encode(array_column($city_rows, 'cnt')) ?>;

new Chart(document.getElementById('cityChart'), {
    type: 'bar',
    data: {
        labels: cityLabels,
        datasets: [{
            label: 'Donors',
            data: cityData,
            backgroundColor: '#e63946'
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true }
        }
    }
});

</script>
</body>
</html>
