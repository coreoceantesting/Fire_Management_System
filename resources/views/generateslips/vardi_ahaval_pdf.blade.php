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

        .vardi th, .vardi td {
            padding: 3px;
            text-align: left;
            border: 0px solid black!important;
        }
    </style>
</head>
<body>
    @include('generateslips.partials.vardi_ahaval_content')
</body>
</html>
