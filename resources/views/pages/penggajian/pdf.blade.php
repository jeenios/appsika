<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Laporan Penggajian</title>

    <style>
        @page {
            margin: 35px 35px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 18px;
            margin: 0 0 5px;
            text-transform: uppercase;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
        }

        .title h3 {
            font-size: 15px;
            margin: 0 0 5px;
            text-transform: uppercase;
        }

        .title p {
            font-size: 10px;
            margin: 0;
            color: #666;
        }

        .info {
            width: 100%;
            margin-bottom: 20px;
        }

        .info td {
            padding: 5px 3px;
            vertical-align: top;
        }

        .info .label {
            width: 125px;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.data th {
            background: #e9edf3;
            font-weight: bold;
            text-align: center;
            padding: 9px 5px;
            border: 1px solid #999;
        }

        table.data td {
            padding: 9px 5px;
            border: 1px solid #999;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total-box {
            width: 100%;
            margin-top: 15px;
        }

        .total-box td {
            padding: 7px;
        }

        .total-label {
            text-align: right;
            font-weight: bold;
        }

        .total-value {
            text-align: right;
            font-weight: bold;
            font-size: 15px;
            color: #198754;
        }

        .signature {
            width: 100%;
            margin-top: 55px;
        }

        .signature td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .signature-space {
            height: 65px;
        }

        .footer {
            position: fixed;
            bottom: -15px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>PT. PRASETYA BANGUN KARYA</h2>
        <p>LAPORAN ADMINISTRASI PENGGAJIAN</p>
    </div>

    <div class="title">
        <h3>SLIP PENGGAJIAN TUKANG</h3>
        <p>Rincian pembayaran upah berdasarkan periode kerja</p>
    </div>

    <table class="info">
        <tr>
            <td class="label">Nama Tukang</td>
            <td>: {{ $tukang->nama_tukang }}</td>
        </tr>

        <tr>
            <td class="label">Periode Penggajian</td>
            <td>
                :
                {{ \Carbon\Carbon::parse($periode->tanggal_mulai)->format('d/m/Y') }}
                -
                {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->format('d/m/Y') }}
            </td>
        </tr>

        <tr>
            <td class="label">Tanggal Cetak</td>
            <td>: {{ now()->format('d/m/Y') }}</td>
        </tr>
    </table>

    <table class="data">

        <thead>
            <tr>
                <th width="5%">No.</th>
                <th>Uraian</th>
                <th>Jumlah</th>
                <th>Tarif</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($penggajians as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>Upah Kehadiran</td>
                    <td class="text-center">
                        {{ $item->total_kehadiran }} Hari
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($item->upah_harian, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($item->total_upah, 0, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>Upah Lembur</td>
                    <td class="text-center">
                        {{ number_format($item->total_lembur, 2, ',', '.') }} Jam
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($item->upah_lembur, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($item->total_lembur * $item->upah_lembur, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach

        </tbody>

    </table>

    {{-- TOTAL GAJI --}}
    <table class="total-box">
        <tr>
            <td class="total-label">Total Upah Kehadiran:</td>
            <td class="text-right">
                Rp {{ number_format($penggajians->sum('total_upah'), 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td class="total-label">Total Upah Lembur:</td>
            <td class="text-right">
                Rp
                {{ number_format(
                    $penggajians->sum(function ($item) {
                        return $item->total_lembur * $item->upah_lembur;
                    }),
                    0,
                    ',',
                    '.',
                ) }}
            </td>
        </tr>

        <tr>
            <td class="total-label">TOTAL GAJI:</td>
            <td class="total-value">
                Rp {{ number_format($penggajians->sum('total_gaji'), 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <table class="signature">
        <tr>
            <td>
                Mengetahui,
                <br>
                Admin
                <div class="signature-space"></div>
                <strong>(................................)</strong>
            </td>

            <td>
                Penerima,
                <br>
                {{ $tukang->nama_tukang }}
                <div class="signature-space"></div>
                <strong>(................................)</strong>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini dicetak melalui Sistem Informasi PT. Prasetya Bangun Karya
    </div>

</body>

</html>
