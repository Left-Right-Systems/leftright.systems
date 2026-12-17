<?php
/**
 * Free-audit review submission endpoint.
 *
 * This endpoint is intentionally independent of the static docs directory.
 * Credentials, private directories and delivery logs must live outside the
 * public web root. See server/config/free-audit.config.example.php.
 */

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

function freeAuditEnv($name, $default = null)
{
    $value = getenv($name);
    return ($value === false || $value === '') ? $default : $value;
}

function freeAuditLoadConfig()
{
    $config = array(
        'smtp' => array(),
        'private_dir' => '',
        'allowed_origins' => array(),
        'mock_smtp' => false,
        'mock_result' => 'accepted'
    );

    $configPath = freeAuditEnv('FREE_AUDIT_PRIVATE_CONFIG', '');
    if ($configPath !== '') {
        if (!is_file($configPath) || !is_readable($configPath)) {
            return array('error' => 'private_config_unavailable', 'config' => $config);
        }
        $loaded = require $configPath;
        if (is_array($loaded)) {
            $config = array_merge($config, $loaded);
        }
    }

    $envPrivateDir = freeAuditEnv('FREE_AUDIT_PRIVATE_DIR', '');
    if ($envPrivateDir !== '') {
        $config['private_dir'] = $envPrivateDir;
    }

    $envOrigins = freeAuditEnv('FREE_AUDIT_ALLOWED_ORIGINS', '');
    if ($envOrigins !== '') {
        $parts = preg_split('/[,\\s]+/', $envOrigins);
        $config['allowed_origins'] = is_array($parts) ? array_values(array_filter($parts)) : array();
    }

    $envMock = freeAuditEnv('FREE_AUDIT_SMTP_MOCK', '');
    if ($envMock === '1' || strtolower((string) $envMock) === 'true') {
        $config['mock_smtp'] = true;
    }
    $envMockResult = freeAuditEnv('FREE_AUDIT_SMTP_MOCK_RESULT', '');
    if ($envMockResult !== '') {
        $config['mock_result'] = $envMockResult;
    }

    $smtp = isset($config['smtp']) && is_array($config['smtp']) ? $config['smtp'] : array();
    $smtpEnv = array(
        'host' => freeAuditEnv('FREE_AUDIT_SMTP_HOST', ''),
        'port' => freeAuditEnv('FREE_AUDIT_SMTP_PORT', ''),
        'encryption' => freeAuditEnv('FREE_AUDIT_SMTP_ENCRYPTION', ''),
        'username' => freeAuditEnv('FREE_AUDIT_SMTP_USERNAME', ''),
        'password' => freeAuditEnv('FREE_AUDIT_SMTP_PASSWORD', '')
    );
    foreach ($smtpEnv as $key => $value) {
        if ($value !== '') {
            $smtp[$key] = $value;
        }
    }
    $config['smtp'] = $smtp;

    if (empty($config['allowed_origins']) || !is_array($config['allowed_origins'])) {
        $config['allowed_origins'] = array(
            'https://leftright.systems',
            'https://www.leftright.systems',
            'http://localhost:8000',
            'http://127.0.0.1:8000'
        );
    }

    return array('error' => null, 'config' => $config);
}

function freeAuditJson($status, $body)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$loadedConfig = freeAuditLoadConfig();
$config = $loadedConfig['config'];
$origin = isset($_SERVER['HTTP_ORIGIN']) ? trim($_SERVER['HTTP_ORIGIN']) : '';
$allowedOrigins = isset($config['allowed_origins']) && is_array($config['allowed_origins'])
    ? $config['allowed_origins']
    : array();

$method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';

if ($method === 'OPTIONS') {
    if ($origin === '' || !in_array($origin, $allowedOrigins, true)) {
        freeAuditJson(403, array('error' => 'origin_not_allowed'));
    }
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Accept');
    header('Access-Control-Max-Age: 600');
    http_response_code(204);
    exit;
}

if ($method !== 'POST') {
    header('Allow: POST, OPTIONS');
    freeAuditJson(405, array('error' => 'method_not_allowed'));
}

if ($origin === '' || !in_array($origin, $allowedOrigins, true)) {
    header('Vary: Origin');
    freeAuditJson(403, array('error' => 'origin_not_allowed'));
}
header('Access-Control-Allow-Origin: ' . $origin);
header('Vary: Origin');

$contentType = isset($_SERVER['CONTENT_TYPE']) ? strtolower(trim($_SERVER['CONTENT_TYPE'])) : '';
if (strpos($contentType, 'application/json') !== 0) {
    freeAuditJson(415, array('error' => 'content_type_not_json'));
}

$maxJsonBytes = 65536;
if (isset($_SERVER['CONTENT_LENGTH']) && is_numeric($_SERVER['CONTENT_LENGTH'])) {
    if ((int) $_SERVER['CONTENT_LENGTH'] > $maxJsonBytes) {
        freeAuditJson(413, array('error' => 'payload_too_large'));
    }
}

$raw = file_get_contents('php://input');
if ($raw === false) {
    freeAuditJson(400, array('error' => 'malformed_json'));
}
if (strlen($raw) > $maxJsonBytes) {
    freeAuditJson(413, array('error' => 'payload_too_large'));
}
$payload = json_decode($raw, true);
if (!is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
    freeAuditJson(400, array('error' => 'malformed_json'));
}

