<?php

namespace App\Exports;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RplPendaftarExport extends StringValueBinder implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithCustomValueBinder
{
    public function __construct(
        private readonly Collection $rows,
        private readonly Collection $prodiMap,
    ) {}

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'No. Daftar',
            'NIM',
            'Jalur',
            'Skema',
            'Nama Lengkap',
            'NIK',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Agama',
            'No. HP / WhatsApp',
            'Email',
            'Alamat',
            'Asal Pendidikan',
            'Jenjang Asal',
            'Jurusan Asal',
            'Tahun Lulus Asal',
            'Kode Prodi',
            'Program Studi',
            'Jenjang',
            'Fakultas',
            'NIM Terbit',
        ];
    }

    public function map($m): array
    {
        $prodi = $this->prodiMap->get($m->kode_prodi);
        $jk = match ($m->jenis_kelamin ?? null) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => $m->jenis_kelamin ?? '',
        };

        return [
            (string) ($m->no_daftar ?? ''),
            (string) ($m->nim ?? ''),
            (string) ($m->jalur ?? 'RPL'),
            (string) ($m->skema ?? ''),
            (string) ($m->nama_lengkap ?? $m->nama ?? ''),
            (string) ($m->nik ?? ''),
            $jk,
            (string) ($m->tempat_lahir ?? ''),
            ! empty($m->tanggal_lahir) ? Carbon::parse($m->tanggal_lahir)->format('d/m/Y') : '',
            (string) ($m->agama ?? ''),
            (string) ($m->no_hp ?? $m->no_whatsapp ?? ''),
            (string) ($m->email ?? ''),
            (string) ($m->alamat ?? ''),
            (string) ($m->asal_pendidikan ?? ''),
            (string) ($m->jenjang_asal ?? ''),
            (string) ($m->jurusan_asal ?? ''),
            (string) ($m->tahun_lulus_asal ?? ''),
            (string) ($m->kode_prodi ?? ''),
            (string) ($prodi?->namaProdi ?? ''),
            (string) ($prodi?->jenjang ?? ''),
            (string) ($prodi?->fakultas ?? ''),
            ! empty($m->created_at) ? Carbon::parse($m->created_at)->format('d/m/Y H:i') : '',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F3F4F6'],
                ],
            ],
        ];
    }
}
