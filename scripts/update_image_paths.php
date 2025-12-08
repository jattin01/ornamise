<?php
$file = __DIR__ . '/../resources/views/frontend/index.blade.php';
if (!file_exists($file)) {
    echo "File not found: $file\n";
    exit(1);
}
$contents = file_get_contents($file);
$replacements = 0;
// Replace src="images/..."
$contents = preg_replace_callback('/src="images\/([^"]+)"/i', function($m) use (&$replacements) {
    $replacements++;
    return 'src="{{URL::asset(\'frontend/vemus-package/vemus/images/' . $m[1] . '\')}}"';
}, $contents);
// Replace data-src="images/..."
$contents = preg_replace_callback('/data-src="images\/([^"]+)"/i', function($m) use (&$replacements) {
    $replacements++;
    return 'data-src="{{URL::asset(\'frontend/vemus-package/vemus/images/' . $m[1] . '\')}}"';
}, $contents);
// Replace url("images/...") inside style attributes
$contents = preg_replace_callback('/url\(\"images\/([^\"]+)\"\)/i', function($m) use (&$replacements) {
    $replacements++;
    return 'url("{{URL::asset(\'frontend/vemus-package/vemus/images/' . $m[1] . '\')}}")';
}, $contents);
// Also handle url('images/...') single-quoted
$contents = preg_replace_callback("/url\('\\?images\/([^']+)'\)/i", function($m) use (&$replacements) {
    $replacements++;
    return "url('{{URL::asset(\\'frontend/vemus-package/vemus/images/" . $m[1] . "\\')}}')";
}, $contents);

file_put_contents($file, $contents);
echo "Replacements made: $replacements\n";
