---
name: terra-connect-search
description: Find public Terra Connect services, guides and policies and cite the matching pages.
---

# Find a Terra Connect page

Use this skill for questions about Terra Connect Ltd and its UK software services.

1. Extract the topic from the question. Keep names, email addresses, credentials and private project details out of the query.
2. Send a GET request to https://terraconnect.co.uk/.well-known/search with the topic in the URL-encoded q parameter. For example, use https://terraconnect.co.uk/.well-known/search?q=mobile%20app%20costs&limit=3.
3. Read the Markdown results. Follow a relevant link on https://terraconnect.co.uk/ with the Accept header set to text/markdown to verify the details.
4. Answer using the source page and cite its URL. Distinguish published estimates from a confirmed quote.

If no results match, try a shorter phrase or consult https://terraconnect.co.uk/our-services/. Leave enquiries and bookings to the user.
