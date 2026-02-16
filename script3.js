// Initial state for sidebar (set to true to indicate it's initially open)
let isSidebarOpen = true;

document.getElementById('menuIcon').addEventListener('click', function () {
    const navbar = document.getElementById('navbar');
    const content = document.querySelector('.content');
    isSidebarOpen = !isSidebarOpen;  // Toggle state

    // Toggle sidebar open/close
    if (isSidebarOpen) {
        navbar.classList.add('open');
        content.style.marginLeft = '250px';
    } else {
        navbar.classList.remove('open');
        content.style.marginLeft = '0';
    }
});

// Initially display the sidebar and adjust content margin
document.getElementById('navbar').classList.add('open');
document.querySelector('.content').style.marginLeft = '250px';

document.getElementById('departmentLink').addEventListener('click', function () {
    const departmentDropdown = document.getElementById('departmentDropdown');
    departmentDropdown.style.display = departmentDropdown.style.display === 'block' ? 'none' : 'block';
});

document.getElementById('leaveTypeLink').addEventListener('click', function () {
    const leaveTypeDropdown = document.getElementById('leaveTypeDropdown');
    leaveTypeDropdown.style.display = leaveTypeDropdown.style.display === 'block' ? 'none' : 'block';
});