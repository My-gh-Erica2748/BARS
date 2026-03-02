<?php
   session_start();
   session_unset();
   session_destroy();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="refresh" content="3;url=login.php">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logged Out</title>

<style>
:root{
    --bg:#f5f7fa;
    --card-bg:#fff;
    --primary:#005a9c;
    --primary-hover:#004676;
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
    background:var(--card-bg);
    padding:2rem;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    text-align:center;
    max-width:350px;
}
h2{
    color:var(--primary);
    margin-bottom:1rem;
}
a{
    color:var(--primary);
    text-decoration:none;
    font-weight:600;
}
a:hover{
    color:var(--primary-hover);
}
</style>
</head>
<body>
<div class="container">
<h2>Logged Out</h2>
<p>You have been logged out. Redirecting to <a href="login.php">Login</a> in 5 seconds…</p>
</div>
</body>
</html>