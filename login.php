<?php
session_start();
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ??'');
    $password = $_POST['password'] ??'';


// Basic login check (for demo only, real app should use hashed passwords and database)
    if (!empty($_SESSION['email']) && $email === $_SESSION['email'] && $password === $_SESSION['password']) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
    
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bank Login</title>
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
    align-items:center;
    height:100vh;
}
.container{
    width:350px;
    background:var(--card-bg);
    padding:2rem;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    display:flex;
    flex-direction:column;
    align-items:center;
}
h2{
    color:var(--primary);
    margin-bottom:1.5rem;
    text-align:center;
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
input{
    width:100%;
    padding:.75rem;
    border-radius:var(--radius);
    border:1px solid var(--border);
    font-size:1rem;
}
input:focus{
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
    <h1>G5 VIRTUAL BANK</h1>
<h2>Bank Login</h2>

<?php if(isset($error)): ?>
<div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">
<label><span class="icon">📧</span> Email</label>
<input type="email" name="email" placeholder="Enter your Email">

<label><span class="icon">🔒</span> Password</label>
<input type="password" name="password" placeholder="Enter your Password" required>

<button type="submit">Login</button>
</form>
</div>
</body>
</html>