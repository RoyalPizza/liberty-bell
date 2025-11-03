<?php
require_once '../_global.php';

define('AUTH_TOKEN_ALGO', 'HS256');
define('AUTH_TOKEN_TYPE', 'JWT');
define('AUTH_TOKEN_SIG_ENCODE', 'sha256');
define('AUTH_ACCESS_TOKEN_TIMEOUT', 60); // 1800
define('AUTH_REFRESH_TOKEN_TIMEOUT', 1209600);
define('AUTH_ACCESS_TOKEN_NEAR_TIMEOUT', 10);
define('AUTH_REFRESH_TOKEN_NEAR_TIMEOUT', 60);

define('AUTH_ACCESS_TOKEN_COOKIE_NAME', 'accessToken');
define('AUTH_REFRESH_TOKEN_COOKIE_NAME', 'refreshToken');

// TODO: This is really a developer flag. Find a better way to handle this.
define('AUTH_AUTO_REFRESH_TOKEN', true);

enum TokenState: int
{
    case Invalid = 1;
    case Expired = 2;
    case NearExpiration = 3;
    case Valid = 4;
}

function getTokenSecret()
{
    // TODO: implement real key gathering
    $secret = 'your-secret-key';
    return $secret;
}

/**
 * Encodes data in URL-safe base64 for JWT compatibility.
 *
 * @param string $data Data to encode
 * @return string URL-safe base64-encoded string
 */
function base64UrlEncode($data)
{
    //return base64_encode($data);
    // TODO: Decide if we want to support url friendly encodings.
    return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
}

function base64UrlDecode($data)
{
    //return base64_decode($data);
    // TODO: Decide if we want to support url friendly decodings.
    $data = str_replace(['-', '_'], ['+', '/'], $data);
    $padding = strlen($data) % 4;
    if ($padding) {
        $data .= str_repeat('=', 4 - $padding);
    }
    return base64_decode($data);
}

/**
 * Validates an email input.
 * Expects a trimmed string and checks for valid email format and length.
 * Returns an array indicating validity and, if valid, the email for DB use.
 *
 * @param string $email The email to validate
 * @return array ['valid' => bool, 'message' => string] or ['valid' => true, 'email' => string]
 */
function validateEmailInput($email)
{
    $cleanEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

    if ($cleanEmail === false) {
        return ['valid' => false, 'message' => 'Invalid email format'];
    } elseif (strlen($cleanEmail) > 254) {
        return ['valid' => false, 'message' => 'Email must be 254 characters or fewer.'];
    }

    return ['valid' => true, 'message' => 'Email is valid'];
}

/**
 * Validates a password input.
 * Expects a trimmed string and checks for emptiness, length, and no spaces.
 * Returns an array indicating validity and an error message if invalid.
 *
 * @param string $password The password to validate
 * @return array ['valid' => bool, 'message' => string]
 */
function validatePasswordInput($password)
{
    if (empty($password)) {
        return ['valid' => false, 'message' => 'Password is required.'];
    } elseif (strlen($password) < 12) {
        return ['valid' => false, 'message' => 'Password must be at least 12 characters long.'];
    } elseif (strlen($password) > 128) {
        return ['valid' => false, 'message' => 'Password must be 128 characters or fewer.'];
    } elseif (preg_match('/\s/', $password)) {
        return ['valid' => false, 'message' => 'Password must not contain spaces.'];
    }

    return ['valid' => true, 'message' => 'Password is valid.'];
}

/**
 * Builds a JWT access token for a user.
 * Expects a valid user UUID and returns a token or error.
 *
 * @param string $uuid The user ID
 * @return array ['token' => string] or ['error' => string]
 */
