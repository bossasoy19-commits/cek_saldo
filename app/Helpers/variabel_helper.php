<?php

use App\Models\VariableModel;

if (!function_exists('var_in_arr')) {
    function var_in_arr($varGroup,  $order = 'description', $hasil = 'description', $key = 'varName')
    {
        $VariabelModel = model(VariableModel::class);
        $data = $VariabelModel
            ->where('deleted', '0')
            ->where('varGroup', $varGroup)
            ->where('tampil', '1')
            ->orderBy($order)
            ->findAll();

        if (!$data) {
            return null;
        }

        $result = array_column($data, $hasil, $key);

        return $result;
    }
}

if (!function_exists('log_json')) {
    function log_json($variable)
    {
        return log_message('info', 'log_json : ' . json_encode($variable, JSON_PRETTY_PRINT));
    }
}

if (!function_exists('generate_kode')) {
    function generate_kode($number, $prefix = '', $length = 4)
    {

        $numberFormatted = str_pad($number, $length, '0', STR_PAD_LEFT); // 14 → 0014

        if ($prefix != '') {
            return $numberFormatted . '/' . $prefix;
        }

        return $numberFormatted;
    }
}
if (!function_exists('array_cari')) {
    function array_cari($data, $kolom, $cari): array
    {
        if (!is_array($data) || !$data) {
            return [];
        }
        $hasil = array_filter($data, function ($row) use ($cari, $kolom) {
            return $row[$kolom] == $cari;
        });

        return $hasil;
    }
}


if (!function_exists('FilterKolom')) {
    function FilterKolom($builder, $kolom_lainnya, $value_kolom, $filter_like)
    {
        switch ($filter_like) {
            case 'contains':
                $builder->like($kolom_lainnya, $value_kolom);
                break;

            case 'starts_with':
                $builder->like($kolom_lainnya, $value_kolom, 'after');
                break;

            case 'ends_with':
                $builder->like($kolom_lainnya, $value_kolom, 'before');
                break;

            case 'equals':
                $builder->where($kolom_lainnya, $value_kolom);
                break;

            case 'not_contains':
                $builder->notLike($kolom_lainnya, $value_kolom);
                break;

            case 'is_empty':
                $builder->groupStart()
                    ->where($kolom_lainnya, '')
                    ->orWhere($kolom_lainnya . ' IS NULL', null, false)
                    ->groupEnd();
                break;

            case 'is_not_empty':
                $builder->groupStart()
                    ->where($kolom_lainnya . ' <>', '')
                    ->where($kolom_lainnya . ' IS NOT NULL', null, false)
                    ->groupEnd();
                break;
        }

        return $builder; // biar bisa chaining
    }
}

function filter_lainnya($value_kolom, $filter_like): string
{

    $searchOptions = [
        'contains'      => 'Mengandung',
        'starts_with'   => 'Diawali dengan',
        'ends_with'     => 'Diakhiri dengan',
        'equals'        => 'Persis sama',
        'not_contains'  => 'Tidak mengandung',
        'is_empty'      => 'Kosong',
        'is_not_empty'  => 'Ada isinya',
    ];
    $filter = ($value_kolom == '' ? ' <span class="text text-muted">NULL</span> '  : $value_kolom) . ' <span class="text small text-muted"> (' . $searchOptions[$filter_like]  . ')</span>';
    return $filter;
}


