<h2>Proximity Check History</h2>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Delivery Lat</th>
            <th>Delivery Lng</th>
            <th>Radius (m)</th>
            <th>Distance (m)</th>
            <th>Within Range?</th>
            <th>Checked At</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($logs as $log)
            <tr>
                <td>{{ $log->delivery_lat }}</td>
                <td>{{ $log->delivery_lng }}</td>
                <td>{{ $log->radius }}</td>
                <td>{{ $log->distance }}</td>
                <td style="color: {{ $log->within_range ? 'green' : 'red' }}">
                    {{ $log->within_range ? 'Yes' : 'No' }}
                </td>
                <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
