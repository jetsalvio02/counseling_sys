<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

try {
    // Get monthly referral counts for the current year
    $currentYear = date('Y');
    $query = "SELECT 
                MONTH(date_submitted) as month, 
                COUNT(*) as count 
              FROM referrals 
              WHERE YEAR(date_submitted) = :year
              GROUP BY MONTH(date_submitted)
              ORDER BY month";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":year", $currentYear);
    $stmt->execute();
    $referralsByMonth = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get total referrals count
    $queryTotal = "SELECT COUNT(*) as total FROM referrals";
    $stmtTotal = $conn->prepare($queryTotal);
    $stmtTotal->execute();
    $totalReferrals = $stmtTotal->fetch(PDO::FETCH_ASSOC);

    // Get approved referrals count
    $queryApproved = "SELECT COUNT(*) as total FROM referrals WHERE status = 1";
    $stmtApproved = $conn->prepare($queryApproved);
    $stmtApproved->execute();
    $approvedReferrals = $stmtApproved->fetch(PDO::FETCH_ASSOC);

    // Get pending referrals count
    $queryPending = "SELECT COUNT(*) as total FROM referrals WHERE status = 0";
    $stmtPending = $conn->prepare($queryPending);
    $stmtPending->execute();
    $pendingReferrals = $stmtPending->fetch(PDO::FETCH_ASSOC);

    // Get sessions count
    $querySessions = "SELECT COUNT(*) as total FROM sessions_summaries";
    $stmtSessions = $conn->prepare($querySessions);
    $stmtSessions->execute();
    $sessionsCount = $stmtSessions->fetch(PDO::FETCH_ASSOC);

    // Get monthly sessions for current year
    $querySessionsByMonth = "SELECT 
                                MONTH(session_date) as month, 
                                COUNT(*) as count 
                             FROM sessions_summaries 
                             WHERE YEAR(session_date) = :year
                             GROUP BY MONTH(session_date)
                             ORDER BY month";
    $stmtSessionsByMonth = $conn->prepare($querySessionsByMonth);
    $stmtSessionsByMonth->bindParam(":year", $currentYear);
    $stmtSessionsByMonth->execute();
    $sessionsByMonth = $stmtSessionsByMonth->fetchAll(PDO::FETCH_ASSOC);

    // Format monthly data with all 12 months
    $monthlyData = [];
    $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    for ($i = 1; $i <= 12; $i++) {
        $refCount = 0;
        foreach ($referralsByMonth as $ref) {
            if ($ref['month'] == $i) {
                $refCount = $ref['count'];
                break;
            }
        }

        $sessCount = 0;
        foreach ($sessionsByMonth as $sess) {
            if ($sess['month'] == $i) {
                $sessCount = $sess['count'];
                break;
            }
        }

        $monthlyData[] = [
            'month' => $monthNames[$i - 1],
            'referrals' => $refCount,
            'sessions' => $sessCount
        ];
    }

    http_response_code(200);
    echo json_encode([
        'total_referrals' => $totalReferrals['total'],
        'approved_referrals' => $approvedReferrals['total'],
        'pending_referrals' => $pendingReferrals['total'],
        'sessions_conducted' => $sessionsCount['total'],
        'monthly_data' => $monthlyData,
        'current_year' => $currentYear
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}

