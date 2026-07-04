<?php
include 'config.php';
include 'header.php';

$rules = mysqli_query($conn, "SELECT port_number, service_name, action FROM firewall_rules ORDER BY port_number ASC");
?>

<div class="table-wrap">
    <h2>📋 Predefined Firewall Rules</h2>
    <p class="lead">These are the ports currently permitted by the ABC Company firewall. Any port not listed here is automatically blocked.</p>

    <table class="data-table">
        <thead>
            <tr>
                <th>Port</th>
                <th>Service</th>
                <th>Decision</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($rules)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['port_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                    <td>
                        <span class="tag <?php echo $row['action'] === 'ALLOW' ? 'tag-allow' : 'tag-block'; ?>">
                            <?php echo $row['action']; ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
            <tr>
                <td>Others</td>
                <td>Unknown</td>
                <td><span class="tag tag-block">BLOCK</span></td>
            </tr>
        </tbody>
    </table>
</div>

<?php
mysqli_close($conn);
include 'footer.php';
?>
