export function createTranslator(translations = {}) {
    return (key, replace = {}) => {
        let line = translations[key] ?? key;

        for (const [token, value] of Object.entries(replace)) {
            line = line.replaceAll(`:${token}`, String(value));
        }

        return line;
    };
}
