// Function to fetch leave data
async function fetchLeaveData() {
    try {
        const response = await fetch('backend/getLeaves.php');
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const leaves = await response.json();
        populateDashboard(leaves);
    } catch (error) {
        console.error('Error fetching leave data:', error);
    }
}

// Function to populate dashboard counts and leave history table
function populateDashboard(leaves) {
    let appliedCount = 0;
    let approvedCount = 0;
    let rejectedCount = 0;
    const leaveTableBody = document.querySelector('#leavesHistory tbody');

    // Clear existing table rows
    leaveTableBody.innerHTML = '';

    leaves.forEach(leave => {
        // Update counts based on leave status
        switch (leave.leave_status) {
            case 'Applied':
                appliedCount++;
                break;
            case 'Approved':
                approvedCount++;
                break;
            case 'Rejected':
                rejectedCount++;
                break;
            default:
                break;
        }

        // Create table row
        const row = document.createElement('tr');

        row.innerHTML = `
            <td>${escapeHTML(leave.leave_type)}</td>
            <td>${escapeHTML(leave.leave_status)}</td>
            <td>${formatDate(leave.start_date)}</td>
            <td>${formatDate(leave.end_date)}</td>
            <td>${escapeHTML(leave.reason)}</td>
        `;

        leaveTableBody.appendChild(row);
    });

    // Update counts in dashboard
    document.getElementById('appliedCount').textContent = appliedCount;
    document.getElementById('approvedCount').textContent = approvedCount;
    document.getElementById('rejectedCount').textContent = rejectedCount;
}

// Helper function to format dates (optional enhancement)
function formatDate(dateStr) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    const dateObj = new Date(dateStr);
    return dateObj.toLocaleDateString(undefined, options);
}
