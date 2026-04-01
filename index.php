<?php include('header.php'); ?>
<body class="bg-light">
    <div class="d-flex flex-column min-vh-100">
        <!-- Header -->
        <header class="hero-section text-center text-white py-5 shadow-sm">
            <div class="container">
                <div class="hero-logo-container mb-4">
                    <img src="images/MANDAcares.png" alt="MANDACARES Logo" class="hero-logo">
                </div>
                <h1 class="display-5 fw-bold mb-2 text-brand">
                    Welcome to MANDACARES
                </h1>
                <p class="lead mb-0 text-light-emphasis">
                    You're Gateway to Community Support
                </p>
            </div>
        </header>

       <!-- Sign In / Sign Up Section -->
<section class="py-5" style="background-color: #f5f6fa;">
    <div class="container">
        <div class="row align-items-center justify-content-center">

            <!-- Left Image Column -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="hero-image shadow-lg rounded-4 overflow-hidden">
                    <img src="images/MANDAcares.png" 
                         class="img-fluid w-100 rounded-4" 
                         alt="Community Image">
                </div>
            </div>

            <!-- Right Sign In Card Column -->
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 rounded-4 p-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-brand-main">Join the Community</h3>
                        <p class="text-muted">Sign in for more information</p>
                    </div>

                    <div class="d-flex justify-content-center mb-3">
                        <a href="res_login.php" class="btn btn-brand btn-lg rounded-pill fw-semibold shadow-sm px-5">
                            <i class="fa fa-sign-in-alt me-2"></i>Login
                        </a>
                    </div>

                    <?php
                    $e = isset($_GET['e']) ? htmlspecialchars($_GET['e']) : '';
                    if (!empty($e)): ?>
                        <div id="alertBox" class="alert alert-info alert-dismissible fade show mt-3" role="alert">
                            <?php echo $e; ?>
                            <button type="button" class="btn-close" onclick="closeAlert()" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
/* Custom styles */
.text-brand-main {
    color: #6f42c1; /* Adjust to your brand color */
}

.btn-brand {
    background-color: #6f42c1;
    color: #fff;
    transition: all 0.3s;
}

.btn-brand:hover {
    background-color: #5931a9;
    color: #fff;
}

.hero-image img {
    object-fit: cover;
    max-height: 500px;
}
</style>

<script>
function closeAlert() {
    const alertBox = document.getElementById('alertBox');
    if(alertBox) {
        alertBox.style.display = 'none';
    }
}
</script>


        <!-- News Feed Section -->
        <section class="pb-5" style="background-color: #f5f6fa;">
    <div class="container">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-header bg-brand text-white fw-bold rounded-top-4 d-flex align-items-center">
                <i class="fa fa-bullhorn me-2"></i> Announcement News Feed
            </div>
            <div class="card-body bg-white">
                <?php
                $sel = "SELECT * FROM `tbl_announcement` ORDER BY Date DESC";
                $result = $connectDB->query($sel);

                if ($result->num_rows > 0) {
                    while ($row_data = $result->fetch_assoc()) {
                        $Announcement = $row_data['Announcement'];
                        $Date = $row_data['Date'];
                ?>
                <div class="announcement-card card my-3 border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 border-start border-4 border-brand rounded-start-4 position-relative">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-semibold text-dark mb-0">
                                <i class="fa fa-map-marker-alt text-danger me-2"></i>Community Update
                            </h5>
                            <small class="text-muted"><i class="fa fa-clock me-1"></i><?php echo $Date; ?></small>
                        </div>
                        <p class="mb-0 text-secondary" style="white-space: pre-wrap;"><?php echo htmlspecialchars($Announcement); ?></p>
                        <div class="mt-3">
                            <a href="res_login.php" class="text-decoration-none text-brand fw-medium">Read more</a>
                        </div>
                    </div>
                </div>
                <?php
                    }
                } else {
                    echo "<p class='text-muted text-center my-4'>No emergency reports found at the moment.</p>";
                }
                ?>
            </div>
        </div>
    </div>
</section>

<style>
    /* Brand color */
    .bg-brand {
        background-color: #6c5ce7; /* change to your brand color */
    }
    .border-brand {
        border-color: #6c5ce7 !important;
    }
    .text-brand {
        color: #6c5ce7 !important;
    }

    .announcement-card:hover {
        transform: translateY(-3px);
        transition: 0.3s ease-in-out;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .announcement-card p {
        font-size: 15px;
        line-height: ;
    }

    @media (max-width: 576px) {
        .announcement-card .card-body {
            padding: 20px;
        }
        .announcement-card h5 {
            font-size: 16px;
        }
    }
</style>

    </div>

    <script>
        function closeAlert() {
            const alertBox = document.getElementById("alertBox");
            if (alertBox) alertBox.remove();
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* ===== Brand Colors ===== */
        :root {
            --brand-color: #1b1140;
            --brand-accent: #ffe066;
        }

        body {
            font-family: 'Inter', 'Poppins', sans-serif;
            background-color: #f8fafc;
            color: #212529;
        }

        /* ===== Hero Section ===== */
        .hero-section {
            background: var(--brand-color);
            color: #ffffff;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.2);
        }

        .hero-section .container {
            position: relative;
            z-index: 2;
        }

        .hero-logo-container {
            display: flex;
            justify-content: center;
        }

        .hero-logo {
            width: 140px;
            height: auto;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.4));
            transition: transform 0.4s ease, filter 0.4s ease;
        }

        .hero-logo:hover {
            transform: scale(1.05);
            filter: drop-shadow(0 6px 14px rgba(0, 0, 0, 0.5));
        }

        .text-brand {
            color: #ffffff;
            font-weight: 700;
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
        }

        .brand-name {
            color: var(--brand-accent);
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
        }

        .text-light-emphasis {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 400;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        }

        /* ===== Button Styling ===== */
        .btn-brand {
            background-color: var(--brand-color);
            border: none;
            color: #fff;
            border-radius: 2rem;
            transition: all 0.3s ease;
        }

        .btn-brand:hover {
            background-color: #2b1d63;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(27, 17, 64, 0.35);
        }

        /* ===== Card Elements ===== */
        .card {
            border-radius: 1.25rem;
        }

        .text-brand-main {
            color: var(--brand-color);
        }

        .bg-brand {
            background-color: var(--brand-color) !important;
        }

        .border-brand {
            border-color: var(--brand-color) !important;
        }

        .announcement-card {
            transition: all 0.3s ease;
        }

        .announcement-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        }
    </style>
</body>
</html>
