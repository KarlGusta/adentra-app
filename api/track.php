
<?php

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

// Allow browser preflight requests.
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    http_response_code(204);
    exit;
}

function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, [
        'success' => false,
        'message' => 'Method not allowed.'
    ]);
}

// Read JSON request.
$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    respond(400, [
        'success' => false,
        'message' => 'Invalid JSON data.'
    ]);
}

// Validate required fields.
$trackingKey = trim($input['tracking_key'] ?? '');
$visitorToken = trim($input['visitor_id'] ?? '');
$sessionToken = trim($input['session_id'] ?? '');

if (
    $trackingKey === '' ||
    $visitorToken === '' ||
    $sessionToken === '' ||
    strlen($trackingKey) > 100 ||
    strlen($visitorToken) > 100 ||
    strlen($sessionToken) > 100
) {
    respond(422, [
        'success' => false,
        'message' => 'Missing or invalid tracking information.'
    ]);
}

// Find the registered tracking site.
$stmt = $pdo->prepare("
    SELECT id, workspace_id, domain, status
    FROM tracking_sites
    WHERE tracking_key = ?
    LIMIT 1
");

$stmt->execute([$trackingKey]);
$site = $stmt->fetch();

if (!$site || $site['status'] !== 'active') {
    respond(403, [
        'success' => false,
        'message' => 'Invalid or inactive tracking site.'
    ]);
}

// Verify that the request comes from the registered website.
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if ($origin === '') {
    $origin = $_SERVER['HTTP_REFERER'] ?? '';
}

$originHost = strtolower(parse_url($origin, PHP_URL_HOST) ?: '');
$registeredDomain = strtolower($site['domain']);

$originHost = preg_replace('/^www\./', '', $originHost);
$registeredDomain = preg_replace('/^www\./', '', $registeredDomain);

if (
    $originHost === '' ||
    $originHost !== $registeredDomain
) {
    respond(403, [
        'success' => false,
        'message' => 'Request domain does not match the registered website.'
    ]);
}

// Return CORS permission for the verified origin.
header('Access-Control-Allow-Origin: ' . $origin);
header('Vary: Origin');

// Collect tracking information.
$pageUrl = trim($input['page_url'] ?? '');
$pageTitle = trim($input['page_title'] ?? '');
$referrer = trim($input['referrer'] ?? '');

$utmSource = trim($input['utm_source'] ?? '');
$utmMedium = trim($input['utm_medium'] ?? '');
$utmCampaign = trim($input['utm_campaign'] ?? '');
$utmTerm = trim($input['utm_term'] ?? '');
$utmContent = trim($input['utm_content'] ?? '');
$clickId = trim($input['click_id'] ?? '');

if (
    $pageUrl === '' ||
    strlen($pageUrl) > 5000 ||
    strlen($pageTitle) > 500
) {
    respond(422, [
        'success' => false,
        'message' => 'Invalid page information.'
    ]);
}

$workspaceId = (int) $site['workspace_id'];
$siteId = (int) $site['id'];

try {

    $pdo->beginTransaction();

    // Find an existing visitor.
    $stmt = $pdo->prepare("
        SELECT id
        FROM visitors
        WHERE workspace_id = ?
        AND tracking_site_id = ?
        AND visitor_id = ?
        LIMIT 1
    ");

    $stmt->execute([
        $workspaceId,
        $siteId,
        $visitorToken
    ]);

    $visitor = $stmt->fetch();

    if ($visitor) {

        $visitorId = (int) $visitor['id'];

        // Update the visitor's last seen time.
        $stmt = $pdo->prepare("
            UPDATE visitors
            SET last_seen_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");

        $stmt->execute([$visitorId]);

    } else {

        // Register a new visitor.
        $stmt = $pdo->prepare("
            INSERT INTO visitors (
                workspace_id,
                tracking_site_id,
                visitor_id,
                first_referrer,
                first_landing_page,
                first_utm_source,
                first_utm_medium,
                first_utm_campaign,
                first_utm_term,
                first_utm_content,
                first_click_id
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $workspaceId,
            $siteId,
            $visitorToken,
            $referrer ?: null,
            $pageUrl,
            $utmSource ?: null,
            $utmMedium ?: null,
            $utmCampaign ?: null,
            $utmTerm ?: null,
            $utmContent ?: null,
            $clickId ?: null
        ]);

        $visitorId = (int) $pdo->lastInsertId();
    }

    // Find the existing browser session.
    $stmt = $pdo->prepare("
        SELECT id
        FROM visitor_sessions
        WHERE workspace_id = ?
        AND session_token = ?
        LIMIT 1
    ");

    $stmt->execute([
        $workspaceId,
        $sessionToken
    ]);

    $session = $stmt->fetch();

    if ($session) {

        $sessionId = (int) $session['id'];

        $stmt = $pdo->prepare("
            UPDATE visitor_sessions
            SET last_activity_at = CURRENT_TIMESTAMP
            WHERE id = ?
            AND visitor_id = ?
        ");

        $stmt->execute([
            $sessionId,
            $visitorId
        ]);

    } else {

        // Create a new session.
        $stmt = $pdo->prepare("
            INSERT INTO visitor_sessions (
                workspace_id,
                visitor_id,
                session_token,
                landing_page,
                referrer,
                utm_source,
                utm_medium,
                utm_campaign,
                utm_term,
                utm_content,
                click_id
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $workspaceId,
            $visitorId,
            $sessionToken,
            $pageUrl,
            $referrer ?: null,
            $utmSource ?: null,
            $utmMedium ?: null,
            $utmCampaign ?: null,
            $utmTerm ?: null,
            $utmContent ?: null,
            $clickId ?: null
        ]);

        $sessionId = (int) $pdo->lastInsertId();
    }

    // Record the page view.
    $stmt = $pdo->prepare("
        INSERT INTO page_views (
            workspace_id,
            visitor_id,
            session_id,
            page_url,
            page_title
        ) VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $workspaceId,
        $visitorId,
        $sessionId,
        $pageUrl,
        $pageTitle ?: null
    ]);

    $pdo->commit();

    respond(200, [
        'success' => true,
        'message' => 'Tracking data received successfully.'
    ]);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Adentra tracking error: ' . $e->getMessage());

    respond(500, [
        'success' => false,
        'message' => 'Unable to process tracking data.'
    ]);
}
