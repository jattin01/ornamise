<?php
$file = __DIR__ . '/../resources/views/frontend/products/default.blade.php';
$prefix = "frontend/vemus-package/vemus/";
$contents = file_get_contents($file);
if ($contents === false) {
    echo "Failed to read file\n";
    exit(1);
}
$totalRepl = 0;

$attrPattern = '#(src|data-src|data-zoom|href)=(["\'])(?!\{\{\s*URL::asset\()((?:images|icon)/[^"\']+)\2#i';
$contents = preg_replace_callback($attrPattern, function($m) use ($prefix, &$totalRepl) {
    $attr = $m[1];
    $quote = $m[2];
    $path = $m[3];
    $totalRepl++;
    return $attr . '=' . $quote . "{{URL::asset('" . $prefix . $path . "')}}" . $quote;
}, $contents);

$urlPattern = '#url\((["\']?)(?!\{\{\s*URL::asset\()((?:images|icon)/[^)"\']+)\1\)#i';
$contents = preg_replace_callback($urlPattern, function($m) use ($prefix, &$totalRepl) {
    $quote = $m[1];
    $path = $m[2];
    $totalRepl++;
    $q = $quote ?: '"';
    return "url(" . $q . "{{URL::asset('" . $prefix . $path . "')}}" . $q . ")";
}, $contents);

if ($totalRepl > 0) {
    file_put_contents($file, $contents);
}

echo "Replacements applied: " . $totalRepl . "\n";
exit(0);
