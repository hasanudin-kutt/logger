<?php
// Set timezone to Singapore/Kuala Lumpur (UTC+8)
date_default_timezone_set('Asia/Kuala_Lumpur');
/**
 * Simple logging function
 * @param mixed $data - Data to log (string, array, object, etc.)
 * @param string $filename - Log filename (default: debug.log)
 * @param string $level - Log level (INFO, ERROR, WARNING, DEBUG)

 Location (example): /var/www/<project_dir>/logs/debug.log
 */
function writeLog($data, $filename = 'debug.log', $level = 'DEBUG') {
    // Log directory path
    $logDir = $_SERVER['DOCUMENT_ROOT'] . '/../logs/';
    
    // Create logs directory if it doesn't exist
    if (!file_exists($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    // Full log file path
    $logFile = $logDir . $filename;
    
    // Timestamp
    $timestamp = date('Y-m-d H:i:s');
    
    // Convert arrays/objects to readable format
    if (is_array($data) || is_object($data)) {
        $data = print_r($data, true);
    }
    
    // Format log entry
    $logEntry = "[{$timestamp}] [{$level}] {$data}" . PHP_EOL;
    
    // Write to file (append mode)
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Quick debug function (shorthand)
 */
function debug($data, $filename = 'debug.log') {
    writeLog($data, $filename, 'DEBUG');
}

/**
 * Log errors
 */
function logError($data, $filename = 'error.log') {
    writeLog($data, $filename, 'ERROR');
}

/**
 * Log info
 */
function logInfo($data, $filename = 'info.log') {
    writeLog($data, $filename, 'INFO');
}
?>
