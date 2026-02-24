<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cities Export</title>
    <style>
        /* Works inside DomPDF; keep it simple */
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h2 { margin: 0 0 10px 0; font-size: 16px; }
        .meta { font-size: 11px; color: #666; margin-bottom: 8px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding: 6px; }
        th { background:#f2f2f2; text-align:left; }
    </style>
</head>
<body>
<h2>Filtered Cities</h2>
<div class="meta">
    Generated at: {{ now()->format('Y-m-d H:i') }}
</div>
<table>
    <thead>
    <tr>
        <th>Postal code</th>
        <th>City</th>
        <th>County</th>
    </tr>
    </thead>
    <tbody>
    @foreach($cities as $c)
        <tr>
            <td>{{ $c->postal_code }}</td>
            <td>{{ $c->name }}</td>
            <td>{{ $c->county->name ?? '' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>