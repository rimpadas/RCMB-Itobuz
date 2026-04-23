<?php
include("config.php");
?>
<!DOCTYPE html><html lang="en" data-theme="light">
<head>
  <?php
    include("header_link.php");
  ?>
</head>
<body>

<section class="auth bg-base d-flex flex-wrap">  
    <div class="auth-left d-lg-block d-none">
        <div class="d-flex align-items-center flex-column h-100 justify-content-center">
            <img src="images/auth-img.png" alt="">
        </div>
    </div>
    <div class="auth-right py-32 px-24 d-flex flex-column justify-content-center">
        <div class="max-w-464-px mx-auto w-100">
            <div class="d-flex flex-column justify-content-center align-items-center">
                <a href="#" class="max-w-290-px">
                    <img src="../images/log.png" alt="">
                </a>
                <h4 class="mb-12">Sign In to your Account</h4>
                <p class="mb-32 text-secondary-light text-lg">Welcome back! please enter your detail</p>
            </div>
            <form id="login_form">
                <div class="icon-field mb-16">
                    <span class="icon top-50 translate-middle-y">
                        <iconify-icon icon="mage:email"></iconify-icon>
                    </span>
                    <input type="email" class="form-control h-56-px bg-neutral-50 radius-12" name="email" placeholder="Email">
                </div>
                <div class="position-relative mb-20">
                    <div class="icon-field">
                        <span class="icon top-50 translate-middle-y">
                            <iconify-icon icon="solar:lock-password-outline"></iconify-icon>
                        </span> 
                        <input type="password" class="form-control h-56-px bg-neutral-50 radius-12" id="your-password" name="password" placeholder="Password">
                    </div>
                    <span class="toggle-password ri-eye-line cursor-pointer position-absolute end-0 top-50 translate-middle-y me-16 text-secondary-light" data-toggle="#your-password"></span>
                </div>
                <!--<div class="">-->
                <!--    <div class="d-flex justify-content-end gap-2">-->
                <!--        <a href="javascript:void(0)" class="text-primary-600 fw-medium">Forgot Password?</a>-->
                <!--    </div>-->
                <!--</div>-->

                <button type="submit" class="btn btn-primary text-sm btn-sm px-12 py-16 w-100 radius-12 mt-32"> Sign In</button>
                
            </form>
        </div>
    </div>
</section>

  <?php
    include("footer_link.php");
  ?> 

<script>
      // ================== Password Show Hide Js Start ==========
      function initializePasswordToggle(toggleSelector) {
        $(toggleSelector).on('click', function() {
            $(this).toggleClass("ri-eye-off-line");
            var input = $($(this).attr("data-toggle"));
            if (input.attr("type") === "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
    }
    // Call the function
    initializePasswordToggle('.toggle-password');
  // ========================= Password Show Hide Js End ===========================
</script>
<script>
    $(document).ready(function () {
      $("#login_form").submit(function (e) {
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
          url: "login.php",
          type: "POST",
          data: formData,
          contentType: false,
          processData: false,
          dataType: "json",

          success: function (response) {
            if (response.status === "success") {
              showToast(response.message, "green");

              setTimeout(function () {
                $('#login_form')[0].reset();
                window.location.href = response.redirect;
              }, 1000);

             
            } else {
              showToast(response.message, "red");
            }
          },
          error: function (xhr, status, error) {
            console.error("Error during login:", status, error);
          }
        });
      });

      function showToast(message, color) {
        Toastify({
          text: message,
          duration: 3000,
          gravity: "top",
          position: "right",
          backgroundColor: color,
          stopOnFocus: true,
        }).showToast();
      }
    });
  </script>



</body></html>