/**
 * Validates an email/username input value.
 * @param {HTMLInputElement} input
 * @returns {string} An error message, or an empty string if valid.
 */
function validateEmail(input) {
    const email = input.value.trim();
    let error = '';

    if (input.validity.typeMismatch) {
        error = 'Invalid email format.';
    } else if (email.length > 254) {
        error = 'Email must be 254 characters or fewer.';
    } else if (/\s/.test(email)) {
        error = 'Email must not contain spaces.';
    }

    return error;
}

/**
 * Validates a password field.
 * @param {HTMLInputElement} input
 * @returns {string} An error message, or an empty string if valid.
 */
function validatePassword(input) {
    const password = input.value.trim();
    let error = '';

    if (password.length === 0) {
        error = 'Password is required.';
    } else if (password.length < 12) {
        error = 'Password must be at least 12 characters long.';
    } else if (password.length > 128) {
        error = 'Password must be 128 characters or fewer.';
    } else if (/\s/.test(input.value)) {
        error = 'Password must not contain spaces.';
    }

    return error;
}

/**
 * Handles changes to an input field intended for email or username validation.
 * Lets the browser handle built-in HTML5 validation (e.g., `type="email"`).
 *
 * @param {Event} e - The input or change event triggered by the user.
 * @returns {void}
 */
function usernameInputChanged(e) {
    if (!(e.target instanceof HTMLInputElement)) { return; }
    const error = validateEmail(e.target);
    e.target.setCustomValidity(error);
}

/**
 * Handles input events for the password field.
 *
 * Implements OWASP-aligned validation rules:
 *  - Minimum length of 12 characters (recommended baseline)
 *  - Maximum length of 128 characters (to avoid abuse)
 *  - Rejects whitespace-only or leading/trailing spaces
 *  - Optional: checks for at least one letter and one number/symbol
 *  - Avoids overly restrictive composition rules (per OWASP guidance)
 *
 * @param {Event} e - The input or change event triggered by the user.
 * @returns {void}
 */
function passwordInputChanged(e) {
    if (!(e.target instanceof HTMLInputElement)) { return; }
    const error = validatePassword(e.target);
    e.target.setCustomValidity(error);
}

async function registerFormSubmitted(e) {
    e.preventDefault();

    const emailInput = document.getElementById('email');
    const emailError = validateEmail(emailInput);
    emailInput.setCustomValidity(emailError);

    const passwordInput = document.getElementById('password');
    const passwordError = validatePassword(passwordInput);
    passwordInput.setCustomValidity(passwordError);

    if (!e.target.reportValidity()) {
        return;
    }

    const email = emailInput.value.trim();
    const password = passwordInput.value.trim();
    const response = await fetch('/api/auth/register.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password })
    });

    const data = await response.json();
    if (data.success) {
        window.location.href = '/Home.html';
    } else if (data.invalid) {
        // server says invalid, which means dupilcate email
        alert('invalid');
    } else if (data.error) {
        alert(data.error);
    } else {
        alert('Register failed.');
    }
}

function setup() {
    document.getElementById('email').addEventListener('input', usernameInputChanged);
    document.getElementById('password').addEventListener('input', passwordInputChanged);
    document.getElementById('registerForm').addEventListener('submit', registerFormSubmitted);
}

// Call setup function when the DOM is fully loaded
document.addEventListener('DOMContentLoaded', setup);