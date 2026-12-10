<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;

class ReportController extends Controller
{
    /**
     * Supported combine report modes and their configuration.
     */
    private const COMBINE_REPORT_TYPES = [
        'slip_occurance_vardi' => [
            'title' => 'Slip + Occurance + Vardi Ahaval',
            'sections' => ['slip', 'occurance', 'vardi'],
            'requires_occurance' => true,
            'requires_vardi' => true,
        ],
        'slip_vardi' => [
            'title' => 'Slip + Vardi Ahaval',
            'sections' => ['slip', 'vardi'],
            'requires_occurance' => false,
            'requires_vardi' => true,
        ],
        'occurance_vardi' => [
            'title' => 'Occurance + Vardi Ahaval',
            'sections' => ['occurance', 'vardi'],
            'requires_occurance' => true,
            'requires_vardi' => true,
        ],
        'individual_all_3' => [
            'title' => 'Individual All 3',
            'sections' => [],
            'requires_occurance' => true,
            'requires_vardi' => true,
            'slip_status' => 'Vardi Ahval Submitted',
        ],
    ];

    public function todays_list()
    {
        $todaysSlipList = DB::table('slips')->whereDate('created_at', now())->latest()->get();
        return view('slipslists.todaysList', compact('todaysSlipList'));
    }

    public function monthly_list()
    {
        $monthlySlipList = DB::table('slips')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->latest()
            ->get();
        return view('slipslists.monthlyList', compact('monthlySlipList'));
    }

    public function yearly_list()
    {
        $yearlySlipList = DB::table('slips')
            ->whereYear('created_at', now()->year)
            ->latest()
            ->get();
        return view('slipslists.yearlyList', compact('yearlySlipList'));
    }

    public function action_taken_list()
    {
        $actionTakenSlipList = DB::table('slips')
            ->where('slip_status', 'Action Form Submitted')
            ->latest()
            ->get();
        return view('slipslists.actionTakenList', compact('actionTakenSlipList'));
    }

