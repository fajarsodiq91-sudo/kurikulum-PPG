<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrol Bacaan · {{ $generus->full_name }}</title>
    <style>
        @page { size: A4; margin: 12mm; }
        body { margin: 0 auto; max-width: 186mm; padding: 12px; font-family: Arial, sans-serif; font-size: 12px; color: #000; background: #fff; }
        .sheet { break-after: page; }
        .sheet:last-child { break-after: auto; }
        header { display: flex; align-items: center; border-bottom: 2px solid #6b9b6b; padding-bottom: 8px; }
        header img { width: 64px; height: 64px; }
        header div { flex: 1; text-align: center; line-height: 1.5; padding-right: 64px; }
        header strong { display: block; font-family: "Times New Roman", serif; font-size: 16px; }
        h1 { margin: 12px 0 8px; text-align: center; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; border: 2px solid #000; }
        th, td { border: 1px solid #000; padding: 2px 4px; height: 20px; text-align: center; font-weight: normal; }
        th { border-bottom: 2px solid #000; }
        .toolbar { margin-bottom: 12px; }
        @media print { .toolbar { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="toolbar"><button type="button" onclick="window.print()">Cetak</button></div>
    @foreach ($pages as $page)
        <section class="sheet">
            <header>
                <img src="{{ asset('images/logo-ppg-karawang-timur.png') }}" alt="">
                <div>KONTROL BACAAN SANTRI<strong>YAYASAN PENGGERAK PEMBINA GENERUS (PPG)</strong><strong>KARAWANG TIMUR</strong></div>
            </header>
            <h1>KONTROL BACAAN SANTRI ( IQRO / TILAWATI / ALQURAN )</h1>
            <p>Nama: {{ $generus->full_name }}</p>
            <table>
                <thead>
                    <tr><th>NO</th><th>TANGGAL</th><th>JILID /<br>SURAT</th><th>HALAMAN /<br>AYAT</th><th>LANCAR /<br>ULANG</th><th>GURU</th><th>KETERANGAN</th></tr>
                </thead>
                <tbody>
                    @for ($row = 0; $row < 30; $row++)
                        @php($record = $page->get($row))
                        <tr>
                            <td>{{ $loop->index * 30 + $row + 1 }}</td>
                            <td>{{ $record?->recorded_on->format('d/m/Y') }}</td>
                            <td>{{ $record?->material }}</td>
                            <td>{{ $record?->page_or_verse }}</td>
                            <td>{{ $record ? (\App\Models\ReadingRecord::RESULTS[$record->result] ?? $record->result) : '' }}</td>
                            <td>{{ $record?->teacher_name }}</td>
                            <td>{{ $record?->notes }}</td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </section>
    @endforeach
</body>
</html>
