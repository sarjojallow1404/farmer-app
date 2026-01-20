<?php
require("authcheck.php");
?>


<div class="container mt-5">
    <h3 class="mb-4 text-primary">Register Farmer</h3>
    <form id="farmerForm" action="farmer.php" method="POST" class="card p-4 shadow">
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
            <div class="col-12 mt-4 d-flex justify-content-end">
                <button type="reset" class="btn btn-outline-secondary me-2">Clear Form</button>
                <button type="submit" class="btn btn-success">Register Farmer</button>
            </div>
        </div>
    </form>
</div>
