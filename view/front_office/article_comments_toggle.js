document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggleCommentsBtn');
    const commentsSection = document.getElementById('commentsSection');

    if (toggleBtn && commentsSection) {
        toggleBtn.addEventListener('click', function() {
            if (commentsSection.style.display === 'none' || commentsSection.style.display === '') {
                commentsSection.style.display = 'block';
                toggleBtn.textContent = 'Hide Comments';
            } else {
                commentsSection.style.display = 'none';
                toggleBtn.textContent = 'Show Comments';
            }
        });
    }
});