function freeAuditHasOnlyKeys($value, $allowed)
{
    if (!is_array($value)) {
        return false;
    }
    foreach (array_keys($value) as $key) {
        if (!in_array($key, $allowed, true)) {
            return false;
        }
    }
    foreach ($allowed as $key) {
        if (!array_key_exists($key, $value)) {
            return false;
        }
    }
    return true;
}

function freeAuditSafeText($value, $maxBytes)
{
    if (!is_string($value) || strlen($value) > $maxBytes) {
        return false;
    }
    if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', $value)) {
        return false;
    }
    return trim($value);
}

function freeAuditRejectHeaderBreaks($value)
{
    return is_string($value) && preg_match('/[\r\n]/', $value) === 0;
}

$topAllowed = array('request_id', 'language', 'source_page', 'email', 'answers', 'preliminaryResult');
if (!freeAuditHasOnlyKeys($payload, $topAllowed)) {
    freeAuditJson(400, array('error' => 'invalid_fields'));
}

$requestId = isset($payload['request_id']) ? $payload['request_id'] : '';
$language = isset($payload['language']) ? $payload['language'] : '';
$sourcePage = isset($payload['source_page']) ? $payload['source_page'] : '';
$email = isset($payload['email']) ? $payload['email'] : '';

if (!is_string($requestId) || !preg_match('/^FA-[A-Za-z0-9_-]{20,80}$/', $requestId) || !freeAuditRejectHeaderBreaks($requestId)) {
    freeAuditJson(400, array('error' => 'invalid_request_id'));
}
if ($language !== 'es' && $language !== 'en') {
    freeAuditJson(400, array('error' => 'invalid_language'));
}
$expectedSource = $language === 'es' ? 'free-ai-audit.html' : 'free-ai-audit-en.html';
if ($sourcePage !== $expectedSource || !freeAuditRejectHeaderBreaks($sourcePage)) {
    freeAuditJson(400, array('error' => 'invalid_source_page'));
}
if (!is_string($email) || strlen($email) > 254 || !freeAuditRejectHeaderBreaks($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    freeAuditJson(400, array('error' => 'invalid_email'));
}
$email = strtolower($email);

$answers = isset($payload['answers']) ? $payload['answers'] : null;
$answerAllowed = array(
    'task', 'priority', 'priorityOther', 'workflow', 'variability', 'difficultCase',
    'aiUse', 'aiTool', 'tools', 'approvals', 'evidence'
);
if (!freeAuditHasOnlyKeys($answers, $answerAllowed)) {
    freeAuditJson(400, array('error' => 'invalid_answer_fields'));
}

$requiredText = array(
    'task' => 300,
    'workflow' => 3000,
    'difficultCase' => 3000,
    'aiTool' => 2000,
    'tools' => 2000,
    'approvals' => 2000,
    'priorityOther' => 300
);
foreach ($requiredText as $key => $max) {
    if (!array_key_exists($key, $answers) || !is_string($answers[$key])) {
        freeAuditJson(400, array('error' => 'invalid_answer_fields'));
    }
    $clean = freeAuditSafeText($answers[$key], $max);
    if ($clean === false) {
        freeAuditJson(400, array('error' => 'invalid_answer_text', 'field' => $key));
    }
    $answers[$key] = $clean;
}
$task = $answers['task'];
$workflow = $answers['workflow'];
$priority = $answers['priority'];
$variability = $answers['variability'];
$aiUse = $answers['aiUse'];
if ($task === '' || $workflow === '') {
    freeAuditJson(400, array('error' => 'missing_required_fields'));
}
if (!is_array($priority) || count($priority) < 1 || count($priority) > 5) {
    freeAuditJson(400, array('error' => 'invalid_priority'));
}
foreach ($priority as $priorityValue) {
    if (!is_string($priorityValue) ||
        !in_array($priorityValue, array('speed', 'manual', 'errors', 'capacity', 'other'), true)) {
        freeAuditJson(400, array('error' => 'invalid_priority'));
    }
}
$priority = array_values(array_unique($priority));
if (in_array('other', $priority, true) && $answers['priorityOther'] === '') {
    freeAuditJson(400, array('error' => 'missing_priority_description'));
}
if (!in_array($variability, array('rules', 'interpretation', 'investigation', 'unknown'), true)) {
    freeAuditJson(400, array('error' => 'invalid_variability'));
}
if (!in_array($aiUse, array('yes', 'testing', 'stopped', 'no', 'believes_without_ai', 'not_sure', 'skip'), true)) {
    freeAuditJson(400, array('error' => 'invalid_ai_use'));
}

$evidence = isset($answers['evidence']) ? $answers['evidence'] : null;
$evidenceAllowed = array(
    'workflow', 'workflowSource', 'workflowStatus',
    'difficultCase', 'difficultCaseSource', 'difficultCaseStatus'
);
if (!freeAuditHasOnlyKeys($evidence, $evidenceAllowed)) {
    freeAuditJson(400, array('error' => 'invalid_evidence_fields'));
}
foreach (array('workflow', 'difficultCase') as $key) {
    $clean = freeAuditSafeText($evidence[$key], 3000);
    if ($clean === false) {
        freeAuditJson(400, array('error' => 'invalid_answer_text', 'field' => 'evidence.' . $key));
    }
    $evidence[$key] = $clean;
}
$sources = array('', 'direct_observation', 'team_interview', 'system_export', 'document', 'tool_log', 'other');
$statuses = array('not_provided', 'provided', 'unresolved', 'unknown', 'unresolved_and_unknown');
foreach (array('workflowSource', 'difficultCaseSource') as $key) {
    if (!is_string($evidence[$key]) || !in_array($evidence[$key], $sources, true)) {
        freeAuditJson(400, array('error' => 'invalid_evidence_value'));
    }
}
foreach (array('workflowStatus', 'difficultCaseStatus') as $key) {
    if (!is_string($evidence[$key]) || !in_array($evidence[$key], $statuses, true)) {
        freeAuditJson(400, array('error' => 'invalid_evidence_value'));
    }
}
$answers['evidence'] = $evidence;
$payload['answers'] = $answers;

$result = isset($payload['preliminaryResult']) ? $payload['preliminaryResult'] : null;
$resultAllowed = array('finding', 'evidence', 'verify', 'measurement', 'approvalConstraint');
if (!freeAuditHasOnlyKeys($result, $resultAllowed)) {
    freeAuditJson(400, array('error' => 'invalid_result_fields'));
}
foreach (array('finding', 'verify', 'measurement', 'approvalConstraint') as $key) {
    $clean = freeAuditSafeText($result[$key], 3000);
    if ($clean === false) {
        freeAuditJson(400, array('error' => 'invalid_result_text'));
    }
    $result[$key] = $clean;
}
if (!is_array($result['evidence']) || count($result['evidence']) > 20) {
    freeAuditJson(400, array('error' => 'invalid_result_fields'));
}
foreach ($result['evidence'] as $index => $item) {
    $clean = freeAuditSafeText($item, 4096);
    if ($clean === false) {
        freeAuditJson(400, array('error' => 'invalid_result_text'));
    }
    $result['evidence'][$index] = $clean;
}
$payload['preliminaryResult'] = $result;

$canonical = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if (!is_string($canonical) || strlen($canonical) > 32768) {
    freeAuditJson(413, array('error' => 'payload_too_large'));
}
$payloadHash = hash('sha256', $canonical);

function freeAuditEnsurePrivateDir($privateDir)
{
    if (!is_string($privateDir) || trim($privateDir) === '') {
        return false;
    }
    if (stripos($privateDir, 'PLACEHOLDER') !== false ||
        strpos($privateDir, '/absolute/path/') === 0) {
        return false;
    }
    if (!is_dir($privateDir)) {
        if (!@mkdir($privateDir, 0700, true) && !is_dir($privateDir)) {
            return false;
        }
    }
    @chmod($privateDir, 0700);
    return is_writable($privateDir);
}

$privateDir = isset($config['private_dir']) ? rtrim(trim($config['private_dir']), '/\\') : '';
if (!freeAuditEnsurePrivateDir($privateDir)) {
    freeAuditJson(503, array(
        'status' => 'confirmed_failed',
        'retry_allowed' => false,
        'error' => 'delivery_not_configured'
    ));
}

$documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
$privateReal = realpath($privateDir);
if ($documentRoot && $privateReal) {
    $root = rtrim(str_replace('\\', '/', $documentRoot), '/');
    $candidate = rtrim(str_replace('\\', '/', $privateReal), '/');
    if ($candidate === $root || strpos($candidate, $root . '/') === 0) {
        freeAuditJson(503, array(
            'status' => 'confirmed_failed',
            'retry_allowed' => false,
            'error' => 'invalid_private_location'
        ));
    }
}

$lockDir = $privateDir . DIRECTORY_SEPARATOR . 'locks';
$logDir = $privateDir . DIRECTORY_SEPARATOR . 'log';
$rateDir = $privateDir . DIRECTORY_SEPARATOR . 'rate';
foreach (array($lockDir, $logDir, $rateDir) as $directory) {
    if (!is_dir($directory) && !@mkdir($directory, 0700, true)) {
        freeAuditJson(503, array(
            'status' => 'confirmed_failed',
            'retry_allowed' => false,
            'error' => 'private_storage_unavailable'
        ));
    }
    @chmod($directory, 0700);
}

function freeAuditUtcNow()
{
    return gmdate('Y-m-d\TH:i:s\Z');
}

function freeAuditAppendJsonLine($path, $record)
{
    $json = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_string($json)) {
        return false;
    }
    $handle = @fopen($path, 'a');
    if (!$handle) {
        return false;
    }
    if (function_exists('flock')) {
        @flock($handle, LOCK_EX);
    }
    @fwrite($handle, $json . "\n");
    if (function_exists('flock')) {
        @flock($handle, LOCK_UN);
    }
    @fclose($handle);
    @chmod($path, 0600);
    return true;
}

