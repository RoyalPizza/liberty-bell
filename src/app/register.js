const START_STEP = 1;
const END_STEP = 4;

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

function registerFormStep1Submitted(e) {
    e.preventDefault();

    const selected = document.querySelector('input[name="pricing"]:checked');
    if (selected) {
        showStep(2);
    }
}

async function registerFormStep2Submitted(e) {
    e.preventDefault();

    // validate inputs
    const emailInput = document.getElementById('email');
    const emailError = validateEmail(emailInput);
    emailInput.setCustomValidity(emailError);

    const companyInput = document.getElementById('company');
    const companyError = validateCompany(companyInput);
    companyInput.setCustomValidity(companyError);

    const subscriptionId = document.querySelector('input[name="pricing"]:checked').id;
    let subscription = 0;
    switch (subscriptionId) {
        case 'trial':
            subscription = 1;
            break;
        case 'monthly':
            subscription = 2;
            break;
        case 'annually':
            subscription = 3;
            break;
        default:
            subscription = 0;
    }

    if (!e.target.reportValidity()) {
        return;
    }

    // send registration info to server
    const email = emailInput.value.trim();
    const company = companyInput.value.trim();
    const response = await fetch('../api/register/start-registration.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, company, subscription })
    });

    if (!response.ok) {
        // TODO: handle this
        alert("THE ALIENS HAVE INVADED");
        return;
    }

    const data = await response.json();
    if (data.success) {
        alert(data.success);
        showStep(3);
    } else if (data.error) {
        alert(data.error);
    } else {
        alert('No reponse?');
    }
}

async function registerFormStep3Submitted(e) {
    e.preventDefault();

    // validate inputs
    const emailInput = document.getElementById('email');
    const emailError = validateEmail(emailInput);
    emailInput.setCustomValidity(emailError);

    const subscriptionId = document.querySelector('input[name="pricing"]:checked').id;
    let subscription = 0;
    switch (subscriptionId) {
        case 'trial':
            subscription = 1;
            break;
        case 'monthly':
            subscription = 2;
            break;
        case 'annually':
            subscription = 3;
            break;
        default:
            subscription = 0;
    }

    const emailCodeInput = document.getElementById('email_code');
    // TODO: perform client side validation

    if (!e.target.reportValidity()) {
        return;
    }

    // send registration info to server
    const email = emailInput.value.trim();
    const emailCode = emailCodeInput.value.trim();
    const response = await fetch('../api/register/confirm-email.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, emailCode })
    });

    if (!response.ok) {
        // TODO: handle this
        alert("THE ALIENS HAVE INVADED");
        return;
    }

    const data = await response.json();
    if (data.success) {
        alert(data.success);
        showStep(4);
    } else if (data.error) {
        alert(data.error);
    } else {
        alert('No reponse?');
    }
}

function showStep(step) {
    // TODO: make make this a constant so its more obvious
    for (let i = START_STEP; i <= END_STEP; i++) {
        let id = "register_step" + i;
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
    document.getElementById('register_step1_form').addEventListener('submit', registerFormStep1Submitted);
    document.getElementById('register_step2_form').addEventListener('submit', registerFormStep2Submitted);
    document.getElementById('register_step3_form').addEventListener('submit', registerFormStep3Submitted);
    showStep(1);
}

// Call setup function when the DOM is fully loaded
document.addEventListener('DOMContentLoaded', setup);