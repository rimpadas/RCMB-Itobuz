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
    #applications_table td a {
        display: inline-block !important;
        margin: 2px;
        white-space: nowrap;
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
                <h6 class="fw-semibold mb-0">Admissione</h6>
                <ul class="d-flex align-items-center gap-2">
                    <li class="fw-medium">
                        <a href="index.php" class="d-flex align-items-center gap-1 hover-text-primary">
                            <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                            Admission
                        </a>
                    </li>
                    <li>-</li>
                    <li class="fw-medium">Apply Online</li>
                </ul>
            </div>
            <!--innercontent-->
            <div class="container">
                <!-- DataTable -->
                <div class="row my-5">
                    <div class="col-12">
                        <div class="card shadow border-0">
                            <div class="card-header bg-gradient-purple d-flex justify-content-between align-items-center">
                                <h4 class="card-title mb-0">Applications Details List</h4>
                                <span class="badge bg-light text-dark px-3 py-2" id="entryCount"></span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive dt-container dt-empty-footer">
                                    <table id="applications_table" class="display table bordered-table mb-0 dataTable " style="width:100%">
                                        <thead>
                                            <tr role="row">
                                                <th class="text-center">Sl No.</th>
                                                <th class="text-center">Reference</th>
                                                <th class="text-center">Profile Image</th>
                                                <th class="text-center">Name</th>
                                                <th class="text-center">Course</th>
                                                <th class="text-center">Mobile</th>
                                                <th class="text-center">Email</th>
                                                <th class="text-center">DOB</th>
                                                <th class="text-center">Nationality</th>
                                                <th class="text-center">Address</th>
                                                <th class="text-center">State</th>
                                                <th class="text-center">City</th>
                                                <th class="text-center">Pincode</th>
                                            
                                                <th class="text-center">Parent Name</th>
                                                <th class="text-center">Parent Email</th>
                                                <th class="text-center">Parent Mobile</th>
                                                <th class="text-center">Parent Nationality</th>
                                                <th class="text-center">Parent Address</th>
                                                <th class="text-center">Parent City</th>
                                                <th class="text-center">Parent Pincode</th>
                                            
                                                <th class="text-center">10th Board</th>
                                                <th class="text-center">10th Year</th>
                                                <th class="text-center">10th %</th>
                                            
                                                <th class="text-center">12th Board</th>
                                                <th class="text-center">12th Year</th>
                                                <th class="text-center">12th %</th>
                                            
                                                <th class="text-center">Graduation Board</th>
                                                <th class="text-center">Graduation Year</th>
                                                <th class="text-center">Graduation %</th>
                                            
                                                <th class="text-center">Entrance Exam</th>
                                                <th class="text-center">Entrance Year</th>
                                                <th class="text-center">Entrance Percentile</th>
                                            
                                                <th class="text-center">Submitted At</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Action</th>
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
    $(document).ready(function () {
        loadApplicationsData();
    });

    function loadApplicationsData() {
        $.ajax({
            url: "fetch_applications.php",
            method: "GET",
            dataType: "json",
            success: function (data) {
                let table = $('#applications_table').DataTable({
                    destroy: true,
                    language: {
                        paginate: {
                            next: '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
                            previous: '<i class="fa fa-angle-double-left" aria-hidden="true"></i>'
                        }
                    }
                });
                table.clear();

                data.forEach((item, index) => {
                    // profile photo check
                    let profileImage = item.profile_photo && item.profile_photo.trim() !== ""
                        ? "../" + item.profile_photo
                        : "images/user_profile_default.jpg";

                    // documents buttons
                    let docButtons = `<div class="d-flex flex-nowarp justify-content-center">`;
                    if (item.tenth_doc && item.tenth_doc.trim() !== "") {
                        docButtons += `<a href="../${item.tenth_doc}" target="_blank" class="btn btn-primary btn-sm m-1">10th Doc</a>`;
                    }
                    if (item.twelfth_doc && item.twelfth_doc.trim() !== "") {
                        docButtons += `<a href="../${item.twelfth_doc}" target="_blank" class="btn btn-primary btn-sm m-1">12th Doc</a>`;
                    }
                    if (item.grad_doc && item.grad_doc.trim() !== "") {
                        docButtons += `<a href="../${item.grad_doc}" target="_blank" class="btn btn-primary btn-sm m-1">Graduation Doc</a>`;
                    }
                    if (item.entrance_doc && item.entrance_doc.trim() !== "") {
                        docButtons += `<a href="../${item.entrance_doc}" target="_blank" class="btn btn-primary btn-sm m-1">Entrance Doc</a>`;
                    }
                    docButtons += `</div>`;


                    // Add row
                    table.row.add([
                        index + 1,
                        item.reference,
                        `<img src="${profileImage}" class="rounded-circle" width="50" height="50">`,
                        item.name,
                        item.course,
                        item.mobile,
                        item.email,
                        item.dob,
                        item.nationality,
                        item.address,
                        item.state,
                        item.city,
                        item.pincode,
                        item.parent_name,
                        item.parent_email,
                        item.parent_mobile,
                        item.parent_nationality,
                        item.parent_address,
                        item.parent_city,
                        item.parent_pincode,
                        item.tenth_board,
                        item.tenth_year,
                        item.tenth_percentage,
                        item.twelfth_board,
                        item.twelfth_year,
                        item.twelfth_percentage,
                        item.grad_board,
                        item.grad_year,
                        item.grad_percentage,
                        item.entrance_exam,
                        item.entrance_year,
                        item.entrance_percentile,
                        item.submitted_at,
                        item.payment_status,
                        docButtons 
                    ]);
                });

                table.draw();
            },
            error: function (xhr, status, error) {
                console.error("Error fetching applications:", error);
            }
        });
    }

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
</script>

    
</body>

</html>