<?php


function stripAccents(string $str): string
{
    static $map = null;
    if ($map === null) {
        $from = preg_split(
            '//u',
            'àáâãäçèéêëìíîïñòóôõöùúûüýÿÀÁÂÃÄÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝ',
            -1,
            PREG_SPLIT_NO_EMPTY
        );
        $to = str_split('aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');
        $map = array_combine($from, $to);
    }
    return strtr($str, $map);
}

function normalizeDescription(?string $description): string
{
    if ($description === null || trim($description) === '') {
        $description = 'NONE';
    }
    $description = stripAccents($description);
    $description = strtoupper(str_replace('=', ' equals ', $description));
    $description = strtoupper(str_replace([' ', '.', '/', '-'], '_', $description));

    $description = preg_replace('/[^A-Z\d_]/', '', $description);
    if ($description !== '' && is_numeric($description[0])) {
        $description = '_' . $description;
    }

    $description = preg_replace('/(_{2,})/', '_', $description);
    if ($description === '') {
        return 'NONE';
    }

    return $description;
}

function buildCase($input, $value): string
{
    return '    case ' . $input . ' = ' . $value . ';' . PHP_EOL;
}