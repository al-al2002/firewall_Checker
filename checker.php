<?php include 'header.php'; ?>

<div class="card">
    <h2>🔍 Firewall Rule Checker</h2>
    <p class="lead">Enter a port number below to check whether it is allowed or blocked by the ABC Company firewall.</p>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-msg">⚠️ Please enter a valid port number between 0 and 65535.</div>
    <?php endif; ?>

    <form action="result.php" method="POST">
        <div class="form-group">
            <label for="port_number">Port Number</label>
            <input type="number" id="port_number" name="port_number" min="0" max="65535" placeholder="e.g. 80" required>
            <div class="form-hint">Valid port range: 0 - 65535</div>
        </div>
        <button type="submit" class="btn">Check Firewall Rule</button>
    </form>
</div>

<?php include 'footer.php'; ?>
