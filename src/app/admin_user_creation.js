
async function userCreationFormSubmitted(e) {
    e.preventDefault();

    const form = document.getElementById('userCreationForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    // convert to numbers instead of strings
    if (data.hourlyCost !== '') {
        data.hourlyCost = parseFloat(data.hourlyCost);
    } else {
        data.hourlyCost = null; // or 0, depending on your needs
    }

    if (data.userID !== '') {
        data.userID = parseInt(data.userID, 10);
    } else {
        data.userID = null;
    }

    // clean up empty strings
    data.middleName = data.middleName || null;
    data.notes = data.notes || null;

    const request = {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    };

    try {
        const response = await fetch('../api/admin/users.php', request);
        
        if (!response.ok) {
            // TODO: talk to Tim about how we want to handle errors
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        // TODO: server only resopnds with http status code. 
        // Need to decide if I nav back to table or... refresh this bage with a toast?
    } catch (error) {
        console.error('Failed to submit users: ', error);
    }

}

function setup() {
    document.getElementById('userCreationForm').addEventListener('submit', userCreationFormSubmitted);
}

document.addEventListener('DOMContentLoaded', setup);