function buildAccessToken($uuid)
{
    if (empty($uuid)) {
        return ['error' => 'Invalid UUID'];
    }

    $secret = getTokenSecret();
    $exp = time() + AUTH_ACCESS_TOKEN_TIMEOUT;

    $accessHeader = ['alg' => AUTH_TOKEN_ALGO, 'typ' => AUTH_TOKEN_TYPE];
    $accessPayload = ['sub' => $uuid, 'exp' => $exp];

    $header = base64UrlEncode(json_encode($accessHeader));
    $payload = base64UrlEncode(json_encode($accessPayload));
    $signature = base64UrlEncode(hash_hmac(AUTH_TOKEN_SIG_ENCODE, "$header.$payload", $secret, true));
    $accessToken = "$header.$payload.$signature";

    return ['token' => $accessToken, 'exp' => $exp];
}

/**
 * Builds a JWT refresh token for a user.
 * Expects a valid user UUID and returns a token or error.
 *
 * @param string $uuid The user ID
 * @return array ['token' => string] or ['error' => string]
 */
function buildRefreshToken($uuid)
{
    if (empty($uuid)) {
        return ['error' => 'Invalid UUID'];
    }

    $secret = getTokenSecret();
    $exp = time() + AUTH_REFRESH_TOKEN_TIMEOUT;

    $refreshHeader = ['alg' => AUTH_TOKEN_ALGO, 'typ' => AUTH_TOKEN_TYPE];
    $refreshPayload = ['sub' => $uuid, 'exp' => $exp];

    $header = base64UrlEncode(json_encode($refreshHeader));
    $payload = base64UrlEncode(json_encode($refreshPayload));
    $signature = base64UrlEncode(hash_hmac(AUTH_TOKEN_SIG_ENCODE, "$header.$payload", $secret, true));
    $refreshToken = "$header.$payload.$signature";

    return ['token' => $refreshToken, 'exp' => $exp];
}

function createAuthCookies($accessToken, $accessTokenExp, $refreshToken, $refreshTokenExp)
{
    setcookie(AUTH_ACCESS_TOKEN_COOKIE_NAME, $accessToken, time() + AUTH_ACCESS_TOKEN_TIMEOUT, '/', '', true, true);
    setcookie(AUTH_REFRESH_TOKEN_COOKIE_NAME, $refreshToken, time() + AUTH_REFRESH_TOKEN_TIMEOUT, '/', '', true, true);
}

function removeAuthCookies()
{
    setcookie(AUTH_ACCESS_TOKEN_COOKIE_NAME, '', time() - 3600, '/', '', true, true);
    setcookie(AUTH_REFRESH_TOKEN_COOKIE_NAME, '', time() - 3600, '/', '', true, true);
}









// --------------------------------------------
// --------------------------------------------
// --------------------------------------------
// --------------------------------------------
// This section has alot of token processing code

function verifyAccess()
{
    // This function verifies the tokens to confirm they are valid
    // returns true/false. If false, control needs to navigate to login page

    $accessToken = parseAccessToken();

    if ($accessToken['state'] === TokenState::Invalid || $accessToken['state'] === TokenState::Expired) {
        removeAuthCookies();
        return false;
    }

    if ($accessToken['state'] === TokenState::NearExpiration) {
        $refreshToken = parseRefreshToken();

        if ($refreshToken['state'] === TokenState::Valid) {
            if (AUTH_AUTO_REFRESH_TOKEN) {
                refreshAuthToken($refreshToken);
            }
            return true;
        } else {
            removeAuthCookies();
            return false;
        }
    } else {
        // auth token is good
        return true;
    }
}

