<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f7f7f7;
        }
        .container {
            max-width: 400px;
            width: 100%;
            padding: 40px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .container h2 {
           margin-bottom: 30px;
           font-size: 1.8em;
           text-align: center;
           font-family: 'Georgia', serif; /* Change the font style */
           font-weight: bold;
           color: #333;
        }

        .form-group {
            position: relative;
            margin-bottom: 20px;
        }
        .form-group input {
            width: 100%;
            padding: 10px 0;
            border: none;
            border-bottom: 1px solid #ccc;
            background-color: transparent;
            font-size: 16px;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-group input:focus {
            border-bottom: 1px solid #1a237e;
        }
        .form-group label {
            position: absolute;
            top: 10px;
            left: 0;
            font-size: 16px;
            color: #aaa;
            pointer-events: none;
            transition: all 0.2s;
        }
        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label {
            top: -20px;
            font-size: 12px;
            color: #1a237e;
        }
        button {
            width: 30%;
            padding: 10px;
            background-color: #1a237e;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        button:hover {
            background-color: #1a237e;
        }
        @media (max-width: 500px) {
            .container {
                padding: 15px;
            }
            .form-group input,
            .form-group label {
                font-size: 14px;
            }
            button {
                padding: 8px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php' ?>
    <div class="container">
        <form action="php/changepassback1.php" method="post">
            <h2>Change Password</h2>
            <div class="form-group">
                <input type="password" id="current-password" name="current-password" required placeholder=" ">
                <label for="current-password">Current Password</label>
            </div>
            <div class="form-group">
                <input type="password" id="new-password" name="new-password" required placeholder=" ">
                <label for="new-password">New Password</label>
            </div>
            <div class="form-group">
                <input type="password" id="confirm-password" name="confirm-password" required placeholder=" ">
                <label for="confirm-password">Confirm Password</label>
            </div>
            <button type="submit">Change</button>
        </form>
    </div>
</body>
</html>