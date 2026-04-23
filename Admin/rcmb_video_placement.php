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
                    <li class="fw-medium">YouTube Video for Placement</li>
                </ul>
            </div>
            
            <!--Add Video-->
            <div class="card radius-12 bg-gradient-primary text-center">
                <div class="card-body p-24">
                    <div class="d-flex justify-content-end align-items-center">
                        <button type="button" class="btn btn-rounded btn-primary" data-bs-toggle="modal"
                            data-bs-target="#youtubeVideoModal">Add YouTube Video</button>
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
                                    <h6 class="title">YouTube Video for Placement</h6>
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
        
        </div>
        <!-- footer -->
        <?php
        include("footer.php");
        ?>
    </main>
<!-- Add YouTube Video Modal -->
<div class="modal fade" id="youtubeVideoModal" tabindex="-1" aria-labelledby="youtubeVideoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="youtubeVideoModalLabel">Add YouTube Video</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="add_youtube_video.php" method="POST">
        <div class="modal-body">

          <div class="mb-3">
            <label for="youtubeLink" class="form-label">YouTube Video URL</label>
            <input type="url" class="form-control" id="youtubeLink" name="youtube_url" placeholder="https://www.youtube.com/watch?v=XXXXXXX" required>
          </div>

          <div class="text-center">
            <div id="youtubePreview" style="display: none;" class="mt-3">
              <iframe id="youtubeIframe" class="rounded" width="560" height="315" frameborder="0" allowfullscreen></iframe>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Add Video</button>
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
  document.addEventListener("DOMContentLoaded", function () {
    const input = document.querySelector('#youtubeVideoModal #youtubeLink');
    const previewContainer = document.querySelector('#youtubeVideoModal #youtubePreview');
    const iframe = document.querySelector('#youtubeVideoModal #youtubeIframe');

    input.addEventListener('input', function () {
      const url = input.value.trim();
      const videoId = extractYouTubeVideoID(url);

      if (videoId) {
        iframe.src = `https://www.youtube.com/embed/${videoId}`;
        previewContainer.style.display = 'block';
      } else {
        iframe.src = '';
        previewContainer.style.display = 'none';
      }
    });

    function extractYouTubeVideoID(url) {
      const regex = /(?:youtube\.com\/(?:.*v=|v\/|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/;
      const match = url.match(regex);
      return match ? match[1] : null;
    }
  });
</script>

</body>

</html>