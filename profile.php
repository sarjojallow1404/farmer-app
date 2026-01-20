<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Registration</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .registration-card {
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .form-header {
            background-color: #28a745;
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .required-field::after {
            content: " *";
            color: red;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card registration-card">
                    <div class="card-header form-header py-3">
                        <h3 class="mb-0 text-center">Farmer Registration Form</h3>
                    </div>
                    <div class="card-body p-4">
                        <form id="farmerForm" action="myprofile.php" method="POST">
                            <div class="row g-3">
                                <!-- Personal Information -->
                                <div class="col-md-6">
                                    <label for="firstName" class="form-label required-field">First Name</label>
                                    <input type="text" class="form-control" id="firstName" name="firstName" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lastName" class="form-label required-field">Last Name</label>
                                    <input type="text" class="form-control" id="lastName" name="lastName" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label required-field">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="age" class="form-label required-field">Age</label>
                                    <input type="number" class="form-control" id="age" name="age" min="18" max="120" required>
                                </div>
                                
                                <!-- Location Information -->
                                <div class="col-md-6">
                                    <label for="region" class="form-label required-field">Region</label>
                                    <select class="form-select" id="region" name="region" required>
                                        <option value="" selected disabled>Select Region</option>
                                        <option value="Central">Central</option>
                                        <option value="Coastal">Coastal</option>
                                        <option value="Eastern">Eastern</option>
                                        <option value="Nairobi">Nairobi</option>
                                        <option value="North Eastern">North Eastern</option>
                                        <option value="Nyanza">Nyanza</option>
                                        <option value="Rift Valley">Rift Valley</option>
                                        <option value="Western">Western</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="district" class="form-label required-field">District</label>
                                    <input type="text" class="form-control" id="district" name="district" required>
                                </div>
                                <div class="col-12">
                                    <label for="village" class="form-label required-field">Village</label>
                                    <input type="text" class="form-control" id="village" name="village" required>
                                </div>
                                
                                <!-- Language Input -->
                                <div class="col-12">
                                    <label for="language" class="form-label required-field">Language</label>
                                    <input type="text" class="form-control" id="language" name="language" required>
                                    <div class="form-text">Enter primary language (e.g., Swahili, English, Kikuyu)</div>
                                </div>
                                
                                <!-- Form Submission -->
                                <div class="col-12 mt-4">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="reset" class="btn btn-outline-secondary me-md-2">Clear Form</button>
                                        <button type="submit" class="btn btn-success">Register Farmer</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>