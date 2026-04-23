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
                    <li class="fw-medium">Accreditation</li>
                </ul>
            </div>
            
            <!--Add Video-->
            <div class="card radius-12 bg-gradient-primary text-center">
                <div class="card-body p-24">
                    <div class="d-flex justify-content-end align-items-center">
                        <button type="button" class="btn btn-rounded btn-primary" data-bs-toggle="modal"
                            data-bs-target="#iconUploadModal">Accreditation Image</button>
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
                                    <h6 class="title">Accreditation</h6>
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
                        </div>
                    </div>
                </div>
            </div>
            <!--Add Video-->
            <div class="card radius-12 bg-gradient-primary text-center">
                <div class="card-body p-24">
                    <div class="d-flex justify-content-end align-items-center">
                        <button type="button" class="btn btn-rounded btn-primary" data-bs-toggle="modal"
                            data-bs-target="#iconUploadModal">Media visited Image</button>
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
                                    <h6 class="title">Media visited</h6>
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
    <!-- Modal -->
    <div class="modal fade" id="iconUploadModal" tabindex="-1" aria-labelledby="iconUploadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
        
              <div class="modal-header">
                <h6 class="modal-title" id="iconUploadModalLabel">Add Accreditation Image</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
        
              <form action="upload_icon.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
        
                  <!-- Image Upload Input -->
                  <div class="mb-3">
                    <label for="companyIcon" class="form-label">Choose Icon Image</label>
                    <input type="file" class="form-control" id="companyIcon" name="company_icon" accept="image/*" required>
                  </div>
        
                  <!-- Icon Preview -->
                  <div class="text-center">
                    <img id="iconPreview" alt="Icon Preview"
                      class="rounded border shadow-sm"
                      style="width: 100px; height: 100px; object-fit: cover; display: none;">
                  </div>
        
                </div>
        
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Upload</button>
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
    // Image Preview for Company Icon
    $('#companyIcon').on('change', function (e) {
      const file = e.target.files[0];
      if (file) {
        const imageURL = URL.createObjectURL(file);
        $('#iconPreview').attr('src', imageURL).show();
      } else {
        $('#iconPreview').hide();
      }
    });
  });
</script>

</body>

</html>