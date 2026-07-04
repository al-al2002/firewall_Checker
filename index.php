<?php include 'header.php'; ?>

<section class="hero">
    <div class="hero-icon">🛡️</div>
    <h1> My Company Firewall Rule Checker</h1>
    <p>
        A firewall protects ABC Company's network by monitoring incoming and outgoing traffic
        and allowing only the specific ports required for business operations, while blocking
        every other port to reduce the risk of unauthorized access, malware, and cyberattacks.
        Use this tool to quickly verify whether a given port is <strong>ALLOWED</strong> or
        <strong>BLOCKED</strong> by the company firewall.
    </p>
    <a href="checker.php" class="btn">🔍 Check Firewall Rule</a>
</section>

<div class="feature-grid">
    <div class="feature-card">
        <div class="icon">🔐</div>
        <h3>Why a Firewall?</h3>
        <p>It acts as a barrier between trusted internal networks and untrusted external networks, filtering traffic based on defined rules.</p>
    </div>
    <div class="feature-card">
        <div class="icon">⚙️</div>
        <h3>Rule-Based Filtering</h3>
        <p>Only pre-approved ports (e.g. HTTP 80, HTTPS 443, SSH 22) are allowed. Everything else is blocked by default.</p>
    </div>
    <div class="feature-card">
        <div class="icon">📊</div>
        <h3>Instant Results</h3>
        <p>Enter any port number and instantly see the associated service and the firewall's ALLOW / BLOCK decision.</p>
    </div>
</div>

<?php include 'footer.php'; ?>
