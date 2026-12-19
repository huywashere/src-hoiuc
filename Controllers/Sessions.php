<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Ho_Chi_Minh');

$_Login = null;
$_Users = $_SESSION['account'] ?? null;
$_Ip = $_SERVER['REMOTE_ADDR'];

function fetchUserData($conn, $Username)
{
    $stmt = $conn->prepare("SELECT * FROM account WHERE username = :username");
    $stmt->bindValue(":username", $Username, PDO::PARAM_STR);
    $stmt->execute();
    $user_arr = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user_arr) {
        return null;
    }

    $user_data = [];
    foreach ($user_arr as $key => $value) {
        $user_data[$key] = ($value !== null) ? htmlspecialchars($value) : '';
    }

    return [
        "_id" => $user_data['id'],
        "_admin" => $user_data['is_admin'],
        "_user" => $user_data['username'],
        "_Pass" => $user_data['password'],
        // "_gmail" => $user_data['gmail'],
        "_coin" => $user_data['vnd'],
        "_tcoin" => $user_data['tongnap'],
        "_tcointuan" => $user_data['tongnap'],
        "_status" => $user_data['active'],
    ];
}

function sanitizeUserData($data)
{
    if ($data === null) {
        return null;
    } elseif (is_array($data)) {
        return array_map('sanitizeUserData', $data);
    } else {
        return htmlspecialchars($data);
    }
}

if ($_Users !== null && $conn !== null) {
    $_Login = "on";
    $user_data = fetchUserData($conn, $_Users);
    if ($user_data === null) {
        $_Login = null;
        unset($_SESSION['account']);
    } else {
    $user_sanitized = sanitizeUserData($user_data);
    $_Admin = $user_sanitized['_admin'];
    $_Id = $user_sanitized['_id'];
    $_Username = $user_sanitized["_user"];
    $_Password = $user_sanitized["_Pass"];
    // $_Email = $user_sanitized["_gmail"];
    $_Coins = $user_sanitized["_coin"];
    $_TCoins = $user_sanitized["_tcoin"];
    $_TCoinstuan = $user_sanitized["_tcointuan"];
    $_Status = $user_sanitized["_status"];
    }
}

function formatMoney($number)
{
    if (!is_numeric($number) || $number === null) {
        return '0 VNĐ';
    }

    $suffix = '';
    if ($number >= 1000000000000) {
        $number /= 1000000000000;
        $suffix = ' Tỷ';
    } elseif ($number >= 1000000000) {
        $number /= 1000000000;
        $suffix = ' Tỷ';
    } elseif ($number >= 1000000) {
        $number /= 1000000;
        $suffix = ' Triệu';
    } elseif ($number >= 1000) {
        $number /= 1000;
        $suffix = ' K';
    }

    return number_format($number) . $suffix;
}

function isValidInput($input)
{
    return preg_match('/^[a-zA-Z0-9_]+$/', $input) && strlen($input) <= 255;
}

function validateCaptcha($input, $captchaText)
{
    return strtoupper($input) === strtoupper($captchaText);
}

function generateCaptcha($length = 6)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $captcha = '';
    for ($i = 0; $i < $length; $i++) {
        $captcha .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $captcha;
}

if (!isset($_POST["captcha"])) {
    $_SESSION['captcha'] = generateCaptcha(6);
}

function checkExistingUsername($conn, $Usernamee)
{
    $stmt = $conn->prepare("SELECT COUNT(*) FROM account WHERE username = :username");
    $stmt->bindValue(':username', $Usernamee, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchColumn() > 0;
}

function checkExistingEmail($conn, $Email)
{
    $stmt = $conn->prepare("SELECT COUNT(*) FROM account WHERE email = :email");
    $stmt->bindValue(':email', $Email, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchColumn() > 0;
}

function insertAccount($conn, $Username, $Password, $IPAddress)
{
    $stmt = $conn->prepare("INSERT INTO account (username, password, email, ip_address, token, xsrf_token, newpass) VALUES (:account, :password, '', :ip_address, '', '', '')");
    $stmt->bindValue(':account', $Username, PDO::PARAM_STR);
    $stmt->bindValue(':password', $Password, PDO::PARAM_STR);
    $stmt->bindValue(':ip_address', $IPAddress, PDO::PARAM_STR);
    return $stmt->execute();
}

function hasIPBeenUsedForReferral($conn, $IP)
{
    $query = "SELECT idRef FROM referrals WHERE IP = ?";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(1, $IP, PDO::PARAM_STR);
    $stmt->execute();
    $idRef = $stmt->fetchColumn();
    $stmt->closeCursor();

    return $idRef;
}
function checkReferralAlreadyAwarded($conn, $IP, $idRef)
{
    $query = "SELECT COUNT(*) FROM referrals WHERE IP = ? AND idRef = ?";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(1, $IP, PDO::PARAM_STR);
    $stmt->bindValue(2, $idRef, PDO::PARAM_INT);
    $stmt->execute();
    $count = $stmt->fetchColumn();
    $stmt->closeCursor();

    return $count > 0;
}

function getReferrerIP($conn, $idRef)
{
    $query = "SELECT ip_address FROM account WHERE id = :idRef";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(':idRef', $idRef, PDO::PARAM_INT);
    $stmt->execute();
    $refIP = $stmt->fetchColumn();
    $stmt->closeCursor();

    return $refIP;
}

function updateReferralPoints($conn, $idRef)
{
    $query = "UPDATE account SET tichdiem = tichdiem + 1 WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(1, $idRef, PDO::PARAM_INT);
    $stmt->execute();
    $stmt->closeCursor();
}

function logReferral($conn, $IP, $idRef)
{
    $query = "INSERT INTO referrals (IP, idRef) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(1, $IP, PDO::PARAM_STR);
    $stmt->bindValue(2, $idRef, PDO::PARAM_INT);
    $stmt->execute();
    $stmt->closeCursor();
}

?>
