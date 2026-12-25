'use strict';
const fs = require('node:fs');
const path = require('node:path');
const zlib = require('node:zlib');
const CleanCSS = require('clean-css');
const { minify } = require('terser');
const config = require('./assets.json');
const root = path.resolve(__dirname, '..');
const minName = name => name.replace(/\.(css|js)$/, '.min.$1');
const outputs = new Map([...config.css, ...config.js].map(name => [name, minName(name)]));
const read = name => fs.readFileSync(path.join(root, name), 'utf8').replace(/\r\n/g, '\n');
const stats = [];
const pending = new Map();

function write(name, source, result) {
    pending.set(name, result + '\n');
    stats.push({ file: name, sourceBytes: Buffer.byteLength(source),
        minifiedBytes: Buffer.byteLength(result),
        sourceGzip: zlib.gzipSync(source).length, minifiedGzip: zlib.gzipSync(result).length });
}

// Only explicitly listed public assets can be rewritten. Generated files stay
// beside their source, preserving every relative CSS URL.
function references(source) {
    return source.replace(/\/(styles|scripts)\/[^\s"'<>?]+\.(?:css|js)(?:\?v=[\w.-]+)?/g, url => {
        const file = url.slice(1).split('?')[0].replace(/\.min\.(css|js)$/, '.$1');
        if (file === 'styles/homepage.css') return '/styles/homepage.min.css?v=' + config.version;
        const output = outputs.get(file);
        return output ? '/' + output + '?v=' + config.version : url;
    });
}

function css(source, output) {
    // Level 0 removes comments/whitespace without rewriting the cascade,
    // declaration fallbacks, custom properties or calc() expressions.
    const result = new CleanCSS({ level: 0, rebase: false }).minify(source);
    if (result.errors.length) throw new Error(output + ': ' + result.errors.join('; '));
    if (result.warnings.length) console.warn(output + ': ' + result.warnings.join('; '));
    write(output, source, result.styles);
}

(async () => {
    for (const file of config.css) css(read(file), outputs.get(file));
    // Preserve the original stylesheet order and mobile link's media condition.
    // All three inputs use absolute asset URLs, so combining them is safe.
    const homepage = read('styles/index.css') + '\n@media (max-width: 1024px) {\n' +
        read('styles/mobile-index.css') + '\n}\n' + read('styles/pages/home.css') + '\n' + read('styles/technologies.css') + '\n' + read('styles/home3d.css');
    css(homepage, 'styles/homepage.min.css');
    for (const file of config.js) {
        const source = references(read(file));
        const result = await minify(source, { ecma: 2020, compress: { passes: 1 },
            mangle: true, format: { comments: /^!|@license|@preserve/ } });
        write(outputs.get(file), source, result.code);
    }
    for (const file of config.pages) {
        const source = read(file), result = references(source);
        if (result !== source) pending.set(file, result);
    }
    // Validate every input before publishing any output or changing a template.
    for (const [file, result] of pending) {
        if (!fs.existsSync(path.join(root, file)) || read(file) !== result) {
            fs.writeFileSync(path.join(root, file), result);
        }
    }
    console.log(JSON.stringify({ version: config.version, generated: stats.length, assets: stats }, null, 2));
})().catch(error => { console.error(error); process.exitCode = 1; });
