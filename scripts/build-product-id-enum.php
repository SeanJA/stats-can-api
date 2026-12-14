<?php

// used to generate the enums, but

use SeanJA\StatsCanAPI\Client;
use GuzzleHttp\Client as GuzzleClient;
use SeanJA\StatsCanAPI\Responses\GetAllCubesList\Cube;
use SeanJA\StatsCanAPI\Responses\GetAllCubesListLite\AllCubesListLite;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;

require __DIR__ . '/../vendor/autoload.php';

require __DIR__ . '/functions.php';

// PHP on Windows often has no curl.cainfo/openssl.cafile configured. Point
// Guzzle at a CA bundle instead of disabling TLS certificate verification.
$caBundleCandidates = [
    getenv('CURL_CA_BUNDLE') ?: null,
    getenv('SSL_CERT_FILE') ?: null,
    __DIR__ . '/cacert.pem',
    'C:\\Program Files\\Git\\mingw64\\etc\\ssl\\certs\\ca-bundle.crt',
    'C:\\Program Files\\Git\\usr\\ssl\\certs\\ca-bundle.crt',
    '/etc/ssl/certs/ca-certificates.crt',
    '/etc/ssl/cert.pem',
];
$guzzleOptions = [];
foreach ($caBundleCandidates as $caBundle) {
    if (is_string($caBundle) && $caBundle !== '' && is_file($caBundle)) {
        $guzzleOptions['verify'] = $caBundle;
        break;
    }
}

$client = new Client(
    guzzle: new GuzzleClient($guzzleOptions),
    cache: new FilesystemAdapter('', 0, __DIR__ . '/cache')
);


function writeEnumFile($array)
{
    $text = '<?php' . PHP_EOL . PHP_EOL;
    $text .= 'declare(strict_types=1);' . PHP_EOL . PHP_EOL;
    $text .= 'namespace SeanJA\StatsCanAPI\ValueObjects\Enums;' . PHP_EOL;
    $text .= 'enum ProductIdEnum: int' . PHP_EOL;
    $text .= '{' . PHP_EOL;
    /** @var Cube $item */
    foreach ($array as $key => $value) {
        $text .= buildCase($key, $value);
    }
    $text .= '}' . PHP_EOL;
    file_put_contents(__DIR__ . '/../src/ValueObjects/Enums/ProductIdEnum.php', $text);
}


function generateArrayOfData(AllCubesListLite $cubListLite)
{
    $data = [];

    foreach ($cubListLite as $item) {
        $title = normalizeDescription($item->cubeTitleEn);
        if (isset($data[$title])) {
            for ($i = 2; $i < 100; $i++) {
                $tmp = $title . '_' . $i;
                if (isset($data[$tmp])) {
                    continue;
                } else {
                    $title = $tmp;
                    break;
                }
            }
        }
        $data[$title] = $item->productId;
    }

    return $data;
}

$cubListLite = $client->getAllCubesListLite();

$data = generateArrayOfData($cubListLite);
ksort($data);

writeEnumFile($data, 'ProductIdEnum');


