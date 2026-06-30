<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bina Jaya motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" href="image/bjm logo.png">
    <title>Akses Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            position: relative;
        }
        .logo-container {
            position: absolute;
            top: -20px;
            left: 20px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .logo-container img {
            width: 170px;
            height: 170px;
            margin-bottom: 9px;
        }
        
        .container {
            display: flex;
            flex-direction: row;
            max-width: 900px;
            width: 100%;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            margin-top: 70px;
        }
        .left-section {
            background: linear-gradient(135deg, red, #44c7f4);
            color: white;
            padding: 40px;
            width: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .right-section {
            padding: 40px;
            width: 50%;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 14px;
            color: #555;
            margin-bottom: 5px;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn {
            width: 100%;
            padding: 10px;
            background-color: #B8001F;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #153787;
        }
        .error-message {
            color: red;
            font-size: 14px;
            margin-top: 10px;
            text-align: center;
            display: none;
        }
        footer { 
            margin-top: 20px; 
            text-align: center; 
            font-size: 12px; 
            color: #666; 
        }
    </style>
</head>
<body>
    <!-- Logo dan Tombol Back -->
    <div class="logo-container">
        <img src="image/bjm logo.png" alt="Logo">
    </div>

    <!-- Login Container -->
    <div class="container">
        <div class="left-section">
            <h1>Hello ADMIN!</h1>
            <p>WELCOME BACK!</p>
            <p>Enter your ID and Password to continue</p>
        </div>
        <div class="right-section">
            <h2>Only Admin Can Access</h2>
            <form id="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" placeholder="Enter User Name Here" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="Enter Password" required>
                </div>
                <button type="button" id="login-button" class="btn">Login</button>
                <p class="error-message" id="error-message">Invalid username or password!</p>

                <!-- Footer in the form -->
                <footer>
                    &copy; 2024 Your Company. All rights reserved.
                </footer>
            </form>
        </div>
    </div>

    <script>
        // Daftar username dan password yang valid
        const validCredentials = [
            { username: "admin1", password: "1" },
            { username: "admin2", password: "2" },
            { username: "admin3", password: "3" }
        ];

        document.getElementById('login-button').addEventListener('click', function () {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const errorMessage = document.getElementById('error-message');

            // Cek apakah username dan password cocok
            const isValid = validCredentials.some(cred => cred.username === username && cred.password === password);

            if (isValid) {
                window.location.href = 'dasboard_regis.php'; // Redirect jika login berhasil
            } else {
                errorMessage.style.display = "block"; // Tampilkan pesan error
            }
        });
    </script>
</body>
</html>