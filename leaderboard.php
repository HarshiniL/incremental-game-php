<?php
/*
 * Author: Harshini Lakshman
 * Date: April 1st 2026
 * Description: This is the PHP file for the leaderboard for Cake Clicker. 
 * It displays user statistics and the top 5 players for the game. It fetches the top scores and user stats.
 */
session_start();
require("connect.php");

$score = filter_input(INPUT_POST, "score", FILTER_VALIDATE_INT);
if ($score === null || $score === false) {
    $score = 0;
}

// make sure logged in
if(!isset($_SESSION["email"])) {
    die("Error: Missing/invalid email.");
}
$email = $_SESSION["email"];

// put score into results table
try {
    $stmt = $dbh->prepare("INSERT INTO results (email, score, date_played, time_played) VALUES (?, ?, CURDATE(), CURTIME())");
    $stmt->execute([$email, $score]);
} catch (Exception $e) {
    die("Error saving score: " . $e->getMessage());
}

// fetch top 5 scores
try {
    $stmt = $dbh->prepare("
        SELECT 
            email, 
            MAX(score) as best_score,
            (SELECT date_played FROM results r WHERE r.email = results.email ORDER BY score DESC LIMIT 1) as date_played
        FROM results 
        GROUP BY email 
        ORDER BY best_score DESC 
        LIMIT 5");
    $stmt->execute();
    $topScores = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Error fetching leaderboard: " . $e->getMessage());
}

// get user stats
$stmt = $dbh->prepare("
    SELECT 
        COUNT(*) as games_played, 
        AVG(score) as avg_score,
        SUM(score) as lifetime_score,
        MAX(score) as best_personal,
        (SELECT date_played FROM results WHERE email = ? ORDER BY score DESC LIMIT 1) as best_score_date
    FROM results WHERE email = ?");
$stmt->execute([$email, $email]);
$userStats = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Leaderboard</title>
    <link rel="stylesheet" href="./css/cake.css">
    <meta name="viewport" content="width=device-width">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet">
</head>

<body>
    <div id="container">
        <div id="leaderboardArea">
            <h1>🏆 Leaderboard</h1>
            <h2>Your Stats</h2>
            <div class="leaderboardTable">
                <table>
                    <tr>
                        <th>Stat</th>
                        <th>Value</th>
                    </tr>
                    <tr>
                        <td>Score This Game</td>
                        <td><?php echo $score; ?></td>
                    </tr>
                    <tr>
                        <td>Lifetime Cakes Baked</td>
                        <td><?php echo number_format($userStats["lifetime_score"] ?? 0); ?></td>
                    </tr>
                    <tr>
                        <td>Best Score</td>
                        <td><?php echo number_format($userStats["best_personal"] ?? 0); ?> on <?php echo htmlspecialchars($userStats["best_score_date"] ?? "N/A"); ?></td>
                    </tr>
                    <tr>
                        <td>Average Score</td>
                        <td><?php echo $userStats["avg_score"] !== null ? round($userStats["avg_score"], 2): 0; ?></td>
                    </tr>
                </table>
            </div>
            
            <h2>Top 5 Players</h2>
            <div class="leaderboardTable">
                <table>
                    <tr>
                        <th>Rank</th>
                        <th>Email</th>
                        <th>Score</th>
                        <th>Date</th>
                    </tr>

                    <?php foreach ($topScores as $i => $row): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($row["email"]); ?></td>
                            <td><?php echo number_format(htmlspecialchars($row["best_score"])); ?></td>
                            <td><?php echo htmlspecialchars($row["date_played"]); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            
            <form action="play.php" method="get">
                <button type="submit">Play Again</button>
            </form>
        </div>
    </div>

</body>

</html>