<?php
/**
 * _validate.php
 * 
 * Contains functions for validating and sanitizing user input.
 */

require_once '_global.php';


function isValidSubscription($subscription) {
    // a hardcoded way to confirm a subscription is a valid value
    return $subscription > 0 && $subscription <= SUBSCRIPTION_ANNUALLY;
}

function isValidRegistrationStatus($status) {
    // a hardcoded way to confirm a regristation status is a valid value
    return $status > 0 && $status <= REGISTRATION_PAYMENT_FAILED;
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

function validateCompanyInput($company)
{
    if (empty($company)) {
        return ['valid' => false, 'message' => 'Company is required.'];
    }

    return ['valid' => true, 'message' => 'Company is valid.'];
}