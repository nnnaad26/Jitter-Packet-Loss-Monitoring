<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Database configuration
$db_host = "localhost";
$db_user = "myuser";
$db_pass = "mypassword";
$db_name = "db_qos_nadia";
$db_port = "3306";

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Function to create database connection
function getConnection()
{
    global $db_host, $db_user, $db_pass, $db_name, $db_port;
    try {
        $conn = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        return $conn;
    } catch (Exception $e) {
        throw new Exception("Connection failed: " . $e->getMessage());
    }
}

// Function to validate required fields
function validateFields($data)
{
    $required = ['raspi_id', 'jitter', 'packet_loss'];
    foreach ($required as $field) {
        if (!isset($data[$field])) {
            return false;
        }
    }
    return true;
}

try {
    // Get JSON data from request
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);

    // Check if it's a POST request
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Only POST method is allowed');
    }

    // Validate JSON data
    if ($data === null) {
        throw new Exception('Invalid JSON data');
    }

    // Validate required fields
    if (!validateFields($data)) {
        throw new Exception('Missing required fields');
    }

    // Get database connection
    $conn = getConnection();

    // Prepare SQL statement
    $sql = "INSERT INTO data_raspi (raspi_id, jitter, packet_loss) 
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param(
        "idd",
        $data['raspi_id'],
        $data['jitter'],
        $data['packet_loss']
    );

    // Execute the statement
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $response = [
        'status' => 'success',
        'message' => 'Data inserted successfully',
        'data_raspi_id' => $stmt->insert_id
    ];
    http_response_code(200);

    // Close statement and connection
    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    $response = [
        'status' => 'error',
        'message' => $e->getMessage()
    ];
    http_response_code(500);
}

// Send response
echo json_encode($response);
