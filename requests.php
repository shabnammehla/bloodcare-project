<?php require_once 'db_connect.php';

$sql = "SELECT * FROM blood_request";
$result = mysqli_query($conn, $sql);
$result = mysqli_query($conn, $sql);
$total  = $result ? mysqli_num_rows($result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Blood Requests — BloodCare</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="styles.css"/>
</head>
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
        <li class="nav-item"><a class="nav-link active" href="requests.php"><i class="bi bi-clipboard-heart me-1"></i>Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="donations.php"><i class="bi bi-heart me-1"></i>Donation</a></li>
        <li class="nav-item"><a class="nav-link" href="stats.php"><i class="bi bi-bar-chart me-1"></i>Stats</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="page-header">
  <div class="container">
    <h1><i class="bi bi-clipboard-heart-fill me-2"></i>Blood Requests</h1>
    <p>Active and historical blood requests in the network</p>
  </div>
</div>

<section class="section" style="padding-top:3rem;">
  <div class="container">

    <div class="result-meta mb-4">
      <i class="bi bi-clipboard-heart-fill fs-5"></i>
      <span><strong><?= $total ?></strong> blood request<?= $total!=1?'s':'' ?> found</span>
    </div>

    <?php if ($total > 0):
      // Rewind result (no built-in rewind, so re-query)
      $rows = [];
      while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
    ?>

    <!-- Cards for mobile / small screens -->
    <div class="d-md-none row g-4">
      <?php foreach ($rows as $row): ?>
      <div class="col-12">
        <div class="bc-card">
          <div class="bc-card-accent"></div>
          <div class="bc-card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <div class="name-text"><?= htmlspecialchars($row['Patient_Name']) ?></div>
              <span class="blood-badge"><?= htmlspecialchars($row['Blood_Group']) ?></span>
            </div>
            <div class="info-row"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($row['City']) ?></div>
            <div class="info-row"><i class="bi bi-telephone-fill"></i><?= htmlspecialchars($row['Contact_No']) ?></div>
            <div class="info-row"><i class="bi bi-droplet-fill"></i><?= htmlspecialchars($row['Units_Required']) ?> units required</div>
            <div class="info-row"><i class="bi bi-calendar-fill"></i><?= htmlspecialchars($row['Request_Date']) ?></div>
            <div class="mt-2">
              <?php
                $st = strtolower($row['Status'] ?? '');
                $cls = match(true) {
                  str_contains($st,'pending')  => 'status-pending',
                  str_contains($st,'approved') => 'status-approved',
                  str_contains($st,'urgent')   => 'status-urgent',
                  str_contains($st,'complete') => 'status-completed',
                  default                      => 'status-pending'
                };
              ?>
              <span class="status-badge <?= $cls ?>"><?= htmlspecialchars($row['Status']) ?></span>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Table for larger screens -->
    <div class="bc-table d-none d-md-block">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Patient Name</th>
            <th>Blood Group</th>
            <th>City</th>
            <th>Contact</th>
            <th>Units</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; foreach ($rows as $row):
            $st = strtolower($row['Status'] ?? '');
            $cls = match(true) {
              str_contains($st,'pending')  => 'status-pending',
              str_contains($st,'approved') => 'status-approved',
              str_contains($st,'urgent')   => 'status-urgent',
              str_contains($st,'complete') => 'status-completed',
              default                      => 'status-pending'
            };
          ?>
          <tr>
            <td style="color:var(--grey-500);font-size:.85rem;"><?= $i++ ?></td>
            <td class="name-text"><?= htmlspecialchars($row['Patient_Name']) ?></td>
            <td><span class="blood-badge"><?= htmlspecialchars($row['Blood_Group']) ?></span></td>
            <td><i class="bi bi-geo-alt text-crimson me-1"></i><?= htmlspecialchars($row['City']) ?></td>
            <td><?= htmlspecialchars($row['Contact_No']) ?></td>
            <td><strong><?= htmlspecialchars($row['Quantity']) ?></strong> units</td>
            <td><span class="status-badge <?= $cls ?>"><?= htmlspecialchars($row['Status']) ?></span></td>
            <td style="font-size:.85rem;"><?= htmlspecialchars($row['Request_Date']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php else: ?>
    <div class="no-results">
      <i class="bi bi-clipboard-x"></i>
      <h5 style="font-family:'DM Serif Display',serif;">No Requests Found</h5>
      <p class="text-muted mt-2">No blood request records found in the database.</p>
    </div>
    <?php endif; ?>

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
        <a href="donations.php" class="me-3">Donation</a>
        <a href="stats.php">Stats</a>
        <div class="mt-2" style="font-size:.8rem;color:rgba(255,255,255,.3);">&copy; 2025 BloodCare. All rights reserved.</div>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
