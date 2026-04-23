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
    .selectable-image {
        cursor: pointer;
        padding: 5px;
        transition: all 0.2s ease;
        height:150px;
        width:150px;
    }
    .selectable-image img{
        width:100%;
        height:100%;
        object-fit:cover;
        overflow:hidden;
    }
    .selectable-image.selected img {
        border: 1px solid #0d6efd !important;
        box-shadow: 0 0 20px rgba(13, 110, 253, 0.6);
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
                    <li class="fw-medium">Campus Life</li>
                </ul>
            </div>
            
            <!--Add Video-->
            <div class="card radius-12 bg-gradient-primary text-center">
                <div class="card-body p-24">
                    <div class="d-flex justify-content-end align-items-center">
                        <button type="button" class="btn btn-rounded btn-primary" data-bs-toggle="modal"
                            data-bs-target="#uploadImageModal">Upload Image</button>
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
                                    <h6 class="title">Campus Life</h6>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <button class="btn btn-outline-primary-600 radius-8 px-20 py-11 btn-sm" data-bs-toggle="modal" data-bs-target="#selectImageModal">
                                      Select Images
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
    
        <!-- Upload Images Modal -->
        <div class="modal fade" id="uploadImageModal" tabindex="-1" aria-labelledby="uploadImageModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
        
              <div class="modal-header">
                <h6 class="modal-title" id="uploadImageModalLabel">Upload Images</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
        
              <form id="uploadImageForm" enctype="multipart/form-data">
                <div class="modal-body">
        
                  <input type="hidden" name="item_id" id="item_id">
        
                    <div id="imageInputWrapper" class="row gy-4 d-flex justify-content-center">
                        <!-- JavaScript inserts image input blocks here -->
                    </div>

        
                  <button type="button" class="btn btn-outline-success btn-sm mt-2" id="addMoreImageBtn">
                    <i class="bi bi-plus-circle-fill"></i> Add More Image
                  </button>
        
                </div>
        
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Upload</button>
                </div>
              </form>
        
            </div>
          </div>
        </div>
<!--select image modal-->
<div class="modal fade" id="selectImageModal" tabindex="-1" aria-labelledby="selectImageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="selectImageModalLabel">Select up to 4 Images</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3" id="imageGallery">
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="selectable-image" data-id="1">
              <img src="https://cdn.shopify.com/s/files/1/0085/2344/8371/files/beautiful-flowers_480x480.jpg?v=1691480612" class="img-fluid rounded border">
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="selectable-image" data-id="2">
              <img src="https://images.stockcake.com/public/0/a/e/0ae83c39-bb55-46e8-bc83-c81327dbdaae_large/blooming-lavender-flowers-stockcake.jpg" class="img-fluid rounded border">
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="selectable-image" data-id="3">
              <img src="https://i.etsystatic.com/34797039/r/il/887979/5135342526/il_1080xN.5135342526_8nzx.jpg" class="img-fluid rounded border">
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="selectable-image" data-id="4">
              <img src="https://hgtvhome.sndimg.com/content/dam/images/hgtv/fullset/2022/1/12/1/shutterstock_lavender-flowers-180701939.jpg.rend.hgtvcom.1280.1280.85.suffix/1642018588509.webp" class="img-fluid rounded border">
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="selectable-image" data-id="5">
              <img src="https://i.pinimg.com/564x/40/a8/32/40a83215de8636a1abc0addd153d371d.jpg" class="img-fluid rounded border">
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="selectable-image" data-id="6">
              <img src="https://simplyphoolish.com/cdn/shop/files/lavender-love-40238756561216_1024x1024.jpg?v=1693668851" class="img-fluid rounded border">
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="selectable-image" data-id="7">
              <img src="https://images.stockcake.com/public/9/2/0/9209a7dc-dbb0-480c-a7d0-f3ab3437e318_large/lavender-dreamy-glow-stockcake.jpg" class="img-fluid rounded border">
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="selectable-image" data-id="8">
              <img src="https://images.meesho.com/images/products/344684019/7od9n_512.jpg" class="img-fluid rounded border">
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="selectable-image" data-id="9">
              <img src="https://lavendercanada.com/cdn/shop/articles/DSC_0415_reduced_600x600_crop_center.jpg?v=1689795872" class="img-fluid rounded border">
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="selectable-image" data-id="10">
              <img src="https://img.freepik.com/premium-photo/close-up-purple-flowers-with-words-lavender-bottom_783884-445565.jpg?w=360" class="img-fluid rounded border">
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary" id="submitSelectedImages">Done</button>
      </div>
    </div>
  </div>
</div>

    <?php
    include("footer_link.php");
    ?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.getElementById('imageInputWrapper');
    const addBtn = document.getElementById('addMoreImageBtn');

    function createImageInput() {
      const div = document.createElement('div');
      div.classList.add('mb-4');

      const inputId = 'image_' + Date.now();

      div.innerHTML = `
        <div class="row align-items-center mb-2">
          <div class="col-md-11 col-sm-10">
            <input type="file" name="images[]" class="form-control image-input" data-preview-id="preview_${inputId}" accept="image/*" required>
          </div>
          <div class="col-md-1 col-sm-2 text-end">
            <button type="button" class="btn btn-outline-danger btn-sm remove-image-btn">
              <i class="bi bi-trash-fill"></i>
            </button>
          </div>
        </div>
        <div class="row">
          <div class="col-12 d-flex justify-content-center">
            <div>
              <img id="preview_${inputId}" src="" alt="Preview" class="img-thumbnail d-none mt-3" style="width: 200px; height: 200px; object-fit: cover;" />
            </div>
          </div>
        </div>
      `;

      return div;
    }

    // Add first image input on load
    wrapper.appendChild(createImageInput());

    addBtn.addEventListener('click', function () {
      wrapper.appendChild(createImageInput());
    });

    // Handle preview
    wrapper.addEventListener('change', function (e) {
      if (e.target.classList.contains('image-input')) {
        const fileInput = e.target;
        const previewId = fileInput.dataset.previewId;
        const previewImg = document.getElementById(previewId);

        const file = fileInput.files[0];
        if (file && file.type.startsWith("image/")) {
          const reader = new FileReader();
          reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewImg.classList.remove('d-none');
          };
          reader.readAsDataURL(file);
        } else {
          previewImg.src = "";
          previewImg.classList.add('d-none');
        }
      }
    });

    // Handle delete
    wrapper.addEventListener('click', function (e) {
      if (e.target.closest('.remove-image-btn')) {
        const btn = e.target.closest('.remove-image-btn');
        const field = btn.closest('.mb-4');
        wrapper.removeChild(field);
      }
    });
  });
</script>
<script>
  let selectedImageIds = [];

  $(document).on('click', '.selectable-image', function () {
    const imageId = $(this).data('id');

    if ($(this).hasClass('selected')) {
      $(this).removeClass('selected');
      selectedImageIds = selectedImageIds.filter(id => id !== imageId);
    } else {
      if (selectedImageIds.length >= 4) {
        alert("You can select up to 4 images only.");
        return;
      }
      $(this).addClass('selected');
      selectedImageIds.push(imageId);
    }
  });
</script>



</body>

</html>