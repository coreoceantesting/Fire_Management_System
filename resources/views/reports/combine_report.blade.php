<x-admin.layout>
    <x-slot name="title">Combine Report - {{ $typeConfig['title'] }}</x-slot>
    <x-slot name="heading">Combine Report</x-slot>
    <x-slot name="subheading">{{ $typeConfig['title'] }}</x-slot>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    {{-- Mode Switcher Pills --}}
                    <ul class="nav nav-pills mb-3 gap-2">
                        @foreach ($types as $key => $cfg)
                            <li class="nav-item">
                                <a href="{{ route('combine_report.index', ['type' => $key]) }}"
                                   class="nav-link {{ $type === $key ? 'active' : 'bg-light text-dark' }}">
                                    {{ $cfg['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    {{-- Date Range Filter --}}
                    <form id="filterForm" action="{{ route('combine_report.index', ['type' => $type]) }}" method="GET" class="row align-items-end">
                        <div class="col-md-3 form-group">
                            <label for="start-date">Start Date</label>
                            <input required type="date" class="form-control" name="start_date" id="start-date"
                                   value="{{ request('start_date') }}">
                            <span class="text-danger" id="start-date-error"></span>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="end-date">End Date</label>
                            <input required type="date" class="form-control" name="end_date" id="end-date"
                                   value="{{ request('end_date') }}">
                            <span class="text-danger" id="end-date-error"></span>
                        </div>
                        <div class="col-md-4 form-group mt-3">
                            <button type="submit" id="apply-filter" class="btn btn-primary">Apply Filter</button>
                            <a class="btn btn-success" href="{{ route('combine_report.index', ['type' => $type]) }}">Clear</a>
                        </div>
                    </form>
                </div>

                @php
                    $serialNumber = 1;
                @endphp
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="buttons-datatables" class="table table-bordered nowrap align-middle" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Slip No</th>
                                    <th>Caller Name</th>
                                    <th>Caller Mobile Number</th>
                                    <th>Date</th>
                                    <th>Incident Location</th>
                                    <th>Slip Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($slipList as $list)
                                    <tr>
                                        <td>{{ $serialNumber++ }}</td>
                                        <td>{{ $list->slip_unique_number ?? '-' }}</td>
                                        <td>{{ $list->caller_name }}</td>
                                        <td>{{ $list->caller_mobile_no }}</td>
                                        <td>{{ $list->slip_date }}</td>
                                        @php
                                            $location = $list->incident_location_address ?? '-';
                                            $wrappedLocation = collect(preg_split('/\R/u', $location))
                                                ->flatMap(function ($line) {
                                                    $chunks = [];
                                                    while (mb_strlen($line, 'UTF-8') > 25) {
                                                        $slice = mb_substr($line, 0, 25, 'UTF-8');
                                                        $spacePos = mb_strrpos($slice, ' ', 0, 'UTF-8');
                                                        if ($spacePos !== false && $spacePos > 0) {
                                                            $chunks[] = mb_substr($line, 0, $spacePos, 'UTF-8');
                                                            $line = ltrim(mb_substr($line, $spacePos + 1, null, 'UTF-8'));
                                                        } else {
                                                            $chunks[] = $slice;
                                                            $line = mb_substr($line, 25, null, 'UTF-8');
                                                        }
                                                    }
                                                    if ($line !== '' || empty($chunks)) {
                                                        $chunks[] = $line;
                                                    }
                                                    return $chunks;
                                                })
                                                ->map(fn ($chunk) => e($chunk))
                                                ->implode('<br>');
                                        @endphp
                                        <td style="white-space: normal;">{!! $wrappedLocation !!}</td>
                                        <td>{{ $list->slip_status }}</td>
                                        <td class="text-nowrap">
                                            <div class="d-inline-flex flex-nowrap gap-1 align-items-center">
                                                <button type="button"
                                                        class="view-combine-details btn btn-secondary px-2 py-1"
                                                        title="View Details"
                                                        data-id="{{ $list->slip_id }}">
                                                    <i data-feather="eye"></i>
                                                </button>

                                                @if ($type !== 'individual_all_3')
                                                    <a href="{{ route('combine_report.pdf', [$list->slip_id, $type]) }}"
                                                       target="_blank"
                                                       class="btn btn-primary px-2 py-1"
                                                       title="Download {{ $typeConfig['title'] }} PDF">
                                                        <i data-feather="download"></i>
                                                    </a>
                                                @else
                                                    <button type="button"
                                                            class="download-all-3 btn btn-primary px-2 py-1"
                                                            title="Download All 3 PDFs (Slip, Occurance, Vardi Ahaval)"
                                                            data-slip-id="{{ $list->slip_id }}"
                                                            data-slip-url="{{ route('combine_report.slip_pdf', ['slipId' => $list->slip_id, 'download' => 1]) }}"
                                                            data-occurance-url="{{ route('combine_report.occurance_pdf', ['slipId' => $list->slip_id, 'download' => 1]) }}"
                                                            data-vardi-url="{{ route('combine_report.vardi_pdf', ['slipId' => $list->slip_id, 'download' => 1]) }}">
                                                        <i data-feather="download"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- View Details Modal --}}
    <div class="modal fade" id="viewSlipModal" tabindex="-1" role="dialog" aria-labelledby="viewSlipModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewSlipModalLabel">Report Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="slipDetails"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function () {
            function esc(val) {
                if (val === null || val === undefined || val === '') return '-';
                return $('<div>').text(String(val)).html();
            }

            function triggerFileDownload(blob, filename) {
                var blobUrl = URL.createObjectURL(blob);
                var link = document.createElement('a');
                link.href = blobUrl;
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                setTimeout(function () {
                    URL.revokeObjectURL(blobUrl);
                }, 10000);
            }

            $(document).on('click', '.download-all-3', async function () {
                var $btn = $(this);
                var originalHtml = $btn.html();
                var slipId = $btn.data('slip-id');
                var files = [
                    { url: $btn.data('slip-url'), filename: 'slip_' + slipId + '.pdf' },
                    { url: $btn.data('occurance-url'), filename: 'occurance_book_' + slipId + '.pdf' },
                    { url: $btn.data('vardi-url'), filename: 'vardi_ahaval_' + slipId + '.pdf' }
                ];

                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

                try {
                    for (var i = 0; i < files.length; i++) {
                        var response = await fetch(files[i].url, { credentials: 'same-origin' });
                        if (!response.ok) {
                            throw new Error('Failed to download ' + files[i].filename);
                        }
                        var blob = await response.blob();
                        triggerFileDownload(blob, files[i].filename);
                        if (i < files.length - 1) {
                            await new Promise(function (resolve) { setTimeout(resolve, 350); });
                        }
                    }
                } catch (err) {
                    swal('Error!', err.message || 'Unable to download all 3 PDFs.', 'error');
                } finally {
                    $btn.prop('disabled', false).html(originalHtml);
                }
            });

            $(document).on('click', '.view-combine-details', function () {
                var slipId = $(this).data('id');
                var url = "{{ route('combine_report.details', ':id') }}".replace(':id', slipId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        var html = '';

                        if (data.slip_data) {
                            html += '<h5 class="text-center mb-2">Slip Details (स्लिप तपशील)</h5>';
                            html += '<div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr>' +
                                '<th>Slip Date</th><th>Caller Name</th><th>Mobile</th><th>Location</th><th>Landmark</th><th>Reason</th><th>Status</th>' +
                                '</tr></thead><tbody><tr>' +
                                '<td>' + esc(data.slip_data.slip_date) + '</td>' +
                                '<td>' + esc(data.slip_data.caller_name) + '</td>' +
                                '<td>' + esc(data.slip_data.caller_mobile_no) + '</td>' +
                                '<td>' + esc(data.slip_data.incident_location_address) + '</td>' +
                                '<td>' + esc(data.slip_data.land_mark) + '</td>' +
                                '<td>' + esc(data.slip_data.incident_reason) + '</td>' +
                                '<td>' + esc(data.slip_data.slip_status) + '</td>' +
                                '</tr></tbody></table></div>';
                        }

                        if (data.slip_action_form_data) {
                            var act = data.slip_action_form_data;
                            html += '<h5 class="text-center mt-3 mb-2">Slip Action Form Details (स्लिप अँक्शन फॉर्म तपशील)</h5>';
                            html += '<div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr>' +
                                '<th>Call Time</th><th>Centre</th><th>Vehicle Type</th><th>Vehicle No</th><th>Departure</th><th>Arrival</th><th>Departure Scene</th><th>Arrival Centre</th><th>Distance</th><th>Pumping Hours</th>' +
                                '</tr></thead><tbody><tr>' +
                                '<td>' + esc(act.call_time) + '</td>' +
                                '<td>' + esc(act.center_name) + '</td>' +
                                '<td>' + esc(act.type_of_vehicle) + '</td>' +
                                '<td>' + esc(act.number_of_vehicle) + '</td>' +
                                '<td>' + esc(act.vehicle_departure_time) + '</td>' +
                                '<td>' + esc(act.vehicle_arrival_time) + '</td>' +
                                '<td>' + esc(act.vehicle_departure_from_scene_time) + '</td>' +
                                '<td>' + esc(act.vehicle_arrival_at_center_time) + '</td>' +
                                '<td>' + esc(act.total_distance) + '</td>' +
                                '<td>' + esc(act.pumping_hours) + '</td>' +
                                '</tr></tbody></table></div>';
                        }

                        if (data.worker_details && data.worker_details.length > 0) {
                            html += '<h5 class="text-center mt-3 mb-2">Worker Details (कामगार तपशील)</h5>';
                            html += '<div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr>' +
                                '<th>Worker Name</th><th>Designation</th></tr></thead><tbody>';
                            data.worker_details.forEach(function (w) {
                                html += '<tr><td>' + esc(w.worker_name) + '</td><td>' + esc(w.designation_name) + '</td></tr>';
                            });
                            html += '</tbody></table></div>';
                        }

                        if (data.occurance_book_details) {
                            var occ = data.occurance_book_details;
                            html += '<h5 class="text-center mt-3 mb-2">Occurrence Book Details (घटना पुस्तक तपशील)</h5>';
                            html += '<div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr>' +
                                '<th>Date</th><th>Description</th><th>Remark</th></tr></thead><tbody><tr>' +
                                '<td>' + esc(occ.occurance_book_date) + '</td>' +
                                '<td>' + esc(occ.occurance_book_description) + '</td>' +
                                '<td>' + esc(occ.occurance_book_remark) + '</td>' +
                                '</tr></tbody></table></div>';
                        }

                        if (data.occuranceBookPhotos && data.occuranceBookPhotos.length > 0) {
                            html += '<h5 class="text-center mt-3 mb-2">Occurrence Book Files</h5>';
                            html += '<div class="d-flex flex-wrap gap-2 mb-2">';
                            data.occuranceBookPhotos.forEach(function (photo) {
                                var href = "{{ asset('storage') }}/" + encodeURI(photo.photo_path);
                                html += '<a class="btn btn-outline-primary btn-sm" href="' + href + '" target="_blank">View Photo</a>';
                            });
                            html += '</div>';
                        }

                        if (data.vardi_ahaval_data) {
                            var v = data.vardi_ahaval_data;
                            html += '<h5 class="text-center mt-3 mb-2">Vardi Ahaval Summary (वर्दी अहवाल तपशील)</h5>';
                            html += '<div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr>' +
                                '<th>Vardi Name</th><th>Place</th><th>Officer</th><th>Book No / Page No</th><th>Total Time</th><th>Total Distance</th>' +
                                '</tr></thead><tbody><tr>' +
                                '<td>' + esc(v.vardi_name) + '</td>' +
                                '<td>' + esc(v.vardi_place) + '</td>' +
                                '<td>' + esc(v.officer_name_present_at_last_moment) + '</td>' +
                                '<td>' + esc(v.book_no) + ' / ' + esc(v.page_no) + '</td>' +
                                '<td>' + esc(v.total_time) + '</td>' +
                                '<td>' + esc(v.vardi_total_distance || v.vardi_km) + '</td>' +
                                '</tr></tbody></table></div>';
                        }

                        $('#slipDetails').html(html);
                        $('#viewSlipModal').modal('show');
                    },
                    error: function () {
                        swal('Error!', 'Unable to load report details.', 'error');
                    }
                });
            });
        });
    </script>
    @endpush
</x-admin.layout>
