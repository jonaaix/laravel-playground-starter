const SHADES = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];

export function applyPrimary(palette) {
    for (const shade of SHADES) {
        if (palette) {
            document.documentElement.style.setProperty(`--color-primary-${shade}`, `var(--color-${palette}-${shade})`);
        } else {
            document.documentElement.style.removeProperty(`--color-primary-${shade}`);
        }
    }
}
