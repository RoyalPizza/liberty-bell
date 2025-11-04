function logout() {
    // TODO: call logout.php
}

async function UpdateUser() {
    const response = await fetch('../api/users/whoami.php', {
        method: 'GET',
        credentials: 'include'
    });
    if (response.status === 401) {
        window.location.href = '/login.html';
    }
    const data = await response.json();
    if (data.email) {
        document.getElementById('currentUser').innerText = data.email; 
    }
}

function setup() {
    // document.getElementById('currentUser').innerText = 'Bro';
    UpdateUser();
}

// Call setup function when the DOM is fully loaded
document.addEventListener('DOMContentLoaded', setup);