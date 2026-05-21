// BookHive - Main JS
document.addEventListener('DOMContentLoaded', () => {

    // Auto-hide flash messages
    const flash = document.querySelector('.flash');
    if (flash) {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transition = 'opacity 0.5s';
            setTimeout(() => flash.remove(), 500);
        }, 3500);
    }

    // Reading progress: save scroll position
    const readerContent = document.querySelector('.reader-content');
    if (readerContent) {
        const bookId = document.body.dataset.bookId;
        const chapterId = document.body.dataset.chapterId;

        // Track reading
        let readingTimer = null;
        const markRead = () => {
            if (bookId && chapterId) {
                fetch(`/bookhive/api/progress.php?book_id=${bookId}&chapter_id=${chapterId}`, { method: 'POST' });
            }
        };

        // Auto-mark as reading after 5 seconds on page
        readingTimer = setTimeout(markRead, 5000);
    }

    // Confirm delete
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', (e) => {
            if (!confirm(el.dataset.confirm)) e.preventDefault();
        });
    });
});
