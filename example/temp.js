async function send_to_server() {
    // create a string varialbe holding json data
    const jsondata = JSON.stringify({
        email: 'heather@evil.com',
        company: 'clx'
    });
    console.debug("packaged data to send to server");

    // create a varaible that represeents the "HTTP" object
    // basically the data that the browser needs to send data over the network
    const requestdata = {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: jsondata
    };
    console.debug("built http object");

    // call fetch which performs the call to the server
    // await simply says "wait for this to finish"
    console.debug("sending data to server");
    const response = await fetch('api/example.php', requestdata);
    console.debug("data successfully sent to server");

    console.debug("reading response from the server");
    console.debug(response);
    console.debug(response.json());
}

// Call the function
send_to_server();