export function iconFromMarkup(markup) {
    const svg = new DOMParser().parseFromString(markup, 'image/svg+xml').documentElement;

    if (svg.nodeName !== 'svg') {
        return null;
    }

    return {
        box: svg.getAttribute('viewBox') ?? '0 0 24 24',
        html: svg.innerHTML,
        stroke: svg.hasAttribute('stroke') ? svg.getAttribute('stroke-width') ?? true : false,
    };
}
