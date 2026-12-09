<?php

// 1
/*
function sum(int $n): int
{
    if ($n <= 1) {
        return 1;
    }

    return (int) (($n * ($n + 1)) / 2);
}
*/

// 2
/*
function getWinner(array $p): ?int
{
    $a = 0;
    $b = 0;

    foreach ($p as $s) {
        [$x, $y] = array_map('intval', explode('-', $s));
        $a += $x;
        $b += $y;
    }

    if ($a === $b) {
        return null;
    }

    return $a > $b ? 1 : 2;
}
*/

// 3
/*
function checkTicket(string $n): bool
{
    return array_sum(str_split(substr($n, 0, 3))) === array_sum(str_split(substr($n, 3, 3)));
}
*/

// 4
/*
function computeOrizurus(int $n): array
{
    $a = intdiv($n, 6);
    return [$a, $a * 4, $a];
}
*/

// 5
/*
function union(array $a, array $b): array
{
    $c = array_unique(array_intersect($a, $b));
    sort($c);
    return array_values($c);
}
*/

// 6
/*
function checkBusTour(array $a): ?int
{
    foreach ($a as $i => $n) {
        if ($n <= 512) {
            return $i + 1;
        }
    }

    return null;
}
*/

// 7
/*
function isPalindrome(string $s): bool
{
    return $s === strrev($s);
}
*/

// 8
/*
function getTimeDelta(string $x, string $y): int
{
    $a = array_map('intval', explode(':', $x));
    $b = array_map('intval', explode(':', $y));

    $x = $a[0] * 3600 + $a[1] * 60 + $a[2];
    $y = $b[0] * 3600 + $b[1] * 60 + $b[2];

    return $y - $x;
}
*/

// 9
/*
function getPower(int $n): ?int
{
    $i = 0;

    while ($n > 1 && $n % 2 === 0) {
        $n /= 2;
        $i++;
    }

    return $n === 1 ? $i : null;
}
*/

// 10
/*
function decrypt(string $s): string
{
    $r = '';

    for ($i = 0; $i < strlen($s); $i++) {
        if ($s[$i] === 'a') {
            $r .= 'z';
        } elseif ($s[$i] >= 'b' && $s[$i] <= 'z') {
            $r .= chr(ord($s[$i]) - 1);
        } else {
            $r .= $s[$i];
        }
    }

    return $r;
}
*/

// 11
/*
function onlyDigits(string $s): bool
{
    return $s !== '' && ctype_digit($s);
}
*/

// 12
/*
function shortestWord(string $s): int
{
    $a = explode(' ', $s);
    $n = strlen($a[0]);

    foreach ($a as $w) {
        if (strlen($w) < $n) {
            $n = strlen($w);
        }
    }

    return $n;
}
*/

// 13
/*
function searchValue(array $a, int $n): bool
{
    foreach ($a as $b) {
        foreach ($b as $s) {
            if (strlen($s) >= $n) {
                return true;
            }
        }
    }

    return false;
}
*/

// 14
/*
function playlistDuration(array $a): string
{
    $n = 0;

    foreach ($a as $s) {
        $t = array_map('intval', explode(':', $s[1]));
        if (count($t) === 2) {
            $n += $t[0] * 60 + $t[1];
        } else {
            $n += $t[0] * 3600 + $t[1] * 60 + $t[2];
        }
    }

    $h = intdiv($n, 3600);
    $m = intdiv($n % 3600, 60);
    $s = $n % 60;

    return $h > 0 ? sprintf('%02d:%02d:%02d', $h, $m, $s) : sprintf('%02d:%02d', $m, $s);
}
*/

// 15
/*
function likeOrDislike(array $a): string
{
    $s = 'Nothing';

    foreach ($a as $n) {
        $s = $s === $n ? 'Nothing' : $n;
    }

    return $s;
}
*/

// 16
/*
function filterHomogenous(array $a): array
{
    $r = [];

    foreach ($a as $b) {
        if (count($b) === 0) {
            continue;
        }

        $ok = true;
        foreach ($b as $n) {
            if (gettype($n) !== gettype($b[0])) {
                $ok = false;
                break;
            }
        }

        if ($ok) {
            $r[] = $b;
        }
    }

    return $r;
}
*/

// 17
/*
function bingo(array $a): int
{
    $n = 0;

    foreach ($a as $b) {
        foreach (str_split($b[0]) as $s) {
            if (ord($s) === $b[1]) {
                $n++;
                break;
            }
        }
    }

    return $n;
}
*/

// 18
/*
function findCapitals(string $s): array
{
    $a = [];

    for ($i = 0; $i < strlen($s); $i++) {
        if ($s[$i] >= 'A' && $s[$i] <= 'Z') {
            $a[] = $i;
        }
    }

    return $a;
}
*/

// 19
/*
function encodeRLE(string $s): string
{
    $r = '';
    $n = strlen($s);

    for ($i = 0; $i < $n; $i++) {
        $k = 1;
        while ($i + 1 < $n && $s[$i] === $s[$i + 1]) {
            $k++;
            $i++;
        }

        $r .= $s[$i] . ($k > 1 ? $k : '');
    }

    return $r;
}
*/

// 20
/*
function decodeRLE(string $s): string
{
    $r = '';
    $n = strlen($s);

    for ($i = 0; $i < $n;) {
        $c = $s[$i++];
        $k = '';

        while ($i < $n && ctype_digit($s[$i])) {
            $k .= $s[$i++];
        }

        $r .= str_repeat($c, $k === '' ? 1 : (int) $k);
    }

    return $r;
}
*/

