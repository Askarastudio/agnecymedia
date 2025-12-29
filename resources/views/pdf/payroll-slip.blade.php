<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji - {{ $item->employee->full_name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .document-title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            margin-bottom: 5px;
        }
        .info-label {
            width: 150px;
            font-weight: bold;
        }
        .info-value {
            flex: 1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 50px;
        }
        .signature-box {
            display: inline-block;
            width: 45%;
            text-align: center;
            margin-top: 50px;
        }
        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">INSIA MEDIA</div>
        <div>Jl. Contoh No. 123, Jakarta</div>
        <div>Telp: (021) 1234-5678 | Email: info@insiamedia.com</div>
        <div class="document-title">SLIP GAJI KARYAWAN</div>
        <div>Periode: {{ $item->payrollPeriod->period_name }}</div>
    </div>

    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Kode Karyawan</div>
            <div class="info-value">: {{ $item->employee->employee_code }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Nama</div>
            <div class="info-value">: {{ $item->employee->full_name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Departemen</div>
            <div class="info-value">: {{ $item->employee->department?->name ?? '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Jabatan</div>
            <div class="info-value">: {{ $item->employee->position?->name ?? '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Cetak</div>
            <div class="info-value">: {{ now()->format('d F Y H:i') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th colspan="2">PENGHASILAN</th>
                <th class="text-right">JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="2">Gaji Pokok</td>
                <td class="text-right">Rp {{ number_format($item->base_salary, 0, ',', '.') }}</td>
            </tr>
            @foreach($item->components->where('component.type', 'allowance') as $component)
            <tr>
                <td colspan="2">{{ $component->component->name }}</td>
                <td class="text-right">Rp {{ number_format($component->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2">Total Penghasilan</td>
                <td class="text-right">Rp {{ number_format($item->base_salary + $item->allowance_total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <table style="margin-top: 20px;">
        <thead>
            <tr>
                <th colspan="2">POTONGAN</th>
                <th class="text-right">JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            @foreach($item->components->where('component.type', 'deduction') as $component)
            <tr>
                <td colspan="2">
                    {{ $component->component->name }}
                    @if($component->note)
                        <br><small>{{ $component->note }}</small>
                    @endif
                </td>
                <td class="text-right">Rp {{ number_format($component->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2">Total Potongan</td>
                <td class="text-right">Rp {{ number_format($item->deduction_total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <table style="margin-top: 20px;">
        <tr class="total-row">
            <td colspan="2" style="font-size: 14px;">GAJI BERSIH</td>
            <td class="text-right" style="font-size: 14px;">Rp {{ number_format($item->net_salary, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div style="margin-top: 30px; padding: 10px; background-color: #f9f9f9; border: 1px solid #ddd;">
        <strong>Informasi Absensi:</strong><br>
        Hadir: {{ $item->total_present }} hari | 
        Terlambat: {{ $item->total_late }} hari | 
        Alpha: {{ $item->total_absent }} hari | 
        Izin/Sakit: {{ $item->total_leave }} hari
    </div>

    <div class="footer">
        <div class="signature-box" style="float: left;">
            <div>Karyawan</div>
            <div class="signature-line">{{ $item->employee->full_name }}</div>
        </div>
        <div class="signature-box" style="float: right;">
            <div>HRD/Finance</div>
            <div class="signature-line">(...........................)</div>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
        <p>Slip gaji ini dicetak otomatis oleh sistem. Harap simpan sebagai bukti.</p>
        <p>Dokumen ini bersifat rahasia dan hanya untuk karyawan yang bersangkutan.</p>
    </div>
</body>
</html>
