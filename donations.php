<?php require_once 'db_connect.php';

$sql = "SELECT d.Donation_ID, d.Donation_Date, d.Status,
               dn.Name AS Donor_Name,
               br.Blood_Group,
               br.City
        FROM donation d
        LEFT JOIN donor_new dn ON d.Donor_ID = dn.Donor_ID
        LEFT JOIN blood_request br ON d.Request_ID = br.Request_ID";
$result = mysqli_query($conn, $sql);
$total  = $result ? mysqli_num_rows($result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Donations — BloodCare</title>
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
        <li class="nav-item"><a class="nav-link" href="requests.php"><i class="bi bi-clipboard-heart me-1"></i>Requests</a></li>
        <li class="nav-item"><a class="nav-link active" href="donations.php"><i class="bi bi-heart me-1"></i>Donations</a></li>
        <li class="nav-item"><a class="nav-link" href="stats.php"><i class="bi bi-bar-chart me-1"></i>Stats</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="page-header">
  <div class="container">
    <h1><i class="bi bi-heart-fill me-2"></i>Donation Records</h1>
    <p>Every donation is a life saved — here's the record of generosity</p>
  </div>
</div>

<section class="section" style="padding-top:3rem;">
  <div class="container">

    <div class="result-meta mb-4">
      <i class="bi bi-heart-fill fs-5"></i>
      <span><strong><?= $total ?></strong> donation<?= $total!=1?'s':'' ?> recorded</span>
    </div>

    <?php if ($total > 0):
      $rows = [];
      while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
    ?>

    <!-- Cards (mobile) -->
    <div class="d-lg-none row g-4">
      <?php foreach ($rows as $i => $row):
        $st = strtolower($row['Status'] ?? '');
        if (strpos($st,'pending') !== false) {
          $cls = 'status-pending';
        } elseif (strpos($st,'approved') !== false) {
          $cls = 'status-approved';
        } elseif (strpos($st,'complete') !== false) {
          $cls = 'status-completed';
        } elseif (strpos($st,'reject') !== false) {
          $cls = 'status-rejected';
        } else {
          $cls = 'status-pending';
        }
      ?>
      <div class="col-md-6">
        <div class="bc-card">
          <div class="bc-card-accent"></div>
          <div class="bc-card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span style="font-size:.8rem;color:var(--grey-500);">Donation #<?= $i+1 ?></span>
              <span class="status-badge <?= $cls ?>"><?= htmlspecialchars($row['Status']) ?></span>
            </div>
            <div class="d-flex gap-3 mb-3">
              <div style="flex:1;background:var(--off-white);border-radius:var(--radius-sm);padding:.8rem;text-align:center;">
                <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;color:var(--grey-500);margin-bottom:.3rem;">Donor</div>
                <div class="fw-bold" style="font-size:.95rem;"><?= htmlspecialchars($row['Name'] ?? 'N/A') ?></div>
              </div>
              <div style="display:flex;align-items:center;color:var(--crimson);"><i class="bi bi-arrow-right fs-5"></i></div>
              <div style="flex:1;background:var(--crimson-light);border-radius:var(--radius-sm);padding:.8rem;text-align:center;">
                <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;color:var(--crimson);margin-bottom:.3rem;">Patient</div>
                <div class="fw-bold" style="font-size:.95rem;"><?= htmlspecialchars($row['Patient_Name'] ?? 'N/A') ?></div>
              </div>
            </div>
            <div class="info-row"><i class="bi bi-droplet-fill"></i><?= htmlspecialchars($row['Blood_Group'] ?? '—') ?></div>
            <div class="info-row"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($row['City_Name'] ?? '—') ?></div>
            <div class="info-row"><i class="bi bi-calendar-fill"></i><?= htmlspecialchars($row['Donation_Date'] ?? '—') ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Table (desktop) -->
    <div class="bc-table d-none d-lg-block">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Donor Name</th>
            <th>Blood Group</th>
            <th>Patient Name</th>
            <th>City</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; foreach ($rows as $row):
            $st = strtolower($row['Status'] ?? '');
            if (strpos($st,'pending') !== false) {
              $cls = 'status-pending';
            } elseif (strpos($st,'approved') !== false) {
              $cls = 'status-approved';
            } elseif (strpos($st,'complete') !== false) {
              $cls = 'status-completed';
            } elseif (strpos($st,'reject') !== false) {
              $cls = 'status-rejected';
            } else {
              $cls = 'status-pending';
            }
          ?>
          <tr>
            <td style="color:var(--grey-500);font-size:.85rem;"><?= $i++ ?></td>
            <td>
              <div class="d-flex align-items-center gap-2">
  <div class="donor-avatar" style="width:34px;height:34px;font-size:.95rem;">
    <?= strtoupper(substr($row['Donor_Name'] ?? 'D', 0, 1)) ?>
  </div>
  <span class="name-text"><?= htmlspecialchars($row['Donor_Name'] ?? 'Unknown') ?></span>
</div>
</td>

<td><span class="blood-badge"><?= htmlspecialchars($row['Blood_Group'] ?? '—') ?></span></td>

<td class="name-text"><?= htmlspecialchars($row['Patient_Name'] ?? 'Unknown') ?></td>

<td>
  <i class="bi bi-geo-alt text-crimson me-1"></i>
  <?= htmlspecialchars($row['City'] ?? '—') ?>
</td>

<td><span class="status-badge"><?= htmlspecialchars($row['Status']) ?></span></td>

<td style="font-size:.85rem;">
  <?= htmlspecialchars($row['Donation_Date'] ?? '—') ?>
</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php else: ?>
    <div class="no-results">
      <i class="bi bi-heart-slash"></i>
      <h5 style="font-family:'DM Serif Display',serif;">No Donations Recorded</h5>
      <p class="text-muted mt-2">No donation records found in the database.</p>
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
        <a href="donations.php" class="me-3">Donations</a>
        <a href="stats.php">Stats</a>
        <div class="mt-2" style="font-size:.8rem;color:rgba(255,255,255,.3);">&copy; 2025 BloodCare. All rights reserved.</div>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