if (!function_exists('json_no_data')) {
    function json_no_data($message = 'Tidak ada data ditemukan !')
    {
        return service('response')->setJSON([
            'html' => '<div class="alert alert-warning" role="alert"> ' .  $message . ' </div>',
        ]);
    }
}
if (!function_exists('rout')) {
    function rout($routes, $controller)
    {
        $routes->get('/', $controller . '::index');
        // $routes->get('table', $controller . '::table');
        $routes->get('form', $controller . '::form');
        // $routes->get('form/(:segment)', $controller . '::form/$1');
        $routes->post('save', $controller . '::save');
        $routes->put('save', $controller . '::save');
        $routes->delete('delete', $controller . '::delete');
        // $routes->delete('delete/(:segment)', $controller . '::delete/$1');
    }
}
if (!function_exists('th_alert')) {
    function th_alert($th, $text_swall = 'Terjadi kesalahan saat memproses data. Coba refresh halaman dan ulangi lagi', $title_swall = 'ERROR !'): string
    {
        if (ENVIRONMENT == 'production') {
            return view('layout_lte/alert/error.php', [
                'title' => $title_swall,
                'text' => $text_swall
            ]);
        }

        // Development
        $text = sprintf(
            "1. Message : %s\n2. File : %s\n3. Line : %d\n4. Trace :\n%s",
            $th->getMessage(),
            $th->getFile(),
            $th->getLine(),
            $th->getTraceAsString()
        );

        return alert('<h3 class="text text-danger">Error</h3>' . nl2br($text));
    }
}
if (!function_exists('th_no_alert')) {
    function th_no_alert($th, $text = '<h4>Terjadi kesalahan saat memproses.</h4> Coba refresh halaman dan ulangi lagi.', $title = '<h2 class="text text-danger">⚠ Error</h2>'): string
    {
        if (ENVIRONMENT == 'production') {
            return alert($title  .   $text, ['color' => 'alert-danger']);
        }

        // Development
        $text = sprintf(
            "1. Message : %s\n2. File : %s\n3. Line : %d\n4. Trace :\n%s",
            $th->getMessage(),
            $th->getFile(),
            $th->getLine(),
            $th->getTraceAsString()
        );

        return alert($title  . (db_connect()->getLastQuery() ?? '') . '<br><br>' . nl2br($text));
    }
}
if (!function_exists('formatRupiahSmart')) {
    function formatRupiahSmart($angka)
    {
        // Cek apakah angka memiliki nilai desimal di belakang koma
        $hasDecimal = (fmod($angka, 1) !== 0.0);

        // Jika ada desimal, tampilkan 2 digit. Jika bulat, 0 digit desimal.
        $decimals = $hasDecimal ? 2 : 0;

        // Format menggunakan standar Indonesia (titik sebagai ribuan, koma sebagai desimal)
        return  number_format($angka, $decimals, ',', '.');
    }
}

if (!function_exists('tgl_indo')) {
    /**
     * Format tanggal/waktu ke bahasa Indonesia.
     *
     * @param string|int|DateTimeInterface|null $date     Input tanggal/timestamp
     * @param string                            $format   'full' | 'long' | 'medium' | 'short' | 'month_year' | pattern ICU/PHP
     * @param bool                              $withDay  Tampilkan nama hari (Senin, Selasa, ...)
     * @param bool                              $withTime Tampilkan jam:menit (atau jam:menit:detik)
     * @param string                            $timezone Zona waktu (default: Asia/Jakarta)
     */
    function tanggal_indo(
        string|int|DateTimeInterface|null $date,
        string $format = 'medium',
        bool $withDay = false,
        bool $withTime = false,
        string $timezone = 'Asia/Jakarta'
    ): string {
        if ($date === null || $date === '' || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return '-';
        }

        $tz = new DateTimeZone($timezone);

        if ($date instanceof DateTimeInterface) {
            $dt = DateTimeImmutable::createFromInterface($date)->setTimezone($tz);
        } elseif (is_int($date) || ctype_digit($date)) {
            $dt = (new DateTimeImmutable('@' . (int) $date))->setTimezone($tz);
        } else {
            $dt = new DateTimeImmutable($date, $tz);
        }

        // Preset format bawaan
        $presets = [
            'short'      => 'd/m/Y',         // 26/12/2026
            'medium'     => 'd M Y',         // 26 Des 2026
            'long'       => 'd F Y',         // 26 Desember 2026
            'month_year' => 'F Y',           // Desember 2026
            'iso'        => 'Y-m-d',         // 2026-12-26
        ];

        $pattern = $presets[$format] ?? $format;

        if ($withTime) {
            $pattern .= ' H:i';
        }

        $hari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $bulanPendek = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agt',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $bulanPanjang = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $dayNum   = (int) $dt->format('N');
        $monthNum = (int) $dt->format('n');

        $formatted = $dt->format($pattern);

        // Ganti token bulan jika format memakai F atau M (hindari bentrok dengan huruf literal)
        if (in_array($format, ['medium', 'long', 'month_year'], true)) {
            $monthName = ($format === 'medium') ? $bulanPendek[$monthNum] : $bulanPanjang[$monthNum];
            $tglPart   = ($format === 'month_year') ? $monthName . ' ' . $dt->format('Y') : $dt->format('d') . ' ' . $monthName . ' ' . $dt->format('Y');
            $formatted = $withTime ? $tglPart . ' ' . $dt->format('H:i') : $tglPart;
        }

        if ($withDay) {
            $formatted = $hari[$dayNum] . ', ' . $formatted;
        }

        return $formatted;
    }
}

