/**
 * Instagram share button on blog posts (see share-links.blade.php).
 *
 * Instagram cannot receive a link from a web page directly, so:
 * - on phones and tablets the device's own share menu opens, where the
 *   visitor can pick Instagram (or any other app);
 * - elsewhere the post link is copied and Instagram opens in a new tab,
 *   with a short note saying the link is ready to paste.
 *
 * Without JavaScript the button simply opens Instagram.
 */
const TOUCH_QUERY = '(pointer: coarse)';
const NOTE_TEXT = 'Link copied. Paste it in Instagram.';
const NOTE_CLASSES =
    'absolute top-full right-0 z-10 mt-2 w-max max-w-[14rem] rounded bg-ink px-3 py-2 text-left text-xs text-white shadow-lg';
const NOTE_DURATION_MS = 3500;

export function initShareLinks() {
    document.querySelectorAll('[data-share-instagram]').forEach((button) => {
        button.addEventListener('click', (event) => {
            const { shareUrl: url, shareTitle: title } = button.dataset;

            if (navigator.share && window.matchMedia(TOUCH_QUERY).matches) {
                event.preventDefault();
                navigator.share({ title, url }).catch(() => {});
                return;
            }

            // Let the link open Instagram, and copy the post link alongside.
            navigator.clipboard
                ?.writeText(url)
                .then(() => showNote(button))
                .catch(() => {});
        });
    });
}

function showNote(button) {
    button.parentElement.querySelector('[data-share-note]')?.remove();

    const note = document.createElement('span');
    note.setAttribute('role', 'status');
    note.dataset.shareNote = '';
    note.className = NOTE_CLASSES;
    note.textContent = NOTE_TEXT;

    button.after(note);
    window.setTimeout(() => note.remove(), NOTE_DURATION_MS);
}
