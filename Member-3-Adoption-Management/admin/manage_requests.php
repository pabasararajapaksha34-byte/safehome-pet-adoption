
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    http_response_code(403);
    die("Access denied. Admin access only.");
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$sql = "SELECT ar.request_id, ar.applicant_name,
               ar.applicant_email, ar.phone,
               ar.request_status, ar.request_date,
               p.name AS pet_name
        FROM adoption_requests ar
        INNER JOIN Pets p ON ar.pet_id = p.pet_id
        ORDER BY ar.request_date DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Unable to load adoption requests.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Adoption Requests</title>

    <p>
    <a href="../../Member-1-User-Management/admin-dashboard.php">
        Admin Dashboard
    </a>
    |
    <a href="../../index.php">
        SafeHome Home
    </a>
</p>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f4;
            padding: 25px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #14532d;
        }

        .table-wrapper {
    width: 100%;
    overflow-x: auto;
}

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 11px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #166534;
            color: white;
        }

        a {
            color: #166534;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Manage Adoption Requests</h2>

    <?php if ($result->num_rows > 0): ?>

    <div class="table-wrapper">
    <table>
        <tr>
            <th>ID</th>
            <th>Applicant</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Pet</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>

        <tr>
            <td><?php echo (int)$row["request_id"]; ?></td>

            <td>
                <?php echo htmlspecialchars($row["applicant_name"], ENT_QUOTES, "UTF-8"); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["applicant_email"], ENT_QUOTES, "UTF-8"); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["phone"], ENT_QUOTES, "UTF-8"); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["pet_name"], ENT_QUOTES, "UTF-8"); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["request_status"], ENT_QUOTES, "UTF-8"); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["request_date"], ENT_QUOTES, "UTF-8"); ?>
            </td>

            <td>
                <form method="POST" action="update_adoption.php">

    <input type="hidden" name="request_id"
           value="<?php echo (int)$row["request_id"]; ?>">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">

    <button type="submit" name="status" value="Approved">
        Approve
    </button>

    <button type="submit" name="status" value="Rejected">
        Reject
    </button>

</form>
            </td>
        </tr>

        <?php endwhile; ?>

    </table>
    </div>

    <?php else: ?>

        <p>No adoption requests found.</p>

    <?php endif; ?>

</div>

</body>
</html>

