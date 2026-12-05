{{-- <!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Print Stock Opname - {{ $form_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            margin: 0;
            padding: 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: var(--space-xs, 8px);
        }

        th,
        td {
            border: 1px solid #000;
            padding: 4px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .header-row td {
            border: none;
            padding: 2px 4px;
            background: #fff;
        }

        @media print {
            .no-print {
                display: none;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }

            .highlight-duplicate {
                background-color: yellow !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button onclick="window.print()">🖨 Print</button>
        <a href="{{ route('pages.showdashboardadmin', ['opname_id' => $posopname->opname_id]) }}"
            class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    <table>
        <thead>
            <tr>
                <th colspan="6" style="background:none;">
                    <h2>Stock Opname - {{ $form_number }}</h2>
                </th>
            </tr>
            <tr class="header-row">
                <td><strong>Tanggal</strong></td>
                <td>{{ $posopname->date ?? '-' }}</td>
                <td><strong>Lokasi</strong></td>
                <td>{{ $posopname->location->name ?? '-' }}</td>
                <td><strong>User</strong></td>
                <td>
                    {{ optional($posopnamesublocation->first()->oxy)->full_name ??
                        (optional($posopnamesublocation->first()->users)->name ?? '-') }}
                </td>
            </tr>
            <tr class="header-row">
                <td><strong>Note</strong></td>
                <td colspan="5">{{ $posopname->note ?? '-' }}</td>
            </tr>
            <br>
            <tr>
                <th>No</th>
                <th>SKU</th>
                <th>Barcode</th>
                <th>Uom</th>
                <th>Nama Item</th>
                <th>Qty Real</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posopnameitems as $index => $item)
                @php
                    $code = $item->item->code ?? '-';
                    $isDuplicate = ($codeCounts[$code] ?? 0) > 1;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="{{ $isDuplicate ? 'highlight-duplicate' : '' }}">
                        {{ $code }}
                    </td>
                    <td>
                        {{ $item->note ? $item->note : $item->item->barcode ?? '-' }}
                    </td>
                    <td>{{ $item->item->posunit->unit ?? '-' }}</td>
                    <td>{{ $item->item->name ?? '-' }}</td>
                    <td>{{ $item->qty_real }}</td>
                    <td></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <tfoot>
        <div style="page-break-inside: avoid; margin-top: var(--space-xs, 8px); font-weight: bold;">
            Total Qty Real: {{ rtrim(rtrim($totalQtyReal, '0'), '.') }}
        </div>

    </tfoot>

</body>

</html> --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Lembar opname rak {{ $form_number }}</title>
    <style>
        :root {
            --print-ink: #222831;
            --print-ink-2: #393E46;
            --print-rule: #222831;
            --print-head: #efe9de;
            --print-mark: #DFD0B8;
            --print-paper: #fcfaf6;
            --print-muted: #6b6253;
            --font-print: Arial, Helvetica, sans-serif;
        }
        body {
            font-family: var(--font-print);
            color: var(--print-ink);
            font-size: 12px;
            counter-reset: page;
        }

        h2 {
            margin: 0;
            padding: 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: var(--space-xs, 8px);
        }

        th,
        td {
            border: 1px solid var(--print-rule);
            padding: 4px;
            text-align: left;
        }

        th {
            background-color: var(--print-head);
        }

        .header-row td {
            border: none;
            padding: 2px 4px;
            background: transparent;
        }

        @media print {
            .no-print {
                display: none;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }

            .highlight-duplicate {
                background-color: var(--print-mark) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            tfoot td {
                text-align: right;
                font-size: 12px;
            }

            /* Nomor halaman */
            /* tfoot td::after {
                content: " | Halaman " counter(page) " dari " counter(pages);
            } */
             tfoot td::after {
    /* content: " | Halaman " counter(page); */
}
    
        }

        .no-print {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 16px;
            padding: 12px 16px;
            margin: -8px -8px 16px;
            background: var(--print-ink);
            color: var(--print-mark);
            font-family: var(--font-print);
            font-size: 14px;
        }
        .no-print p {
            margin: 0;
            flex: 1 1 16rem;
        }
        .so-print-btn {
            display: inline-flex;
            align-items: center;
            min-height: 40px;
            padding: 0 16px;
            border-radius: 6px;
            border: 1px solid var(--print-mark);
            background: var(--print-mark);
            color: var(--print-ink);
            font: 700 14px var(--font-print);
            text-decoration: none;
            cursor: pointer;
        }
        .so-print-btn--ghost {
            background: transparent;
            color: var(--print-mark);
        }
        .so-print-btn:focus-visible {
            outline: 2px solid var(--print-mark);
            outline-offset: 2px;
        }
        .so-legend {
            display: inline-block;
            padding: 0 4px;
            background: var(--print-mark);
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .highlight-duplicate {
            background-color: var(--print-mark);
            font-weight: bold;
        }
        /* Toolbar hanya untuk layar: jangan pernah ikut tercetak */
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    {{-- Toolbar layar; tidak dikirim ke printer otomatis (checkPrint mengirim forPrinter = true) --}}
    @if (empty($forPrinter))
    <div class="no-print">
        <button type="button" class="so-print-btn" onclick="window.print()">Cetak lembar ini</button>
        <a href="{{ route('pages.showdashboardadmin', ['opname_id' => $posopname->opname_id]) }}" class="so-print-btn so-print-btn--ghost">Kembali ke rak opname</a>
        <p>Pakai kertas A4. Baris judul tabel ikut tercetak di setiap halaman.</p>
    </div>
    @endif
    <table>
        <thead>
            <tr>
                <th colspan="7" style="background:none;">
                    <h2>Lembar stock opname rak {{ $form_number }}</h2>
                </th>
            </tr>
            <tr class="header-row">
                <td><strong>Tanggal</strong></td>
                <td>{{ $posopname->date ?? '-' }}</td>
                <td><strong>Lokasi</strong></td>
                <td>{{ $posopname->location->name ?? '-' }}</td>
                <td><strong>Penginput</strong></td>
                <td colspan="2">
                    {{ optional($posopnamesublocation->first()->oxy)->full_name ??
                        (optional($posopnamesublocation->first()->users)->name ?? '-') }}
                </td>
            </tr>
            <tr class="header-row">
                <td><strong>Catatan</strong></td>
                <td colspan="6">{{ $posopname->note ?? '-' }}</td>
            </tr>
            <tr class="header-row">
                <td colspan="7">SKU yang tercatat lebih dari sekali di rak ini ditandai <span class="so-legend">latar krem</span>. Periksa ulang fisiknya sebelum tanda tangan.</td>
            </tr>
            <tr>
                <th>No</th>
                <th>SKU</th>
                <th>Barcode</th>
                <th>Satuan</th>
                <th>Nama barang</th>
                <th>Jumlah fisik</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posopnameitems as $index => $item)
                @php
                    $code = $item->item->code ?? '-';
                    $isDuplicate = ($codeCounts[$code] ?? 0) > 1;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="{{ $isDuplicate ? 'highlight-duplicate' : '' }}">
                        {{ $code }}
                    </td>
                    <td>
                        {{ $item->note ? $item->note : $item->item->barcode ?? '-' }}
                    </td>
                    <td>{{ $item->item->posunit->unit ?? '-' }}</td>
                    <td>{{ $item->item->name ?? '-' }}</td>
                    <td>{{ $item->qty_real }}</td>
                    <td></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" style="font-weight: bold;">
                    Total jumlah fisik: {{ rtrim(rtrim($totalQtyReal, '0'), '.') }}
                </td>
            </tr>
        </tfoot>
    </table>
</body>

</html>

