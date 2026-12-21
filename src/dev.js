async function loadCookies() {
    const requestdata = {
        method: 'GET'
    };

    try {
        const response = await fetch('api/dev/cookie.php', requestdata);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const cookies = await response.json();
        if (!cookies) {
            throw new Error(`failed to deserialize databases.`);
        }

        document.getElementById("refreshTokenCookie").innerText = cookies.refreshToken;
        document.getElementById("accessTokenCookie").innerText = cookies.accessToken;
    } catch (error) {
        console.error('Failed to load databases: ', error);
    }
}

async function deleteCookies() {
    const requestdata = {
        method: 'DELETE'
    };

    try {
        const response = await fetch('api/dev/cookie.php', requestdata);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
    } catch (error) {
        console.error('Failed to delete cookies: ', error);
    }

    await loadCookies();
}

async function deleteDatabase() {
    const requestdata = {
        method: 'DELETE'
    };

    try {
        const response = await fetch('api/dev/db.php', requestdata);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
    } catch (error) {
        console.error('Failed to delete databases: ', error);
    }

    await loadDatabases();
}

async function loadDatabases() {
    const requestdata = {
        method: 'GET'
    };

    try {
        const response = await fetch('api/dev/db.php', requestdata);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const databases = await response.json();
        if (!databases) {
            throw new Error(`failed to deserialize databases.`);
        }

        const tableBody = document.getElementById("databases");
        tableBody.innerHTML = '';
        for (const database of databases) {
            console.debug(database);
            const row = document.createElement("tr");

            const dbnameCell = document.createElement("td");
            dbnameCell.textContent = database.dbname;

            const dbinfocell = document.createElement("td");
            dbinfocell.textContent = database.info;

            row.appendChild(dbnameCell);
            row.appendChild(dbinfocell);
            tableBody.appendChild(row);
        }
    } catch (error) {
        console.error('Failed to load databases: ', error);
    }
}

async function createDatabase() {
    const requestdata = {
        method: 'POST'
    };

    try {
        const response = await fetch('api/dev/db.php', requestdata);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
    } catch (error) {
        console.error('Failed to delete databse ' + accountNumber + ': ', error);
    }

    await loadDatabases();
}

async function loadDirectories() {
    const requestdata = {
        method: 'GET'
    };

    try {
        const response = await fetch('api/dev/directories.php', requestdata);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const directories = await response.json();
        if (!directories) {
            throw new Error(`failed to deserialize directories.`);
        }

        const dirList = document.getElementById("directories");
        dirList.innerHTML = "";
        for (const directory of directories) {
            const li = document.createElement("li");
            li.innerHTML = directory;
            dirList.appendChild(li);
        }
    } catch (error) {
        console.error('Failed to get directories: ', error);
    }
}

function setup() {
    document.getElementById("getCookiesButton").addEventListener("click", loadCookies);
    document.getElementById("deleteCookiesButton").addEventListener("click", deleteCookies);
    document.getElementById("getDatabasesButton").addEventListener("click", loadDatabases);
    document.getElementById("deleteDatabasesButton").addEventListener("click", deleteDatabase);
    document.getElementById("createDatabaseButton").addEventListener("click", createDatabase);
    loadCookies();
    loadDatabases();
    loadDirectories();
}

document.addEventListener('DOMContentLoaded', setup);