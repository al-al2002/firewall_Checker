<?php $current = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Company | Firewall Rule Checker</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand">
            <span class="brand-icon">🛡️</span>
            <div>
                <div class="brand-title">My Company</div>
                <div class="brand-subtitle">Firewall Rule Checker</div>
            </div>
        </div>
        <nav class="navbar">
            <a href="index.php" class="<?php echo $current === 'index.php' ? 'active' : ''; ?>">Home</a>
            <a href="checker.php" class="<?php echo $current === 'checker.php' ? 'active' : ''; ?>">Check Firewall Rule</a>
            <a href="rules.php" class="<?php echo $current === 'rules.php' ? 'active' : ''; ?>">Rule Table</a>
            <a href="logs.php" class="<?php echo $current === 'logs.php' ? 'active' : ''; ?>">Check History</a>
        </nav>
    </div>
</header>

<main class="container main-content">
