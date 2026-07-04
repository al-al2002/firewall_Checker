<?php
include 'config.php';

// ---- 1. Validate input ----
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['port_number']) || $_POST['port_number'] === '') {
    header('Location: checker.php');
    exit;
}

$portInput = $_POST['port_number'];

if (!ctype_digit(strval($portInput)) || (int)$portInput < 0 || (int)$portInput > 65535) {
    header('Location: checker.php?error=1');
    exit;
}

$portNumber = (int)$portInput;

// ---- 2. Compare against predefined firewall rules (from database) ----
$serviceName = 'Unknown';
$decision = 'BLOCK';

$stmt = mysqli_prepare($conn, "SELECT service_name, action FROM firewall_rules WHERE port_number = ?");
mysqli_stmt_bind_param($stmt, "i", $portNumber);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $serviceName = $row['service_name'];
    $decision = $row['action']; // ALLOW or BLOCK
}
mysqli_stmt_close($stmt);

// ---- 3. Log the check into firewall_logs ----
$logStmt = mysqli_prepare(
    $conn,
    "INSERT INTO firewall_logs (port_number, service_name, decision, checked_at) VALUES (?, ?, ?, NOW())"
);
mysqli_stmt_bind_param($logStmt, "iss", $portNumber, $serviceName, $decision);
mysqli_stmt_execute($logStmt);
mysqli_stmt_close($logStmt);

mysqli_close($conn);

// ---- 4. Prepare display values ----
$isAllow = ($decision === 'ALLOW');
$bannerClass = $isAllow ? 'allow' : 'block';
$badgeClass = $isAllow ? 'decision-allow' : 'decision-block';
$decisionIcon = $isAllow ? '✅' : '❌';

include 'header.php';
?>

<div class="card">
    <div class="result-banner <?php echo $bannerClass; ?>">
        <?php echo $isAllow ? '🟢 Access ALLOWED' : '🔴 Access BLOCKED'; ?>
    </div>

    <h2>Firewall Check Result</h2>
    <p class="lead">Here is the result of the firewall rule check for the port you submitted.</p>

    <table class="result-table">
        <tr>
            <th>Port Number</th>
            <td><?php echo htmlspecialchars($portNumber); ?></td>
        </tr>
        <tr>
            <th>Service</th>
            <td><?php echo htmlspecialchars($serviceName); ?></td>
        </tr>
        <tr>
            <th>Decision</th>
            <td>
                <span class="decision-badge <?php echo $badgeClass; ?>">
                    <?php echo $decisionIcon . ' ' . $decision; ?>
                </span>
            </td>
        </tr>
    </table>

    <div class="card-actions">
        <a href="checker.php" class="btn">🔄 Check Another Port</a>
        <a href="index.php" class="btn btn-secondary">🏠 Back to Home</a>
    </div>
</div>

<?php include 'footer.php'; ?>