function freeAuditDeliveryLog($logDir, $requestId, $language, $sourcePage, $status)
{
    $record = array(
        'request_id' => $requestId,
        'timestamp' => freeAuditUtcNow(),
        'language' => $language,
        'source_page' => $sourcePage,
        'status' => $status
    );
    freeAuditAppendJsonLine($logDir . DIRECTORY_SEPARATOR . 'delivery.log.jsonl', $record);
}

function freeAuditDuplicateLog($logDir, $requestId, $action)
{
    $record = array(
        'request_id' => $requestId,
        'timestamp' => freeAuditUtcNow(),
        'action' => $action
    );
    freeAuditAppendJsonLine($logDir . DIRECTORY_SEPARATOR . 'duplicates.log.jsonl', $record);
}

$lockPath = $lockDir . DIRECTORY_SEPARATOR . hash('sha256', $requestId) . '.lock';
$lockHandle = @fopen($lockPath, 'c+');
if (!$lockHandle) {
    freeAuditJson(503, array(
        'status' => 'uncertain',
        'retry_allowed' => false,
        'error' => 'idempotency_unavailable'
    ));
}
if (function_exists('flock') && !@flock($lockHandle, LOCK_EX)) {
    @fclose($lockHandle);
    freeAuditJson(503, array(
        'status' => 'uncertain',
        'retry_allowed' => false,
        'error' => 'idempotency_unavailable'
    ));
}
@chmod($lockPath, 0600);

