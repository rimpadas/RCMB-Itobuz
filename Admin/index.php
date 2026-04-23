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
        <h6 class="fw-semibold mb-0">Dashboard</h6>
        <ul class="d-flex align-items-center gap-2">
          <li class="fw-medium">
            <a href="index.php" class="d-flex align-items-center gap-1 hover-text-primary">
              <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
              Dashboard
            </a>
          </li>
          <li>-</li>
          <li class="fw-medium">Home</li>
        </ul>
      </div>
    
     <!--innercontent-->
     <div class="container">
          <!-- DataTable -->
          <div class="row my-5">
            <div class="col-12">
              <div class="card shadow border-0">
                <div class="card-header bg-gradient-purple d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Form Details List</h4>
                  <span class="badge bg-light text-dark px-3 py-2" id="entryCount"></span>
                </div>
                <div class="card-body">
                  <div class="table-responsive dt-container dt-empty-footer">
                    <table id="bannerTable" class="display table bordered-table mb-0 dataTable " style="width:100%">
                      <thead>
                        <tr role="row">
                          <th class="text-center">Sl No.</th>
                          <th class="text-center">Full Name</th>
                          <th class="text-center">Email</th>
                          <th class="text-center">Contact Number</th>
                          <th class="text-center">Message</th>
                          <th class="text-center">Time</th>
                          <th class="text-center">Status</th>
                        </tr>
                      </thead>
                      <tbody class="text-center"></tbody>
                    </table>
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

  <?php
    include("footer_link.php");
  ?> 
  <script>
        // function loadcontactinfo() {
        //     $.ajax({
        //         url: "fetch_contact_form_details.php",
        //         method: "GET",
        //         dataType: "json",
        //         success: function (response) {
        //             const data = response.notifications;
        
        //             let table = $('#bannerTable').DataTable({
        //                 destroy: true,
        //                 language: {
        //                     paginate: {
        //                         next: '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
        //                         previous: '<i class="fa fa-angle-double-left" aria-hidden="true"></i>'
        //                     }
        //                 }
        //             });
        
        //             table.clear();
        
        //             data.forEach((item, index) => {
        //                 const fullName = item.lastname ? `${item.name} ${item.lastname}` : item.name;
                        
        //                 const statusBadge = item.status === 'read'
                        
        //                     ? `<span class="badge text-sm fw-semibold rounded-pill bg-success-600 px-20 py-9 radius-4 text-white">Success</span>`
        //                     : `<span class="badge text-sm fw-semibold rounded-pill bg-warning-600 px-20 py-9 radius-4 text-white">Pending</span>`;
                            
        //                 table.row.add([
        //                     index + 1,
        //                     fullName,
        //                     item.email || '-',
        //                     item.phone || '-',
        //                     item.message,
        //                     item.time,
        //                     statusBadge
        //                 ]);
        //             });
        
        //             table.draw();
        //             $('#entryCount').text(`${data.length} Entries`);
        //         },
        //         error: function (xhr, status, error) {
        //             console.error("Error fetching contact info:", error);
        //         }
        //     });
        // }

        // function showToast(message, color) {
        //     Toastify({
        //         text: message,
        //         duration: 3000,
        //         gravity: 'top',
        //         position: 'right',
        //         backgroundColor: color,
        //         stopOnFocus: true,
        //     }).showToast();
        // }
        // $(document).ready(function () {
        //     loadcontactinfo();
        // });
    </script>
</body>

</html>