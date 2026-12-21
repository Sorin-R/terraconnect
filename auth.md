# Terra Connect agent registration

Public website search, A2A and MCP require no credentials. Use this optional machine-client flow only to export the full catalogue of public URLs, titles, descriptions and headings. There is no user sign-in, account linking, write access or access to customer records.

## Discover

Read https://terraconnect.co.uk/.well-known/oauth-protected-resource and https://terraconnect.co.uk/.well-known/oauth-authorization-server. Use only the HTTPS origin https://terraconnect.co.uk. Only confidential clients that can keep a secret should register.

## Register

POST JSON `{"type":"anonymous"}` to https://terraconnect.co.uk/agent/register.php with Content-Type application/json. A successful registration returns HTTP 201 with client_id and client_secret. Keep them in memory. Never place credentials in a URL, log, browser or conversation. The client expires in one hour and allows ten downloads. Registration is limited to twelve per IP per UTC hour. A time-bucketed hash of the IP is used for this limit. Expired rows are removed on the next registration.

## Get an access token

POST form fields to https://terraconnect.co.uk/agent/token.php using application/x-www-form-urlencoded. Send grant_type=client_credentials, scope=catalog.read, client_id and client_secret. The returned access_token is valid for up to five minutes. Issuing another token replaces the previous one.

## Read and revoke

GET https://terraconnect.co.uk/agent/export.php with the Authorization header set to Bearer followed by a space and the access token. The response contains a pages array. HTTP 401 means the token is invalid, expired or out of downloads.

When finished, POST client_id, client_secret and token to https://terraconnect.co.uk/agent/revoke.php as form fields. Discard all credentials. No refresh tokens or claims are supported.