function parseAccessToken()
{
    // TODO: return an array of token data + token state here instead. (TokenState, Sub, Exp)

    $token = $_COOKIE[AUTH_ACCESS_TOKEN_COOKIE_NAME] ?? '';

    // Split JWT into header, payload, signature
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return ['state' => TokenState::Invalid, 'sub' => null, 'exp' => null, 'expiry' => NULL];
    }

    list($header, $payload, $signature) = $parts;

    // verify signiture
    $secret = getTokenSecret();
    $expectedSignature = base64UrlEncode(hash_hmac(AUTH_TOKEN_SIG_ENCODE, "$header.$payload", $secret, true));
    if ($signature !== $expectedSignature) {
        return ['state' => TokenState::Invalid, 'sub' => null, 'exp' => null, 'expiry' => NULL];
    }

    // decode the payload
    $decodedPayload = json_decode(base64UrlDecode($payload), true);
    if (!$decodedPayload || !isset($decodedPayload['sub']) || !isset($decodedPayload['exp'])) {
        return ['state' => TokenState::Invalid, 'sub' => null, 'exp' => null, 'expiry' => NULL];
    }

    // return token state
    $secondsTillExpiry = $decodedPayload['exp'] - time();
    if ($secondsTillExpiry < 0) {
        return ['state' => TokenState::Expired, 'sub' => $decodedPayload['sub'], 'exp' => $decodedPayload['exp'], 'expiry' => $secondsTillExpiry];
    } elseif ($secondsTillExpiry < AUTH_ACCESS_TOKEN_NEAR_TIMEOUT) {
        return ['state' => TokenState::NearExpiration, 'sub' => $decodedPayload['sub'], 'exp' => $decodedPayload['exp'], 'expiry' => $secondsTillExpiry];
    } else {
        return ['state' => TokenState::Valid, 'sub' => $decodedPayload['sub'], 'exp' => $decodedPayload['exp'], 'expiry' => $secondsTillExpiry];
    }
}

function parseRefreshToken()
{
    // TODO: return an array of token data + token state here instead. (TokenState, Sub, Exp)

    $token = $_COOKIE[AUTH_REFRESH_TOKEN_COOKIE_NAME] ?? '';

    // Split JWT into header, payload, signature
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return ['state' => TokenState::Invalid, 'sub' => null, 'exp' => null, 'expiry' => NULL];
    }

    list($header, $payload, $signature) = $parts;

    // verify signiture
    $secret = getTokenSecret();
    $expectedSignature = base64UrlEncode(hash_hmac(AUTH_TOKEN_SIG_ENCODE, "$header.$payload", $secret, true));
    if ($signature !== $expectedSignature) {
        return ['state' => TokenState::Invalid, 'sub' => null, 'exp' => null, 'expiry' => NULL];
    }

    // decode the payload
    $decodedPayload = json_decode(base64UrlDecode($payload), true);
    if (!$decodedPayload || !isset($decodedPayload['sub']) || !isset($decodedPayload['exp'])) {
        return ['state' => TokenState::Invalid, 'sub' => null, 'exp' => null, 'expiry' => NULL];
    }

    // return token state
    $secondsTillExpiry = $decodedPayload['exp'] - time();
    if ($secondsTillExpiry < 0) {
        return ['state' => TokenState::Expired, 'sub' => $decodedPayload['sub'], 'exp' => $decodedPayload['exp'], 'expiry' => $secondsTillExpiry];
    } elseif ($secondsTillExpiry < AUTH_REFRESH_TOKEN_NEAR_TIMEOUT) {
        return ['state' => TokenState::NearExpiration, 'sub' => $decodedPayload['sub'], 'exp' => $decodedPayload['exp'], 'expiry' => $secondsTillExpiry];
    } else {
        return ['state' => TokenState::Valid, 'sub' => $decodedPayload['sub'], 'exp' => $decodedPayload['exp'], 'expiry' => $secondsTillExpiry];
    }
}

function refreshAuthToken($refreshToken)
{
    if ($refreshToken['state'] === TokenState::Valid) {
        $uuid = $refreshToken['sub'];

        // TODO: Add database checks here to ensure uuid is all good

        $accessTokenResult = buildAccessToken($uuid);

        if (isset($accessTokenResult['error'])) {
            // TODO: handle this scenario
            return false;
        }

        setcookie(AUTH_ACCESS_TOKEN_COOKIE_NAME, $accessTokenResult['token'], $accessTokenResult['exp'], '/', '', true, true);
        return true;
    }

    return false;
}

function getTokenUUID()
{
    // This function assumes the token is valid
    $accessToken = parseAccessToken();
    return $accessToken['sub'];
}
