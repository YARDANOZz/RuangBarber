<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reportService)
    {
    }

    public function index(Request $request): View
    {
        [$month, $year] = $this->periodFrom($request);

        return view('reports.index', [
            'month' => $month,
            'year' => $year,
            'months' => ReportService::MONTHS,
            'years' => $this->reportService->availableYears(),
            'periodLabel' => $this->reportService->periodLabel($month, $year),
        ]);
    }

    public function stock(Request $request): View
    {
        return view('reports.stock', $this->stockData($request));
    }

    public function sales(Request $request): View
    {
        return view('reports.sales', $this->salesData($request));
    }

    public function attendance(Request $request): View
    {
        return view('reports.attendance', $this->attendanceData($request));
    }

    public function stockPdf(Request $request): Response
    {
        $data = $this->stockData($request);

        $pdf = Pdf::loadView('pdf.stock', $data)->setPaper('a4', 'landscape');

        return $pdf->download($this->filename('laporan-stok', $data['month'], $data['year']));
    }

    public function salesPdf(Request $request): Response
    {
        $data = $this->salesData($request);

        $pdf = Pdf::loadView('pdf.sales', $data)->setPaper('a4', 'landscape');

        return $pdf->download($this->filename('laporan-penjualan', $data['month'], $data['year']));
    }

    public function attendancePdf(Request $request): Response
    {
        $data = $this->attendanceData($request);

        $pdf = Pdf::loadView('pdf.attendance', $data)->setPaper('a4', 'landscape');

        return $pdf->download($this->filename('laporan-kehadiran', $data['month'], $data['year']));
    }

    private function stockData(Request $request): array
    {
        [$month, $year] = $this->periodFrom($request);

        return array_merge($this->reportService->stockReport($month, $year), [
            'months' => ReportService::MONTHS,
            'years' => $this->reportService->availableYears(),
        ]);
    }

    private function salesData(Request $request): array
    {
        [$month, $year] = $this->periodFrom($request);

        return array_merge($this->reportService->salesReport($month, $year), [
            'months' => ReportService::MONTHS,
            'years' => $this->reportService->availableYears(),
        ]);
    }

    private function attendanceData(Request $request): array
    {
        [$month, $year] = $this->periodFrom($request);

        return array_merge($this->reportService->attendanceReport($month, $year), [
            'months' => ReportService::MONTHS,
            'years' => $this->reportService->availableYears(),
        ]);
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function periodFrom(Request $request): array
    {
        return $this->reportService->resolvePeriod(
            $request->filled('month') ? (int) $request->input('month') : null,
            $request->filled('year') ? (int) $request->input('year') : null
        );
    }

    private function filename(string $prefix, int $month, int $year): string
    {
        return sprintf('%s-%04d-%02d.pdf', $prefix, $year, $month);
    }
}
