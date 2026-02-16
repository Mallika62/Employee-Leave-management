// Toggle the sidebar on small screens
document.getElementById("toggleButton").addEventListener("click", function() {
    var navbar = document.querySelector(".navbar");
    navbar.classList.toggle("open");
});

// Handle dropdown menu visibility on click
var dropdowns = document.querySelectorAll(".dropdown");

dropdowns.forEach(function(dropdown) {
    dropdown.addEventListener("click", function(event) {
        // Prevent default behavior
        event.stopPropagation();

        // Close any open dropdowns except the one clicked
        dropdowns.forEach(function(otherDropdown) {
            if (otherDropdown !== dropdown) {
                otherDropdown.querySelector(".dropdown-content").style.display = "none";
            }
        });

        // Toggle the visibility of the dropdown content
        var dropdownContent = dropdown.querySelector(".dropdown-content");
        if (dropdownContent.style.display === "block") {
            dropdownContent.style.display = "none";
        } else {
            dropdownContent.style.display = "block";
        }
    });
});

// Close dropdown if clicked outside
window.addEventListener("click", function(event) {
    dropdowns.forEach(function(dropdown) {
        dropdown.querySelector(".dropdown-content").style.display = "none";
    });
});