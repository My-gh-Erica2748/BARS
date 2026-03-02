<?php
session_start();

// Redirect if not logged in
if (empty($_SESSION['email'])) {
    header("Location: register.php");
    exit();
}

// Initialize balance if not set
if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 0.00;
}

// Handle Deposit / Withdraw actions
$transactionMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount'] ?? 0);

    if ($_POST['action'] === 'deposit' && $amount > 0) {
        $_SESSION['balance'] += $amount;
        $transactionMsg = "Deposited $".$amount." successfully!";
    } elseif ($_POST['action'] === 'withdraw') {
        if ($amount <= 0) {
            $transactionMsg = "Enter a valid amount to withdraw.";
        } elseif ($amount > $_SESSION['balance']) {
            $transactionMsg = "Insufficient funds!";
        } else {
            $_SESSION['balance'] -= $amount;
            $transactionMsg = "Withdrew $".$amount." successfully!";
        }
    }
}

// Collect user data
$name = htmlspecialchars($_SESSION['name']);
$email = htmlspecialchars($_SESSION['email']);
$account = htmlspecialchars($_SESSION['account']);
$profile = htmlspecialchars($_SESSION['profile']);
$accountNumber = htmlspecialchars($_SESSION['accountNumber']);
$balance = number_format($_SESSION['balance'], 2);
$nationalID = htmlspecialchars($_SESSION['nationalID'] ?? '');

// Show one-time registration success
$showSuccess = $_SESSION['just_registered'] ?? false;
unset($_SESSION['just_registered']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bank Dashboard</title>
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
.card{
    max-width:400px;
    width:100%;
    background:var(--card-bg);
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    padding:2rem;
    display:flex;
    flex-direction:column;
    align-items:center;
}
h3{
    color:var(--primary);
    margin-bottom:1rem;
    text-align:center;
}
.profile-pic{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:1rem;
}
.info-block{
    width:100%;
    background:#f0f4f8;
    padding:1rem;
    border-radius:var(--radius);
    margin-bottom:1rem;
    display:flex;
    flex-direction:column;
    gap:0.5rem;
}
.info-block p{
    margin:0;
    font-weight:500;
    display:flex;
    align-items:center;
    gap:0.5rem;
}
.info-block p span.icon{
    color:var(--primary);
}
form{
    width:100%;
    display:flex;
    flex-direction:column;
    gap:0.75rem;
    margin-bottom:1rem;
}
input[type=number]{
    padding:.5rem;
    border-radius:var(--radius);
    border:1px solid var(--border);
    font-size:1rem;
    width:100%;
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
.transaction-msg{
    width:100%;
    background:#e0e7ff;
    color:#111;
    padding:.75rem;
    border-radius:var(--radius);
    margin-bottom:1rem;
    text-align:center;
}
.logout-btn{
    width:100%;
    padding:.75rem;
    text-align:center;
    border-radius:var(--radius);
    font-weight:600;
    text-decoration:none;
    background:#777;
    color:#fff;
    transition:0.2s;
}
.logout-btn:hover{
    background:#555;
}
.success-msg{
    width:100%;
    background:#cce0ff;
    color:#111;
    padding:.75rem;
    border-radius:var(--radius);
    margin-bottom:1rem;
    text-align:center;
}
</style>
</head>
<body>
<div class="card">

<?php if($showSuccess): ?>
<div class="success-msg">
    <strong>🎉 Account Created Successfully!, Welcome to G5 VIRTUAL BANK</strong>
</div>
<?php endif; ?>

<?php if($transactionMsg): ?>
<div class="transaction-msg"><?= $transactionMsg ?></div>
<?php endif; ?>

<h3>Bank Dashboard</h3>
<img class="profile-pic" src="<?= $profile ?>" alt="Profile Picture">

<div class="info-block">
<p><span class="icon">👤</span> <strong>Name:</strong> <?= $name ?></p>
<p><span class="icon">📧</span> <strong>Email:</strong> <?= $email ?></p>
<p><span class="icon">🏦</span> <strong>Account Type:</strong> <?= ucfirst($account) ?></p>
<p><span class="icon">💳</span> <strong>Account Number:</strong> <?= $accountNumber ?></p>
<p><span class="icon">🆔</span> <strong>National ID:</strong> <?= $nationalID ?></p>
<p><span class="icon">💰</span> <strong>Balance:</strong> $<span id="balance"><?= $balance ?></span></p>
</div>

<form method="post">
<input type="number" name="amount" step="0.01" placeholder="Enter amount" required>
<button type="submit" name="action" value="deposit">Deposit</button>
<button type="submit" name="action" value="withdraw">Withdraw</button>
</form>

<a class="logout-btn" href="logout.php">Logout</a>
</div>
</body>
</html>