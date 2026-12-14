<?php

// used to generate the enums, but

use SeanJA\StatsCanAPI\Client;
use GuzzleHttp\Client as GuzzleClient;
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

function generateArrayOfData($set, $desc, $code){
    $data = [];
    foreach($set as $item){
        $title = normalizeDescription($item->$desc);
        if(isset($data[$title])){
            for($i = 2; $i < 100; $i++){
                $tmp = $title . '_' . $i;
                if(isset($data[$tmp])){
                    continue;
                } else {
                    $title = $tmp;
                    break;
                }
            }
        }
        $data[$title] = $item->$code;
    }

    return $data;
}

function writeEnumFile($set, $filename, $desc, $code)
{
    $data = generateArrayOfData($set, $desc, $code);
    ksort($data);

    $text = '<?php' . PHP_EOL . PHP_EOL;
    $text .= 'declare(strict_types=1);' . PHP_EOL . PHP_EOL;
    $text .= 'namespace SeanJA\StatsCanAPI\ValueObjects\Enums;' . PHP_EOL;
    $text .= 'enum ' . $filename . ': int'. PHP_EOL . '{' . PHP_EOL;
    foreach ($data as $key=>$value) {
        $text .= buildCase($key, $value);
    }
    $text .= '}' . PHP_EOL;
    file_put_contents(__DIR__ . '/../src/ValueObjects/Enums/' . $filename . '.php', $text);
}

$sets = $client->getCodeSets();

writeEnumFile($sets->scalars, 'ScalarCodeEnum', 'scalarFactorDescEn', 'scalarFactorCode');
writeEnumFile($sets->frequencies, 'FrequencyCodeEnum', 'frequencyDescEn', 'frequencyCode');
writeEnumFile($sets->symbols, 'SymbolCodeEnum', 'symbolDescEn', 'symbolCode');
writeEnumFile($sets->statuses, 'StatusCodeEnum', 'statusDescEn', 'statusCode');
writeEnumFile($sets->uoms, 'UOMCodeEnum', 'memberUomEn', 'memberUomCode');
writeEnumFile($sets->surveys, 'SurveyCodeEnum', 'surveyEn', 'surveyCode');
writeEnumFile($sets->subjects, 'SubjectCodeEnum', 'subjectEn', 'subjectCode');
writeEnumFile($sets->classificationTypes, 'ClassificationTypeCodeEnum', 'classificationTypeEn', 'classificationTypeCode');
writeEnumFile($sets->securityLevels, 'SecurityLevelCodeEnum', 'securityLevelDescEn', 'securityLevelCode');
writeEnumFile($sets->terminateds, 'TerminatedCodeEnum', 'codeTextEn', 'codeId');
writeEnumFile($sets->wdsResponseStatuses, 'WDSResponseStatusCodeEnum', 'codeTextEn', 'codeId');

