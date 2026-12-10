<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $caller_name }}</title>
    <style>
        body {
            font-family: 'freeserif', 'normal';
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .slip-container {
            margin: 1rem;
        }

        .slip-card {
            border: 1px solid #000;
            border-radius: 8px;
            overflow: hidden;
        }

        .slip-card-header {
            background-color: #fff;
            text-align: center;
            padding: 0.5rem;
            border-bottom: 1px solid #000;
        }

        .slip-card-body table.slip-table {
            width: 98%;
            border-collapse: collapse;
            margin: 10px;
        }

        .slip-table th, .slip-table td {
            padding: 8px;
            text-align: left;
            font-size: 18px;
            border: none;
        }
    </style>
</head>
<body>
    @include('generateslips.partials.slip_content')
</body>
</html>
