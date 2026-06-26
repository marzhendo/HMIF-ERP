<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan HMIF</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .summary { margin-top: 20px; font-size: 13px; }
        .income { color: #16a34a; }
        .expense { color: #dc2626; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2 style="margin-bottom: 5px;">Laporan Keuangan HMIF</h2>
    <p style="margin-top: 0; color: #555;">
        Periode: {{ $request->date_from ? \Carbon\Carbon::parse($request->date_from)->format('d/m/Y') : 'Awal' }} 
        s/d 
        {{ $request->date_to ? \Carbon\Carbon::parse($request->date_to)->format('d/m/Y') : 'Akhir' }}
        <br>
        @if($request->event_id)
            Terkait Event: <strong>{{ $transactions->first()?->event?->name ?? 'Event Tidak Ditemukan' }}</strong>
        @else
            Terkait Event: Semua Event
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 30%;">Keterangan</th>
                <th style="width: 20%;">Event</th>
                <th style="width: 10%;">Tipe</th>
                <th style="width: 15%;">Nominal</th>
                <th style="width: 13%;">Dicatat oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr>
                <td>{{ $t->date->format('d/m/Y') }}</td>
                <td>{{ $t->description }}</td>
                <td>{{ $t->event?->name ?? '-' }}</td>
                <td class="{{ $t->type === 'income' ? 'income' : 'expense' }} text-center">
                    {{ $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                </td>
                <td class="text-right">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                <td>{{ $t->recorder->name }}</td>
            </tr>
            @endforeach
            @if($transactions->isEmpty())
            <tr>
                <td colspan="6" class="text-center" style="padding: 15px;">Tidak ada transaksi pada periode ini.</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="summary">
        <table style="width: 50%; margin-left: auto; border: none;">
            <tr>
                <td style="border: none; padding: 4px;">Total Pemasukan</td>
                <td style="border: none; padding: 4px;" class="text-right income">Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="border: none; padding: 4px; border-bottom: 1px solid #ddd;">Total Pengeluaran</td>
                <td style="border: none; padding: 4px; border-bottom: 1px solid #ddd;" class="text-right expense">Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="border: none; padding: 6px 4px;"><strong>Saldo Akhir</strong></td>
                <td style="border: none; padding: 6px 4px;" class="text-right <strong>{{ $summary['balance'] >= 0 ? 'income' : 'expense' }}">
                    <strong>Rp {{ number_format($summary['balance'], 0, ',', '.') }}</strong>
                </td>
            </tr>
        </table>
    </div>
    <div style="margin-top: 30px; text-align: right; color: #777; font-size: 10px;">
        Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
