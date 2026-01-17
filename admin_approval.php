<?php
// Include database connection and enforce admin login check
include 'db.php'; 

// --- SECURITY CHECK (CRITICAL!) ---
// You must include logic here to ensure only an admin can access this page.
// Example: if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) { header('Location: login.php'); exit; }


// Handle Approval/Rejection Action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'])) {
    $userId = $_POST['user_id'];
    $action = $_POST['action']; // 'approve' or 'reject'

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE users SET is_approved = 1 WHERE id = ?");
        $stmt->bind_param("i", $userId);
        if ($stmt->execute()) {
            $message = "User ID $userId approved successfully.";
            // Optionally, add logic here to send an email notification to the user
        }
    } elseif ($action === 'reject') {
        // You might delete the user or set a 'rejected' status
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?"); // Deleting for simplicity
        $stmt->bind_param("i", $userId);
        if ($stmt->execute()) {
            $message = "User ID $userId rejected and deleted.";
        }
    }
}

// Fetch Pending Users
$pendingUsers = [];
$result = $conn->query("SELECT id, name, email, birthday, address, created_at FROM users WHERE is_approved = 0 ORDER BY created_at ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $pendingUsers[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin: Pending Approvals</title>
    <style>
        body { font-family: sans-serif; background-color: #1f1f1f; color: white; padding: 20px; }
        h2 { color: orange; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background-color: #333; }
        th, td { border: 1px solid #444; padding: 10px; text-align: left; }
        th { background-color: #555; color: orange; }
        .action-form button { padding: 5px 10px; margin-right: 5px; cursor: pointer; border: none; border-radius: 4px; font-weight: bold;}
        .approve { background-color: #4CAF50; color: white; }
        .reject { background-color: #f44336; color: white; }
    </style>
</head>
<body>
    <h2>Admin Pending Approvals (<?= count($pendingUsers) ?>)</h2>
    
    <?php if (isset($message)): ?>
        <p style="color: lightgreen;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if (empty($pendingUsers)): ?>
        <p>No new accounts are pending approval.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Date Registered</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingUsers as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['created_at'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($user['address']) ?></td>
                    <td>
                        <form method="POST" class="action-form" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="approve">Approve</button>
                        </form>
                        <form method="POST" class="action-form" style="display:inline;" onsubmit="return confirm('Are you sure you want to reject and delete this user?');">
                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="reject">Reject</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>