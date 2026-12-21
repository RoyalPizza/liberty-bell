function createUserCell(row, value) {
    const cell = document.createElement("td");
    cell.textContent = value;
    row.appendChild(cell);
}

async function loadUsers() {
    const request = {
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
    };

    try {
        const response = await fetch('../api/admin/users.php', request);

        if (!response.ok) {
            // TODO: talk to Tim about how we want to handle errors
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        const users = await response.json();
        if (!users) {
            // TODO: talk to Tim about how we want to handle errors
            throw new Error(`JSON Decode error!`);
        }

        const tableBody = document.getElementById("users");
        tableBody.innerHTML = '';
        for (const user of users) {
            console.log(user);
            const row = document.createElement("tr");

            createUserCell(row, user.email);
            createUserCell(row, user.first_name);
            createUserCell(row, user.middle_name);
            createUserCell(row, user.last_name);
            createUserCell(row, user.position);
            createUserCell(row, user.department);
            createUserCell(row, user.hourly_cost);
            createUserCell(row, user.role);
            createUserCell(row, user.active);
            createUserCell(row, user.notes);
            tableBody.appendChild(row);
        }
    }
    catch (error) {
        console.error('Failed to load databases: ', error);
    }
}

function setup() {
    loadUsers();
}

document.addEventListener('DOMContentLoaded', setup);