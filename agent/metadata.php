<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/agent.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('X-Robots-Tag: noindex');
$origin = TC_AGENT_ORIGIN;
$scope = ['catalog.read'];
if (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/.well-known/oauth-authorization-server') {
    // RFC 8414. No authorization endpoint or ID tokens for machine clients.
    $metadata = [
        'issuer' => $origin,
        'token_endpoint' => $origin . '/agent/token.php',
        'revocation_endpoint' => $origin . '/agent/revoke.php',
        'token_endpoint_auth_methods_supported' => ['client_secret_post'],
        'revocation_endpoint_auth_methods_supported' => ['client_secret_post'],
        'response_types_supported' => [],
        'grant_types_supported' => ['client_credentials'],
        'scopes_supported' => $scope,
        'service_documentation' => $origin . '/auth.md',
        'agent_auth' => [
            'register_uri' => $origin . '/agent/register.php',
            'identity_types_supported' => ['anonymous'],
            'credential_types_supported' => ['client_credentials'],
            'revocation_uri' => $origin . '/agent/revoke.php',
        ],
    ];
} else {
    $metadata = [
        'resource' => $origin . '/agent/export.php',
        'resource_name' => 'Terra Connect public page catalogue export',
        'authorization_servers' => [$origin],
        'scopes_supported' => $scope,
        'bearer_methods_supported' => ['header'],
        'resource_documentation' => $origin . '/auth.md',
    ];
}
echo json_encode($metadata, JSON_UNESCAPED_SLASHES);
