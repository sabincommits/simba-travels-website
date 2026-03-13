<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simba Travels - Packages</title>
  <?php require('inc/links.php') ?>
  <style>
    .description, .full-description {
        line-height: 1.6;
        font-size: 0.95rem;
    }
    .read-more, .read-less {
        cursor: pointer;
        font-weight: 500;
        text-decoration: underline;
    }
  </style>
</head>
<body class="bg-light">

  <?php require('inc/header.php') ?>

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">Packages</h2>
    <div class="h-line bg-dark"></div>
  </div>

  <div class="container mb-4">
    <form method="GET" action="" class="d-flex justify-content-center">
      <input type="text" name="search" class="form-control w-50" placeholder="Find Destinations" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
      <button type="submit" class="btn btn-dark ms-2">Search</button>
    </form>
  </div>

  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12 px-4">
        <?php
          require_once('admin/inc/db_config.php');

          $search_term = $_GET['search'] ?? '';
          $search_term_sql = mysqli_real_escape_string($con, $search_term);

          $sql = "
            SELECT p.*, GROUP_CONCAT(e.name ORDER BY e.name ASC) AS expects
            FROM packages p
            LEFT JOIN package_expects pe ON p.id = pe.package_id
            LEFT JOIN expect e ON pe.expect_id = e.id
          ";

          if (!empty($search_term)) {
            $sql .= " WHERE p.name LIKE '%$search_term_sql%'";
          }

          $sql .= " GROUP BY p.id";

          $res = mysqli_query($con, $sql);

          if ($res === false) {
            echo "Error in query: " . mysqli_error($con);
          } else {
            if (mysqli_num_rows($res) > 0) {
              while ($row = mysqli_fetch_assoc($res)) {
                $expects = explode(',', $row['expects']);
                $shortDesc = mb_strimwidth($row['description'], 0, 250, '...');
                $escapedShortDesc = htmlspecialchars($shortDesc);
                $escapedFullDesc = nl2br(htmlspecialchars($row['description']));
                echo <<<data
<div class="card mb-4 border-0 shadow">
  <div class="row g-0 p-3 align-items-center">
    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
      <img src="images/packages/{$row['image']}" class="img-fluid rounded" alt="{$row['name']}">
    </div>
    <div class="col-md-5 px-lg-3 px-md-3 px-0">
      <h5 class="mb-3">{$row['name']}</h5>
      <p class="text-muted description" id="desc-{$row['id']}">
        {$escapedShortDesc}
        <a href="javascript:void(0);" class="text-primary read-more" data-id="{$row['id']}">Read More</a>
      </p>
      <p class="text-muted full-description d-none" id="full-desc-{$row['id']}">
        {$escapedFullDesc}
        <br><a href="javascript:void(0);" class="text-primary read-less" data-id="{$row['id']}">Read Less</a>
      </p>
      <div class="features mb-3">
        <h6 class="mb-1">What to Expect</h6>
data;
                foreach ($expects as $expect) {
                  $clean = htmlspecialchars($expect);
                  echo "<span class='badge rounded-pill bg-warning text-dark text-wrap'>$clean</span> ";
                }
                echo <<<data
      </div>
    </div>
    <div class="col-md-2 text-center">
      <h6 class="mb-4">NRP {$row['price']}</h6>
      <a href="booking.php?package_id={$row['id']}" class="btn btn-sm w-100 text-white" style="background-color: green; border: none; box-shadow: none;">Book Now</a>
    </div>
  </div>
</div>
data;
              }
            } else {
              echo "<h5 class='text-center'>No packages found!</h5>";
            }
          }
        ?>
      </div>
    </div>
  </div>

  <?php require('inc/footer.php') ?>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const readMoreLinks = document.querySelectorAll('.read-more');
      const readLessLinks = document.querySelectorAll('.read-less');

      readMoreLinks.forEach(link => {
        link.addEventListener('click', () => {
          const id = link.getAttribute('data-id');
          document.getElementById('desc-' + id).classList.add('d-none');
          document.getElementById('full-desc-' + id).classList.remove('d-none');
        });
      });

      readLessLinks.forEach(link => {
        link.addEventListener('click', () => {
          const id = link.getAttribute('data-id');
          document.getElementById('full-desc-' + id).classList.add('d-none');
          document.getElementById('desc-' + id).classList.remove('d-none');
        });
      });
    });
  </script>

</body>
</html>
