<?php require_once 'db_connect.php';

$sql = "SELECT d.Name, d.Phone, d.Availability_Status,
               c.City_Name, bg.Blood_Group
        FROM donor_new d
        LEFT JOIN city c ON d.City_ID = c.City_ID
        LEFT JOIN blood_group bg ON d.BG_ID = bg.BG_ID
        ORDER BY d.Name";
$result = mysqli_query($conn, $sql);
$total  = $result ? mysqli_num_rows($result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Donors — BloodCare</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/blood_project/styles.css">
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
        <li class="nav-item"><a class="nav-link active" href="donors.php"><i class="bi bi-people me-1"></i>Donors</a></li>
        <li class="nav-item"><a class="nav-link" href="requests.php"><i class="bi bi-clipboard-heart me-1"></i>Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="donations.php"><i class="bi bi-heart me-1"></i>Donations</a></li>
        <li class="nav-item"><a class="nav-link" href="stats.php"><i class="bi bi-bar-chart me-1"></i>Stats</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="page-header">
  <div class="container">
    <h1><i class="bi bi-people-fill me-2"></i>All Donors</h1>
    <p><?= $total ?> registered donors in our network</p>
  </div>
</div>

<section class="section" style="padding-top:3rem;">
  <div class="container">

    <!-- Search inline -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
      <div class="result-meta mb-0" style="flex:1;min-width:200px;">
        <i class="bi bi-people-fill fs-5"></i>
        <span><strong><?= $total ?></strong> donors registered</span>
      </div>
      <a href="index.html#search" class="btn-blood">
        <i class="bi bi-search"></i> Search by City & Blood Group
      </a>
    </div>

    <?php if ($total > 0): ?>
    <div class="bc-table">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Donor Name</th>
            <th>Blood Group</th>
            <th>City</th>
            <th>Phone</th>
            <th>Availability</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td style="color:var(--grey-500);font-size:.85rem;"><?= $i++ ?></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="donor-avatar" style="width:36px;height:36px;font-size:1rem;">
                  <?= strtoupper(substr($row['Name'],0,1)) ?>
                </div>
                <span class="name-text"><?= htmlspecialchars($row['Name']) ?></span>
              </div>
            </td>
            <td><span class="blood-badge"><?= htmlspecialchars($row['Blood_Group']) ?></span></td>
            <td><i class="bi bi-geo-alt text-crimson me-1"></i><?= htmlspecialchars($row['City_Name']) ?></td>
            <td><i class="bi bi-telephone text-crimson me-1"></i><?= htmlspecialchars($row['Phone']) ?></td>
            <td>
              <?php if (strtolower($row['Availability_Status']) === 'yes'): ?>
                <span class="status-badge status-yes"><i class="bi bi-check-circle me-1"></i>Available</span>
              <?php else: ?>
                <span class="status-badge status-no"><i class="bi bi-x-circle me-1"></i>Unavailable</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="no-results">
      <i class="bi bi-person-x"></i>
      <h5 style="font-family:'DM Serif Display',serif;">No Donors Registered</h5>
      <p class="text-muted mt-2">No donor records found in the database.</p>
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
