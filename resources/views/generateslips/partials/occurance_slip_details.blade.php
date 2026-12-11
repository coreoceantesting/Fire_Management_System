<h4 style="text-align:center; margin: 8px 0;">१. स्लिप तपशील (Slip Details)</h4>
<table>
    <tr>
        <th style="width: 35%;">Slip Date & Time (स्लिप तारीख आणि वेळ)</th>
        <td>{{ !empty($slipData->slip_date) ? date('d-m-Y H:i:s', strtotime($slipData->slip_date)) : '-' }}</td>
    </tr>
    <tr>
        <th>Caller Name (कॉलरचे नाव)</th>
        <td>{{ $slipData->caller_name ?? '-' }}</td>
    </tr>
    <tr>
        <th>Caller Mobile Number (कॉलर मोबाईल नंबर)</th>
        <td>{{ $slipData->caller_mobile_no ?? '-' }}</td>
    </tr>
    <tr>
        <th>Incident Location (घटनेचे ठिकाण)</th>
        <td>{{ $slipData->incident_location_address ?? '-' }}</td>
    </tr>
    <tr>
        <th>LandMark (लँडमार्क)</th>
        <td>{{ $slipData->land_mark ?? '-' }}</td>
    </tr>
    <tr>
        <th>Incident Reason (घटनेचे कारण)</th>
        <td>{{ $slipData->incident_reason ?? '-' }}</td>
    </tr>
    <tr>
        <th>Slip Status (स्लिप स्थिती)</th>
        <td>{{ $slipData->slip_status ?? '-' }}</td>
    </tr>
</table>
