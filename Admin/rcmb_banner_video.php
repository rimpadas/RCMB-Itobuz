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
        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            margin: 0 10px;
            line-height: 40px;
            border-radius: 50%;
            background-color: #3b5998;
            /* Default FB blue, can be changed */
            color: white;
            text-align: center;
            font-size: 20px;
            transition: 0.3s;
        }
    
        .social-icons a:nth-child(2) {
            background-color: #1da1f2;
            /* Twitter Blue */
        }
    
        .social-icons a:nth-child(3) {
            background-color: #e4405f;
            /* Insta Pinkish */
        }
    
        .social-icons a:hover {
            transform: scale(1.1);
            opacity: 0.8;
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
                    <li class="fw-medium">Banner Video</li>
                </ul>
            </div>
            
            <!--Add Video-->
            <div class="card radius-12 bg-gradient-primary text-center">
                <div class="card-body p-24">
                    <div class="d-flex justify-content-end align-items-center">
                        <button type="button" class="btn btn-rounded btn-primary" data-bs-toggle="modal"
                            data-bs-target="#videoUploadModal">Add Video</button>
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
                                    <h6 class="title">Banner Video</h6>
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
                                <div class="col-12">
                                     <video width="100%" height="auto" autoplay muted playsinline loop>
                                        <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Add Content btn-->
            <div class="card radius-12 bg-gradient-primary text-center">
                <div class="card-body p-24">
                    <div class="d-flex justify-content-end align-items-center">
                        <button type="button" class="btn btn-rounded btn-primary" data-bs-toggle="modal"
                            data-bs-target="#extraLargeModal">Add Content</button>
                    </div>
                </div>
            </div>
            
            <!--innercontent-->
            <div class="container">
                <!-- Video -->
                <div class="row my-5">
                    <div class="col-6 mb-4">
                        <div class="card shadow border-0">
                            <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                                <div class="card-title">
                                    <h6 class="title">Content - 1</h6>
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
                                <div class="col-12 text-center mb-3">
                                    <h6 class="content-title">Welcome to RCMB</h6>
                                </div>
                                <div class="col-12 text-center">
                                    <p class="content-description">Empowering students with knowledge and opportunities.</p>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="social-icons d-flex gap-4 justify-content-center align-items-center">
                                            <div class="social-icons">
                                                <a href="#"><i class="fab fa-facebook"></i></a>
                                                <a href="#"><i class="fab fa-twitter"></i></a>
                                                <a href="#"><i class="fab fa-instagram"></i></a>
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
    <!--add video modal-->
    <div class="modal fade" id="videoUploadModal" tabindex="-1" aria-labelledby="videoUploadModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="videoUploadModalLabel">Upload Your Video</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="upload_video.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="videoFile" class="form-label">Choose Video File</label>
                            <input class="form-control" type="file" id="videoFile" name="video_file" accept="video/*"
                                required>
                            <div class="mt-3 text-center mx-auto">
                                <video id="videoPreview" class="img-fluid rounded" style="max-height: 300px; display: none;" autoplay muted playsinline loop></video>
                            </div>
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
    
    <div class="modal fade" id="extraLargeModal" tabindex="-1" aria-labelledby="extraLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extraLargeModalLabel">Add Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="your_backend.php" method="POST">
                    <div class="modal-body">
                        <!-- Title -->
                        <div class="mb-3">
                            <label for="modalTitle" class="form-label">Title</label>
                            <input type="text" class="form-control" id="modalTitle" name="title" placeholder="Enter title" required>
                        </div>
                    
                        <!-- Description -->
                        <div class="mb-3">
                            <label for="modalDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="modalDescription" name="description" rows="4" placeholder="Enter description..." required></textarea>
                        </div>
                    
                        <!-- Social Media Links -->
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="facebookLink" class="form-label">Facebook Link</label>
                                <input type="url" class="form-control" id="facebookLink" name="facebook" placeholder="https://facebook.com/yourpage">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="twitterLink" class="form-label">Twitter Link</label>
                                <input type="url" class="form-control" id="twitterLink" name="twitter" placeholder="https://twitter.com/yourhandle">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="instagramLink" class="form-label">Instagram Link</label>
                                <input type="url" class="form-control" id="instagramLink" name="instagram" placeholder="https://instagram.com/yourprofile">
                            </div>
                        </div>
                    </div>
                
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Save</button>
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
            $('#videoFile').on('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const videoURL = URL.createObjectURL(file);
                    $('#videoPreview').attr('src', videoURL).show();
                }
            });
        });
    </script>
</body>

</html>