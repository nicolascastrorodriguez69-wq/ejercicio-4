class StringHelper {
    truncate(text, maxLength, suffix = "...") {
        if (maxLength <= 0) {
            throw new Error("El límite debe ser un número positivo mayor a cero.");
        }

        if (text.length <= maxLength) {
            return text;
        }

        return text.substring(0, maxLength) + suffix;
    }

    toSlug(text) {
        return text
            .toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9\-]/g, '')
            .replace(/-+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    countWords(text) {
        if (!text || text.trim() === '') {
            return 0;
        }

        return text.trim().split(/\s+/).length;
    }
}

module.exports = StringHelper;