# HEIC detection

A small PHP helper that checks whether a file header belongs to a HEIC image.

```php
$header = file_get_contents($path, false, null, 0, 12);
if (heictojpg_is_heic($header)) {
    echo 'HEIC image';
}
```
