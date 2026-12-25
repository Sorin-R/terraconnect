import globals from 'globals';

export default [
    { ignores: ['**/node_modules/**', '**/*.min.js', 'metaverse/**'] },
    {
        files: ['**/*.{js,mjs,cjs}'],
        languageOptions: { ecmaVersion: 'latest' },
        rules: {
            'no-async-promise-executor': 'error',
            'no-cond-assign': ['error', 'except-parens'],
            'no-const-assign': 'error',
            'no-dupe-args': 'error',
            'no-dupe-keys': 'error',
            'no-duplicate-case': 'error',
            'no-fallthrough': 'error',
            'no-loss-of-precision': 'error',
            'no-new-func': 'error',
            'no-promise-executor-return': 'error',
            'no-self-assign': 'error',
            'no-undef': 'error',
            'no-unreachable': 'error',
            'no-unsafe-finally': 'error',
            'valid-typeof': 'error',
        },
    },
    {
        files: ['scripts/*.js', 'metaverse-src/src/*.js'],
        languageOptions: { globals: globals.browser },
    },
    {
        files: ['scripts/project-planner.js'],
        languageOptions: { globals: { module: 'readonly' } },
    },
    {
        files: ['scripts/hero-smoke-worker.js'],
        languageOptions: { globals: globals.worker },
    },
    {
        files: ['**/*.{mjs,cjs}', 'metaverse-server/**/*.js', 'metaverse-src/test/**/*.js', 'metaverse-src/vite.config.js'],
        languageOptions: { globals: globals.node },
    },
];
