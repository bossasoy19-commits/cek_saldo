<?php

namespace App\Controllers\report;

use App\Controllers\BaseController;
use App\Controllers\BaseCrudController;

class Report extends BaseCrudController
{
    protected string $title = 'Laporan';
    protected string $controller = 'report';
    protected string $folder_ = 'report';
    protected $ReportModel;
    protected $IndexModel;
    protected $UserModel;

    public function __construct()
    {
        // Set timezone ke Indonesia
        date_default_timezone_set('Asia/Jakarta');
        // Load model
        $this->breadcrumb = [
            ['href' => $this->controller, 'title' => $this->title]
        ];
    }
    public function index(): string
    {
        $roomId = (int) (session()->get('room_id') ?? 36); // sesuaikan helper/session aktifmu
        $period = $this->request->getGet('period') ?: 'this_month';

        $report = $this->buildReportData($roomId, $period);

        $data = [
            'title'     => $this->title ?? 'Laporan Keuangan',
            'data2'     => [],
            'file_view' => ($this->controller ?? 'report') . '/index',
            'report'    => $report,
        ];

        return view('layout_lte/section', $data);
    }

    public function data()
    {
        $roomId = (int) (session()->get('room_id') ?? 36);
        $period = (string) ($this->request->getGet('period') ?? 'this_month');

        return $this->response->setJSON($this->buildReportData($roomId, $period));
    }

    private function XresolvePeriodRange(string $period): array
    {
        $now = new \DateTimeImmutable('now');

        return match ($period) {
            'last_month' => [
                'key'   => 'last_month',
                'label' => $now->modify('first day of last month')->format('F Y'),
                'start' => $now->modify('first day of last month')->format('Y-m-d'),
                'end'   => $now->modify('last day of last month')->format('Y-m-d'),
            ],
            'this_year' => [
                'key'   => 'this_year',
                'label' => 'Tahun ' . $now->format('Y'),
                'start' => $now->format('Y-01-01'),
                'end'   => $now->format('Y-12-31'),
            ],
            default => [
                'key'   => 'this_month',
                'label' => $now->format('F Y'),
                'start' => $now->format('Y-m-01'),
                'end'   => $now->format('Y-m-t'),
            ],
        };
    }

    public function resolvePeriodRange(string $key, ?string $referenceDate = null): array
    {
        $tz  = new \DateTimeZone('Asia/Jakarta');
        $now = $referenceDate
            ? new \DateTimeImmutable($referenceDate, $tz)
            : new \DateTimeImmutable('now', $tz);

        switch ($key) {
            case 'this_week':
                // Senin s/d Sabtu pada minggu berjalan
                $dayOfWeek = (int) $now->format('N'); // 1 = Senin ... 7 = Minggu
                $monday = $now->modify('-' . ($dayOfWeek - 1) . ' days')->setTime(0, 0, 0);
                $saturday = $monday->modify('+5 days')->setTime(23, 59, 59);

                return [
                    'key'   => 'this_week',
                    'start' => $monday->format('Y-m-d'),
                    'end'   => $saturday->format('Y-m-d'),
                    'label' => $monday->format('d M') . ' - ' . $saturday->format('d M Y'),
                ];

            case 'half_month_1':
                // Tanggal 1 - 15 bulan berjalan
                $start = $now->modify('first day of this month')->setTime(0, 0, 0);
                $end   = $now->setDate((int) $now->format('Y'), (int) $now->format('m'), 15);

                return [
                    'key'   => 'half_month_1',
                    'start' => $start->format('Y-m-d'),
                    'end'   => $end->format('Y-m-d'),
                    'label' => '1 - 15 ' . $now->format('M Y'),
                ];

            case 'half_month_2':
                // Tanggal 16 - akhir bulan berjalan

                $start = $now->setDate((int) $now->format('Y'), (int) $now->format('m'), 16);
                $end   = $now->modify('last day of this month');

                return [
                    'key'   => 'half_month_2',
                    'start' => $start->format('Y-m-d'),
                    'end'   => $end->format('Y-m-d'),
                    'label' => '16 - ' . $end->format('d M Y'),
                ];

            case 'this_month':
                $start = $now->modify('first day of this month');
                $end   = $now->modify('last day of this month');

                return [
                    'key'   => 'this_month',
                    'start' => $start->format('Y-m-d'),
                    'end'   => $end->format('Y-m-d'),
                    'label' => $start->format('d M') . ' - ' . $end->format('d M Y'),
                ];

            case 'last_month':
                $start = $now->modify('first day of last month');
                $end   = $now->modify('last day of last month');

                return [
                    'key'   => 'last_month',
                    'start' => $start->format('Y-m-d'),
                    'end'   => $end->format('Y-m-d'),
                    'label' => $start->format('d M') . ' - ' . $end->format('d M Y'),
                ];

            case 'this_year':
                $start = $now->setDate((int) $now->format('Y'), 1, 1);
                $end   = $now->setDate((int) $now->format('Y'), 12, 31);

                return [
                    'key'   => 'this_year',
                    'start' => $start->format('Y-m-d'),
                    'end'   => $end->format('Y-m-d'),
                    'label' => $now->format('Y'),
                ];

            default:
                throw new \InvalidArgumentException("Unknown period key: {$key}");
        }
    }

