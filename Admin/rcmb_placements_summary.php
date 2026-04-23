<?php
session_start();
include('config.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <?php
    include("header_link.php");
    ?>
    <style>
    .counter-card{
        background: rgba(175, 173, 173, 0.2);
       
        border-radius: 12px;
        padding: 20px 0px;
        text-align: center;
        box-shadow: 6px -5px 10px 0px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    </style>
</head>

<body>
    <!-- sidebar -->
    <?php
    include("sidebar.php");
    ?>

    <main class="dashboard-main">
        <!-- navbar -->
        <?php
        include("header.php");
        ?>
        <!-- mainbody -->
        <div class="dashboard-main-body">
            <!--breadcrumb-->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Home Page</h6>
                <ul class="d-flex align-items-center gap-2">
                    <li class="fw-medium">
                        <a href="index.php" class="d-flex align-items-center gap-1 hover-text-primary">
                            <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                            Home Page
                        </a>
                    </li>
                    <li>-</li>
                    <li class="fw-medium">Placements Summary</li>
                </ul>
            </div>
            
            <!--Add Video-->
            <div class="card radius-12 bg-gradient-primary text-center">
                <div class="card-body p-24">
                    <div class="d-flex justify-content-end align-items-center">
                        <button type="button" class="btn btn-rounded btn-primary" data-bs-toggle="modal"
                            data-bs-target="#placementModal">Add Content</button>
                    </div>
                </div>
            </div>
        
            <!--innercontent-->
            <div class="container">
                <!-- Video -->
                <div class="row my-5">
                    <div class="col-12 mb-4">
                        <div class="card shadow border-0">
                            <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                                <div class="card-title">
                                    <h6 class="title">Summary Content</h6>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <button type="button"
                                        class="btn btn-sm text-secondary-light text-hover-primary-600 edit-btn" title="Edit" data-bs-toggle="modal" data-bs-target="#editBlogModal">
                                        <i class="ri-edit-2-line"></i>
                                    </button>
                                    <button type="button"
                                        class="btn btn-sm text-secondary-light text-hover-primary-600 delete-btn" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal">
                                        <i class="ri-delete-bin-6-line"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="row p-3">
                                <div class="col-lg-6 col-md-6 col-12">
                                    <img src="../images/timesofindia.jpg" alt="Placement Image" class="img-fluid rounded shadow-sm w-100 object-fit-cover" style="height: 100%; max-height: 400px; object-fit: cover;">
                                </div>
                                <div class="col-lg-6 col-md-6 col-12 d-flex justify-content-center align-items-center">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-6">
                                            <div class="counter-card w-100">
                                                <h5 class="title">1000+</h5>
                                                <h6 class="sub-title">Campus Drives</h6>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-6">
                                            <div class="counter-card w-100">
                                                <h5 class="title">1000+</h5>
                                                <h6 class="sub-title">Companies</h6>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-6 mt-3">
                                            <div class="counter-card w-100">
                                                <h5 class="title">1000+</h5>
                                                <h6 class="sub-title">Jobs</h6>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-6 mt-3">
                                            <div class="counter-card w-100">
                                                <h5 class="title">1000+</h5>
                                                <h6 class="sub-title">Highest Package</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        
        </div>
        <!-- footer -->
        <?php
        include("footer.php");
        ?>
    </main>
        <div class="modal fade" id="placementModal" tabindex="-1" aria-labelledby="placementModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="placementModalLabel">Add Placement Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="upload_placement.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">

          <!-- Image Upload -->
          <div class="mb-3">
            <label for="imageUpload" class="form-label">Upload Image</label>
            <input class="form-control" type="file" id="imageUpload" name="image" accept="image/*" required>
          </div>

          <!-- Preview -->
          <div class="mb-4 text-center">
            <img id="imgPreview" src="" alt="Image Preview" style="max-height: 300px;display:none; border: 1px solid #ccc; padding: 10px; border-radius: 10px;">
          </div>

          <!-- Description -->
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter description..."></textarea>
          </div>

          <!-- Row of Inputs -->
          <div class="row">
            <div class="col-md-3 mb-3">
              <label for="campusDrives" class="form-label">Campus Drives</label>
              <input type="number" class="form-control" id="campusDrives" name="campus_drives" placeholder="e.g. 25" required>
            </div>
            <div class="col-md-3 mb-3">
              <label for="companies" class="form-label">Companies</label>
              <input type="text" class="form-control" id="companies" name="companies" placeholder="e.g. 100" required>
            </div>
            <div class="col-md-3 mb-3">
              <label for="jobs" class="form-label">Jobs Offered</label>
              <input type="number" class="form-control" id="jobs" name="jobs" placeholder="e.g. 120" required>
            </div>
            <div class="col-md-3 mb-3">
              <label for="highestPackage" class="form-label">Highest Package (LPA)</label>
              <input type="text" class="form-control" id="highestPackage" name="highest_package" placeholder="e.g. 12 " required>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Submit</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>

    </div>
  </div>
</div>
    <?php
    include("footer_link.php");
    ?>
    <script>
        $(document).ready(function () {
            // Video Preview
            $('#imageUpload').on('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const videoURL = URL.createObjectURL(file);
                    $('#imgPreview').attr('src', videoURL).show();
                }
            });
        });
    </script>
</body>

</html>