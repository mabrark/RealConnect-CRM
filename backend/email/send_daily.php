<?php
require_once("../config/database.php");

function sendEmail($to, $subject, $message) {
    $headers = "From: no-reply@realconnectcrm.com\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    return mail($to, $subject, $message, $headers);
}

// Get all saved searches
$searches = $db->query("SELECT * FROM saved_searches")->fetchAll(PDO::FETCH_ASSOC);

foreach ($searches as $search) {
    $query = "SELECT * FROM listings WHERE 1=1";
    $params = [];

    if ($search['property_type']) {
        $query .= " AND type=?";
        $params[] = $search['property_type'];
    }
    if ($search['min_price']) {
        $query .= " AND price >= ?";
        $params[] = $search['min_price'];
    }
    if ($search['max_price']) {
        $query .= " AND price <= ?";
        $params[] = $search['max_price'];
    }
    if ($search['location']) {
        $query .= " AND location LIKE ?";
        $params[] = "%".$search['location']."%";
    }

    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $listings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($listings) {
        $userStmt = $db->prepare("SELECT email FROM users WHERE id=?");
        $userStmt->execute([$search['user_id']]);
        $user = $userStmt->fetch(PDO::FETCH_ASSOC);

        $emailContent = "<h2>New Listings for You</h2><ul>";
        foreach ($listings as $listing) {
            $emailContent .= "<li>{$listing['title']} - \${$listing['price']} in {$listing['location']}</li>";
        }
        $emailContent .= "</ul>";

        sendEmail($user['email'], "Daily Property Updates", $emailContent);
    }
}
?>
