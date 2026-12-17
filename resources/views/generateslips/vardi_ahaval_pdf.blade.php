<!DOCTYPE html>
<html>
<head>
    <title>{{ $slipData->caller_name }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'freeserif', 'normal';
            margin: 0;
            padding: 0;
        }

        .vardi-container {
            margin-top: 3rem;
            padding: 2rem;
            border: 1px solid black;
        }

        h5, p, h4 {
            text-align: center;
            margin: 0.5rem;
        }

        hr {
            margin-top: 1rem;
            margin-bottom: 1rem;
        }

        .row::after {
            content: "";
            clear: both;
            display: table;
        }

        .col-md-6 {
            width: 50%;
            float: left;
        }

        .col-md-12 {
            width: 100%;
            float: left;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid black;
        }

        ul, ol {
            padding-left: 0;
        }

        ul li, ol li {
            list-style-type: none;
        }

        .rescuetable {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .rescuetable .col-md-4 {
            width: 30%;
        }

        .rescuetable table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        .rescuetable table th,
        .rescuetable table td {
            padding: 10px;
            text-align: center;
            border: 1px solid black;
        }

        .rescuetable caption {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        table.injured-grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
            border: 0px solid black !important;
        }

        table.injured-grid-table td.injured-grid-cell {
            width: 33.33%;
            vertical-align: top;
            border: 0px solid black !important;
            padding: 0 4px 10px 4px;
            text-align: center;
        }

        table.injured-subtable {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        table.injured-subtable th,
        table.injured-subtable td {
            padding: 6px 4px;
            text-align: center;
            border: 1px solid black !important;
            font-size: 11px;
        }

        table.injured-subtable th.injured-category-title {
            height: 36px;
            vertical-align: middle;
        }

        table.injured-subtable th.injured-half-col {
            width: 50%;
        }

        .vardi th, .vardi td {
            padding: 3px;
            text-align: left;
            border: 0px solid black!important;
        }

        table.signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
            margin-bottom: 0;
            border: 0px solid black !important;
        }

        table.signature-table td {
            border: 0px solid black !important;
            padding: 0;
            line-height: 1.6;
        }

        table.signature-table td.signature-spacer {
            width: 60%;
        }

        table.signature-table td.signature-box {
            width: 40%;
            padding-top: 70px;
            text-align: center;
            vertical-align: top;
        }
    </style>
</head>
<body>
    @include('generateslips.partials.vardi_ahaval_content')
</body>
</html>
