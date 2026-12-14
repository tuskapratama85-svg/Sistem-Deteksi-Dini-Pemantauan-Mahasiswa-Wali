<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Laporan AEWS Ilkom UPI')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.45;
            margin: 0;
            padding: 20px 24px;
        }
        .header {
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0 0 4px 0;
            color: #1e3a8a;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #475569;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 3px 6px;
            vertical-align: top;
        }
        .meta-label {
            width: 150px;
            font-weight: bold;
            color: #334155;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table.data th, table.data td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        table.data th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: bold;
            font-size: 10px;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-aman { background: #dcfce7; color: #166534; }
        .badge-perlu_perhatian { background: #fef3c7; color: #92400e; }
        .badge-kritis { background: #ffe4e6; color: #9f1239; }
        .signature {
            margin-top: 28px;
            width: 100%;
        }
        .signature-box {
            float: right;
            width: 220px;
            text-align: center;
        }
        .signature-space {
            height: 55px;
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
