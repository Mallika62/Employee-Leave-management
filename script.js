document.getElementById('departmentForm').onsubmit = function(e) {
    e.preventDefault();  // Prevent form from reloading the page

    const xhr = new XMLHttpRequest();  // Create a new XMLHttpRequest object
    xhr.open('POST', 'adddepartmentback.php', true);  // Open a POST request to submit.php

    xhr.onload = function() {
        if (xhr.status === 200) {  // If the request was successful
            const response = JSON.parse(xhr.responseText);  // Parse the JSON response
            alert(response.message);  // Display the message
        } else {
            alert('An error occurred!');
        }
    };

    const formData = new FormData(this);  // Create a FormData object from the form
    xhr.send(formData);  // Send the form data to the server
};