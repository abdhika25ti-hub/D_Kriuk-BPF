<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\SalesReport;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private SalesReport $report)
    {
    }

    public function index(Request $request)
    {
        $data = $this->build($request);

        return view('owner.reports', $data);
    }

    public function csv(Request $request)
    {
        $d = $this->build($request);
        $name = sprintf('laporan-%s-%s.csv', $d['period'], $d['from']->format('Ymd'));

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8

            fputcsv($out, ['Laporan penjualan DKRIUK', $d['periods'][$d['period']], $d['label']]);
            fputcsv($out, []);
            fputcsv($out, ['Total transaksi', $d['summary']['transactions']]);
            fputcsv($out, ['Total pendapatan', $d['summary']['revenue']]);
            fputcsv($out, ['Produk terjual', $d['summary']['items']]);
            fputcsv($out, ['Ayam terjual', $d['summary']['chicken']]);
            fputcsv($out, []);
            fputcsv($out, ['Tanggal', 'Transaksi', 'Pendapatan']);
            foreach ($d['daily'] as $row) {
                fputcsv($out, [$row['date']->format('Y-m-d'), $row['transactions'], $row['revenue']]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Produk', 'Kategori', 'Jumlah terjual', 'Pendapatan']);
            foreach ($d['top'] as $p) {
                fputcsv($out, [$p->product_name, $p->category, $p->qty, $p->revenue]);
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function build(Request $request): array
    {
        $period = array_key_exists($request->query('periode'), SalesReport::PERIODS)
            ? $request->query('periode')
            : 'harian';

        try {
            $date = $request->filled('tanggal') ? Carbon::parse($request->query('tanggal')) : now();
        } catch (\Throwable) {
            $date = now();
        }

        [$from, $to] = $this->report->range($period, $date);

        $label = match ($period) {
            'bulanan' => $from->translatedFormat('F Y'),
            'mingguan' => $from->translatedFormat('d M Y').' sampai '.$to->translatedFormat('d M Y'),
            default => $from->translatedFormat('l, d F Y'),
        };

        $step = match ($period) {
            'bulanan' => fn (Carbon $c, int $n) => $c->copy()->addMonthsNoOverflow($n),
            'mingguan' => fn (Carbon $c, int $n) => $c->copy()->addWeeks($n),
            default => fn (Carbon $c, int $n) => $c->copy()->addDays($n),
        };

        return [
            'period' => $period,
            'periods' => SalesReport::PERIODS,
            'date' => $date,
            'from' => $from,
            'to' => $to,
            'label' => $label,
            'prev' => $step($date, -1)->toDateString(),
            'next' => $step($date, 1)->toDateString(),
            'summary' => $this->report->summary($from, $to),
            'daily' => $this->report->daily($from, $to),
            'top' => $this->report->topProducts($from, $to, 10),
        ];
    }
}
