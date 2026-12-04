/**
 * Convert a YouTube or Google Drive URL into an embeddable iframe URL.
 * Returns null if the URL is not a recognized YouTube or Google Drive link.
 *
 * @param {string|null|undefined} rawUrl
 * @returns {string|null}
 */
export function getVideoEmbedUrl(rawUrl) {
    if (!rawUrl || typeof rawUrl !== 'string') return null;
    const url = rawUrl.trim();

    // YouTube: watch?v=ID, youtu.be/ID, shorts/ID
    const ytMatch = url.match(/(?:youtube\.com\/(?:watch\?v=|shorts\/|embed\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
    if (ytMatch && ytMatch[1]) {
        return `https://www.youtube.com/embed/${ytMatch[1]}`;
    }

    // Google Drive: drive.google.com/file/d/ID/...
    const gdMatch = url.match(/drive\.google\.com\/file\/d\/([A-Za-z0-9_-]+)/);
    if (gdMatch && gdMatch[1]) {
        return `https://drive.google.com/file/d/${gdMatch[1]}/preview`;
    }

    return null;
}