if (!function_exists('inisial_string')) {
    function inisial_string(?string $nama, int $max = 3, string $fallback = 'Guest'): string
    {
        $teks  = trim((string) ($nama ?? ''));
        $teks  = $teks !== '' ? $teks : $fallback;
        $kata  = preg_split('/\s+/u', $teks) ?: [];
        $hasil = '';

        foreach ($kata as $bagian) {
            if ($bagian === '') {
                continue;
            }
            $hasil .= mb_strtoupper(mb_substr($bagian, 0, 1, 'UTF-8'), 'UTF-8');
            if (mb_strlen($hasil, 'UTF-8') >= $max) {
                break;
            }
        }

        return $hasil;
    }
}

if (!function_exists('format_huruf')) {
    /**
     * Format kapitalisasi string secara dinamis (UTF-8 safe).
     *
     * Mode yang didukung:
     * - 'title'    : Tiap awal kata kapital ("Keuangan Pribadi")
     * - 'sentence' : Huruf pertama kalimat kapital ("Keuangan pribadi")
     * - 'upper'    : Semua huruf kapital ("KEUANGAN PRIBADI")
     * - 'lower'    : Semua huruf kecil ("keuangan pribadi")
     * - 'first'    : Hanya karakter pertama kapital tanpa mereset sisa string
     */
    function format_huruf(?string $teks, string $mode = 'title', string $encoding = 'UTF-8'): string
    {
        $teks = trim((string) $teks);
        if ($teks === '') {
            return '';
        }

        return match (strtolower(trim($mode))) {
            'upper', 'kapital', 'all_upper' => mb_strtoupper($teks, $encoding),
            'lower', 'kecil', 'all_lower'   => mb_strtolower($teks, $encoding),
            'sentence', 'kalimat' => (function () use ($teks, $encoding) {
                $lower = mb_strtolower($teks, $encoding);
                $first = mb_strtoupper(mb_substr($lower, 0, 1, $encoding), $encoding);
                $rest  = mb_substr($lower, 1, null, $encoding);

                return $first . $rest;
            })(),
            'first', 'awal' => (function () use ($teks, $encoding) {
                $first = mb_strtoupper(mb_substr($teks, 0, 1, $encoding), $encoding);
                $rest  = mb_substr($teks, 1, null, $encoding);

                return $first . $rest;
            })(),
            default => mb_convert_case(mb_strtolower($teks, $encoding), MB_CASE_TITLE, $encoding),
        };
    }
}


if (!function_exists('sisa_hari')) {
    /**
     * Menghitung sisa hari dari (deleted_at + $retentionDays) terhadap waktu sekarang.
     *
     * @return array{
     *   expires_at: ?DateTimeImmutable,
     *   expires_formatted: string,
     *   days_remaining: int,
     *   is_expired: bool,
     *   label: string
     * }
     */
    function sisa_hari(?string $deletedAt, int $retentionDays = 60, string $timezone = 'Asia/Jakarta'): array
    {
        $retentionDays = max(0, $retentionDays);
        $tz = new DateTimeZone($timezone);

        if (empty($deletedAt)) {
            return [
                'expires_at'        => null,
                'expires_formatted' => '-',
                'days_remaining'    => $retentionDays,
                'is_expired'        => false,
                'label'             => 'Belum dihapus',
            ];
        }

        $deletedDt = new DateTimeImmutable($deletedAt, $tz);
        $expiresDt = $deletedDt->modify('+' . $retentionDays . ' days');
        $nowDt     = new DateTimeImmutable('now', $tz);

        $diffSeconds = $expiresDt->getTimestamp() - $nowDt->getTimestamp();
        $isExpired   = $diffSeconds <= 0;

        // Pembulatan ke atas untuk hari tersisa agar tidak 0 saat masih ada sisa jam
        $daysRemaining = $isExpired ? 0 : (int) ceil($diffSeconds / 86400);

        if ($isExpired) {
            $label = 'Siap dihapus permanen';
        } elseif ($daysRemaining === 1) {
            $label = 'Sisa 1 hari lagi';
        } else {
            $label = 'Sisa ' . $daysRemaining . ' hari lagi';
        }

        return [
            'expires_at'        => $expiresDt,
            'expires_formatted' => $expiresDt->format('d M Y H:i'),
            'days_remaining'    => $daysRemaining,
            'is_expired'        => $isExpired,
            'label'             => $label,
        ];
    }
}
