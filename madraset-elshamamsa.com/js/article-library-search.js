import { mountLibrarySearch } from './library-search.js?v=3';

const browse = document.querySelector('[data-article-library-browse]');
const articleTable = browse.querySelector('table');
const unit = browse.dataset.articleLibraryBrowse;
const categoryIndex = articleTable.dataset.articleCategoryColumn;
const textTemplate = document.createElement('template');

function plainText(value) {
    textTemplate.innerHTML = String(value ?? '').replace(/<br\s*\/?>|<\/p>/giu, ' ');
    return textTemplate.content.textContent.replace(/<br\s*\/?>|<\/p>/giu, ' ').trim();
}

// DataTables detaches rows outside the current page.
const records = Array.from(articleTable.querySelectorAll('[data-library-record]'), element => {
    const record = JSON.parse(element.dataset.libraryRecord);
    const preview = plainText(record.preview);
    return {
        ...record,
        title: plainText(record.title),
        keywords: plainText(record.keywords),
        metadata: plainText(record.metadata),
        preview,
        body: [preview, ...(record.body ?? []).map(plainText), ...(record.copticPassages ?? [])].filter(Boolean),
        element,
    };
});

document.querySelectorAll('img[data-lazysrc]').forEach(img => {
    img.loading = 'lazy';
    img.src = img.dataset.lazysrc;
});

const $ = window.jQuery;
const table = $?.fn.DataTable ? $(articleTable).DataTable({
    dom: 'tip',
    language: {
        info: `إظهار _START_ إلى _END_ من _TOTAL_ ${unit}`,
        infoEmpty: '',
        infoFiltered: '',
        zeroRecords: 'مافيش مواضيع في التصفية دي',
        paginate: { previous: 'السابق', next: 'التالي' },
    },
    ordering: false,
    columnDefs: categoryIndex ? [{ targets: Number(categoryIndex), visible: false }] : [],
}) : null;

if (table) $(articleTable).on('page.dt', () => browse.scrollIntoView({ block: 'start' }));

const categoryColumn = table && categoryIndex ? table.column(Number(categoryIndex)) : null;
const librarySearch = mountLibrarySearch({
    root: document.querySelector('[data-library-search]'),
    results: document.getElementById('library-search-results'),
    browse,
    featured: document.querySelector('[data-article-library-featured]'),
    records,
    shortcut: document.querySelector('[data-library-search-shortcut]'),
    fallback: window.LocalSearch,
    translateCopticKey: browse.hasAttribute('data-coptic-search') ? window.CopticKeyboard?.translate : undefined,
    renderBrowse: categoryColumn ? ({ category }) => {
        const pattern = category ? '^' + $.fn.dataTable.util.escapeRegex(category) + '$' : '';
        if (categoryColumn.search() !== pattern) categoryColumn.search(pattern, true, false).draw();
    } : undefined,
});

// Existing article cards call this when a category or speaker badge is selected.
window.searchTable = librarySearch.search;

for (const link of document.querySelectorAll('[data-article-search-shortcut]')) {
    link.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        const params = new URL(link.href).searchParams;
        const category = params.get('category');
        if (category && librarySearch.setFilter('category', category)) return;
        librarySearch.search(params.get('q') ?? category ?? '');
    });
}
