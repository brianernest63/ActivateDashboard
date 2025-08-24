// Example: confirm before delete
function confirmDelete() {
    return confirm("Are you sure you want to delete this record?");
}

// Example: auto-hide success alerts
document.addEventListener("DOMContentLoaded", function () {
    let alerts = document.querySelectorAll(".alert-success");
    if (alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => alert.style.display = "none");
        }, 4000);
    }
});
