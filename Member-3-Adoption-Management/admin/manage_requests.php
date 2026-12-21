
<?php
session_start();

require_once __DIR__ . "/../../config/database.php";

// Admin access check
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    http_response_code(403);
    die("Access denied. Admin only.");
}

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Get all adoption requests
$sql = "SELECT ar.request_id, ar.applicant_name,
               ar.applicant_email, ar.phone,
               ar.request_status, ar.request_date,
               p.name AS pet_name, p.species
        FROM adoption_requests ar
        INNER JOIN Pets p ON ar.pet_id = p.pet_id
        ORDER BY ar.request_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Adoption Requests</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f2f7f3;
            color: #263b2e;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h1 {
            text-align: center;
            color: #176b45;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #176b45;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f7f3;
        }

        a {
            color: #176b45;
            font-weight: bold;
        }

        .status {
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Manage Adoption Requests</h1>

    <p>View and manage all pet adoption applications.</p>

    <div class="table-wrapper">

        <table>
            <tr>
                <th>Request ID</th>
                <th>Applicant</th>
                <th>Email</th>
                <th>Pet</th>
                <th>Species</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo (int)$row["request_id"]; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row["applicant_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["applicant_email"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["pet_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["species"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["request_date"]); ?>
                        </td>

                        <td class="status">
                            <?php echo htmlspecialchars($row["request_status"]); ?>
                        </td>

                        <td>
                            <a href="update_adoption.php?id=<?php
                                echo (int)$row["request_id"];
                            ?>">
                                Manage
                            </a>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">No adoption requests found.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>
