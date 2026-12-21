<?php
http_response_code(404);
?>
<!doctype html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,follow">
    <title>Page not found | Terra Connect</title>
    <link rel="icon" href="/icon/favicon.svg" type="image/svg+xml">
    <style>
        * { box-sizing: border-box }
        body { margin: 0; padding: 2rem 6%; display: grid; min-height: 100svh; place-items: center;
            background: radial-gradient(ellipse at top left, #282757, #0b0d24 70%); color: #fafaff;
            font: 1.125rem/1.55 system-ui,sans-serif }
        main { max-width: 38rem }
        h1 { font-size: clamp(2rem, 7vw, 3.8rem); letter-spacing: -.04em; line-height: 1.1; margin: 1rem 0 }
        p { color: #d6d6ed }
        strong { color: #ffca3d; letter-spacing: .08em }
        nav { display: flex; flex-wrap: wrap; gap: .7rem; margin: 2rem 0 }
        a { color: #fff; text-underline-offset: .2em }
        nav a { padding: .6rem 1rem; border: 1px solid #9495ed; border-radius: .7rem; text-decoration: none }
        nav a:first-child { color: #0b0d24; background: #ffca3d; border-color: #ffca3d; font-weight: 700 }
        a:hover { text-decoration: underline }
        a:focus-visible { outline: 3px solid #fff; outline-offset: 4px }
    </style>
</head>
<body>
    <main>
        <strong>Terra Connect &nbsp; / &nbsp; 404</strong>
        <h1>Page not found</h1>
        <p>The address may have changed or the page may have been removed. Check the spelling or try one of these links.</p>
        <nav aria-label="Find a page">
            <a href="/">Home</a>
            <a href="/our-services/">Services</a>
            <a href="/free-tools/">Free tools</a>
            <a href="/blog/">Guides</a>
        </nav>
        <p>Still looking for something? <a href="/contacts/">Contact our team</a>.</p>
    </main>
</body>
</html>
