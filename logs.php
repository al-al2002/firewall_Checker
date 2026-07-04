<?php
include 'config.php';
include 'header.php';

$logs = mysqli_query($conn, "SELECT port_number, service_name, decision, checked_at FROM firewall_logs ORDER BY checked_at DESC LIMIT 50");
?>

<div class="table-wrap">
    <h2>🕘 Recent Firewall Checks</h2>
    <p class="lead">The 50 most recent port checks performed using this tool.</p>

    <table class="data-table">
        <thead>
            <tr>
                <th>Port</th>
                <th>Service</th>
                <th>Decision</th>
                <th>Checked At</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($logs) === 0): ?>
                <tr><td colspan="4">No checks have been performed yet.</td></tr>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($logs)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['port_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                        <td>
                            <span class="tag <?php echo $row['decision'] === 'ALLOW' ? 'tag-allow' : 'tag-block'; ?>">
                                <?php echo $row['decision']; ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($row['checked_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
mysqli_close($conn);
include 'footer.php';
?>