// 21
/*
function validatePassword(string $s): bool
{
    return strlen($s) >= 7
        && preg_match('/[a-z]/', $s)
        && preg_match('/[A-Z]/', $s)
        && preg_match('/[0-9]/', $s);
}
*/

// 22
/*
function isIpValid(string $s): bool
{
    $a = explode('.', $s);
    if (count($a) !== 4) {
        return false;
    }

    foreach ($a as $n) {
        if (!ctype_digit($n) || (int) $n > 255) {
            return false;
        }
    }

    return true;
}
*/

// 23
/*
function sortTimestamps(array $a): array
{
    sort($a);
    return $a;
}
*/

// 24
/*
function census(array $a): ?int
{
    $age = -1;
    $num = null;

    foreach ($a as $i => $p) {
        if ($p['gender'] === 'Male' && $p['age'] > $age) {
            $age = $p['age'];
            $num = $i + 1;
        }
    }

    return $num;
}
*/

// 25
/*
function anagram(string $x, string $y): bool
{
    $x = preg_split('//u', mb_strtolower($x), -1, PREG_SPLIT_NO_EMPTY);
    $y = preg_split('//u', mb_strtolower($y), -1, PREG_SPLIT_NO_EMPTY);
    sort($x);
    sort($y);

    return $x === $y;
}
*/

// 26
/*
function repair(int $w, int $l, int $h): int
{
    return (int) ceil((2 * ($w + $l) * $h) / 16);
}
*/

// 27
/*
function parentheses(string $s): bool
{
    if ($s === '') {
        return false;
    }

    $n = 0;
    for ($i = 0; $i < strlen($s); $i++) {
        if ($s[$i] === '(') {
            $n++;
        } elseif ($s[$i] === ')') {
            $n--;
        }

        if ($n < 0) {
            return false;
        }
    }

    return $n === 0;
}
*/

// 28
/*
function parentheses(string $s): bool
{
    $a = [];
    $b = [')' => '(', ']' => '[', '}' => '{', '>' => '<'];

    foreach (str_split($s) as $c) {
        if (in_array($c, ['(', '[', '{', '<'])) {
            $a[] = $c;
        } elseif (isset($b[$c]) && array_pop($a) !== $b[$c]) {
            return false;
        }
    }

    return count($a) === 0;
}
*/

// 29
/*
function hexToRgb(string $s): string
{
    $s = ltrim($s, '#');

    if (strlen($s) === 3) {
        $s = $s[0].$s[0].$s[1].$s[1].$s[2].$s[2];
    }

    $r = hexdec(substr($s, 0, 2));
    $g = hexdec(substr($s, 2, 2));
    $b = hexdec(substr($s, 4, 2));

    return "rgb($r, $g, $b)";
}
*/

// 30
/*
function metro(int $x, int $y): int
{
    $n = abs($x - $y);
    return min($n, 13 - $n) - 1;
}
*/

// 31
/*
function vacation(string $s): string
{
    $d = DateTime::createFromFormat('d.m.Y', $s);
    $d->modify('+14 days');
    return $d->format('d.m.Y');
}
*/

// 32
/*
function permutations(string $s): array
{
    if ($s === '') {
        return [''];
    }

    $a = [];
    for ($i = 0; $i < strlen($s); $i++) {
        $c = $s[$i];
        $r = substr($s, 0, $i) . substr($s, $i + 1);
        foreach (permutations($r) as $p) {
            $a[] = $c . $p;
        }
    }

    return $a;
}
*/

// 33
/*
function pivotIndex(array $a): int
{
    $r = array_sum($a);
    $l = 0;

    foreach ($a as $i => $n) {
        $r -= $n;
        if ($l === $r) {
            return $i;
        }
        $l += $n;
    }

    return -1;
}
*/

// 34
/*
function changeDateFormat(string $s): string
{
    return preg_replace_callback('/(\d{2})\/(\d{2})\/(\d{4})/', function ($a) {
        return $a[2] . '.' . $a[1] . '.' . $a[3];
    }, $s);
}
*/

// 35
/*
function yearsToTarget(int $p, int $rate, int $m, int $target): int
{
    $years = 0;

    while ($p < $target) {
        $p = (int) floor($p + $p * $rate / 100) + $m;
        $years++;
    }

    return $years;
}
*/

// 36
/*
function maskify(string $s): string
{
    if (strlen($s) <= 4) {
        return $s;
    }

    return str_repeat('#', strlen($s) - 4) . substr($s, -4);
}
*/

// 37
/*
function fibonacciGenerator(): Closure
{
    $a = 0;
    $b = 1;

    return function () use (&$a, &$b) {
        $n = $a;
        $a = $b;
        $b = $n + $b;
        return $n;
    };
}
*/

// 38
/*
function isFibonacci(int $n): ?int
{
    $a = 0;
    $b = 1;
    $i = 0;

    while ($a < $n) {
        [$a, $b] = [$b, $a + $b];
        $i++;
    }

    return $a === $n ? $i : null;
}
*/

// 39
/*
function template(string $s, array $a): string
{
    return preg_replace_callback('/\{([^}]+)\}/', function ($m) use ($a) {
        return isset($a[$m[1]]) ? $a[$m[1]] : $m[0];
    }, $s);
}
*/

// 40
/*
function arrayDiff(array $a, array $b): array
{
    return array_values(array_filter($a, function ($n) use ($b) {
        return !in_array($n, $b);
    }));
}
*/
