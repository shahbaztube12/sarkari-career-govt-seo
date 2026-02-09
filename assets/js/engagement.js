// assets/js/engagement.js

document.addEventListener('DOMContentLoaded', () => {
    loadSavedExams();
    checkNotificationPermission();
});

// 1. Save Exam Feature (LocalStorage)
function toggleSave(id) {
    let saved = JSON.parse(localStorage.getItem('savedExams') || '[]');
    const index = saved.indexOf(id);

    if (index === -1) {
        saved.push(id);
        alert("Exam Saved! You can check it in 'My Saved Exams'.");
    } else {
        saved.splice(index, 1);
    }

    localStorage.setItem('savedExams', JSON.stringify(saved));
    updateSaveButtons();
}

function updateSaveButtons() {
    let saved = JSON.parse(localStorage.getItem('savedExams') || '[]');
    document.querySelectorAll('.save-btn').forEach(btn => {
        const id = parseInt(btn.getAttribute('data-id'));
        if (saved.includes(id)) {
            btn.innerHTML = '★'; // Saved
            btn.style.color = '#ffc107';
        } else {
            btn.innerHTML = '☆'; // Not Saved
            btn.style.color = '#888';
        }
    });
}

function loadSavedExams() {
    updateSaveButtons();
}

// 2. Notification Logic (Mock for now, scalable later)
function checkNotificationPermission() {
    if (!localStorage.getItem('pushPromptShown')) {
        setTimeout(() => {
            if (confirm("🔔 Get Instant Alerts for New Sarkari Jobs & Results?")) {
                // Request Permission (Mock)
                console.log("User accepted alerts");
                alert("You will now receive notifications!");
            }
            localStorage.setItem('pushPromptShown', 'true');
        }, 5000); // Show after 5 seconds
    }
}
