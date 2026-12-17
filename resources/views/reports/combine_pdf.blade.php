<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportTitle ?? 'Combine Report' }} - {{ $slipData->caller_name ?? '' }}</title>
    <style>
        body {
            font-family: 'freeserif', 'normal';
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Slip Section */
        .slip-section .slip-container {
            margin: 1rem;
        }
        .slip-section .slip-card {
            border: 1px solid #000;
            border-radius: 8px;
            overflow: hidden;
        }
        .slip-section .slip-card-header {
            background-color: #fff;
            text-align: center;
            padding: 0.5rem;
            border-bottom: 1px solid #000;
        }
        .slip-section .slip-card-body table.slip-table {
            width: 98%;
            border-collapse: collapse;
            margin: 10px;
        }
        .slip-section .slip-table th,
        .slip-section .slip-table td {
            padding: 8px;
            text-align: left;
            font-size: 18px;
            border: none;
        }

        /* Occurance Section */
        .occurance-section .occurance-container {
            padding: 1.5rem;
            border: 1px solid #000;
        }
        .occurance-section table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .occurance-section th,
        .occurance-section td {
            padding: 6px 8px;
            text-align: left;
            border: 1px solid #000;
            font-size: 12px;
        }
        .occurance-section th {
            background-color: #f4f4f4;
        }
        .occurance-section hr {
            margin: 0.6rem 0;
        }

        /* Vardi Ahaval Section */
        .vardi-section .vardi-container {
            margin-top: 1rem;
            padding: 1.5rem;
            border: 1px solid black;
        }
        .vardi-section h5,
        .vardi-section p,
        .vardi-section h4 {
            text-align: center;
            margin: 0.4rem;
        }
        .vardi-section hr {
            margin-top: 0.8rem;
            margin-bottom: 0.8rem;
        }
        .vardi-section .row::after {
            content: "";
            clear: both;
            display: table;
        }
        .vardi-section .col-md-6 {
            width: 50%;
            float: left;
        }
        .vardi-section .col-md-12 {
            width: 100%;
            float: left;
        }
        .vardi-section table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .vardi-section th,
        .vardi-section td {
            padding: 8px;
            text-align: left;
            border: 1px solid black;
        }
        .vardi-section ul,
        .vardi-section ol {
            padding-left: 0;
        }
        .vardi-section ul li,
        .vardi-section ol li {
            list-style-type: none;
        }
        .vardi-section .rescuetable {
            display: flex;
            justify-content: space-between;
            margin-top: 16px;
        }
        .vardi-section .rescuetable .col-md-4 {
            width: 30%;
        }
        .vardi-section .rescuetable table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }
        .vardi-section .rescuetable table th,
        .vardi-section .rescuetable table td {
            padding: 8px;
            text-align: center;
            border: 1px solid black;
        }
        .vardi-section .rescuetable caption {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .vardi-section table.injured-grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 16px;
            border: 0px solid black !important;
        }
        .vardi-section table.injured-grid-table td.injured-grid-cell {
            width: 33.33%;
            vertical-align: top;
            border: 0px solid black !important;
            padding: 0 4px 10px 4px;
            text-align: center;
        }
        .vardi-section table.injured-subtable {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }
        .vardi-section table.injured-subtable th,
        .vardi-section table.injured-subtable td {
            padding: 6px 4px;
            text-align: center;
            border: 1px solid black !important;
            font-size: 11px;
        }
        .vardi-section table.injured-subtable th.injured-category-title {
            height: 36px;
            vertical-align: middle;
        }
        .vardi-section table.injured-subtable th.injured-half-col {
            width: 50%;
        }
        .vardi-section .vardi th,
        .vardi-section .vardi td {
            padding: 3px;
            text-align: left;
            border: 0px solid black !important;
        }
        .occurance-section table.signature-table,
        .vardi-section table.signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
            margin-bottom: 0;
            border: 0px solid black !important;
        }
        .occurance-section table.signature-table td,
        .vardi-section table.signature-table td {
            border: 0px solid black !important;
            padding: 0;
            line-height: 1.6;
        }
        .occurance-section table.signature-table td.signature-spacer,
        .vardi-section table.signature-table td.signature-spacer {
            width: 60%;
        }
        .occurance-section table.signature-table td.signature-box,
        .vardi-section table.signature-table td.signature-box {
            width: 40%;
            padding-top: 70px;
            text-align: center;
            vertical-align: top;
        }
    </style>
</head>
<body>
    @php
        $isCombinedSlipAndOccurance = in_array('slip', $sections, true) && in_array('occurance', $sections, true);
    @endphp
    @foreach($sections as $index => $section)
        @if($index > 0)
            <pagebreak />
        @endif

        @if($section === 'slip')
            @if($isCombinedSlipAndOccurance)
                <div class="occurance-section">
                    <div class="occurance-container">
                        <p style="text-align:left; margin: 0;">Sr.No :- {{ $slipData->slip_unique_number ?? '-' }}</p>
                        <p style="text-align:center; margin: 4px 0;">
                            <img src="{{ public_path('/admin/images/Panvel_Municipal_Corporation.png') }}" height="80" width="80" alt="Panvel Municipal Corporation Logo">
                        </p>
                        <h3 style="text-align:center; margin: 4px 0;"><b>पनवेल महानगरपालिका अग्निशमन सेवा</b></h3>
                        <hr>
                        @include('generateslips.partials.occurance_slip_details')
                    </div>
                </div>
            @else
                <div class="slip-section">
                    @include('generateslips.partials.slip_content', $slipPdfData)
                </div>
            @endif
        @elseif($section === 'occurance')
            <div class="occurance-section">
                @include('generateslips.partials.occurance_book_content')
            </div>
        @elseif($section === 'vardi')
            <div class="vardi-section">
                @include('generateslips.partials.vardi_ahaval_content')
            </div>
        @endif
    @endforeach
</body>
</html>
