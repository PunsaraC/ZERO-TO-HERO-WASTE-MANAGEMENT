<?php
require 'db_connect.php'; // Your database connection file
$message = '';
$message_type = ''; // 'success' or 'error'

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get the selected role
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    try {
        if ($role == 'USER') {
            // --- SIGN UP LOGIC FOR REGULAR USER ---
            $username = $_POST['username'];
            $email = $_POST['email'];
            $address = $_POST['address'];

            $sql = "INSERT INTO users (username, email, password, role, address) VALUES (:username, :email, :password, :role, :address)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $password,
                ':role' => 'USER',
                ':address' => $address
            ]);

        } elseif ($role == 'WASTE_COLLECTOR') {
            // --- SIGN UP LOGIC FOR WASTE COLLECTOR ---
            $name = $_POST['name']; // Using 'name' field as the username
            $nic_number = $_POST['nic_number'];

            $sql = "INSERT INTO users (username, password, role, nic_number) VALUES (:username, :password, :role, :nic_number)";
            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':username' => $name,
                ':password' => $password,
                ':role' => 'WASTE_COLLECTOR',
                ':nic_number' => $nic_number
            ]);
        }
        
        $message = 'Signup successful! You can now <a href="login.php">login</a>.';
        $message_type = 'success';

    } catch(PDOException $e) {
        // Catch potential errors like duplicate username or NIC
        if ($e->errorInfo[1] == 1062) { // 1062 is the MySQL error code for duplicate entry
            $message = "Error: This username, email, or NIC number is already taken.";
        } else {
            $message = "Database error: " . $e->getMessage();
        }
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Waste Management</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px 0; }
        .signup-container { background-color: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; }
        h2 { text-align: center; color: #333; }
        .input-group, .role-selector { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 5px; color: #555; }
        input[type="text"], input[type="email"], input[type="password"], textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #0056b3; }
        .footer-text { text-align: center; margin-top: 1rem; font-size: 14px; }
        .footer-text a { color: #007bff; text-decoration: none; }
        .message { padding: 10px; border-radius: 4px; margin-bottom: 1rem; text-align: center; }
        .message.success { background-color: #d4edda; color: #155724; }
        .message.error { background-color: #f8d7da; color: #721c24; }
        /* Class to hide form groups */
        .hidden { display: none; }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Create an Account</h2>

        <?php if(!empty($message)): ?>
            <div class="message <?= $message_type ?>"><?= $message ?></div>
        <?php endif; ?>

        <form action="signup.php" method="post" id="signupForm">
            <div class="role-selector">
                <label>Sign up as a:</label>
                <input type="radio" id="role_user" name="role" value="USER" checked>
                <label for="role_user" style="display:inline;">Citizen / User</label>
                <br>
                <input type="radio" id="role_collector" name="role" value="WASTE_COLLECTOR">
                <label for="role_collector" style="display:inline;">Waste Collector</label>
            </div>

            <div id="userFields">
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="address">Full Address</label>
                    <textarea id="address" name="address" rows="3" required></textarea>
                </div>
            </div>

            <div id="collectorFields" class="hidden">
                <div class="input-group">
                    <label for="name">Full Name (This will be your username)</label>
                    <input type="text" id="name" name="name">
                </div>
                <div class="input-group">
                    <label for="nic_number">NIC Number</label>
                    <input type="text" id="nic_number" name="nic_number" placeholder="e.g., 951234567V or 199512345678">
                </div>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit">Sign Up</button>
        </form>
        <div class="footer-text">
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>

    <script>
        // --- JAVASCRIPT TO TOGGLE FORM FIELDS ---
        const roleUserRadio = document.getElementById('role_user');
        const roleCollectorRadio = document.getElementById('role_collector');
        
        const userFields = document.getElementById('userFields');
        const collectorFields = document.getElementById('collectorFields');

        // Get the input elements to toggle the 'required' attribute
        const userInputUsername = document.getElementById('username');
        const userInputEmail = document.getElementById('email');
        const userInputAddress = document.getElementById('address');
        const collectorInputName = document.getElementById('name');
        const collectorInputNic = document.getElementById('nic_number');

        function toggleFormFields() {
            if (roleCollectorRadio.checked) {
                // Show collector fields, hide user fields
                userFields.classList.add('hidden');
                collectorFields.classList.remove('hidden');
                
                // Make collector fields required and user fields not
                collectorInputName.required = true;
                collectorInputNic.required = true;
                userInputUsername.required = false;
                userInputEmail.required = false;
                userInputAddress.required = false;

            } else { // User role is checked
                // Show user fields, hide collector fields
                userFields.classList.remove('hidden');
                collectorFields.classList.add('hidden');

                // Make user fields required and collector fields not
                userInputUsername.required = true;
                userInputEmail.required = true;
                userInputAddress.required = true;
                collectorInputName.required = false;
                collectorInputNic.required = false;
            }
        }

        // Add event listeners to the radio buttons
        roleUserRadio.addEventListener('change', toggleFormFields);
        roleCollectorRadio.addEventListener('change', toggleFormFields);

        // Run the function on page load to set the initial state
        document.addEventListener('DOMContentLoaded', toggleFormFields);
    </script>
</body>
</html>