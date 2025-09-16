<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jimma University Asset Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            color: white;
            display: flex;
            align-items: center;
        }

        .features-section {
            padding: 5rem 0;
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #0d6efd;
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-4">Jimma University Asset Management System</h1>
            <p class="lead mb-4">Efficiently manage university assets with our comprehensive system</p>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4 gap-3">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">Register</a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features-section bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <i class="bi bi-pc-display feature-icon"></i>
                    <h3>Asset Tracking</h3>
                    <p>Track all university assets with unique identifiers and detailed information.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="bi bi-clipboard-check feature-icon"></i>
                    <h3>Assignment Management</h3>
                    <p>Manage asset assignments to staff and departments with complete history.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="bi bi-tools feature-icon"></i>
                    <h3>Maintenance Scheduling</h3>
                    <p>Schedule and track maintenance activities for all assets.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>