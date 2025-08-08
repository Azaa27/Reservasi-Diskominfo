<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class BukuTamuExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $request;
    protected $data;
    
    public function __construct(Request $request = null)
    {
        $this->request = $request;
        $this->prepareData();
    }
    
    protected function prepareData()
    {
        $query = DB::table('guests')
            ->leftJoin('attendance_logs', function($join) {
                $join->on('guests.id', '=', 'attendance_logs.guest_id')
                     ->whereRaw('attendance_logs.id = (SELECT MAX(id) FROM attendance_logs al WHERE al.guest_id = guests.id)');
            })
            ->select(
                'guests.nama',
                'guests.email',
                'guests.no_hp',
                'guests.instansi',
                'guests.keperluan',
                'guests.tanggal',
                'guests.jam',
                'guests.barcode',
                'guests.created_at as tgl_registrasi',
                'attendance_logs.waktu_checkin',
                'attendance_logs.waktu_checkout',
                'attendance_logs.status as status_attendance'
            )
            ->orderBy('guests.created_at', 'desc');

        // Apply filters if request is provided
        if ($this->request) {
            if ($this->request->filled('tanggal_dari') && $this->request->filled('tanggal_sampai')) {
                $query->whereBetween('guests.created_at', [
                    $this->request->tanggal_dari . ' 00:00:00',
                    $this->request->tanggal_sampai . ' 23:59:59'
                ]);
            } elseif ($this->request->filled('tanggal_dari')) {
                $query->whereDate('guests.created_at', '>=', $this->request->tanggal_dari);
            } elseif ($this->request->filled('tanggal_sampai')) {
                $query->whereDate('guests.created_at', '<=', $this->request->tanggal_sampai);
            }

            if ($this->request->filled('status')) {
                $query->where('attendance_logs.status', $this->request->status);
            }

            if ($this->request->filled('instansi')) {
                $query->where('guests.instansi', 'like', '%' . $this->request->instansi . '%');
            }

            if ($this->request->filled('nama')) {
                $query->where('guests.nama', 'like', '%' . $this->request->nama . '%');
            }
        }

        $this->data = $query->get();
    }

    public function collection()
    {
        return $this->data->map(function ($row, $index) {
            // Calculate duration
            $durasi = '';
            if ($row->waktu_checkin && $row->waktu_checkout) {
                $checkin = \Carbon\Carbon::parse($row->waktu_checkin);
                $checkout = \Carbon\Carbon::parse($row->waktu_checkout);
                $durasi = $checkin->diffInMinutes($checkout) . ' menit';
            }
            
            // Status mapping
            $status = 'Belum Check-in';
            if ($row->status_attendance === 'pulang') {
                $status = 'Selesai Berkunjung';
            } elseif ($row->status_attendance === 'hadir') {
                $status = 'Sedang Berkunjung';
            }
            
            return [
                $index + 1,
                $row->nama,
                $row->email,
                $row->no_hp,
                $row->instansi,
                $row->keperluan,
                $row->tanggal ? \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') : '',
                $row->jam,
                $row->barcode,
                $row->tgl_registrasi ? \Carbon\Carbon::parse($row->tgl_registrasi)->format('d/m/Y H:i') : '',
                $row->waktu_checkin ? \Carbon\Carbon::parse($row->waktu_checkin)->format('d/m/Y H:i') : 'Belum Check-in',
                $row->waktu_checkout ? \Carbon\Carbon::parse($row->waktu_checkout)->format('d/m/Y H:i') : 'Belum Check-out',
                $status,
                $durasi
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Lengkap',
            'Email',
            'Nomor HP',
            'Instansi/Organisasi',
            'Keperluan Kunjungan',
            'Tanggal Kunjungan',
            'Jam Kunjungan',
            'Kode Barcode',
            'Tanggal Registrasi',
            'Waktu Check-in',
            'Waktu Check-out',
            'Status Kunjungan',
            'Durasi Kunjungan'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 20,  // Nama
            'C' => 25,  // Email
            'D' => 15,  // No HP
            'E' => 25,  // Instansi
            'F' => 30,  // Keperluan
            'G' => 15,  // Tanggal Kunjungan
            'H' => 12,  // Jam
            'I' => 15,  // Barcode
            'J' => 18,  // Tgl Registrasi
            'K' => 18,  // Check-in
            'L' => 18,  // Check-out
            'M' => 18,  // Status
            'N' => 15,  // Durasi
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Header row style
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4e73df'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Data Buku Tamu';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Get the highest row and column
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();
                
                // Apply borders to all cells
                $sheet->getStyle('A1:' . $highestColumn . $highestRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'e3e6f0'],
                        ],
                    ],
                ]);
                
                // Center align specific columns
                $sheet->getStyle('A1:A' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('D1:D' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('G1:G' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('H1:H' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('J1:N' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // Set row height for header
                $sheet->getRowDimension(1)->setRowHeight(20);
                
                // Auto-wrap text for certain columns
                $sheet->getStyle('E1:E' . $highestRow)->getAlignment()->setWrapText(true);
                $sheet->getStyle('F1:F' . $highestRow)->getAlignment()->setWrapText(true);
                
                // Freeze the header row
                $sheet->freezePane('A2');
                
                // Set print settings
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setFitToPage(true);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                
                // Add header and footer
                $sheet->getHeaderFooter()->setOddHeader('&C&"Arial,Bold"&14LAPORAN BUKU TAMU - DINAS KOMUNIKASI DAN INFORMATIKA');
                $sheet->getHeaderFooter()->setOddFooter('&L&D &T&R&P dari &N');
            },
        ];
    }
}
