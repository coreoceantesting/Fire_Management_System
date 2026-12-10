<div class="occurance-container">
    <p style="text-align:left; margin: 0;">Sr.No :- {{ $slipData->slip_unique_number ?? '-' }}</p>
    <p style="text-align:center; margin: 4px 0;">
        <img src="{{ public_path('/admin/images/Panvel_Municipal_Corporation.png') }}" height="80" width="80" alt="Panvel Municipal Corporation Logo">
    </p>
    <h3 style="text-align:center; margin: 4px 0;"><b>पनवेल महानगरपालिका अग्निशमन सेवा</b></h3>
    <h4 style="text-align:center; margin: 4px 0 12px 0;"><b>Occurrence Book Report (घटना पुस्तक अहवाल)</b></h4>

    <hr>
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

    <h4 style="text-align:center; margin: 12px 0 8px 0;">२. घटना पुस्तक तपशील (Occurrence Book Details)</h4>
    @if(!empty($occuranceBookDetails))
    <table>
        <tr>
            <th style="width: 35%;">Occurrence Book Date (घटना पुस्तक तारीख)</th>
            <td>{{ !empty($occuranceBookDetails->occurance_book_date) ? date('d-m-Y H:i:s', strtotime($occuranceBookDetails->occurance_book_date)) : '-' }}</td>
        </tr>
        <tr>
            <th>Description (वर्णन)</th>
            <td>{{ $occuranceBookDetails->occurance_book_description ?? '-' }}</td>
        </tr>
        <tr>
            <th>Remark (टिप्पणी)</th>
            <td>{{ $occuranceBookDetails->occurance_book_remark ?? '-' }}</td>
        </tr>
    </table>
    @else
    <p style="text-align:center;">No Occurrence Book Details available.</p>
    @endif

    @if(!empty($actionTakenData))
    <h4 style="text-align:center; margin: 12px 0 8px 0;">३. स्लिप अँक्शन फॉर्म तपशील (Slip Action Form Details)</h4>
    <table>
        <thead>
            <tr>
                <th>Call Date & Time</th>
                <th>Centre</th>
                <th>Vehicle Type</th>
                <th>Vehicle No</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
                <th>Departure From Scene</th>
                <th>Arrival At Centre</th>
                <th>Distance (KM)</th>
                <th>Pumping Hours</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ !empty($actionTakenData->call_time) ? date('d-m-Y H:i', strtotime($actionTakenData->call_time)) : '-' }}</td>
                <td>{{ $actionTakenData->center_name ?? '-' }}</td>
                <td>{{ $actionTakenData->type_of_vehicle ?? '-' }}</td>
                <td>{{ $actionTakenData->number_of_vehicle ?? '-' }}</td>
                <td>{{ !empty($actionTakenData->vehicle_departure_time) ? date('d-m-Y H:i', strtotime($actionTakenData->vehicle_departure_time)) : '-' }}</td>
                <td>{{ !empty($actionTakenData->vehicle_arrival_time) ? date('d-m-Y H:i', strtotime($actionTakenData->vehicle_arrival_time)) : '-' }}</td>
                <td>{{ !empty($actionTakenData->vehicle_departure_from_scene_time) ? date('d-m-Y H:i', strtotime($actionTakenData->vehicle_departure_from_scene_time)) : '-' }}</td>
                <td>{{ !empty($actionTakenData->vehicle_arrival_at_center_time) ? date('d-m-Y H:i', strtotime($actionTakenData->vehicle_arrival_at_center_time)) : '-' }}</td>
                <td>{{ $actionTakenData->total_distance ?? '-' }}</td>
                <td>{{ $actionTakenData->pumping_hours ?? '-' }}</td>
            </tr>
        </tbody>
    </table>
    @endif

    @if(!empty($workers_Details) && count($workers_Details) > 0)
    <h4 style="text-align:center; margin: 12px 0 8px 0;">४. कामगार तपशील (Worker Details)</h4>
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">अ.क्र</th>
                <th>Worker Name (कर्मचारीचे नाव)</th>
                <th>Designation (पदनाम)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($workers_Details as $index => $worker)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $worker->worker_name }}</td>
                <td>{{ $worker->designation_name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @if(!empty($additionalHelpDetails) && count($additionalHelpDetails) > 0)
    <h4 style="text-align:center; margin: 12px 0 8px 0;">५. अतिरिक्त मदत तपशील (Additional Help Details)</h4>
    <table>
        <thead>
            <tr>
                <th>Fire Station</th>
                <th>Vehicle Type</th>
                <th>Vehicle No</th>
                <th>No of Fireman</th>
                <th>Call Time</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Return</th>
                <th>Return To Center</th>
                <th>Distance</th>
                <th>Pumping Hours</th>
            </tr>
        </thead>
        <tbody>
            @foreach($additionalHelpDetails as $help)
            <tr>
                <td>{{ $help->name ?? $help->center_name ?? '-' }}</td>
                <td>{{ $help->type_of_vehicle ?? '-' }}</td>
                <td>{{ $help->vehicle_number ?? '-' }}</td>
                <td>{{ $help->no_of_fireman ?? '-' }}</td>
                <td>{{ !empty($help->inform_call_time) ? date('d-m-Y H:i', strtotime($help->inform_call_time)) : '-' }}</td>
                <td>{{ !empty($help->vehicle_departure_time) ? date('d-m-Y H:i', strtotime($help->vehicle_departure_time)) : '-' }}</td>
                <td>{{ !empty($help->vehicle_arrival_time) ? date('d-m-Y H:i', strtotime($help->vehicle_arrival_time)) : '-' }}</td>
                <td>{{ !empty($help->vehicle_return_time) ? date('d-m-Y H:i', strtotime($help->vehicle_return_time)) : '-' }}</td>
                <td>{{ !empty($help->vehicle_return_to_center_time) ? date('d-m-Y H:i', strtotime($help->vehicle_return_to_center_time)) : '-' }}</td>
                <td>{{ $help->total_distance ?? '-' }}</td>
                <td>{{ $help->pumping_hours ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @php
        $validPhotos = collect($occuranceBookPhotos ?? [])->filter(function ($photo) {
            return !empty($photo->photo_path) && file_exists(storage_path('app/public/' . $photo->photo_path));
        });
    @endphp
    @if($validPhotos->count() > 0)
    <h4 style="text-align:center; margin: 12px 0 8px 0;">६. घटना पुस्तक छायाचित्रे (Occurrence Book Photos)</h4>
    <table>
        <tr>
            @foreach($validPhotos as $idx => $photo)
                @if($idx > 0 && $idx % 2 === 0)
                    </tr><tr>
                @endif
                <td style="text-align:center; width:50%;">
                    <img src="{{ storage_path('app/public/' . $photo->photo_path) }}" style="max-width: 240px; max-height: 180px;" alt="Occurrence Photo">
                </td>
            @endforeach
        </tr>
    </table>
    @endif

    <ul style="list-style-type:none; text-align:right; padding-top:4rem; margin: 0;">
        <li>मुख्य अग्निशमन अधिकारी</li>
        <li>पनवेल महानगरपालिका</li>
    </ul>
</div>
