/**
 * Validates an email input value.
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
 * Validates an company input value.
 * @param {HTMLInputElement} input
 * @returns {string} An error message, or an empty string if valid.
 */
function validateCompany(input) {
    const company = input.value.trim();
    let error = '';
    return error;
}

/**
 * Handles changes to an input field intended for email validation.
 * Lets the browser handle built-in HTML5 validation (e.g., `type="email"`).
 *
 * @param {Event} e - The input or change event triggered by the user.
 * @returns {void}
 */
function emailInputChanged(e) {
    if (!(e.target instanceof HTMLInputElement)) { return; }
    const error = validateEmail(e.target);
    e.target.setCustomValidity(error);
}

/**
 * 
 *
 * @param {Event} e - The input or change event triggered by the user.
 * @returns {void}
 */
function companyInputChanged(e) {
    if (!(e.target instanceof HTMLInputElement)) { return; }
    const error = validateCompany(e.target);
    e.target.setCustomValidity(error);
}

async function registerFormSubmitted(e) {
    e.preventDefault();

    // validate inputs
    const emailInput = document.getElementById('email');
    const emailError = validateEmail(emailInput);
    emailInput.setCustomValidity(emailError);

    const companyInput = document.getElementById('company');
    const companyError = validatePassword(companyInput);
    companyInput.setCustomValidity(companyError);

    if (!e.target.reportValidity()) {
        return;
    }

    // send registration info to server
    const email = emailInput.value.trim();
    const company = companyInput.value.trim();
    const response = await fetch('api/register/confirm-email.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, company })
    });

    const data = await response.json();
    if (data.success) {
        alert("success");
        //window.location.href = '/Home.html';
    } else if (data.invalid) {
        // server says invalid, which means dupilcate email
        alert('invalid');
    } else if (data.error) {
        alert(data.error);
    } else {
        alert('Register failed.');
    }
}

function showStep(step) {
    for (let i = 0; i <= 6; i++) {
        let id = "register_step" + step;
        let div = document.getElementById(id);
        if (i == step) {
            div.classList.remove("hidden");
        } else {
            div.classList.add("hidden");
        }
    }
}

function setup() {
    document.getElementById('email').addEventListener('input', emailInputChanged);
    document.getElementById('company').addEventListener('input', companyInputChanged);
    document.getElementById('register_step2_form').addEventListener('submit', registerFormSubmitted);
    showStep(1);
}

// Call setup function when the DOM is fully loaded
document.addEventListener('DOMContentLoaded', setup);