$lockRaw = stream_get_contents($lockHandle);
$lockRecord = $lockRaw !== '' ? json_decode($lockRaw, true) : null;
if (is_array($lockRecord)) {
    $existingStatus = isset($lockRecord['status']) ? $lockRecord['status'] : '';
    $existingHash = isset($lockRecord['payload_hash']) ? $lockRecord['payload_hash'] : '';
    if ($existingHash !== $payloadHash) {
        freeAuditDuplicateLog($logDir, $requestId, 'payload_mismatch_no_resend');
        if (function_exists('flock')) {
            @flock($lockHandle, LOCK_UN);
        }
        @fclose($lockHandle);
        freeAuditJson(409, array(
            'status' => 'uncertain',
            'retry_allowed' => false,
            'error' => 'request_id_payload_mismatch',
            'request_id' => $requestId
        ));
    }
    if ($existingStatus === 'accepted' || $existingStatus === 'uncertain') {
        freeAuditDuplicateLog($logDir, $requestId, 'duplicate_no_resend');
        if (function_exists('flock')) {
            @flock($lockHandle, LOCK_UN);
        }
        @fclose($lockHandle);
        freeAuditJson(409, array(
            'status' => $existingStatus,
            'retry_allowed' => false,
            'error' => 'duplicate_no_resend',
            'request_id' => $requestId
        ));
    }
    if ($existingStatus === 'in_progress') {
        $lockRecord['status'] = 'uncertain';
        $lockRecord['updated_at'] = freeAuditUtcNow();
        rewind($lockHandle);
        ftruncate($lockHandle, 0);
        fwrite($lockHandle, json_encode($lockRecord, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        fflush($lockHandle);
        freeAuditDuplicateLog($logDir, $requestId, 'in_progress_no_resend');
        freeAuditDeliveryLog($logDir, $requestId, $language, $sourcePage, 'uncertain');
        if (function_exists('flock')) {
            @flock($lockHandle, LOCK_UN);
        }
        @fclose($lockHandle);
        freeAuditJson(409, array(
            'status' => 'uncertain',
            'retry_allowed' => false,
            'error' => 'in_progress_no_resend',
            'request_id' => $requestId
        ));
    }
    if ($existingStatus !== 'confirmed_failed') {
        freeAuditDuplicateLog($logDir, $requestId, 'unknown_state_no_resend');
        if (function_exists('flock')) {
            @flock($lockHandle, LOCK_UN);
        }
        @fclose($lockHandle);
        freeAuditJson(409, array(
            'status' => 'uncertain',
            'retry_allowed' => false,
            'error' => 'duplicate_no_resend',
            'request_id' => $requestId
        ));
    }
}

// Practical IP rate limit: 10 submissions per hour.
$remoteIp = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
$ratePath = $rateDir . DIRECTORY_SEPARATOR . hash('sha256', $remoteIp) . '.json';
$rateHandle = @fopen($ratePath, 'c+');
if (!$rateHandle) {
    if (function_exists('flock')) {
        @flock($lockHandle, LOCK_UN);
    }
    @fclose($lockHandle);
    freeAuditJson(503, array(
        'status' => 'uncertain',
        'retry_allowed' => false,
        'error' => 'rate_limit_unavailable'
    ));
}
if (function_exists('flock')) {
    @flock($rateHandle, LOCK_EX);
}
$now = time();
$rateRaw = stream_get_contents($rateHandle);
$rateRecord = $rateRaw !== '' ? json_decode($rateRaw, true) : null;
$timestamps = is_array($rateRecord) && isset($rateRecord['timestamps']) && is_array($rateRecord['timestamps'])
    ? $rateRecord['timestamps']
    : array();
$timestamps = array_values(array_filter($timestamps, function ($timestamp) use ($now) {
    return is_numeric($timestamp) && (int) $timestamp > ($now - 3600);
}));
if (count($timestamps) >= 10) {
    rewind($rateHandle);
    ftruncate($rateHandle, 0);
    fwrite($rateHandle, json_encode(array('timestamps' => $timestamps)));
    fflush($rateHandle);
    if (function_exists('flock')) {
        @flock($rateHandle, LOCK_UN);
    }
    @fclose($rateHandle);
    if (function_exists('flock')) {
        @flock($lockHandle, LOCK_UN);
    }
    @fclose($lockHandle);
    header('Retry-After: 3600');
    freeAuditJson(429, array('error' => 'rate_limit_exceeded'));
}
$timestamps[] = $now;
rewind($rateHandle);
ftruncate($rateHandle, 0);
fwrite($rateHandle, json_encode(array('timestamps' => $timestamps)));
fflush($rateHandle);
@chmod($ratePath, 0600);
if (function_exists('flock')) {
    @flock($rateHandle, LOCK_UN);
}
@fclose($rateHandle);

$lockRecord = array(
    'request_id' => $requestId,
    'payload_hash' => $payloadHash,
    'status' => 'in_progress',
    'created_at' => freeAuditUtcNow(),
    'updated_at' => freeAuditUtcNow()
);
rewind($lockHandle);
ftruncate($lockHandle, 0);
fwrite($lockHandle, json_encode($lockRecord, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
fflush($lockHandle);

function freeAuditPriorityLabel($value, $language)
{
    $es = array(
        'speed' => 'Resolver más rápido',
        'manual' => 'Reducir trabajo manual',
        'errors' => 'Evitar errores',
        'capacity' => 'Atender más casos',
        'other' => 'Otro'
    );
    $en = array(
        'speed' => 'Resolve cases faster',
        'manual' => 'Reduce manual work',
        'errors' => 'Prevent errors',
        'capacity' => 'Handle more cases',
        'other' => 'Other'
    );
    $labels = $language === 'es' ? $es : $en;
    $values = is_array($value) ? array_values(array_unique($value)) : array($value);
    $formatted = array();
    foreach ($values as $item) {
        if (isset($labels[$item])) {
            $formatted[] = $labels[$item];
        }
    }
    return count($formatted) ? implode(', ', $formatted) : ($language === 'es' ? 'No informado' : 'Not provided');
}

function freeAuditSourceLabel($value, $language)
{
    $es = array(
        'direct_observation' => 'Observación directa',
        'team_interview' => 'Conversación con el equipo',
        'system_export' => 'Exportación o registro del sistema',
        'document' => 'Documento o formulario',
        'tool_log' => 'Registro de una herramienta',
        'other' => 'Otra fuente'
    );
    $en = array(
        'direct_observation' => 'Direct observation',
        'team_interview' => 'Team interview',
        'system_export' => 'System export or log',
        'document' => 'Document or form',
        'tool_log' => 'Tool log',
        'other' => 'Other source'
    );
    $labels = $language === 'es' ? $es : $en;
    return isset($labels[$value]) ? $labels[$value] : ($language === 'es' ? 'No informada' : 'Not provided');
}

function freeAuditStatusLabel($value, $language)
{
    $es = array(
        'not_provided' => 'Sin indicador pendiente',
        'provided' => 'Proporcionada',
        'unresolved' => 'Pendiente de confirmar',
        'unknown' => 'Desconocida',
        'unresolved_and_unknown' => 'Pendiente de confirmar y desconocida'
    );
    $en = array(
        'not_provided' => 'No pending indicator',
        'provided' => 'Provided',
        'unresolved' => 'Pending confirmation',
        'unknown' => 'Unknown',
        'unresolved_and_unknown' => 'Pending confirmation and unknown'
    );
    $labels = $language === 'es' ? $es : $en;
    return isset($labels[$value]) ? $labels[$value] : $value;
}

function freeAuditVariabilityLabel($value, $language)
{
    $es = array(
        'rules' => 'Casi siempre sigue los mismos pasos',
        'interpretation' => 'Los pasos son parecidos, pero hay que interpretar',
        'investigation' => 'El siguiente paso depende de una investigación',
        'unknown' => 'No estoy seguro / no sé cuánto cambia'
    );
    $en = array(
        'rules' => 'Almost every case follows the same steps',
        'interpretation' => 'Similar steps, but interpretation is required',
        'investigation' => 'The next step depends on an investigation',
        'unknown' => 'Not sure / unsure how much it changes'
    );
    $labels = $language === 'es' ? $es : $en;
    return isset($labels[$value]) ? $labels[$value] : $value;
}

function freeAuditAiUseLabel($value, $language)
{
    $es = array(
        'yes' => 'Sí',
        'testing' => 'Estamos probando',
        'stopped' => 'Probamos y dejamos de usarla',
        'no' => 'No',
        'believes_without_ai' => 'Creemos que se puede resolver sin IA',
        'not_sure' => 'No estoy seguro',
        'skip' => 'Omitido'
    );
    $en = array(
        'yes' => 'Yes',
        'testing' => 'Testing',
        'stopped' => 'Tried and stopped',
        'no' => 'No',
        'believes_without_ai' => 'Think it can be handled without AI',
        'not_sure' => 'Not sure',
        'skip' => 'Skipped'
    );
    $labels = $language === 'es' ? $es : $en;
    return isset($labels[$value]) ? $labels[$value] : $value;
}

function freeAuditBuildBody($payload)
{
    $language = $payload['language'];
    $answers = $payload['answers'];
    $evidence = $answers['evidence'];
    $result = $payload['preliminaryResult'];
    $priority = freeAuditPriorityLabel($answers['priority'], $language);
    if (is_array($answers['priority']) && in_array('other', $answers['priority'], true)) {
        $priority .= ' — ' . $answers['priorityOther'];
    }
    if ($language === 'es') {
        $lines = array(
            'Solicitud de revisión - diagnóstico gratuito',
            '',
            'Request ID: ' . $payload['request_id'],
            'Idioma: Español',
            'Página de origen: ' . $payload['source_page'],
            'Email de respuesta: ' . $payload['email'],
            '',
            'Tarea: ' . $answers['task'],
            'Prioridad: ' . $priority,
            'Cómo resuelve hoy el equipo: ' . $answers['workflow'],
            'Evidencia del recorrido: ' . ($evidence['workflow'] !== '' ? $evidence['workflow'] : 'No informada'),
            'Fuente de evidencia del recorrido: ' . freeAuditSourceLabel($evidence['workflowSource'], 'es'),
            'Estado de evidencia del recorrido: ' . freeAuditStatusLabel($evidence['workflowStatus'], 'es'),
            'Variabilidad: ' . freeAuditVariabilityLabel($answers['variability'], 'es'),
            'Caso difícil: ' . ($answers['difficultCase'] !== '' ? $answers['difficultCase'] : 'No informado'),
            'Evidencia del caso difícil: ' . ($evidence['difficultCase'] !== '' ? $evidence['difficultCase'] : 'No informada'),
            'Fuente de evidencia del caso difícil: ' . freeAuditSourceLabel($evidence['difficultCaseSource'], 'es'),
            'Estado de evidencia del caso difícil: ' . freeAuditStatusLabel($evidence['difficultCaseStatus'], 'es'),
            'Uso de IA: ' . freeAuditAiUseLabel($answers['aiUse'], 'es'),
            'Herramienta de IA y pendiente: ' . ($answers['aiTool'] !== '' ? $answers['aiTool'] : 'No informado'),
            'Herramientas: ' . ($answers['tools'] !== '' ? $answers['tools'] : 'No informado'),
            'Aprobaciones: ' . ($answers['approvals'] !== '' ? $answers['approvals'] : 'Desconocidas'),
            '',
            'Resultado preliminar',
            'Hallazgo: ' . $result['finding'],
            'Evidencia usada: ' . implode('; ', $result['evidence']),
            'Qué verificar: ' . $result['verify'],
            'Restricción de aprobación: ' . $result['approvalConstraint'],
            'Una medida para probar: ' . $result['measurement']
        );
    } else {
        $lines = array(
            'Review request - free process diagnostic',
            '',
            'Request ID: ' . $payload['request_id'],
            'Language: English',
            'Source page: ' . $payload['source_page'],
            'Reply email: ' . $payload['email'],
            '',
            'Task: ' . $answers['task'],
            'Priority: ' . $priority,
            'Current workflow: ' . $answers['workflow'],
            'Workflow evidence: ' . ($evidence['workflow'] !== '' ? $evidence['workflow'] : 'Not provided'),
            'Workflow evidence source: ' . freeAuditSourceLabel($evidence['workflowSource'], 'en'),
            'Workflow evidence status: ' . freeAuditStatusLabel($evidence['workflowStatus'], 'en'),
            'Variability: ' . freeAuditVariabilityLabel($answers['variability'], 'en'),
            'Difficult case: ' . ($answers['difficultCase'] !== '' ? $answers['difficultCase'] : 'Not provided'),
            'Difficult-case evidence: ' . ($evidence['difficultCase'] !== '' ? $evidence['difficultCase'] : 'Not provided'),
            'Difficult-case evidence source: ' . freeAuditSourceLabel($evidence['difficultCaseSource'], 'en'),
            'Difficult-case evidence status: ' . freeAuditStatusLabel($evidence['difficultCaseStatus'], 'en'),
            'AI use: ' . freeAuditAiUseLabel($answers['aiUse'], 'en'),
            'AI tool and unresolved result: ' . ($answers['aiTool'] !== '' ? $answers['aiTool'] : 'Not provided'),
            'Tools: ' . ($answers['tools'] !== '' ? $answers['tools'] : 'Not provided'),
            'Approvals: ' . ($answers['approvals'] !== '' ? $answers['approvals'] : 'Unknown'),
            '',
            'Preliminary result',
            'Finding: ' . $result['finding'],
            'Evidence used: ' . implode('; ', $result['evidence']),
            'What to verify: ' . $result['verify'],
            'Approval constraint: ' . $result['approvalConstraint'],
            'One measure to try: ' . $result['measurement']
        );
    }
    return implode("\r\n", $lines);
}

function freeAuditMimeMessage($payload)
{
    $language = $payload['language'];
    $subject = $language === 'es'
        ? '[Free audit][ES] Review request — ' . $payload['request_id']
        : '[Free audit][EN] Review request — ' . $payload['request_id'];
    $body = freeAuditBuildBody($payload);
    $body = str_replace(array("\r\n", "\n"), "\r\n", $body);
    $date = gmdate('D, d M Y H:i:s') . ' +0000';
    $messageId = sprintf(
        '<%s.%s@leftright.systems>',
        gmdate('YmdHis'),
        substr(hash('sha256', $payload['request_id'] . microtime(true)), 0, 16)
    );
    $headers = array(
        'From: LeftRight Systems <diagnostico@leftright.systems>',
        'To: info@leftright.systems',
        'Reply-To: ' . $payload['email'],
        'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
        'Date: ' . $date,
        'Message-ID: ' . $messageId,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64'
    );
    return implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($body), 76, "\r\n");
}

function freeAuditSmtpRead($socket)
{
    $response = '';
    while (!feof($socket)) {
        $line = fgets($socket, 2048);
        if ($line === false) {
            break;
        }
        $response .= $line;
        if (strlen($line) >= 4 && !($line[3] === '-' && substr($line, 0, 3) >= '100')) {
            break;
        }
    }
    return $response;
}

function freeAuditSmtpCode($response)
{
    if (!is_string($response) || !preg_match('/^(\d{3})(?:[ -]|$)/', $response, $codeMatch)) {
        return 0;
    }
    return (int) $codeMatch[1];
}

function freeAuditSmtpCommand($socket, $command, $allow = null)
{
    if ($command !== null) {
        if (fwrite($socket, $command . "\r\n") === false) {
            return array('ok' => false, 'uncertain' => true, 'response' => '');
        }
    }
    $response = freeAuditSmtpRead($socket);
    $code = freeAuditSmtpCode($response);
    $accepted = is_array($allow) ? in_array((int) floor($code / 100), $allow, true) : ($code >= 200 && $code < 400);
    if (!$accepted) {
        $uncertain = $code === 0 || ($code >= 400 && $code < 500);
        return array('ok' => false, 'uncertain' => $uncertain, 'response' => $response, 'code' => $code);
    }
    return array('ok' => true, 'uncertain' => false, 'response' => $response, 'code' => $code);
}

function freeAuditSendSmtp($payload, $smtp)
{
    $host = isset($smtp['host']) ? trim($smtp['host']) : '';
    $port = isset($smtp['port']) ? (int) $smtp['port'] : 0;
    $encryption = isset($smtp['encryption']) ? strtolower(trim($smtp['encryption'])) : 'starttls';
    $username = isset($smtp['username']) ? (string) $smtp['username'] : '';
    $password = isset($smtp['password']) ? (string) $smtp['password'] : '';

    if ($host === '' || preg_match('/[\r\n]/', $host) || $port < 1 || $port > 65535) {
        return array('status' => 'confirmed_failed', 'uncertain' => false, 'error' => 'smtp_not_configured');
    }
    if (!in_array($encryption, array('none', 'starttls', 'tls'), true)) {
        return array('status' => 'confirmed_failed', 'uncertain' => false, 'error' => 'smtp_invalid_encryption');
    }
    if ($username === '' || $password === '' ||
        stripos($username, 'PLACEHOLDER') !== false ||
        stripos($password, 'PLACEHOLDER') !== false ||
        stripos($host, 'example.invalid') !== false) {
        return array('status' => 'confirmed_failed', 'uncertain' => false, 'error' => 'smtp_not_configured');
    }

    $timeout = 15;
    $target = ($encryption === 'tls' ? 'tls://' : 'tcp://') . $host . ':' . $port;
    $errno = 0;
    $errstr = '';
    $socket = @stream_socket_client($target, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT);
    if (!$socket) {
        return array('status' => 'uncertain', 'uncertain' => true, 'error' => 'smtp_connect_failed');
    }
    stream_set_timeout($socket, $timeout);

    $greeting = freeAuditSmtpRead($socket);
    $greetingCode = freeAuditSmtpCode($greeting);
    if ($greetingCode < 200 || $greetingCode >= 400) {
        fclose($socket);
        return array(
            'status' => ($greetingCode >= 400 && $greetingCode < 500) ? 'uncertain' : 'confirmed_failed',
            'uncertain' => ($greetingCode >= 400 && $greetingCode < 500),
            'error' => 'smtp_greeting_failed'
        );
    }

    $hostname = gethostname();
    if (!is_string($hostname) || $hostname === '' || preg_match('/[\r\n]/', $hostname)) {
        $hostname = 'leftright.systems';
    }
    $ehlo = freeAuditSmtpCommand($socket, 'EHLO ' . $hostname, array(2));
    if (!$ehlo['ok']) {
        fclose($socket);
        return array(
            'status' => $ehlo['uncertain'] ? 'uncertain' : 'confirmed_failed',
            'uncertain' => $ehlo['uncertain'],
            'error' => 'smtp_ehlo_failed'
        );
    }

    if ($encryption === 'starttls') {
        $starttls = freeAuditSmtpCommand($socket, 'STARTTLS', array(2));
        if (!$starttls['ok']) {
            fclose($socket);
            return array(
                'status' => $starttls['uncertain'] ? 'uncertain' : 'confirmed_failed',
                'uncertain' => $starttls['uncertain'],
                'error' => 'smtp_starttls_failed'
            );
        }
        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            fclose($socket);
            return array('status' => 'uncertain', 'uncertain' => true, 'error' => 'smtp_tls_failed');
        }
        $ehlo = freeAuditSmtpCommand($socket, 'EHLO ' . $hostname, array(2));
        if (!$ehlo['ok']) {
            fclose($socket);
            return array(
                'status' => $ehlo['uncertain'] ? 'uncertain' : 'confirmed_failed',
                'uncertain' => $ehlo['uncertain'],
                'error' => 'smtp_ehlo_failed'
            );
        }
    }

    $auth = freeAuditSmtpCommand($socket, 'AUTH LOGIN', array(3));
    if (!$auth['ok']) {
        fclose($socket);
        return array(
            'status' => $auth['uncertain'] ? 'uncertain' : 'confirmed_failed',
            'uncertain' => $auth['uncertain'],
            'error' => 'smtp_auth_failed'
        );
    }
    if (fwrite($socket, base64_encode($username) . "\r\n") === false) {
        fclose($socket);
        return array('status' => 'uncertain', 'uncertain' => true, 'error' => 'smtp_auth_failed');
    }
    $authUser = freeAuditSmtpRead($socket);
    if (!preg_match('/^334/', $authUser)) {
        fclose($socket);
        return array('status' => 'confirmed_failed', 'uncertain' => false, 'error' => 'smtp_auth_failed');
    }
    if (fwrite($socket, base64_encode($password) . "\r\n") === false) {
        fclose($socket);
        return array('status' => 'uncertain', 'uncertain' => true, 'error' => 'smtp_auth_failed');
    }
    $authPass = freeAuditSmtpRead($socket);
    $authCode = freeAuditSmtpCode($authPass);
    if ($authCode < 200 || $authCode >= 300) {
        fclose($socket);
        return array(
            'status' => ($authCode >= 400 && $authCode < 500) ? 'uncertain' : 'confirmed_failed',
            'uncertain' => ($authCode >= 400 && $authCode < 500),
            'error' => 'smtp_auth_failed'
        );
    }

    $mailFrom = freeAuditSmtpCommand($socket, 'MAIL FROM:<diagnostico@leftright.systems>', array(2));
    if (!$mailFrom['ok']) {
        fclose($socket);
        return array(
            'status' => $mailFrom['uncertain'] ? 'uncertain' : 'confirmed_failed',
            'uncertain' => $mailFrom['uncertain'],
            'error' => 'smtp_sender_rejected'
        );
    }
    $rcptTo = freeAuditSmtpCommand($socket, 'RCPT TO:<info@leftright.systems>', array(2));
    if (!$rcptTo['ok']) {
        fclose($socket);
        return array(
            'status' => $rcptTo['uncertain'] ? 'uncertain' : 'confirmed_failed',
            'uncertain' => $rcptTo['uncertain'],
            'error' => 'smtp_recipient_rejected'
        );
    }
    $data = freeAuditSmtpCommand($socket, 'DATA', array(3));
    if (!$data['ok']) {
        fclose($socket);
        return array(
            'status' => $data['uncertain'] ? 'uncertain' : 'confirmed_failed',
            'uncertain' => $data['uncertain'],
            'error' => 'smtp_data_rejected'
        );
    }

    $message = freeAuditMimeMessage($payload);
    if (fwrite($socket, $message . "\r\n.\r\n") === false) {
        fclose($socket);
        return array('status' => 'uncertain', 'uncertain' => true, 'error' => 'smtp_delivery_uncertain');
    }
    $sent = freeAuditSmtpRead($socket);
    $sentCode = freeAuditSmtpCode($sent);
    if ($sentCode >= 200 && $sentCode < 300) {
        @freeAuditSmtpCommand($socket, 'QUIT', array(2));
        fclose($socket);
        return array('status' => 'accepted', 'uncertain' => false, 'error' => null);
    }
    fclose($socket);
    if ($sentCode === 0) {
        return array('status' => 'uncertain', 'uncertain' => true, 'error' => 'smtp_delivery_uncertain');
    }
    return array(
        'status' => ($sentCode >= 400 && $sentCode < 500) ? 'uncertain' : 'confirmed_failed',
        'uncertain' => ($sentCode >= 400 && $sentCode < 500),
        'error' => 'smtp_delivery_rejected'
    );
}

$smtp = isset($config['smtp']) && is_array($config['smtp']) ? $config['smtp'] : array();
if (!empty($config['mock_smtp'])) {
    $mockResult = isset($config['mock_result']) ? strtolower(trim($config['mock_result'])) : 'accepted';
    if (!in_array($mockResult, array('accepted', 'confirmed_failed', 'uncertain'), true)) {
        $mockResult = 'confirmed_failed';
    }
    $delivery = array(
        'status' => $mockResult,
        'uncertain' => $mockResult === 'uncertain',
        'error' => $mockResult === 'accepted' ? null : 'mock_' . $mockResult
    );
} else {
    $delivery = freeAuditSendSmtp($payload, $smtp);
}

$finalStatus = isset($delivery['status']) ? $delivery['status'] : 'uncertain';
if (!in_array($finalStatus, array('accepted', 'confirmed_failed', 'uncertain'), true)) {
    $finalStatus = 'uncertain';
}
$lockRecord['status'] = $finalStatus;
$lockRecord['updated_at'] = freeAuditUtcNow();
rewind($lockHandle);
ftruncate($lockHandle, 0);
fwrite($lockHandle, json_encode($lockRecord, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
fflush($lockHandle);
freeAuditDeliveryLog($logDir, $requestId, $language, $sourcePage, $finalStatus);

if (function_exists('flock')) {
    @flock($lockHandle, LOCK_UN);
}
@fclose($lockHandle);

if ($finalStatus === 'accepted') {
    freeAuditJson(200, array(
        'status' => 'accepted',
        'retry_allowed' => false,
        'request_id' => $requestId
    ));
}
if ($finalStatus === 'confirmed_failed') {
    freeAuditJson(502, array(
        'status' => 'confirmed_failed',
        'retry_allowed' => true,
        'error' => 'delivery_confirmed_failed',
        'request_id' => $requestId
    ));
}
freeAuditJson(502, array(
    'status' => 'uncertain',
    'retry_allowed' => false,
    'error' => 'delivery_outcome_uncertain',
    'request_id' => $requestId
));
