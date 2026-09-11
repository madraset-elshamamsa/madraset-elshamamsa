export async function contrastFailures(page) {
    return page.evaluate(() => {
        const rgb = value => (value.match(/[\d.]+/g) || []).map(Number);
        const luminance = color => color.slice(0, 3).map(value => {
            value /= 255;
            return value <= .04045 ? value / 12.92 : ((value + .055) / 1.055) ** 2.4;
        }).reduce((sum, value, i) => sum + value * [.2126, .7152, .0722][i], 0);
        const failures = [];
        for (const element of document.querySelectorAll('.el-conversation *')) {
            if (!element.getClientRects().length || ![...element.childNodes].some(node => node.nodeType === 3 && node.textContent.trim())) continue;
            const style = getComputedStyle(element);
            let background = [255, 255, 255];
            const ancestors = [];
            for (let parent = element; parent; parent = parent.parentElement) ancestors.push(parent);
            for (const parent of ancestors.reverse()) {
                const color = rgb(getComputedStyle(parent).backgroundColor);
                const alpha = color[3] ?? 1;
                background = background.map((value, i) => color[i] * alpha + value * (1 - alpha));
            }
            const color = rgb(style.color);
            const alpha = color[3] ?? 1;
            const foreground = luminance(color.map((value, i) => value * alpha + background[i] * (1 - alpha)));
            const back = luminance(background);
            const ratio = (Math.max(foreground, back) + .05) / (Math.min(foreground, back) + .05);
            const large = parseFloat(style.fontSize) >= 24 || (parseFloat(style.fontSize) >= 18.667 && parseInt(style.fontWeight) >= 700);
            if (ratio < (large ? 3 : 4.5)) failures.push({ text: element.textContent.trim().slice(0, 45), ratio, backgrounds: ancestors.map(node => [node.tagName, node.className, getComputedStyle(node).backgroundColor]) });
        }
        return failures;
    });
}
