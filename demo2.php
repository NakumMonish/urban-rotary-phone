<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .signup-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .form-control {
            height: 45px;
            border-radius: 6px;
            border: 1px solid #e9e9e9;
        }
        .btn-custom {
            background-color: #64b496;
            color: white;
            height: 45px;
            border-radius: 6px;
        }
        .btn-custom:hover {
            background-color: #56a284;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2 class="text-center mb-4">Sign Up</h2>
        <form>
            <div class="row mb-3">
                <div class="col">
                    <label>First Name*</label>
                    <input type="text" class="form-control" placeholder="Enter your first name">
                </div>
                <div class="col">
                    <label>Last Name*</label>
                    <input type="text" class="form-control" placeholder="Enter your last name">
                </div>
            </div>
            <div class="mb-3">
                <label>Address</label>
                <input type="text" class="form-control" placeholder="Address line 1">
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label>City</label>
                    <select class="form-select">
                        <option selected>Choose...</option>
                        <option>City 1</option>
                        <option>City 2</option>
                        <option>City 3</option>
                    </select>
                </div>
                <div class="col">
                    <label>Postal Code</label>
                    <input type="text" class="form-control" placeholder="Enter postal code">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label>Country</label>
                    <select class="form-select">
                        <option selected>Choose...</option>
                        <option>Country 1</option>
                        <option>Country 2</option>
                        <option>Country 3</option>
                    </select>
                </div>
                <div class="col">
                    <label>Region/State</label>
                    <select class="form-select">
                        <option selected>Choose...</option>
                        <option>Region 1</option>
                        <option>Region 2</option>
                        <option>Region 3</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-custom w-100">Signup</button>
            <p class="text-center mt-3">Already have an account? <a href="#">Login</a></p>
        </form>
    </div>
</body>
</html>
