<?php
function heictojpg_is_heic(string $header): bool {
    if (strlen($header) < 12 || substr($header, 4, 4) !== 'ftyp') {
        return false;
    }
    return in_array(substr($header, 8, 4), ['heic', 'heix', 'hevc', 'hevx', 'heim', 'heis'], true);
}
