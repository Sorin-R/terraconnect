<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/includes/cms/bootstrap.php';

if (is_file(tc_cms_private_dir() . '/config.php')) {
    tc_cms_locked(static function () {
        $pdo = tc_cms_pdo();
        tc_cms_schema($pdo);
        tc_cms_seed_documents($pdo);
        foreach (tc_cms_apply_migrations($pdo) as $id => $status) echo "TC_CMS_MIGRATION $id $status\n";
        tc_cms_write_snapshot($pdo);
    });
    echo "TC_CMS_CONFIGURED\n";
    exit;
}
$owner = strtolower(trim(getenv('TC_CMS_OWNER_EMAIL') ?: ''));
$publicKey = base64_decode(getenv('TC_CMS_SETUP_PUBLIC_KEY') ?: '', true);
if (strlen($owner) > 254 || !filter_var($owner, FILTER_VALIDATE_EMAIL) || !$publicKey || !function_exists('openssl_public_encrypt')) {
    fwrite(STDERR, "CMS bootstrap needs an owner email, setup public key and OpenSSL.\n");
    exit(1);
}
if (!in_array('mysql', PDO::getAvailableDrivers(), true) && getenv('TC_CMS_TEST') !== '1') {
    fwrite(STDERR, "The PHP PDO MySQL extension must be enabled before owner setup.\n");
    exit(1);
}

tc_cms_locked(static function () use ($owner, $publicKey) {
    if (is_file(tc_cms_private_dir() . '/config.php')) {
        echo "TC_CMS_CONFIGURED\n";
        return;
    }
    $file = tc_cms_private_dir() . '/owner-grant.json';
    $fingerprint = hash('sha256', $publicKey);
    $existing = is_file($file) ? json_decode(file_get_contents($file), true) : null;
    if ($existing && ($existing['owner'] ?? '') === $owner &&
        ($existing['keyFingerprint'] ?? '') === $fingerprint && (int)$existing['expiresAt'] > time()) {
        if (empty($existing['redeemedAt'])) echo 'TC_CMS_OWNER_ENVELOPE=' . $existing['sealed'] . "\n";
        else echo "TC_CMS_SETUP_OPENED\n";
        return;
    }
    $token = bin2hex(random_bytes(32));
    $payload = tc_cms_json(['token' => $token, 'owner' => $owner]);
    if (!openssl_public_encrypt($payload, $sealed, $publicKey, OPENSSL_PKCS1_OAEP_PADDING)) {
        throw new RuntimeException('Could not seal the owner invitation.');
    }
    $grant = [
        'id' => bin2hex(random_bytes(16)), 'tokenHash' => hash('sha256', $token),
        'sealed' => base64_encode($sealed), 'owner' => $owner, 'expiresAt' => time() + 3600,
        'keyFingerprint' => $fingerprint, 'redeemedAt' => null,
    ];
    tc_cms_atomic_write($file, tc_cms_json($grant));
    // Only ciphertext reaches deployment logs. The invitation's private key
    // remains on the owner's setup client, never on the hosting account.
    echo 'TC_CMS_OWNER_ENVELOPE=' . $grant['sealed'] . "\n";
});
