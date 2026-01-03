// Show a confirm popup on logout button click
function confirmLogout(event) {
    if (!confirm("Are you sure you want to logout?")) {
        event.preventDefault(); // Cancel action
    }
}

// Example: Display success message dynamically
function showSuccess(msg) {
    alert(msg);
}
