<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TOOTH IMPRESSION Dau Branch</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .navbar-custom.scrolled {
            background-color: rgba(45, 117, 96, 0.95) !important;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1) !important;
        }
        .admin-card {
            border: 1px solid #dee2e6;
            border-radius: 12px;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<?php
require_once 'auth.php';
require_once 'db.php';

if (!$adminLoggedIn) {
    header('Location: login.php');
    exit;
}

$searchQuery = trim($_GET['search'] ?? '');
$searchSql = '';
if ($searchQuery !== '') {
    $like = '%' . $conn->real_escape_string($searchQuery) . '%';
    $searchSql = "WHERE first_name LIKE '$like' OR last_name LIKE '$like' OR email LIKE '$like' OR treatment LIKE '$like'";
}

if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete') {
    $deleteId = intval($_GET['id']);
    $delStmt = $conn->prepare('DELETE FROM appointments WHERE id = ?');
    $delStmt->bind_param('i', $deleteId);
    $delStmt->execute();
    header('Location: admin.php?status=deleted');
    exit;
}

$appointments = [];
$appointmentsResult = $conn->query("SELECT * FROM appointments $searchSql ORDER BY created_at DESC");
if ($appointmentsResult) {
    while ($row = $appointmentsResult->fetch_assoc()) {
        $appointments[] = $row;
    }
} else {
    $appointments = [];
}
?>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="homes.php">
                <img src="image/logo.png" alt="TOOTH IMPRESSION Dau Branch" class="me-2" style="height: 50px;">
                <div>
                    <span class="fw-bold text-success">TOOTH IMPRESSION Dau Branch</span><br>
                    <small class="text-white-50" style="font-size: 0.8rem;"><i class="fas fa-user-shield text-success"></i> Admin Panel</small>
                </div>
                <?php if (!empty($adminLoggedIn)): ?>
                    <span class="badge bg-warning text-dark ms-2">Logged in as <?= htmlspecialchars($adminUsername, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="allPagesDropdown" role="button" data-bs-toggle="dropdown">
                            ALL PAGES
                        </a>
                        <div class="dropdown-menu dropdown-menu-multi-column" aria-labelledby="allPagesDropdown" style="width: 500px; padding: 20px;">
                            <div class="row">
                                <div class="col-md-4">
                                    <ul class="list-unstyled">
                                        <li><a class="dropdown-item py-2" href="homes.php">Homepage</a></li>
                                        <li><a class="dropdown-item py-2" href="about.php">About</a></li>
                                        <li><a class="dropdown-item py-2" href="services.php">Service</a></li>
                                        <li><a class="dropdown-item py-2" href="doctor.php">Doctor</a></li>
                                        <li><a class="dropdown-item py-2" href="booking.php">Booking</a></li>
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <ul class="list-unstyled">
                                        <li><a class="dropdown-item py-2" href="contouring.php">Tooth Contouring</a></li>
                                        <li><a class="dropdown-item py-2" href="wisdom.php">Wisdom Teeth</a></li>
                                        <li><a class="dropdown-item py-2" href="oral-hygien.php">Oral Hygiene</a></li>
                                        <li><a class="dropdown-item py-2" href="retainer-fitting.php">Retainer Fitting</a></li>
                                        <li><a class="dropdown-item py-2" href="periodontal-therapy.php">Periodontal Therapy</a></li>
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <ul class="list-unstyled">
                                        <li><a class="dropdown-item py-2" href="dental-sealant.php">Dental Sealants</a></li>
                                        <li><a class="dropdown-item py-2" href="cosmetic-dentistry.php">Cosmetic Dentistry</a></li>
                                        <li><a class="dropdown-item py-2" href="implant-dentistry.php">Implant Dentistry</a></li>
                                        <li><a class="dropdown-item py-2" href="emergency-dentistry.php">Emergency Dentistry</a></li>
                                        <li><a class="dropdown-item py-2" href="family-dentistry.php">Family Dentistry</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">CONTACT</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ms-2 px-3" href="booking.php" style="background-color: #2d7560; color: white; border-radius: 5px;">BOOK APPOINTMENT</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section" style="background-image:url('image/admin-bg.jpg'); background-size:cover; background-position:center; min-height:70vh;">
        <div class="hero-overlay" style="background: rgba(0,0,0,0.45); min-height:70vh;"></div>
        <div class="container h-100">
            <div class="row align-items-center h-100">
                <div class="col-lg-8 text-white">
                    <h1 class="display-4 fw-bold">Admin Dashboard</h1>
                    <p class="lead">Manage website content, appointments, and service updates in one place.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background-color:#f8f9fa;">
        <div class="container">
            <div class="row mb-3">
                <div class="col-md-8">
                    <h3 class="fw-bold" style="color:#2d7560;">Appointment Management</h3>
                    <p class="small text-muted">Create, search, edit, and delete patient appointment records.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="logout.php" class="btn btn-warning btn-sm">Logout (<?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>)</a>
                </div>
            </div>

            <?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
                <div class="alert alert-success" role="alert">Appointment deleted successfully.</div>
            <?php endif; ?>

            <form class="row g-3 mb-4" method="GET" action="admin.php">
                <div class="col-sm-8">
                    <input type="text" name="search" class="form-control" placeholder="Search patient by name, email, or treatment" value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-sm-4">
                    <button type="submit" class="btn btn-success w-100">Search</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Treatment</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Message</th>
                            <th>Record</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($appointments)): ?>
                            <tr><td colspan="11" class="text-center">No appointments found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($appointments as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['first_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['last_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['treatment'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['appointment_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['appointment_time'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars(substr($row['message'], 0, 50), ENT_QUOTES, 'UTF-8') ?>...</td>
                                    <td>
                                        <?php if (!empty($row['record_image']) && file_exists(__DIR__.'/uploads/'.$row['record_image'])): ?>
                                            <a href="uploads/<?= htmlspecialchars($row['record_image'], ENT_QUOTES, 'UTF-8') ?>" target="_blank">View</a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <a href="edit_patient.php?id=<?= intval($row['id']) ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="admin.php?action=delete&id=<?= intval($row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this appointment?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="row g-4 mt-4">
                <div class="col-lg-4 col-md-6">
                    <div class="admin-card p-4 h-100">
                        <h5>Appointments Overview</h5>
                        <p>View, approve, or reschedule upcoming patient appointments quickly.</p>
                        <a href="booking.php" class="text-success">Go to bookings <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="admin-card p-4 h-100">
                        <h5>Services Management</h5>
                        <p>Edit and maintain service pages, prices, and treatment descriptions.</p>
                        <a href="services.php" class="text-success">Manage services <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="admin-card p-4 h-100">
                        <h5>Patient Feedback</h5>
                        <p>Review submitted feedback for service improvement and patient satisfaction.</p>
                        <a href="contact.php" class="text-success">Check feedback <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="admin-card p-4 h-100">
                        <h5>Appointments Overview</h5>
                        <p>View, approve, or reschedule upcoming patient appointments quickly.</p>
                        <a href="booking.php" class="text-success">Go to bookings <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="admin-card p-4 h-100">
                        <h5>Services Management</h5>
                        <p>Edit and maintain service pages, prices, and treatment descriptions.</p>
                        <a href="services.php" class="text-success">Manage services <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="admin-card p-4 h-100">
                        <h5>Patient Feedback</h5>
                        <p>Review submitted feedback for service improvement and patient satisfaction.</p>
                        <a href="contact.php" class="text-success">Check feedback <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="row mt-5 g-4">
                <div class="col-lg-6 col-md-6">
                    <div class="admin-card p-4 h-100">
                        <h5>Security Settings</h5>
                        <p>Update access controls, admin credentials, and site security policies.</p>
                        <a href="#" class="text-success">Review settings <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="admin-card p-4 h-100">
                        <h5>Reports & Analytics</h5>
                        <p>Monitor site traffic, appointment conversion, and patient growth metrics.</p>
                        <a href="#" class="text-success">View reports <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="booking.php" class="btn btn-success rounded-pill px-5">Create New Appointment</a>
            </div>
        </div>
    </section>

    <footer class="footer-section py-4" style="background-color:#f8f9fa;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="small mb-0">2025 © TOOTH IMPRESSION - Dau Branch. Admin Panel</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="homes.php" class="text-success me-3">Go to Homepage</a>
                    <a href="contact.php" class="text-success">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownToggle = document.querySelector('#allPagesDropdown');
            const dropdownMenu = document.querySelector('.dropdown-menu');

            if (dropdownToggle && dropdownMenu) {
                dropdownToggle.parentElement.addEventListener('mouseenter', function() {
                    dropdownMenu.classList.add('show');
                    dropdownToggle.setAttribute('aria-expanded', 'true');
                });

                dropdownToggle.parentElement.addEventListener('mouseleave', function() {
                    dropdownMenu.classList.remove('show');
                    dropdownToggle.setAttribute('aria-expanded', 'false');
                });
            }
        });
    </script>
</body>
</html>