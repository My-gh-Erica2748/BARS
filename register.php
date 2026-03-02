<?php
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect and sanitize form data
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $account    = $_POST['account'] ?? '';
    $profile    = $_FILES['profile'] ?? null;
    $nationalID = trim($_POST['nationalID'] ?? '');

    // Basic validation
    if (!$name || !$email || !$password || !$account || !$profile || !$nationalID) {
        $error = "All fields are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    }

    // File validation for profile image
    $allowedImages = ['image/jpeg','image/png'];
    if (!$error && ($profile['error'] || !in_array($profile['type'],$allowedImages))) {
        $error = "Invalid profile image (JPG/PNG only).";
    }

    // If valid, save profile and set session
    if (!$error) {
        $profilePath = "profiles/" . time().'_'.$profile['name'];
        move_uploaded_file($profile['tmp_name'],$profilePath);

        $accountNumber = "AC" . rand(10000000,99999999);
        $startingBalance = 0.00;

        $_SESSION = [
            'name'          => $name,
            'email'         => $email,
            'password'      => $password, // for demo only
            'account'       => $account,
            'profile'       => $profilePath,
            'accountNumber' => $accountNumber,
            'balance'       => $startingBalance,
            'nationalID'    => $nationalID,
            'just_registered' => true
        ];

        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>G5 Account Registeration</title>
<style>
:root{
    --bg:#f5f7fa;
    --card-bg:#fff;
    --primary:#005a9c;
    --primary-hover:#004676;
    --border:#ccc;
    --radius:10px;
    --shadow:0 8px 24px rgba(0,0,0,0.1);
}
body{
    margin:0;
    font-family:'Roboto',sans-serif;
    background:var(--bg);
    display:flex;
    justify-content:center;
    padding:40px 20px;
}
.container{
    max-width:480px;
    width:100%;
    background:var(--card-bg);
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    padding:2rem;
    display:flex;
    flex-direction:column;
    align-items:center;
}
h2{
    color:var(--primary);
    text-align:center;
    margin-bottom:1.5rem;
}
form{
    width:100%;
    display:flex;
    flex-direction:column;
    gap:1rem;
}
label{
    display:flex;
    align-items:center;
    gap:0.5rem;
    font-weight:500;
}
input, select{
    width:100%;
    padding:.75rem;
    border-radius:var(--radius);
    border:1px solid var(--border);
    font-size:1rem;
}
input:focus, select:focus{
    border-color:var(--primary);
    outline:none;
}
button{
    padding:.75rem;
    border:none;
    border-radius:var(--radius);
    font-weight:600;
    cursor:pointer;
    background:var(--primary);
    color:#fff;
    transition:0.2s;
}
button:hover{
    background:var(--primary-hover);
}
.error{
    color:#dc3545;
    margin-bottom:1rem;
    font-weight:500;
    text-align:center;
}
.icon{
    color:var(--primary);
}
</style>
</head>
<body>
<div class="container">
    <h1>...G5 VIRTUAL BANK...</h1>
<h2>Account Registration</h2>

<?php if($error): ?>
<div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form action="" method="post" enctype="multipart/form-data">

<label><span class="icon">👤</span> Full Name</label>
<input type="text" name="name" required>

<label><span class="icon">📧</span> Email Address</label>
<input type="email" name="email" required>

<label><span class="icon">🔒</span> Password</label>
<input type="password" name="password" required>

<label><span class="icon">🏦</span> Account Type</label>
<select name="account" required>
    <option value="savings">Savings</option>
    <option value="current">Current</option>
</select>

<label><span class="icon">🖼️</span> Profile Picture</label>
<input type="file" name="profile" accept="image/*" required>

<label><span class="icon">🆔</span> National ID Number</label>
<input type="text" name="nationalID" placeholder="Enter your National ID" required>

<button type="submit">Register</button>
</form>
</div>
</body>
</html>