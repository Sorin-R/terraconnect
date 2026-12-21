# Terra Connect website search

Search the headings, titles and summaries of published pages at https://terraconnect.co.uk/.well-known/search?q=workflow%20automation&limit=3. Use GET with q set to public keywords of up to 256 UTF-8 bytes. The optional limit is 1 to 10 and defaults to 5. Successful queries return `text/markdown` beginning with `# Search results`, followed by links to source pages or a no-match message. A GET without q returns usage instructions. Invalid parameters return HTTP 400. Keep private information out of URLs.

[The page directory](/llms.txt) lists direct Markdown links. Use [the homepage](/index.md) or append `index.md` to a public page's directory URL, for example [/about-us/index.md](/about-us/index.md). These URLs return Markdown even without a special request header.

For the same content at the original URL, request the source link with the Accept header set to text/markdown. These responses include the HTML page's search instructions, endpoint, method and documentation in the agent block of the YAML front matter. Browsers still receive HTML by default. The [MCP card](/.well-known/mcp/server-card.json) describes the page reader. The [A2A card](/.well-known/agent-card.json) describes synchronous keyword search with JSON-RPC SendMessage and a single text reply. These services require no account.

For a bulk export with per-client limits, see [anonymous client registration](/auth.md). Only public page metadata is available.

[OpenAPI description](/agent/openapi.json) · [Search status](/agent/status.php)
