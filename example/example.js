async function exampleButtonClicked() {
    const response = await fetch('api/example.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },

        // this is how you send data from JS -> PHP
        body: JSON.stringify({
            email: 'heather@evil.com',
            company: 'clx'
        })
    });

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