<?php
require_once __DIR__ . '/config.php';

session_start();

// Allow only proper methods
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET' && isset($_GET['check'])) {
    if (isset($_SESSION['user'])) {
        sendResponse(['authenticated' => true, 'user' => $_SESSION['user']]);
    } else {
        sendResponse(['authenticated' => false], 401);
    }
}

// Login (POST)
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        sendResponse(['success' => false, 'error' => 'Invalid payload'], 400);
    }

    // Logout action
    if (isset($input['action']) && $input['action'] === 'logout') {
        session_unset();
        session_destroy();
        sendResponse(['success' => true]);
    }

    $username = isset($input['username']) ? trim($input['username']) : '';
    $password = isset($input['password']) ? $input['password'] : '';

    if ($username === '' || $password === '') {
        sendResponse(['success' => false, 'error' => 'Username dan password diperlukan'], 400);
    }

    try {
        $conn = getConnection();

        // Attempt to find user in `users` or `admin` table (check table existence first)
        $user = null;
        try {
            $tbl = $conn->query("SHOW TABLES LIKE 'users'");
            if ($tbl && $tbl->fetch()) {
                $stmt = $conn->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
                $stmt->execute([':u' => $username]);
                $user = $stmt->fetch();
            }
        } catch (PDOException $e) {
            // ignore and try fallback
            $user = null;
        }

        if (!$user) {
            try {
                $tbl2 = $conn->query("SHOW TABLES LIKE 'admin'");
                if ($tbl2 && $tbl2->fetch()) {
                    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = :u LIMIT 1");
                    $stmt->execute([':u' => $username]);
                    $user = $stmt->fetch();
                }
            } catch (PDOException $e) {
                // ignore fallback error
                $user = null;
            }
        }

        if ($user) {
            // Try password verification: support hashed and plaintext
            $hash = isset($user['password']) ? $user['password'] : (isset($user['Password']) ? $user['Password'] : '');
            $ok = false;
            if ($hash !== '') {
                if (password_verify($password, $hash)) {
                    $ok = true;
                } elseif ($password === $hash) {
                    // plaintext fallback
                    $ok = true;
                }
            }

            if ($ok) {
                // set session user (hide password)
                unset($user['password']); unset($user['Password']);
                $_SESSION['user'] = $user;
                sendResponse(['success' => true, 'user' => $user]);
            } else {
                sendResponse(['success' => false, 'error' => 'Kredensial salah'], 401);
            }
        } else {
            // No users table: provide a development fallback (admin/admin)
            if ($username === 'admin' && $password === 'admin') {
                $user = ['username' => 'admin', 'name' => 'Administrator'];
                $_SESSION['user'] = $user;
                sendResponse(['success' => true, 'user' => $user]);
            }

            sendResponse(['success' => false, 'error' => 'User tidak ditemukan'], 404);
        }

    } catch (Exception $e) {
        sendResponse(['success' => false, 'error' => 'Server error: ' . $e->getMessage()], 500);
    }

}

// Unsupported methods
sendResponse(['success' => false, 'error' => 'Method not allowed'], 405);

?>
