<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Kegiatan;
use App\Models\MenuHarian;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'today');
        $customStartDate = $request->get('custom_start_date');
        $customEndDate = $request->get('custom_end_date');
        $reportType = $request->get('report_type', 'jadwal');

        // Inisialisasi query berdasarkan tipe laporan
        switch ($reportType) {
            case 'kegiatan':
                $query = Kegiatan::query();
                break;
            case 'menu_harian':
                $query = MenuHarian::query();
                break;
            default:
                $query = Jadwal::query();
                break;
        }

        // Clone query untuk statistik (sebelum filter diterapkan)
        $baseQuery = clone $query;

        // Terapkan filter untuk data utama
        $filterLabel = $this->applyFilter($query, $filter, $customStartDate, $customEndDate);

        // Ambil data dengan pagination
        $data = $query->orderBy('created_at', 'desc')->paginate(20);

        // Hitung statistik dengan filter yang sama
        $statistik = $this->calculateStatistics($filter, $customStartDate, $customEndDate);

        // Hitung total records dengan filter yang diterapkan
        $totalRecords = $baseQuery->count();
        
        return view('laporan.index', compact(
            'data', 
            'filter', 
            'filterLabel', 
            'reportType', 
            'totalRecords',
            'customStartDate',
            'customEndDate',
            'statistik'  // Tambahkan ini
        ));
    }

    private function applyFilter($query, $filter, $customStartDate = null, $customEndDate = null)
    {
        switch ($filter) {
            case 'today':
                $query->whereDate('created_at', today());
                return 'Hari Ini';
                
            case 'week':
                $startOfWeek = now()->startOfWeek();
                $endOfWeek = now()->endOfWeek();
                $query->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
                return 'Minggu Ini';
                
            case 'month':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                return 'Bulan Ini';
                
            case 'custom':
                if ($customStartDate && $customEndDate) {
                    $query->whereBetween('created_at', [
                        Carbon::parse($customStartDate)->startOfDay(),
                        Carbon::parse($customEndDate)->endOfDay()
                    ]);
                    return 'Custom (' . $customStartDate . ' - ' . $customEndDate . ')';
                } else {
                    $query->whereDate('created_at', today());
                    return 'Hari Ini';
                }
                
            case 'all':
                // Tidak ada filter
                return 'Semua Data';
                
            default:
                $query->whereDate('created_at', today());
                return 'Hari Ini';
        }
    }

    private function calculateStatistics($filter, $customStartDate = null, $customEndDate = null)
    {
        $statistik = [];

        // Hitung untuk setiap tipe dengan filter yang sama
        $models = [
            'jadwal' => Jadwal::class,
            'kegiatan' => Kegiatan::class,
            'menu_harian' => MenuHarian::class
        ];

        foreach ($models as $key => $model) {
            $query = $model::query();
            $this->applyFilter($query, $filter, $customStartDate, $customEndDate);
            $statistik[$key] = $query->count();
        }

        return $statistik;
    }

    public function exportPdf(Request $request)
    {
        $filter = $request->get('filter', 'today');
        $customStartDate = $request->get('custom_start_date');
        $customEndDate = $request->get('custom_end_date');
        $reportType = $request->get('report_type', 'jadwal');

        // Inisialisasi query berdasarkan tipe laporan
        switch ($reportType) {
            case 'kegiatan':
                $query = Kegiatan::query();
                break;
            case 'menu_harian':
                $query = MenuHarian::query();
                break;
            default:
                $query = Jadwal::query();
                break;
        }

        // Terapkan filter
        $filterLabel = $this->applyFilter($query, $filter, $customStartDate, $customEndDate);

        // Ambil semua data tanpa pagination untuk PDF
        $data = $query->orderBy('created_at', 'desc')->get();

        // Generate PDF berdasarkan tipe laporan
        $pdfView = 'laporan.pdf.' . str_replace('_', '-', $reportType);
        
        $pdf = Pdf::loadView($pdfView, compact('data', 'filterLabel', 'reportType'))
                  ->setPaper('a4', 'landscape');

        $filename = 'Laporan_' . ucfirst(str_replace('_', '_', $reportType)) . '_' . 
                   str_replace(' ', '_', $filterLabel) . '_' . 
                   now()->format('Y-m-d_H-i-s') . '.pdf';

        return $pdf->download($filename);
    }

    public function getStatistics(Request $request)
    {
        $filter = $request->get('filter', 'today');
        $customStartDate = $request->get('custom_start_date');
        $customEndDate = $request->get('custom_end_date');

        $statistik = $this->calculateStatistics($filter, $customStartDate, $customEndDate);

        return response()->json($statistik);
    }
}