<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$db = connect();

switch ($_SERVER["REQUEST_METHOD"]) {
    case 'GET':
        getUser($db);
        break;
    case 'POST':
        createUser($db);
        break;
    case 'PUT':
        updateUser($db);
        break;
    /*case 'DELETE':
        deleteUser($db);
        break;*/
    default:
        echo json_encode(["message" => "Method Not Allowed"]);
        break;
}

// Fetch user details
function getUser($db)
{
    try {
        $session = SessionManager::validateSession();
        $userId = $session ? $session['user_id'] : null;

        if ($userId) {
            $stmt = $db->prepare("SELECT UserID, FirstName, LastName, Mail, BirthDate, Place, ImagePath FROM BasicInfo WHERE UserID = :id");
            $stmt->execute(['id' => $userId]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data) {
                // Include CSRF tokens for hydration
                require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';
                CSRF::init();
                $data['csrfTokens'] = [
                    'default' => CSRF::getToken('default'),
                    'login' => CSRF::getToken('login'),
                    'contact_us' => CSRF::getToken('contact_us')
                ];
                $data['isLoggedIn'] = true;
                echo json_encode($data);
                return;
            }
        }

        // Even if not logged in, we might need CSRF for contact form
        require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';
        CSRF::init();
        echo json_encode([
            "isLoggedIn" => false,
            "csrfTokens" => [
                'default' => CSRF::getToken('default'),
                'login' => CSRF::getToken('login'),
                'contact_us' => CSRF::getToken('contact_us')
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Internal Server Error", "details" => $e->getMessage()]);
    }
}

// Create new user
function createUser($db)
{
    /* TBC
    $data = json_decode(file_get_contents("php://input"), true);
    $stmt = $db->prepare("INSERT INTO users (name, email) VALUES (:name, :email)");
    if ($stmt->execute(['name' => $data['name'], 'email' => $data['email']])) {
        echo json_encode(["message" => "User created"]);
    } else {
        echo json_encode(["message" => "User creation failed"]);
    }
    */
}

// Update user details
// Use case: updating information
function updateUser($db)
{
    /* TBC
    parse_str(file_get_contents("php://input"), $data);
    $stmt = $db->prepare("UPDATE users SET name = :name, email = :email WHERE id = :id");
    if ($stmt->execute(['name' => $data['name'], 'email' => $data['email'], 'id' => $data['id']])) {
        echo json_encode(["message" => "User updated"]);
    } else {
        echo json_encode(["message" => "User update failed"]);
    }
    */
}

// Delete a user
// Use case: N/A
function deleteUser($db)
{
    /* TBC
    parse_str(file_get_contents("php://input"), $data);
    $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
    if ($stmt->execute(['id' => $data['id']])) {
        echo json_encode(["message" => "User deleted"]);
    } else {
        echo json_encode(["message" => "User deletion failed"]);
    }
    */
}
