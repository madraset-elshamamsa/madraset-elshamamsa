import purgecss from '@fullhuman/postcss-purgecss';
import glob from 'glob-all';

export default ({ env }) => {
  const isProduction = env === 'production';

  return {
    plugins: [
      isProduction && purgecss({
        content: glob.sync([
          './**/*.php',
          './frontend/**/*.js',
          './js/**/*.js',
          './elearning/js/**/*.js',
          './chatbot/**/*.js',
          '../cdn/content/chatbot/**/*.html',
          // The native Ma3lomat body is served from CDN; retain its source MDB utilities on every build.
          '../content/ma3lomat/exodus-journey/preview.html',
          './node_modules/mdb-ui-kit/js/mdb.es.min.js',
        ], {
          ignore: ['node_modules/**']
        }),
        safelist: {
          standard: [
            'active',
            'show',
            'collapsing',
            'modal-backdrop',
            'fade',
            'ripple-surface',
            'ripple-wave',
            'was-validated',
            'navbar-toggler',
            'navbar-collapse',
            'odd',
            'even',
            'sorting_1',
          ],
          deep: [
            /dropdown-menu/,
            /modal/,
            /ripple/,
            /carousel/,
            /collapse/,
            /tooltip/,
            /popover/,
          ],
          greedy: [
            /^bg-/,
            /^text-/,
            /^btn-/,
            /^alert-/,
            /^badge-/,
            /^border-/,
            /^note-/,
            /^bq-/,
            /^navbar-/,
            /^link-/,
            /^table-/,
            /^dataTable/,
            /^list-group-item-/,
            /^shadow-/,
            /^ripple-/,
            /-text$/,
          ],
        },
        defaultExtractor: (content) => content.match(/[\w-/:]+(?<!:)/g) || [],
      }),
    ].filter(Boolean),
  };
};
