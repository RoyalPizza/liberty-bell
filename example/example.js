


async function exampleButtonClicked() {
    const jsondata = JSON.stringify({
        email: 'heather@evil.com',
        company: 'clx'
    });

    const requestdata = {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: jsondata
    };

    const response = await fetch('api/example.php', requestdata);


    // just make sure it sent okay
    if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
    }

    // parse the data returned (PHP -> JS)
    const data = await response.json();
    if (data.success) {
        alert(data.message);
    } else {
        alert('failure is not an option!');
    }
}

function setup() {
    // this attaches the buttons click event to our JS function
    document.getElementById('exampleButton').addEventListener('click', () => {
        exampleButtonClicked();
    });
}

// once the document finishes loading, do stuff
document.addEventListener('DOMContentLoaded', setup);