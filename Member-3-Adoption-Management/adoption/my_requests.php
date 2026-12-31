
<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../Member-1-User-Management/login.php");
    exit;
}

$userId = (int)$_SESSION["user_id"];

$sql = "SELECT ar.request_id, ar.applicant_name, ar.applicant_email,
               ar.phone, ar.address, ar.reason, ar.request_status,
               ar.request_date, p.name AS pet_name, p.species,
               p.breed
        FROM adoption_requests ar
        INNER JOIN Pets p ON ar.pet_id = p.pet_id
        WHERE ar.user_id = ?
        ORDER BY ar.request_date DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Unable to load your requests.");
}

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();
$requests = [];

while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

$stmt->close();

function statusClass($status) {
    if ($status === "Approved") return "approved";
    if ($status === "Rejected") return "rejected";
    return "pending";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SafeHome | My Requests</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}

body{
    background:#eaf5ee;
    color:#234b38;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

nav{background:#176b4a;padding:18px 7%;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px}
.logo{color:white;font-size:25px;font-weight:bold;text-decoration:none}
nav ul{display:flex;list-style:none;gap:25px;flex-wrap:wrap}
nav ul a{color:white;text-decoration:none}
nav ul a:hover{color:#b9efd0}
.heading{text-align:center;padding:45px 20px 30px}
.heading h1{font-size:34px;color:#176b4a;margin-bottom:12px}
.heading p{color:#617568;line-height:1.6}
.container{width:90%;max-width:1100px;margin:15px auto 60px}
.request-card{background:white;border-radius:14px;padding:25px;margin-bottom:22px;box-shadow:0 5px 18px rgba(0,0,0,.06)}
.card-top{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:18px}
.card-top h2{color:#176b4a;font-size:22px}
.status{padding:8px 15px;border-radius:20px;font-size:13px;font-weight:bold}
.pending{background:#fff1ce;color:#916400}
.approved{background:#d9f2e2;color:#176b4a}
.rejected{background:#fbe1e1;color:#a33333}
.details{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px}
.detail{background:#f5faf6;padding:14px;border-radius:8px}
.detail strong{display:block;color:#176b4a;margin-bottom:7px;font-size:13px}
.detail span{color:#536b5d;line-height:1.5;overflow-wrap:anywhere}
.reason{margin-top:16px;background:#f5faf6;padding:15px;border-radius:8px;line-height:1.6;color:#536b5d}
.reason strong{color:#176b4a}
.date{color:#849087;font-size:13px;margin-top:15px}
.empty{background:white;text-align:center;padding:50px 25px;border-radius:15px;line-height:1.8;color:#617568}
.empty h2{color:#176b4a;margin-bottom:12px}
.btn{display:inline-block;background:#176b4a;color:white;text-decoration:none;padding:12px 22px;border-radius:8px;margin-top:18px;font-weight:bold}
.btn:hover{background:#104d35}

footer{
    background:#176b4a;
    color:white;
    text-align:center;
    padding:22px;
    margin-top:auto;
}

@media(max-width:600px){nav{flex-direction:column}nav ul{justify-content:center;gap:15px}.heading h1{font-size:28px}.request-card{padding:18px}}
</style>
</head>

<body>

<nav>
    <a href="adoption_home.php" class="logo">SafeHome 🐾</a>
    <ul>

    <li><a href="../../index.php">SafeHome Home</a></li>
    <li><a href="adoption_home.php">Home</a></li>
    <li><a href="available_pets.php">Available Pets</a></li>
        <li><a href="my_requests.php">My Requests</a></li>
    </ul>
</nav>

<section class="heading">
    <h1>My Adoption Requests</h1>
    <p>Track your adoption applications and check their latest status.</p>
</section>

<div class="container">

<?php if (count($requests) > 0): ?>

    <?php foreach ($requests as $request): ?>

        <div class="request-card">

            <div class="card-top">
                <h2>
                    <?php echo htmlspecialchars($request["pet_name"],ENT_QUOTES, "UTF-8"); ?>
                </h2>

                <span class="status <?php echo statusClass($request["request_status"]); ?>">
                    <?php echo htmlspecialchars($request["request_status"],ENT_QUOTES, "UTF-8"); ?>
                </span>
            </div>

            <div class="details">

                <div class="detail">
                    <strong>Request ID</strong>
                    <span>#<?php echo (int)$request["request_id"]; ?></span>
                </div>

                <div class="detail">
                    <strong>Pet</strong>
                    <span>
                        <?php echo htmlspecialchars($request["pet_name"],ENT_QUOTES, "UTF-8"); ?>
                        (<?php echo htmlspecialchars($request["species"],ENT_QUOTES, "UTF-8"); ?>)
                    </span>
                </div>

                <div class="detail">
                    <strong>Applicant Name</strong>
                    <span><?php echo htmlspecialchars($request["applicant_name"],ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <div class="detail">
                    <strong>Email</strong>
                    <span><?php echo htmlspecialchars($request["applicant_email"],ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <div class="detail">
                    <strong>Phone</strong>
                    <span><?php echo htmlspecialchars($request["phone"],ENT_QUOTES, "UTF-8"); ?></span>
                </div>

                <div class="detail">
                    <strong>Address</strong>
                    <span><?php echo htmlspecialchars($request["address"],ENT_QUOTES, "UTF-8"); ?></span>
                </div>

            </div>

            <div class="reason">
                <strong>Reason for Adoption:</strong><br>
                <?php echo nl2br(htmlspecialchars($request["reason"],ENT_QUOTES, "UTF-8")); ?>
            </div>

            <p class="date">
                Submitted:
                <?php echo htmlspecialchars($request["request_date"],ENT_QUOTES, "UTF-8"); ?>
            </p>

            <a href="adoption_details.php?request_id=<?php echo (int)$request["request_id"]; ?>"
   class="btn">
    View Details
</a>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="empty">
        <h2>You Have No Adoption Requests Yet</h2>

        <p>
            You have not submitted an adoption application.
            Explore our available pets and find your new friend!
        </p>

        <a href="available_pets.php" class="btn">
            Explore Available Pets
        </a>
    </div>

<?php endif; ?>

</div>

<footer>
    <p>© 2026 SafeHome Pet Adoption System. All Rights Reserved.</p>
</footer>

</body>
</html>

