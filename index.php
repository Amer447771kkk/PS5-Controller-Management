<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PS5 Controller Management</title>
    <link rel="icon" type="image/x-icon" href="assets/images/favicon-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <!-- Font Links -->
<link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400;1,700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Yanone+Kaffeesatz:wght@200..700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<!-- ================= Navbar-Section ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#home">
            <i class="fa-solid fa-gamepad gameicon "></i> PS5 Controller Management System
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#controllers">Controllers</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- ================= Home-Section================= -->
<section id="home" class="bg-light d-flex align-items-center" style="height:90vh;">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h1 class="fw-bold mb-3 home-header">PS5 Controller Management System</h1>

        <p class="lead text-muted mb-4">
          This one-page system helps you manage PlayStation 5 controllers efficiently.
          You can create, view, update, and delete controller records using an embedded
          SQLite database with a simple PHP backend and Bootstrap UI.
        </p>

        <div class="d-flex gap-2 flex-wrap home-d">
          <a href="#controllers" class="btn btn-dark">
            <i class="fa-solid fa-table"></i> View Controllers
          </a>
          <button class="btn btn-ps5" data-bs-toggle="modal" data-bs-target="#modalAdd">
            <i class="fa-solid fa-plus"></i> Add Controller
          </button>
        </div>
      </div>
      <div class="col-md-6 text-center mt-4 mt-md-0">
        <img src="assets/images/1.jpg"
             alt="PS5 Controller"
             class="img-fluid rounded-4 shadow ps5-img">
      </div>

    </div>
  </div>
</section>
<!-- ================= Controllers Section=========== -->
<section id="controllers" class="py-5">
    <div class="container">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="fw-bold mb-1">Controllers Records</h2>
                <p class="text-muted mb-0">Manage PS5 controllers using CRUD operations.</p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
                    <i class="fa-solid fa-plus"></i> Add New
                </button>
                <button id="btnRefresh" class="btn btn-outline-dark">
                    <i class="fa-solid fa-rotate"></i> Refresh
                </button>
            </div>
        </div>
        <div id="alertBox" class="alert d-none" role="alert"></div>
        <div class="table-responsive shadow-sm rounded-4">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="col-id">ID</th>
                        <th>Name</th>
                        <th class="col-color">Color</th>
                        <th class="col-condition">Condition</th>
                        <th class="col-price">Price</th>
                        <th class="col-status">Status</th>
                        <th class="col-actions text-center">Actions</th>
                    </tr>
                </thead>

                <tbody id="controllersTbody">
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Loading data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</section>

<!-- ================= Modals-Section ========= -->
<!-- Add Controller Modal -->
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formAdd" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Controller</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input class="form-control mb-3" name="controller_name" placeholder="Controller Name" required>
                <input class="form-control mb-3" name="color" placeholder="Color" required>
                <select class="form-select mb-3" name="condition" required>
                    <option value="" disabled selected>Condition</option>
                    <option>New</option>
                    <option>Used</option>
                </select>
                <input class="form-control mb-3" type="number" name="price" placeholder="Price" required>
                <select class="form-select" name="status" required>
                    <option value="" disabled selected>Status</option>
                    <option>Available</option>
                    <option>Reserved</option>
                    <option>Damaged</option>
                </select>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-dark" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= Footer-Section ================= -->
<footer class="bg-dark text-light py-5">
    <div class="container">
        <div class="row align-items-start gx-3">
            <div class="col-md-6 text-start mb-3 mb-md-0">
                <div class="fw-bold mb-1">
                    <i class="fa-solid fa-gamepad me-2 text-primary"></i>
                    PS5 Controller Management System
                </div>

                <div class="small text-secondary mb-2">
                    <i class="fa-solid fa-code me-1"></i>
                    Web Technologies 2 | Haifa Saleh - 445007082
                </div>

                <p class="small text-secondary mb-0">
                    A simple web-based system designed to manage PlayStation 5 controllers
                    using CRUD operations with PHP, SQLite, and Bootstrap.
                </p>
            </div>
            <div class="col-md-6 pe-md-4 text-md-end text-center">
                <div class="fw-bold text-white mb-2 d-flex align-items-center justify-content-md-end justify-content-center">
                    <i class="fa-solid fa-microchip me-2 text-primary"></i>
                    Technologies Used
                </div>
                <div class="d-flex flex-column align-items-md-end align-items-center">
                    <div class="text-secondary small d-flex align-items-center mb-1">
                        <i class="fa-solid fa-database me-2"></i>
                        <span>SQLite Database</span>
                    </div>
                    <div class="text-secondary small d-flex align-items-center mb-2 me-3">
                        <i class="fa-solid fa-server me-2"></i>
                        <span>PHP Backend</span>
                    </div>
                    <div class="text-secondary small d-flex align-items-center me-3">
                        <i class="fa-brands fa-bootstrap me-2"></i>
                        <span>Bootstrap UI</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

            <!-- Js-Bootstrap -->      
<script src="assets/js/bootstrap.bundle.min.js"></script>
            <!-- Index JS -->
<script src="assets/js/index.js"></script>
</body>
</html>
