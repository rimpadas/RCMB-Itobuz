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
        .icon-option:hover {
            background-color: #f0f0f0;
        }

        .icon-option.selected {
            background-color: #0d6efd;
            color: white;
        }

        #iconList {
            max-height: 500px;
            overflow-y: auto;
        }

        .icon-option {
            cursor: pointer;
        }

        i.bi {
            font-size: 1.5rem;
        }
     .why-card {
        transition: all 0.3s ease;
      }
    
      .why-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0.75rem 1.25rem rgba(0, 0, 0, 0.2);
        background-color: #0d6efd;
      }
    
      .why-card:hover .bi,
      .why-card:hover .card-title,
      .why-card:hover .card-text {
        color: #fff !important;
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
                    <li class="fw-medium">Why Choose RCMB?</li>
                </ul>
            </div>

            <!--Add Video-->
            <div class="card radius-12 bg-gradient-primary text-center">
                <div class="card-body p-24">
                    <div class="d-flex justify-content-end align-items-center">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mainModal">Add
                            content</button>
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
                                    <h6 class="title">Why Choose RCMB?</h6>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <button type="button"
                                        class="btn btn-sm text-secondary-light text-hover-primary-600 edit-btn"
                                        title="Edit" data-bs-toggle="modal" data-bs-target="#editBlogModal">
                                        <i class="ri-edit-2-line"></i>
                                    </button>
                                    <button type="button"
                                        class="btn btn-sm text-secondary-light text-hover-primary-600 delete-btn"
                                        title="Delete" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal">
                                        <i class="ri-delete-bin-6-line"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row p-3">
                                
                                <div class="col-12 col-md-4 mb-3 d-flex">
                                  <div class="card shadow-sm w-100 h-100 border-0 text-white why-card">
                                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                      <div class="mb-3">
                                        <i class="bi bi-star fs-2 text-warning"></i>
                                      </div>
                                      <h5 class="card-title mb-2">A+++ Rated College</h5>
                                      <p class="card-text text-center">Excellence in education and infrastructure</p>
                                    </div>
                                  </div>
                                </div>
                                
                                <div class="col-12 col-md-4 mb-3 d-flex">
                                  <div class="card shadow-sm w-100 h-100 border-0 text-white why-card">
                                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                      <div class="mb-3">
                                        <i class="bi bi-star fs-2 text-warning"></i>
                                      </div>
                                      <h5 class="card-title mb-2">A+++ Rated College</h5>
                                      <p class="card-text text-center">Excellence in education and infrastructure</p>
                                    </div>
                                  </div>
                                </div>
                                
                                <div class="col-12 col-md-4 mb-3 d-flex">
                                  <div class="card shadow-sm w-100 h-100 border-0 text-white why-card">
                                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                      <div class="mb-3">
                                        <i class="bi bi-star fs-2 text-warning"></i>
                                      </div>
                                      <h5 class="card-title mb-2">A+++ Rated College</h5>
                                      <p class="card-text text-center">Excellence in education and infrastructure</p>
                                    </div>
                                  </div>
                                </div>
                                
                                <div class="col-12 col-md-4 mb-3 d-flex">
                                  <div class="card shadow-sm w-100 h-100 border-0 text-white why-card">
                                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                      <div class="mb-3">
                                        <i class="bi bi-star fs-2 text-warning"></i>
                                      </div>
                                      <h5 class="card-title mb-2">A+++ Rated College</h5>
                                      <p class="card-text text-center">Excellence in education and infrastructure</p>
                                    </div>
                                  </div>
                                </div>
                                
                                <div class="col-12 col-md-4 mb-3 d-flex">
                                  <div class="card shadow-sm w-100 h-100 border-0 text-white why-card">
                                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                      <div class="mb-3">
                                        <i class="bi bi-star fs-2 text-warning"></i>
                                      </div>
                                      <h5 class="card-title mb-2">A+++ Rated College</h5>
                                      <p class="card-text text-center">Excellence in education and infrastructure</p>
                                    </div>
                                  </div>
                                </div>
                                
                                <div class="col-12 col-md-4 mb-3 d-flex">
                                  <div class="card shadow-sm w-100 h-100 border-0 text-white why-card">
                                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                      <div class="mb-3">
                                        <i class="bi bi-star fs-2 text-warning"></i>
                                      </div>
                                      <h5 class="card-title mb-2">A+++ Rated College</h5>
                                      <p class="card-text text-center">Excellence in education and infrastructure</p>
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
    <!-- Main Modal -->
    <div class="modal fade" id="mainModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="companyForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Company Info</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Selected Icon</label>
                            <input type="hidden" name="icon" id="iconInput">
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#iconModal">
                                    Select Icon
                                </button>
                                <i id="selectedIcon" class="fs-1 d-block mb-2 mt-2 text-primary"></i>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success" type="submit">Save</button>
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Icon Picker Modal -->
    <div class="modal fade" id="iconModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Choose Bootstrap Icon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" class="form-control mb-3" id="iconSearch" placeholder="Search icons...">
                    <div class="row g-2" id="iconList"></div>
                </div>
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
<script>
  let allIcons = [];

  function displayIcons(filter = "") {
    $("#iconList").empty();
    const filtered = allIcons.filter(icon => icon.includes(filter.toLowerCase())).sort();

    filtered.forEach(icon => {
      const col = $(`
        <div class="col-2 text-center">
          <i class="bi bi-${icon} icon-option border rounded p-2 d-block" data-icon="bi-${icon}"></i>
        </div>
      `);

      col.find("i").on("click", function () {
        const selected = $(this).data("icon");

        $("#selectedIcon").attr("class", `bi ${selected} fs-1 text-primary`);
        $("#iconInput").val(selected);

        $(".icon-option").removeClass("selected");
        $(this).addClass("selected");

        // Close only the icon modal using jQuery
        $('#iconModal').modal('hide');
        $('#mainModal').modal('show');
      });

      $("#iconList").append(col);
    });
  }

  // Fetch icon class names dynamically from CDN
  fetch('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css')
    .then(res => res.text())
    .then(css => {
      const matches = [...css.matchAll(/\.bi-([a-z0-9-]+)::before/g)];
      allIcons = matches.map(match => match[1]);
      displayIcons(); // Initial load after fetch
    })
    .catch(err => console.error("Failed to load icons:", err));

  // Search filter
  $("#iconSearch").on("input", function () {
    displayIcons($(this).val());
  });

  // Handle form submit
  $("#companyForm").on("submit", function (e) {
    e.preventDefault();
    const form = new FormData(this);
    alert(`Saved:\nTitle: ${form.get("title")}\nDescription: ${form.get("description")}\nIcon: ${form.get("icon")}`);
  });
</script>

</body>

</html>