    private function buildReportData(int $roomId, string $period): array
    {
        $range = $this->resolvePeriodRange($period);
        $db = \Config\Database::connect();

        $expenseColors = ['bg-danger', 'bg-warning', 'bg-info', 'bg-primary', 'bg-secondary', 'bg-dark'];
        $incomeColors  = ['bg-success', 'bg-teal', 'bg-info', 'bg-primary', 'bg-secondary'];

        $rows = $db->table('tbl_transaction_detail td')
            ->select([
                'a.account_id',
                'a.kode_akun',
                'a.nama_akun AS category',
                'a.kelompok_akun',
                'COUNT(DISTINCT t.transaction_id) AS count',
                'COALESCE(SUM(td.debet), 0) AS total_debet',
                'COALESCE(SUM(td.kredit), 0) AS total_kredit',
            ])
            ->join('tbl_transaction t', 't.transaction_id = td.transaction_id', 'inner')
            ->join('tbl_account a', 'a.account_id = td.account_id', 'inner')
            ->where('t.room_id', $roomId)
            ->where('a.room_id', $roomId)
            ->where('t.status_transaksi', 'POSTED')
            ->where('t.deleted_at IS NULL', null, false)
            ->where('td.deleted_at IS NULL', null, false)
            ->where('a.deleted_at IS NULL', null, false)
            ->whereIn('a.kelompok_akun', [3, 4, 5])
            ->where('t.tanggal_transaksi >=', $range['start'])
            ->where('t.tanggal_transaksi <=', $range['end'])
            ->groupBy(['a.account_id', 'a.kode_akun', 'a.nama_akun', 'a.kelompok_akun'])
            ->orderBy('a.kode_akun', 'ASC')
            ->get()
            ->getResultArray();

        $expenseCategories = [];
        $incomeCategories  = [];
        // dd($rows);

        foreach ($rows as $row) {
            $kelompok = (int) $row['kelompok_akun'];
            $nominal  = $kelompok === 5
                ? (float) $row['total_debet'] - (float) $row['total_kredit']
                : (float) $row['total_kredit'] - (float) $row['total_debet'];

            if ($nominal <= 0) {
                continue;
            }

            if ($kelompok === 5) {
                $expenseCategories[] = [
                    'account_id' => (int) $row['account_id'],
                    'category'   => $row['category'],
                    'nominal'    => round($nominal, 2),
                    'count'      => (int) $row['count'],
                    'color'      => $expenseColors[count($expenseCategories) % count($expenseColors)],
                ];
            } elseif ($kelompok === 3 || $kelompok === 4) {
                $incomeCategories[] = [
                    'account_id' => (int) $row['account_id'],
                    'category'   => $row['category'],
                    'nominal'    => round($nominal, 2),
                    'count'      => (int) $row['count'],
                    'color'      => $incomeColors[count($incomeCategories) % count($incomeColors)],
                ];
            }
        }

        usort($expenseCategories, fn ($a, $b) => $b['nominal'] <=> $a['nominal']);
        usort($incomeCategories, fn ($a, $b) => $b['nominal'] <=> $a['nominal']);

        $periodOptions = [
            ['key' => 'this_week',   'label' => 'Minggu Ini (' . $this->resolvePeriodRange('this_week')['label'] . ')'],
            ['key' => 'half_month_1', 'label' => 'Paruh Bulan Ke-1 (' . $this->resolvePeriodRange('half_month_1')['label'] . ')'],
            ['key' => 'half_month_2', 'label' => 'Paruh Bulan Ke-2 (' . $this->resolvePeriodRange('half_month_2')['label'] . ')'],
            ['key' => 'this_month',  'label' => 'Bulan Ini (' . $this->resolvePeriodRange('this_month')['label'] . ')'],
            ['key' => 'last_month',  'label' => 'Bulan Lalu (' . $this->resolvePeriodRange('last_month')['label'] . ')'],
            ['key' => 'this_year',   'label' => 'Tahun Ini (' . $this->resolvePeriodRange('this_year')['label'] . ')'],
        ];

        return [
            'period'            => $range['key'] ?? $period,
            'period_label'      => $range['label'],
            'start_date'        => $range['start'],
            'end_date'          => $range['end'],
            'period_options'    => $periodOptions,
            'expenseCategories' => $expenseCategories,
            'incomeCategories'  => $incomeCategories,
        ];
    }
    public function pemasukan(): string
    {
        $data['title'] = $this->title;
        $data2 = [];
        $data['data2'] = $data2;
        $data['file_view'] = $this->controller . '/pemasukan';
        return view('layout_lte/section', $data);
    }
    public function arus_kas(): string
    {
        $data['title'] = $this->title;
        $data2 = [];
        $data['data2'] = $data2;
        $data['file_view'] = $this->controller . '/arus_kas';
        return view('layout_lte/section', $data);
    }
}
