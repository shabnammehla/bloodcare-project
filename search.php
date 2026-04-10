<?php
require_once 'db_connect.php';

$city_id       = isset($_GET['city'])        ? intval($_GET['city'])        : 0;
$blood_group_id = isset($_GET['blood_group']) ? intval($_GET['blood_group']) : 0;

// Build query
$where = ["d.Availability_Status = 'Yes'"];
if ($city_id)       $where[] = "d.City_ID = $city_id";
if ($blood_group_id) $where[] = "d.BG_ID = $blood_group_id";

$sql = "SELECT d.Name, d.Phone, d.Availability_Status,
               c.City_Name, bg.Blood_Group
        FROM donor_new d
        LEFT JOIN city c ON d.City_ID = c.City_ID
        LEFT JOIN blood_group bg ON d.BG_ID = bg.BG_ID
        WHERE " . implode(" AND ", $where) . "
        ORDER BY d.Name";

$result = mysqli_query($conn, $sql);
$count  = $result ? mysqli_num_rows($result) : 0;

// For filter labels
$city_label = '';
$bg_label   = '';
if ($city_id) {
  $r = mysqli_fetch_assoc(mysqli_query($conn,"SELECT City_Name FROM city WHERE City_ID=$city_id"));
  $city_label = $r ? $r['City_Name'] : '';
}
if ($blood_group_id) {
  $r = mysqli_fetch_assoc(mysqli_query($conn,"SELECT Blood_Group FROM blood_group WHERE BG_ID=$blood_group_id"));
  $bg_label = $r ? $r['Blood_Group'] : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Search Results — BloodCare</title>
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
        <li class="nav-item"><a class="nav-link" href="donors.php"><i class="bi bi-people me-1"></i>Donors</a></li>
        <li class="nav-item"><a class="nav-link" href="requests.php"><i class="bi bi-clipboard-heart me-1"></i>Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="donations.php"><i class="bi bi-heart me-1"></i>Donations</a></li>
        <li class="nav-item"><a class="nav-link" href="stats.php"><i class="bi bi-bar-chart me-1"></i>Stats</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="page-header">
  <div class="container">
    <h1><i class="bi bi-search-heart me-2"></i>Search Results</h1>
    <p>Available donors matching your criteria</p>
  </div>
</div>

<section class="section" style="padding-top:3rem;">
  <div class="container">

    <!-- Refine Search -->
    <div class="bc-card mb-4">
      <div class="bc-card-accent"></div>
      <div class="bc-card-body">
        <h6 class="mb-3" style="font-weight:700;color:var(--crimson)"><i class="bi bi-funnel me-2"></i>Refine Search</h6>
        <form action="search.php" method="GET">
          <div class="row g-3 align-items-end">
            <div class="col-md-5">
              <label class="form-label">City</label>
              <select name="city" class="form-select">
                <option value="">— All Cities —</option>
                <?php
                  $cities = mysqli_query($conn,"SELECT * FROM city ORDER BY City_Name");
                  while ($row = mysqli_fetch_assoc($cities)) {
                    $sel = ($row['City_ID']==$city_id) ? 'selected' : '';
                    echo "<option value='{$row['City_ID']}' $sel>{$row['City_Name']}</option>";
                  }
                ?>
              </select>
            </div>
            <div class="col-md-5">
              <label class="form-label">Blood Group</label>
              <select name="blood_group" class="form-select">
                <option value="">— All Blood Groups —</option>
                <?php
                  $bgs = mysqli_query($conn,"SELECT * FROM blood_group ORDER BY Blood_Group");
                  while ($row = mysqli_fetch_assoc($bgs)) {
                    $sel = ($row['BG_ID']==$blood_group_id) ? 'selected' : '';
                    echo "<option value='{$row['BG_ID']}' $sel>{$row['Blood_Group']}</option>";
                  }
                ?>
              </select>
            </div>
            <div class="col-md-2">
              <button type="submit" class="btn-blood w-100 justify-content-center">
                <i class="bi bi-search"></i> Search
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Result Meta -->
    <div class="result-meta">
      <i class="bi bi-info-circle-fill fs-5"></i>
      <span>
        <strong><?= $count ?></strong> available donor<?= $count!=1?'s':'' ?> found
        <?= $city_label ? " in <strong>".htmlspecialchars($city_label)."</strong>" : "" ?>
        <?= $bg_label   ? " with blood group <strong>".htmlspecialchars($bg_label)."</strong>" : "" ?>
      </span>
      <?php if ($city_id || $blood_group_id): ?>
        <a href="search.php" class="ms-auto" style="color:var(--crimson);font-size:.85rem;text-decoration:none;white-space:nowrap;">
          <i class="bi bi-x-circle me-1"></i>Clear filters
        </a>
      <?php endif; ?>
    </div>

    <?php if ($count > 0): ?>
    <div class="row g-4">
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <div class="col-md-6 col-lg-4">
        <div class="bc-card h-100">
          <div class="bc-card-accent"></div>
          <div class="bc-card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="donor-avatar">
                <?= strtoupper(substr($row['Name'], 0, 1)) ?>
              </div>
              <div>
                <div class="name-text"><?= htmlspecialchars($row['Name']) ?></div>
                <span class="blood-badge mt-1 d-inline-block"><?= htmlspecialchars($row['Blood_Group']) ?></span>
              </div>
            </div>
            <hr class="divider">
            <div class="info-row">
              <i class="bi bi-telephone-fill"></i>
              <span><?= htmlspecialchars($row['Phone']) ?></span>
            </div>
            <div class="info-row">
              <i class="bi bi-geo-alt-fill"></i>
              <span><?= htmlspecialchars($row['City_Name']) ?></span>
            </div>
            <div class="info-row">
              <i class="bi bi-check-circle-fill"></i>
              <span class="status-badge status-yes">Available</span>
            </div>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>

    <?php else: ?>
    <div class="no-results">
      <i class="bi bi-person-x"></i>
      <h5 style="font-family:'DM Serif Display',serif;">No Donors Found</h5>
      <p class="text-muted mt-2">Try adjusting your search filters or <a href="search.php" class="text-crimson">view all available donors</a>.</p>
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