    /**
     * Display the Combine Report listing page for the selected mode.
     */
    public function combine_report(Request $request, string $type = 'slip_occurance_vardi')
    {
        if (!array_key_exists($type, self::COMBINE_REPORT_TYPES)) {
            $type = 'slip_occurance_vardi';
        }

        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'End date must be greater than or equal to start date.',
        ]);

        $types = self::COMBINE_REPORT_TYPES;
        $typeConfig = $types[$type];

        $query = DB::table('slips');

        if ($typeConfig['requires_occurance']) {
            $query->where('is_occurance_book_submitted', '1');
        }
        if ($typeConfig['requires_vardi']) {
            $query->where('is_vardi_ahaval_submitted', '1');
        }
        if (!empty($typeConfig['slip_status'])) {
            $query->where('slip_status', $typeConfig['slip_status']);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('slip_date', [
                $request->input('start_date') . ' 00:00:00',
                $request->input('end_date') . ' 23:59:59',
            ]);
        }

        $slipList = $query->latest()->get();

        return view('reports.combine_report', compact('slipList', 'type', 'typeConfig', 'types'));
    }

    /**
     * Stream a combined PDF containing the requested sections for a slip.
     */
    public function combine_report_pdf(Request $request, int $slipId, string $type)
    {
        $config = self::COMBINE_REPORT_TYPES[$type] ?? null;
        if (!$config || empty($config['sections'])) {
            abort(404);
        }

        $bundle = $this->fetchSlipReportBundle($slipId);
        if (!$bundle['slipData']) {
            abort(404, 'Slip not found.');
        }

        if (in_array('occurance', $config['sections'], true) && !$bundle['occuranceBookDetails']) {
            abort(404, 'Occurrence book details not found for this slip.');
        }
        if (in_array('vardi', $config['sections'], true) && !$bundle['vardiAhavalData']) {
            abort(404, 'Vardi Ahaval details not found for this slip.');
        }

        $html = view('reports.combine_pdf', array_merge($bundle, [
            'sections' => $config['sections'],
            'reportTitle' => $config['title'],
            'slipPdfData' => $this->buildSlipPdfData($bundle['slipData']),
        ]))->render();

        return $this->renderPdfResponse($html, $type . '_slip_' . $slipId . '.pdf', $request->boolean('download'));
    }

    /**
     * Stream an individual Slip PDF for a given slip ID.
     */
    public function slip_pdf(Request $request, int $slipId)
    {
        $slipData = DB::table('slips')->where('slip_id', $slipId)->first();
        if (!$slipData) {
            abort(404, 'Slip not found.');
        }

        $html = view('generateslips.slip_pdf', $this->buildSlipPdfData($slipData))->render();

        return $this->renderPdfResponse($html, 'slip_' . $slipId . '.pdf', $request->boolean('download'));
    }

    /**
     * Stream an individual Occurrence Book PDF for a given slip ID.
     */
    public function occurance_pdf(Request $request, int $slipId)
    {
        $bundle = $this->fetchSlipReportBundle($slipId);
        if (!$bundle['slipData'] || !$bundle['occuranceBookDetails']) {
            abort(404, 'Occurrence book details not found for this slip.');
        }

        $html = view('reports.combine_pdf', array_merge($bundle, [
            'sections' => ['occurance'],
            'reportTitle' => 'Occurrence Book Report',
            'slipPdfData' => $this->buildSlipPdfData($bundle['slipData']),
        ]))->render();

        return $this->renderPdfResponse($html, 'occurance_book_' . $slipId . '.pdf', $request->boolean('download'));
    }

    /**
     * Stream an individual Vardi Ahaval PDF for a given slip ID.
     */
    public function vardi_pdf(Request $request, int $slipId)
    {
        $bundle = $this->fetchSlipReportBundle($slipId);
        if (!$bundle['slipData'] || !$bundle['vardiAhavalData']) {
            abort(404, 'Vardi Ahaval details not found for this slip.');
        }

        $html = view('generateslips.vardi_ahaval_pdf', $bundle)->render();

        return $this->renderPdfResponse($html, 'vardi_ahaval_' . $slipId . '.pdf', $request->boolean('download'));
    }

    /**
     * Return full JSON details for the Combine Report view modal.
     */
    public function combine_report_details(int $slipId)
    {
        $bundle = $this->fetchSlipReportBundle($slipId);
        if (!$bundle['slipData']) {
            return response()->json(['error' => 'Slip not found.'], 404);
        }

        return response()->json([
            'slip_data' => $bundle['slipData'],
            'slip_action_form_data' => $bundle['actionTakenData'],
            'worker_details' => $bundle['workers_Details'],
            'additional_help_details' => $bundle['additionalHelpDetails'],
            'occurance_book_details' => $bundle['occuranceBookDetails'],
            'occuranceBookPhotos' => $bundle['occuranceBookPhotos'],
            'vardi_ahaval_data' => $bundle['vardiAhavalData'],
        ]);
    }

    /**
     * Fetch all related report records for a slip in one place.
     */
    private function fetchSlipReportBundle(int $slipId): array
    {
        $slipData = DB::table('slips')->where('slip_id', $slipId)->first();
        $actionTakenData = DB::table('slip_action_form')->where('slip_id', $slipId)->first();
        $vardiAhavalData = DB::table('vardi_ahaval_details')->where('slip_id', $slipId)->first();
        $occuranceBookDetails = DB::table('occurance_book')
            ->select('occurance_book_date', 'occurance_book_description', 'occurance_book_remark')
            ->where('slip_id', $slipId)
            ->first();
        $occuranceBookPhotos = DB::table('occurance_book_photos')
            ->select('photo_path')
            ->where('slip_id', $slipId)
            ->get();

        $workersDetails = collect();
        if ($actionTakenData && !empty($actionTakenData->slip_action_form_id)) {
            $workersDetails = DB::table('on_field_worker_details')
                ->select('on_field_worker_details.worker_name', 'designations.designation_name')
                ->join('designations', 'on_field_worker_details.worker_designation', '=', 'designations.designation_id')
                ->where('on_field_worker_details.slip_action_form_id', $actionTakenData->slip_action_form_id)
                ->get();
        }

        $additionalHelpDetails = DB::table('additional_help_details')
            ->select(
                'additional_help_details.inform_call_time',
                'additional_help_details.vehicle_departure_time',
                'additional_help_details.vehicle_arrival_time',
                'additional_help_details.vehicle_return_time',
                'additional_help_details.no_of_fireman',
                'additional_help_details.center_name',
                'additional_help_details.type_of_vehicle',
                'additional_help_details.vehicle_return_to_center_time',
                'additional_help_details.total_distance',
                'additional_help_details.pumping_hours',
                'vehicle_details.vehicle_number',
                'fire_stations.name'
            )
            ->join('fire_stations', 'additional_help_details.fire_station_name', '=', 'fire_stations.fire_station_id')
            ->join('vehicle_details', 'additional_help_details.vehicle_number', '=', 'vehicle_details.vehicle_id')
            ->where('additional_help_details.slip_id', $slipId)
            ->get();

        $maleRescueDetails = DB::table('male_rescuers_details')->where('slip_id', $slipId)->get()->groupBy('type');
        $womanRescueDetails = DB::table('women_rescuers_details')->where('slip_id', $slipId)->get()->groupBy('type');

        return [
            'slipData' => $slipData,
            'actionTakenData' => $actionTakenData,
            'vardiAhavalData' => $vardiAhavalData,
            'occuranceBookDetails' => $occuranceBookDetails,
            'occuranceBookPhotos' => $occuranceBookPhotos,
            'workers_Details' => $workersDetails,
            'additionalHelpDetails' => $additionalHelpDetails,
            'male_rescue_details' => $maleRescueDetails,
            'woman_rescue_details' => $womanRescueDetails,
        ];
    }

    /**
     * Map a slips row to the template variables expected by slip_pdf/slip_content.
     */
    private function buildSlipPdfData(object $slipData): array
    {
        $timestamp = !empty($slipData->slip_date) ? strtotime($slipData->slip_date) : false;

        return [
            'slip_date' => $timestamp ? date('Y-m-d', $timestamp) : '-',
            'slip_time' => $timestamp ? date('H:i:s', $timestamp) : '-',
            'caller_name' => $slipData->caller_name ?? '-',
            'caller_mobile_no' => $slipData->caller_mobile_no ?? '-',
            'incident_location_address' => $slipData->incident_location_address ?? '-',
            'fire_station' => $slipData->fire_station ?? '-',
            'land_mark' => $slipData->land_mark ?? '-',
            'incident_reason' => $slipData->incident_reason ?? '-',
            'generated_by' => $slipData->slip_generator_name ?? '-',
        ];
    }

    /**
     * Render rendered HTML into an inline or attachment PDF HTTP response via mPDF.
     */
    private function renderPdfResponse(string $html, string $filename, bool $download = false)
    {
        $pdf = new Mpdf();
        $pdf->WriteHTML($html);

        $disposition = $download ? 'attachment' : 'inline';

        return response($pdf->Output($filename, 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $filename . '"',
        ]);
    }
}
