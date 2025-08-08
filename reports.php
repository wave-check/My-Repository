<?php
include 'db_connect.php'; // Connect to the database
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submitted Reports</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        img, video {
            max-width: 150px;
            height: auto;
        }
    </style>
</head>
<body>

    <h2>Submitted Reports</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Project Stage</th>
            <th>Issue</th>
            <th>Media</th>
        </tr>

        <?php
        $sql = "SELECT * FROM reports ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["mobile"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["project_stage"]) . "</td>";
                echo "<td>" . nl2br(htmlspecialchars($row["issue"])) . "</td>";

                echo "<td>";
                if (!empty($row["media_path"])) {
                    $ext = strtolower(pathinfo($row["media_path"], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                        echo "<img src='" . htmlspecialchars($row["media_path"]) . "' alt='Uploaded Image'>";
                    } elseif (in_array($ext, ['mp4', 'mov'])) {
                        echo "<video controls><source src='" . htmlspecialchars($row["media_path"]) . "' type='video/$ext'>Your browser does not support video.</video>";
                    } else {
                        echo "Unsupported media";
                    }
                } else {
                    echo "No media";
                }
                echo "</td>";

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No reports found.</td></tr>";
        }

        $conn->close();
        ?>

    </table>

</body>
</html>
