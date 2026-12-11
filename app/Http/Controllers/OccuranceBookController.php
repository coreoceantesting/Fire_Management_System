<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DriverDetail;
use App\Models\VehicleDetail;
use App\Http\Requests\GenerateSlipsRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Storage;

class OccuranceBookController extends Controller
{
    public function action_taken_slips_list()
    {
        $slip_list = DB::table('slips')
            ->where('slip_status', '!=', 'pending')
            ->where(function ($query) {
                $query->where('is_occurance_book_submitted', '0')
                    ->orWhere('is_additional_form_submitted', '0');
            })
            ->latest()
            ->get();
        $designation_list = DB::table('designations')->where('is_deleted', '0')->get();
        $fire_station_list = DB::table('fire_stations')->where('fire_station_is_active', '0')->where('is_deleted', '0')->get();
        $vehicle_list = DB::table('vehicle_details')->where('is_deleted', '0')->get();
        return view('generateslips.action_taken_list', compact('slip_list', 'designation_list', 'fire_station_list', 'vehicle_list'));
    }

    public function view_action_taken_slip($slipId)
    {
        // Fetch slip details based on $slipId
        $slip = DB::table('slips')->select('slip_date', 'caller_name', 'caller_mobile_no', 'incident_location_address', 'land_mark', 'incident_reason', 'slip_status')->where('slip_id', $slipId)->first();

        // Fetch additional data from slip_action_form
        $slipActionFormData = DB::table('slip_action_form')->select('*')->where('slip_id', $slipId)->first();

        // Fetch worker details from on_field_worker_details with designation name
        $workerDetails = $slipActionFormData
            ? DB::table('on_field_worker_details')
                ->select('on_field_worker_details.worker_name', 'designations.designation_name')
                ->join('designations', 'on_field_worker_details.worker_designation', '=', 'designations.designation_id')
                ->where('on_field_worker_details.slip_action_form_id', $slipActionFormData->slip_action_form_id)
                ->get()
            : collect();

        $additionalHelpDetails = DB::table('additional_help_details')
            ->select(
                'additional_help_details.inform_call_time',
                'additional_help_details.vehicle_departure_time',
                'additional_help_details.vehicle_arrival_time',
                'additional_help_details.vehicle_return_time',
                'additional_help_details.no_of_fireman',
                'additional_help_details.type_of_vehicle',
                'additional_help_details.vehicle_return_to_center_time',
                'additional_help_details.total_distance',
                'additional_help_details.pumping_hours',
                'vehicle_details.vehicle_number',
                'fire_stations.name',
            )
            ->join('fire_stations', 'additional_help_details.fire_station_name', '=', 'fire_stations.fire_station_id')
            ->join('vehicle_details', 'additional_help_details.vehicle_number', '=', 'vehicle_details.vehicle_id')
            ->where('additional_help_details.slip_id', $slipId)
            ->get();

        $occuranceBookDetails = DB::table('occurance_book')->select('occurance_book_date', 'occurance_book_description', 'occurance_book_remark')->where('slip_id', $slipId)->first();
        $occuranceBookPhotos = DB::table('occurance_book_photos')->select('photo_path')->where('slip_id', $slipId)->get();
        $vardiAhavalDetails = DB::table('vardi_ahaval_details')->where('slip_id', $slipId)->first();
        $maleRescueDetails = DB::table('male_rescuers_details')->where('slip_id', $slipId)->get()->groupBy('type');
        $womanRescueDetails = DB::table('women_rescuers_details')->where('slip_id', $slipId)->get()->groupBy('type');

        // Return a view or JSON response with slip details and additional data
        return response()->json([
            'slip_data' => $slip,
            'slip_action_form_data' => $slipActionFormData,
            'worker_details' => $workerDetails,
            'additional_help_details' => $additionalHelpDetails,
            'occurance_book_details' => $occuranceBookDetails,
            'occuranceBookPhotos' => $occuranceBookPhotos,
            'vardi_ahaval_details' => $vardiAhavalDetails,
            'male_rescue_details' => $maleRescueDetails,
            'woman_rescue_details' => $womanRescueDetails,
        ]);
    }

    public function store_additional(Request $request)
    {
        try {
            $request->validate([
                'fire_station' => 'required|array',
                'no_of_fireman' => 'required|array',
                'vehicle_no' => 'required|array',
                'inform_call_time' => 'required|array',
                'departure_vehicle_datetime' => 'required|array',
                'vehicle_arrival_datetime' => 'required|array',
                'vehicle_return_to_firestation_datetime' => 'required|array',
            ]);

            // Store data in the database
            foreach ($request->input('fire_station') as $key => $fireStation) {
                $informCall = !empty($request->input('inform_call_time')[$key]) ? date('Y-m-d H:i:s', strtotime($request->input('inform_call_time')[$key])) : null;
                $vehDep = !empty($request->input('departure_vehicle_datetime')[$key]) ? date('Y-m-d H:i:s', strtotime($request->input('departure_vehicle_datetime')[$key])) : null;
                $vehArr = !empty($request->input('vehicle_arrival_datetime')[$key]) ? date('Y-m-d H:i:s', strtotime($request->input('vehicle_arrival_datetime')[$key])) : null;
                $vehRet = !empty($request->input('vehicle_return_to_firestation_datetime')[$key]) ? date('Y-m-d H:i:s', strtotime($request->input('vehicle_return_to_firestation_datetime')[$key])) : null;
                $vehRetCenter = !empty($request->input('vehicle_return_to_center_datetime')[$key]) ? date('Y-m-d H:i:s', strtotime($request->input('vehicle_return_to_center_datetime')[$key])) : null;

                DB::table('additional_help_details')->insert([
                    'slip_id' => $request->input('slip_id'),
                    'center_name' => "पनवेल",
                    'fire_station_name' => $fireStation,
                    'no_of_fireman' => $request->input('no_of_fireman')[$key],
                    'vehicle_number' => $request->input('vehicle_no')[$key],
                    'type_of_vehicle' => $request->input('type_of_vehicle')[$key] ?? null,
                    'inform_call_time' => $informCall,
                    'vehicle_departure_time' => $vehDep,
                    'vehicle_arrival_time' => $vehArr,
                    'vehicle_return_time' => $vehRet,
                    'vehicle_return_to_center_time' => $vehRetCenter,
                    'total_distance' => $request->input('total_distance')[$key] ?? null,
                    'pumping_hours' => $request->input('pumping_hours')[$key] ?? null,
                    'created_by' => Auth::user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            DB::table('slips')->where('slip_id', $request->input('slip_id'))->update([
                'is_additional_form_submitted' => '1',
                'slip_status' => 'Additional Help Submitted',
            ]);

            return response()->json(['success' => 'Additional Help Submitted successfully!']);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error($e);
            if ($e->getCode() == 22007 || str_contains($e->getMessage(), '1292 Incorrect datetime value')) {
                if (preg_match("/for column ['`]([^'`]+)['`]/", $e->getMessage(), $matches)) {
                    $column = $matches[1];
                    return response()->json([
                        'errors' => [
                            $column => ['अवैध तारीख आणि वेळ (कृपया 4-अंकी वैध वर्ष प्रविष्ट करा). / Invalid date and time format.']
                        ]
                    ], 422);
                }
            }
            return response()->json(['error2' => 'Database error: ' . $e->getMessage()], 500);
        } catch (\Throwable $e) {
            \Log::error($e);
            return response()->json(['error2' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }

    public function store_occurance_book(Request $request)
    {
        try {
            $request->validate([
                'datetime_new' => ['required', 'date_format:Y-m-d\TH:i,Y-m-d\TH:i:s,Y-m-d H:i,Y-m-d H:i:s', 'regex:/^(19|20)\d{2}-\d{2}-\d{2}[T ]\d{2}:\d{2}(:\d{2})?$/'],
                'description' => 'required',
                'remark' => 'required',
                'photos.*' => 'image|mimes:jpeg,png,jpg,gif',
            ], [
                'datetime_new.*' => 'कृपया वैध तारीख आणि वेळ निवडा (वर्ष ४ अंकी असावे) / Please enter a valid date and time.',
            ]);

            $occuranceDate = $request->filled('datetime_new') ? date('Y-m-d H:i:s', strtotime($request->input('datetime_new'))) : null;

            $occuranceBookId = DB::table('occurance_book')->insertGetId([
                'slip_id' => $request->input('slip_id_new'),
                'occurance_book_date' => $occuranceDate,
                'occurance_book_description' => $request->input('description'),
                'occurance_book_remark' => $request->input('remark'),
                'created_by' => Auth::user()->id,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            DB::table('slips')->where('slip_id', $request->input('slip_id_new'))->update([
                'is_occurance_book_submitted' => '1',
                'slip_status' => 'Occurance Book Submitted',
            ]);

            // Handle photo uploads
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $filePath = $photo->store('occuranceBookImages', 'public'); // Store the photo in the 'photos' directory in 'public' disk

                    // Insert the photo data into the database
                    DB::table('occurance_book_photos')->insert([
                        'occurance_book_id' => $occuranceBookId,
                        'slip_id' => $request->input('slip_id_new'),
                        'photo_path' => $filePath,
                        'created_at' => now(),
                    ]);
                }
            }

            return response()->json(['success' => 'Occurance Book Submitted successfully!']);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error($e);
            if ($e->getCode() == 22007 || str_contains($e->getMessage(), '1292 Incorrect datetime value')) {
                if (preg_match("/for column ['`]([^'`]+)['`]/", $e->getMessage(), $matches)) {
                    $column = $matches[1];
                    return response()->json([
                        'errors' => [
                            $column => ['अवैध तारीख आणि वेळ (कृपया 4-अंकी वैध वर्ष प्रविष्ट करा). / Invalid date and time format.']
                        ]
                    ], 422);
                }
            }
            return response()->json(['error2' => 'Database error: ' . $e->getMessage()], 500);
        } catch (\Throwable $e) {
            \Log::error($e);
            return response()->json(['error2' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }

    // vardi ahawal List

    public function vardi_ahaval_list()
    {
        $slip_list = DB::table('slips')->where('is_occurance_book_submitted', '1')->latest()->get();
        $designation_list = DB::table('designations')->where('is_deleted', '0')->get();
        $fire_station_list = DB::table('fire_stations')->where('fire_station_is_active', '0')->where('is_deleted', '0')->get();
        $vehicle_list = DB::table('vehicle_details')->where('is_deleted', '0')->get();
        return view('generateslips.list_for_vardi_ahaval', compact('slip_list', 'designation_list', 'fire_station_list', 'vehicle_list'));
    }

    public function slip_details($slipId)
    {
        // Fetch slip details based on $slipId along with slip_action_form data
        $slip_details = DB::table('slips')
            ->select(
                'slips.slip_id',
                'slips.slip_date',
                'slips.caller_name',
                'slips.caller_mobile_no',
                'slips.incident_location_address',
                'slips.land_mark',
                'slips.incident_reason',
                'slip_action_form.slip_action_form_id',
                'slip_action_form.call_time',
                'slip_action_form.center_name',
                'slip_action_form.type_of_vehicle',
                'slip_action_form.number_of_vehicle',
                'slip_action_form.vehicle_departure_time',
                'slip_action_form.vehicle_arrival_time',
                'slip_action_form.vehicle_departure_from_scene_time',
                'slip_action_form.vehicle_arrival_at_center_time',
                'slip_action_form.total_distance',
                'slip_action_form.pumping_hours'
            )
            ->leftJoin('slip_action_form', 'slips.slip_id', '=', 'slip_action_form.slip_id')
            ->where('slips.slip_id', $slipId)
            ->orderBy('slip_action_form.slip_action_form_id', 'desc')
            ->first();

        if ($slip_details) {
            // Ensure pumping_hours is retrieved if available in any related action record
            if (empty($slip_details->pumping_hours)) {
                $actForm = DB::table('slip_action_form')
                    ->where('slip_id', $slipId)
                    ->whereNotNull('pumping_hours')
                    ->where('pumping_hours', '!=', '')
                    ->orderBy('slip_action_form_id', 'desc')
                    ->first();
                if ($actForm && !empty($actForm->pumping_hours)) {
                    $slip_details->pumping_hours = $actForm->pumping_hours;
                }
            }

            if (empty($slip_details->pumping_hours)) {
                $addHelp = DB::table('additional_help_details')
                    ->where('slip_id', $slipId)
                    ->whereNotNull('pumping_hours')
                    ->where('pumping_hours', '!=', '')
                    ->first();
                if ($addHelp && !empty($addHelp->pumping_hours)) {
                    $slip_details->pumping_hours = $addHelp->pumping_hours;
                }
            }

            if (empty($slip_details->pumping_hours)) {
                $prevVardi = DB::table('vardi_ahaval_details')
                    ->where('slip_id', $slipId)
                    ->whereNotNull('vardi_pump_run')
                    ->where('vardi_pump_run', '!=', '')
                    ->first();
                if ($prevVardi && !empty($prevVardi->vardi_pump_run)) {
                    $slip_details->pumping_hours = $prevVardi->vardi_pump_run;
                }
            }

            // Ensure vehicle_arrival_at_center_time is retrieved from any related records
            if (empty($slip_details->vehicle_arrival_at_center_time)) {
                $actCenter = DB::table('slip_action_form')
                    ->where('slip_id', $slipId)
                    ->whereNotNull('vehicle_arrival_at_center_time')
                    ->where('vehicle_arrival_at_center_time', '!=', '')
                    ->orderBy('slip_action_form_id', 'desc')
                    ->first();
                if ($actCenter && !empty($actCenter->vehicle_arrival_at_center_time)) {
                    $slip_details->vehicle_arrival_at_center_time = $actCenter->vehicle_arrival_at_center_time;
                }
            }

            if (empty($slip_details->vehicle_arrival_at_center_time)) {
                $addHelpCenter = DB::table('additional_help_details')
                    ->where('slip_id', $slipId)
                    ->where(function($q) {
                        $q->whereNotNull('vehicle_return_to_center_time')
                          ->orWhereNotNull('vehicle_return_time');
                    })
                    ->first();
                if ($addHelpCenter) {
                    $slip_details->vehicle_arrival_at_center_time = $addHelpCenter->vehicle_return_to_center_time ?? $addHelpCenter->vehicle_return_time;
                }
            }

            if (empty($slip_details->vehicle_arrival_at_center_time)) {
                $vardiCenter = DB::table('vardi_ahaval_details')
                    ->where('slip_id', $slipId)
                    ->whereNotNull('vardi_return_time')
                    ->where('vardi_return_time', '!=', '')
                    ->first();
                if ($vardiCenter && !empty($vardiCenter->vardi_return_time)) {
                    $slip_details->vehicle_arrival_at_center_time = $vardiCenter->vardi_return_time;
                }
            }

            // Total time worked on site & hours minutes are not auto-calculated/auto-filled; manually inserted by admin and user
        }

        // Fetch worker details from on_field_worker_details with designation
        $worker_details = [];
        if ($slip_details && !empty($slip_details->slip_action_form_id)) {
            $worker_details = DB::table('on_field_worker_details')
                ->select(
                    'on_field_worker_details.worker_name',
                    'on_field_worker_details.worker_designation',
                    'designations.designation_name'
                )
                ->leftJoin('designations', 'on_field_worker_details.worker_designation', '=', 'designations.designation_id')
                ->where('on_field_worker_details.slip_action_form_id', $slip_details->slip_action_form_id)
                ->get();
        }

        if (empty($worker_details) || count($worker_details) === 0) {
            $worker_details = DB::table('on_field_worker_details')
                ->select(
                    'on_field_worker_details.worker_name',
                    'on_field_worker_details.worker_designation',
                    'designations.designation_name'
                )
                ->leftJoin('designations', 'on_field_worker_details.worker_designation', '=', 'designations.designation_id')
                ->join('slip_action_form', 'on_field_worker_details.slip_action_form_id', '=', 'slip_action_form.slip_action_form_id')
                ->where('slip_action_form.slip_id', $slipId)
                ->get();
        }

        $response = [
            'result' => 1,
            'slip_data' => $slip_details,
            'worker_data' => $worker_details,
        ];

        // Return JSON response with slip details and worker details
        return response()->json($response);
    }

    public function store_vardi_ahaval(Request $request)
    {
        try {
            $rules = [
                'space_loss' => 'required',
                'rescue_operation_description' => 'nullable|string',
            ];

            if ($request->input('space_loss') !== 'बोगस') {
                $rules = array_merge($rules, [
                    'vardi_name' => 'required|regex:/^[\p{L}\p{M}\s]+$/u',
                    'vardi_contact_no' => 'required|min:10', //added by mayur
                    'vardi_place' => 'required',
                    // 'incident_time' => 'required',
                    'first_vehicle_departing_date_time' => ['required', 'date_format:Y-m-d\TH:i,Y-m-d\TH:i:s,Y-m-d H:i,Y-m-d H:i:s', 'regex:/^(19|20)\d{2}-\d{2}-\d{2}[T ]\d{2}:\d{2}(:\d{2})?$/'],
                    'time_of_arrival_at_the_scene' => 'required',
                    'distance' => 'nullable',
                    'property_description' => 'required',
                    // 'type_of_fire' => 'required',
                    // 'limit_of_fire' => 'required',
                    // 'possible_cause_of_fire' => 'required',
                    // 'description_of_damage' => 'required',
                    // 'property_damage' => 'required',
                    // 'area_damage' => 'required',
                    // 'space_loss' => 'required', // Already in base rules
                    // 'property_loss' => 'required',
                    'officer_name_present_at_last_moment' => 'required|regex:/^[\p{L}\p{M}\s,]+$/u',
                    // 'date_of_departure_from_scene' => 'required',
                    'time_of_departure_from_scene' => ['nullable', 'date_format:Y-m-d\TH:i,Y-m-d\TH:i:s,Y-m-d H:i,Y-m-d H:i:s', 'regex:/^(19|20)\d{2}-\d{2}-\d{2}[T ]\d{2}:\d{2}(:\d{2})?$/'],
                    'total_time' => 'required',
                    // 'total_hour' => 'required',
                    'male_one' => 'nullable',
                    'woman_one' => 'nullable',
                    'male_two' => 'nullable',
                    'woman_two' => 'nullable',
                    'male_three' => 'nullable',
                    'woman_three' => 'nullable',
                    'deceased_male' => 'required',
                    'deceased_woman' => 'required',
                    'wounded_male' => 'required',
                    'wounded_woman' => 'required',
                    'casualty_male' => 'required',
                    'casualty_woman' => 'required',
                    'book_no' => 'required',
                    'page_no' => 'required',
                    'vardi_km' => 'required',
                    // 'vardi_damage' => 'required',
                    'vardi_construction' => 'required',
                    'vardi_insurance' => 'required',
                    'vardi_uniform_type' => 'required',
                    'vardi_approximate' => 'required',
                    'reason_of_fire' => 'nullable',
                    'direct_financial_loss' => 'nullable',
                    'financial_loss_saved' => 'nullable',
                    'structural_damage_to_build' => 'nullable',
                    'vardi_leaving_time' => 'required',
                    'vardi_return_time' => 'required',
                    'vardi_total_distance' => "required",
                    'vardi_pump_run' => 'nullable',
                    'vardi_officer_name' => 'required',
                    'vardi_employee_name' => 'required',
                    // 'is_in_panvel' => 'required',
                ]);
            }

            $customMessages = [
                'first_vehicle_departing_date_time.*' => 'कृपया पहिल्या वाहनाची सुटण्याची वैध तारीख आणि वेळ निवडा (वर्ष ४ अंकी असावे) / Please enter a valid departure date & time.',
                'time_of_departure_from_scene.*' => 'कृपया घटनास्तळावरुन निघाल्याची वैध तारीख आणि वेळ निवडा (वर्ष ४ अंकी असावे) / Please enter a valid departure date & time.',
                'officer_name_present_at_last_moment.regex' => 'अधिकाऱ्याच्या नावात फक्त अक्षरे, स्पेस आणि स्वल्पविराम (,) वापरता येतील (विशेष चिन्हे वापरू नका) / Only letters, spaces, and commas (,) are allowed in officer name.',
            ];

            $request->validate($rules, $customMessages);


            $firstVehicleDeparting = !empty($request->input('first_vehicle_departing_date_time'))
                ? date('Y-m-d H:i:s', strtotime($request->input('first_vehicle_departing_date_time')))
                : null;

            $timeOfArrival = $request->input('time_of_arrival_at_the_scene');
            if (!empty($timeOfArrival)) {
                if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', trim($timeOfArrival))) {
                    $baseDate = $firstVehicleDeparting ? date('Y-m-d', strtotime($firstVehicleDeparting)) : date('Y-m-d');
                    $timeOfArrival = date('Y-m-d H:i:s', strtotime($baseDate . ' ' . trim($timeOfArrival)));
                } else {
                    $timeOfArrival = date('Y-m-d H:i:s', strtotime($timeOfArrival));
                }
            } else {
                $timeOfArrival = null;
            }

            $departureFromSceneInput = $request->input('time_of_departure_from_scene') ?: $request->input('vardi_leaving_time');
            $dateOfDeparture = !empty($request->input('date_of_departure_from_scene'))
                ? date('Y-m-d H:i:s', strtotime($request->input('date_of_departure_from_scene')))
                : (!empty($departureFromSceneInput)
                    ? date('Y-m-d H:i:s', strtotime($departureFromSceneInput))
                    : null);

            // Store data in the database
            DB::table('vardi_ahaval_details')->insert([
                'slip_id' => $request->input('edit_model_id_new'),
                'vardi_name' => $request->input('vardi_name'),
                'vardi_contact_no' => $request->input('vardi_contact_no'),
                'vardi_place' => $request->input('vardi_place'),
                'owner_name' => $request->input('owner_name'),
                'vaparkarta_name' => $request->input('vaparkarta_name'),
                'incident_time' => !empty($request->input('vardi_time'))
                    ? date('Y-m-d H:i:s', strtotime($request->input('vardi_time')))
                    : (!empty($request->input('incident_time')) ? date('Y-m-d H:i:s', strtotime($request->input('incident_time'))) : null),
                'first_vehicle_departing_date_time' => $firstVehicleDeparting,
                'time_of_arrival_at_the_scene' => $timeOfArrival,
                'distance' => $request->input('distance'),
                'property_description' => $request->input('property_description'),
                // 'type_of_fire' => $request->input('type_of_fire'),
                'limit_of_fire' => $request->input('limit_of_fire'),
                'possible_cause_of_fire' => $request->input('possible_cause_of_fire'),
                'description_of_damage' => $request->input('description_of_damage'),
                'property_damage' => $request->input('property_damage'),
                'area_damage' => $request->input('area_damage'),
                'space_loss' => $request->input('space_loss'),
                'property_loss' => $request->input('property_loss'),
                'officer_name_present_at_last_moment' => $request->input('officer_name_present_at_last_moment'),
                'date_of_departure_from_scene' => $dateOfDeparture,
                'time_of_departure_from_scene' => $departureFromSceneInput,
                'total_time' => $request->input('total_time'),
                'total_hour' => $request->input('total_hour'),
                'male_one' => $request->input('male_one'),
                'woman_one' => $request->input('woman_one'),
                'male_two' => $request->input('male_two'),
                'woman_two' => $request->input('woman_two'),
                'male_three' => $request->input('male_three'),
                'woman_three' => $request->input('woman_three'),
                'rescue_operation_description' => $request->input('rescue_operation_description'),
                'deceased_male' => $request->input('deceased_male'),
                'deceased_woman' => $request->input('deceased_woman'),
                'wounded_male' => $request->input('wounded_male'),
                'wounded_woman' => $request->input('wounded_woman'),
                'casualty_male' => $request->input('casualty_male'),
                'casualty_woman' => $request->input('casualty_woman'),
                'book_no' => $request->input('book_no'),
                'page_no' => $request->input('page_no'),
                // 'is_in_panvel' => $request->input('is_in_panvel'),
                'address' => $request->input('address'),
                'vardi_business' => $request->input('vardi_business'),
                'vardi_km' => $request->input('vardi_km'),
                'vardi_damage' => $request->input('vardi_damage') ?? $request->input('property_description'),
                'vardi_construction' => $request->input('vardi_construction'),
                'vardi_insurance' => $request->input('vardi_insurance'),
                'vardi_uniform_type' => $request->input('vardi_uniform_type'),
                'vardi_approximate' => $request->input('vardi_approximate'),
                'reason_of_fire' => $request->input('reason_of_fire'),
                'direct_financial_loss' => $request->input('direct_financial_loss'),
                'financial_loss_saved' => $request->input('financial_loss_saved'),
                'structural_damage_to_build' => $request->input('structural_damage_to_build'),
                'vardi_leaving_time' => $request->input('vardi_leaving_time'),
                'vardi_return_time' => $request->input('vardi_return_time'),
                'vardi_total_distance' => $request->input('vardi_total_distance'),
                'vardi_pump_run' => $request->input('vardi_pump_run'),
                'vardi_officer_name' => $request->input('vardi_officer_name'),
                'vardi_employee_name' => $request->input('vardi_employee_name'),
                'created_by' => Auth::user()->id,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            // Store male and female names from the first set of fields
            $maleNames = $request->input('male_name', []);
            $femaleNames = $request->input('women_name', []);
            $maleAges = $request->input('male_age', []);
            $femaleAges = $request->input('women_age', []);

            foreach ($maleNames as $key => $name) {
                DB::table('male_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'male_name' => $name,
                    'male_age' => $maleAges[$key] ?? null,
                    'type' => '1',
                    'created_at' => now(),
                ]);
            }

            foreach ($femaleNames as $key => $name) {
                DB::table('women_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'women_name' => $name,
                    'women_age' => $femaleAges[$key] ?? null,
                    'type' => '1',
                    'created_at' => now(),
                ]);
            }

            // Store male and female names from the second set of fields
            $maleNamestwo = $request->input('male_name_two', []);
            $femaleNamestwo = $request->input('women_name_two', []);
            $maleAgesTwo = $request->input('male_age_two', []);
            $femaleAgesTwo = $request->input('women_age_two', []);

            foreach ($maleNamestwo as $key => $name) {
                DB::table('male_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'male_name' => $name,
                    'male_age' => $maleAgesTwo[$key] ?? null,
                    'type' => '2',
                    'created_at' => now(),
                ]);
            }

            foreach ($femaleNamestwo as $key => $name) {
                DB::table('women_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'women_name' => $name,
                    'women_age' => $femaleAgesTwo[$key] ?? null,
                    'type' => '2',
                    'created_at' => now(),
                ]);
            }

            // Store male and female names from the third set of fields
            $maleNamesthree = $request->input('male_name_three', []);
            $femaleNamesthree = $request->input('women_name_three', []);
            $maleAgesThree = $request->input('male_age_three', []);
            $femaleAgesThree = $request->input('women_age_three', []);

            foreach ($maleNamesthree as $key => $name) {
                DB::table('male_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'male_name' => $name,
                    'male_age' => $maleAgesThree[$key] ?? null,
                    'type' => '3',
                    'created_at' => now(),
                ]);
            }

            foreach ($femaleNamesthree as $key => $name) {
                DB::table('women_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'women_name' => $name,
                    'women_age' => $femaleAgesThree[$key] ?? null,
                    'type' => '3',
                    'created_at' => now(),
                ]);
            }

            // Store male and female names from the fourth set of fields
            $maleNamesfour = $request->input('male_name_four', []);
            $femaleNamesfour = $request->input('women_name_four', []);
            $maleAgesFour = $request->input('male_age_four', []);
            $femaleAgesFour = $request->input('women_age_four', []);

            foreach ($maleNamesfour as $key => $name) {
                DB::table('male_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'male_name' => $name,
                    'male_age' => $maleAgesFour[$key] ?? null,
                    'type' => '4',
                    'created_at' => now(),
                ]);
            }

            foreach ($femaleNamesfour as $key => $name) {
                DB::table('women_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'women_name' => $name,
                    'women_age' => $femaleAgesFour[$key] ?? null,
                    'type' => '4',
                    'created_at' => now(),
                ]);
            }

            // Store male and female names from the five set of fields
            $maleNamesfive = $request->input('male_name_five', []);
            $femaleNamesfive = $request->input('women_name_five', []);
            $maleAgesFive = $request->input('male_age_five', []);
            $femaleAgesFive = $request->input('women_age_five', []);

            foreach ($maleNamesfive as $key => $name) {
                DB::table('male_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'male_name' => $name,
                    'male_age' => $maleAgesFive[$key] ?? null,
                    'type' => '5',
                    'created_at' => now(),
                ]);
            }

            foreach ($femaleNamesfive as $key => $name) {
                DB::table('women_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'women_name' => $name,
                    'women_age' => $femaleAgesFive[$key] ?? null,
                    'type' => '5',
                    'created_at' => now(),
                ]);
            }

            // Store male and female names from the six set of fields
            $maleNamessix = $request->input('male_name_six', []);
            $femaleNamessix = $request->input('women_name_six', []);
            $maleAgesSix = $request->input('male_age_six', []);
            $femaleAgesSix = $request->input('women_age_six', []);

            foreach ($maleNamessix as $key => $name) {
                DB::table('male_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'male_name' => $name,
                    'male_age' => $maleAgesSix[$key] ?? null,
                    'type' => '6',
                    'created_at' => now(),
                ]);
            }

            foreach ($femaleNamessix as $key => $name) {
                DB::table('women_rescuers_details')->insert([
                    'slip_id' => $request->input('edit_model_id_new'),
                    'women_name' => $name,
                    'women_age' => $femaleAgesSix[$key] ?? null,
                    'type' => '6',
                    'created_at' => now(),
                ]);
            }

            DB::table('slips')->where('slip_id', $request->input('edit_model_id_new'))->update([
                'is_vardi_ahaval_submitted' => '1',
                'slip_status' => 'Vardi Ahval Submitted',
            ]);

            // pdf code

            return response()->json(['success' => 'Vardi Ahawal Submitted successfully!']);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error($e);
            if ($e->getCode() == 22007 || str_contains($e->getMessage(), '1292 Incorrect datetime value')) {
                if (preg_match("/for column ['`]([^'`]+)['`]/", $e->getMessage(), $matches)) {
                    $column = $matches[1];
                    return response()->json([
                        'errors' => [
                            $column => ['अवैध तारीख आणि वेळ स्वरूप (कृपया वैध 4-अंकी वर्ष प्रविष्ट करा). / Invalid date and time format.']
                        ]
                    ], 422);
                }
            }
            return response()->json(['error2' => 'Database error: ' . $e->getMessage()], 500);
        } catch (\Throwable $e) {
            \Log::error($e);
            return response()->json(['error2' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }

    public function vardi_ahaval_pdf($slip_id)
    {
        // Fetch data related to the slip
        $slipData = DB::table('slips')->where('slip_id', $slip_id)->first();
        $vardiAhavalData = DB::table('vardi_ahaval_details')->where('slip_id', $slip_id)->first();
        $actionTakenData = DB::table('slip_action_form')->where('slip_id', $slip_id)->first();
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
            ->where('additional_help_details.slip_id', $slip_id)
            ->get();
        $workers_Details = [];
        if ($actionTakenData && !empty($actionTakenData->slip_action_form_id)) {
            $workers_Details = DB::table('on_field_worker_details')
                ->join('designations', 'on_field_worker_details.worker_designation', '=', 'designations.designation_id')
                ->where('on_field_worker_details.slip_action_form_id', $actionTakenData->slip_action_form_id)
                ->get();
        }
        $male_rescue_details = DB::table('male_rescuers_details')->where('slip_id', $slip_id)->get()->groupBy('type');
        $woman_rescue_details = DB::table('women_rescuers_details')->where('slip_id', $slip_id)->get()->groupBy('type');

        // Create mPDF instance
        $mpdf = new Mpdf();

        // Use mPDF to generate the PDF from the view
        $pdf = view('generateslips.vardi_ahaval_pdf', compact('slipData', 'vardiAhavalData', 'actionTakenData', 'additionalHelpDetails', 'workers_Details', 'male_rescue_details', 'woman_rescue_details'))->render();

        // Save the generated PDF to a temporary file
        $formattedDatetime = date('Y-m-d_H_i_s', strtotime($slipData->slip_date));
        $pdfFileName = $slipData->caller_name . '_' . $formattedDatetime . '.pdf';
        $pdfFilePath = public_path('vardi_ahaval/' . $pdfFileName);

        // Write PDF content to the file
        file_put_contents($pdfFilePath, $pdf);

        // Return the response with the PDF file path
        return response()->json(['pdfUrl' => $pdfFilePath]);
    }

    public function edit_occurance_book($slip_id)
    {
        $occurance_book_details = DB::table('occurance_book')->where('slip_id', $slip_id)->first();
        $occurance_book_images = DB::table('occurance_book_photos')->where('slip_id', $slip_id)->get(['photo_path', 'photo_id']);
        return view('occurance_book.edit')->with(['occurance_book_details' => $occurance_book_details, 'occurance_book_images' => $occurance_book_images]);
    }

    public function update_occurance_book(Request $request, $id)
    {
        $request->validate([
            'datetime_new' => 'required',
            'description' => 'required',
            'remark' => 'required',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif',
        ]);

        $occurance_book_id = DB::table('occurance_book')->where('slip_id', $id)->first();

        // Update occurrence book details
        DB::table('occurance_book')->where('slip_id', $id)->update([
            'occurance_book_date' => $request->input('datetime_new'),
            'occurance_book_description' => $request->input('description'),
            'occurance_book_remark' => $request->input('remark'),
            'updated_by' => Auth::user()->id,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Remove old photos if any
        if ($request->has('remove_photos')) {
            foreach ($request->remove_photos as $photoId) {
                $photo = DB::table('occurance_book_photos')->where('photo_id', $photoId)->first();
                if ($photo) {
                    Storage::disk('public')->delete($photo->photo_path); // Delete photo from storage
                    DB::table('occurance_book_photos')->where('photo_id', $photoId)->delete(); // Delete photo record from database
                }
            }
        }

        // Handle new photo uploads
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $filePath = $photo->store('occuranceBookImages', 'public'); // Store the photo in the 'occuranceBookImages' directory in 'public' disk

                // Insert the new photo data into the database
                DB::table('occurance_book_photos')->insert([
                    'occurance_book_id' => $occurance_book_id->occurance_book_id,
                    'slip_id' => $id,
                    'photo_path' => $filePath,
                    'created_at' => now(),
                ]);
            }
        }

        return response()->json(['success' => 'Occurrence Book updated successfully!']);
    }

    public function edit_vardi_ahaval(Request $request, $slip_id)
    {
        $vardi_details = DB::table('vardi_ahaval_details')->where('slip_id', $slip_id)->first();
        $male_rescue_details = DB::table('male_rescuers_details')->where('slip_id', $slip_id)->get()->groupBy('type');
        $woman_rescue_details = DB::table('women_rescuers_details')->where('slip_id', $slip_id)->get()->groupBy('type');
        return view('vardi_ahaval.edit')->with([
            'vardi_details' => $vardi_details,
            'male_rescue_details' => $male_rescue_details,
            'woman_rescue_details' => $woman_rescue_details
        ]);
    }

    public function update_vardi_ahaval(Request $request, $id)
    {
        try {
            $rules = [
                'space_loss' => 'required',
                'rescue_operation_description' => 'nullable|string',
            ];

            if ($request->input('space_loss') !== 'बोगस') {
                $rules = array_merge($rules, [
                    'vardi_name' => 'required',
                    'vardi_contact_no' => 'required',
                    'vardi_place' => 'required',
                    'incident_time' => 'required',
                    'first_vehicle_departing_date_time' => ['required', 'date_format:Y-m-d\TH:i,Y-m-d\TH:i:s,Y-m-d H:i,Y-m-d H:i:s', 'regex:/^(19|20)\d{2}-\d{2}-\d{2}[T ]\d{2}:\d{2}(:\d{2})?$/'],
                    'time_of_arrival_at_the_scene' => 'required',
                    'distance' => 'nullable',
                    'property_description' => 'required',
                    'type_of_fire' => 'required',
                    // 'limit_of_fire' => 'required',
                    'possible_cause_of_fire' => 'required',
                    // 'description_of_damage' => 'required',
                    // 'property_damage' => 'required',
                    'area_damage' => 'required',
                    // 'space_loss' => 'required',
                    // 'property_loss' => 'required',
                    'officer_name_present_at_last_moment' => 'required',
                    'date_of_departure_from_scene' => 'required',
                    'time_of_departure_from_scene' => ['required', 'date_format:Y-m-d\TH:i,Y-m-d\TH:i:s,Y-m-d H:i,Y-m-d H:i:s', 'regex:/^(19|20)\d{2}-\d{2}-\d{2}[T ]\d{2}:\d{2}(:\d{2})?$/'],
                    'total_time' => 'required',
                    'total_hour' => 'required',
                    'male_one' => 'nullable',
                    'woman_one' => 'nullable',
                    'male_two' => 'nullable',
                    'woman_two' => 'nullable',
                    'male_three' => 'nullable',
                    'woman_three' => 'nullable',
                    'deceased_male' => 'required',
                    'deceased_woman' => 'required',
                    'wounded_male' => 'required',
                    'wounded_woman' => 'required',
                    'casualty_male' => 'required',
                    'casualty_woman' => 'required',
                    'book_no' => 'required',
                    'page_no' => 'required',
                    'is_in_panvel' => 'required',
                    'reason_of_fire' => 'nullable',
                ]);
            }

            $customMessages = [
                'first_vehicle_departing_date_time.*' => 'कृपया पहिल्या वाहनाची सुटण्याची वैध तारीख आणि वेळ निवडा (वर्ष ४ अंकी असावे) / Please enter a valid departure date & time.',
                'time_of_departure_from_scene.*' => 'कृपया घटनास्तळावरुन निघाल्याची वैध तारीख आणि वेळ निवडा (वर्ष ४ अंकी असावे) / Please enter a valid departure date & time.',
                'officer_name_present_at_last_moment.regex' => 'अधिकाऱ्याच्या नावात फक्त अक्षरे, स्पेस आणि स्वल्पविराम (,) वापरता येतील (विशेष चिन्हे वापरू नका) / Only letters, spaces, and commas (,) are allowed in officer name.',
            ];

            $request->validate($rules, $customMessages);

            $firstVehicleDeparting = !empty($request->input('first_vehicle_departing_date_time'))
                ? date('Y-m-d H:i:s', strtotime($request->input('first_vehicle_departing_date_time')))
                : null;

            $timeOfArrival = $request->input('time_of_arrival_at_the_scene');
            if (!empty($timeOfArrival)) {
                if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', trim($timeOfArrival))) {
                    $baseDate = $firstVehicleDeparting ? date('Y-m-d', strtotime($firstVehicleDeparting)) : date('Y-m-d');
                    $timeOfArrival = date('Y-m-d H:i:s', strtotime($baseDate . ' ' . trim($timeOfArrival)));
                } else {
                    $timeOfArrival = date('Y-m-d H:i:s', strtotime($timeOfArrival));
                }
            } else {
                $timeOfArrival = null;
            }

            $departureFromSceneInput = $request->input('time_of_departure_from_scene') ?: $request->input('vardi_leaving_time');
            $dateOfDeparture = !empty($request->input('date_of_departure_from_scene'))
                ? date('Y-m-d H:i:s', strtotime($request->input('date_of_departure_from_scene')))
                : (!empty($departureFromSceneInput)
                    ? date('Y-m-d H:i:s', strtotime($departureFromSceneInput))
                    : null);

            // Store data in the database
            DB::table('vardi_ahaval_details')->where('slip_id', $id)->update([
                'vardi_name' => $request->input('vardi_name'),
                'vardi_contact_no' => $request->input('vardi_contact_no'),
                'vardi_place' => $request->input('vardi_place'),
                'owner_name' => $request->input('owner_name'),
                'vaparkarta_name' => $request->input('vaparkarta_name'),
                'incident_time' => $request->input('incident_time'),
                'first_vehicle_departing_date_time' => $firstVehicleDeparting,
                'time_of_arrival_at_the_scene' => $timeOfArrival,
                'distance' => $request->input('distance'),
                'property_description' => $request->input('property_description'),
                'type_of_fire' => $request->input('type_of_fire'),
                'limit_of_fire' => $request->input('limit_of_fire'),
                'possible_cause_of_fire' => $request->input('possible_cause_of_fire'),
                'description_of_damage' => $request->input('description_of_damage'),
                'property_damage' => $request->input('property_damage'),
                'area_damage' => $request->input('area_damage'),
                'space_loss' => $request->input('space_loss'),
                'property_loss' => $request->input('property_loss'),
                'officer_name_present_at_last_moment' => $request->input('officer_name_present_at_last_moment'),
                'date_of_departure_from_scene' => $dateOfDeparture,
                'time_of_departure_from_scene' => $departureFromSceneInput,
                'total_time' => $request->input('total_time'),
                'total_hour' => $request->input('total_hour'),
                'male_one' => $request->input('male_one'),
                'woman_one' => $request->input('woman_one'),
                'male_two' => $request->input('male_two'),
                'woman_two' => $request->input('woman_two'),
                'male_three' => $request->input('male_three'),
                'woman_three' => $request->input('woman_three'),
                'rescue_operation_description' => $request->input('rescue_operation_description'),
                'deceased_male' => $request->input('deceased_male'),
                'deceased_woman' => $request->input('deceased_woman'),
                'wounded_male' => $request->input('wounded_male'),
                'wounded_woman' => $request->input('wounded_woman'),
                'casualty_male' => $request->input('casualty_male'),
                'casualty_woman' => $request->input('casualty_woman'),
                'book_no' => $request->input('book_no'),
                'page_no' => $request->input('page_no'),
                'is_in_panvel' => $request->input('is_in_panvel'),
                'address' => $request->input('address'),
                'reason_of_fire' => $request->input('reason_of_fire'),
                'created_by' => Auth::user()->id,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            // Remove old records and insert updated records
            DB::table('male_rescuers_details')->where('slip_id', $id)->delete();
            DB::table('women_rescuers_details')->where('slip_id', $id)->delete();

            // Store male and female names from the first set of fields
            $maleNames = $request->input('male_name', []);
            $femaleNames = $request->input('women_name', []);

            foreach ($maleNames as $name) {
                if (!empty($name)) {
                    DB::table('male_rescuers_details')->insert([
                        'slip_id' => $id,
                        'male_name' => $name,
                        'type' => '1',
                        'created_at' => now(),
                    ]);
                }
            }

            foreach ($femaleNames as $name) {
                if (!empty($name)) {
                    DB::table('women_rescuers_details')->insert([
                        'slip_id' => $id,
                        'women_name' => $name,
                        'type' => '1',
                        'created_at' => now(),
                    ]);
                }
            }

            // Store male and female names from the second set of fields
            $maleNamestwo = $request->input('male_name_two', []);
            $femaleNamestwo = $request->input('women_name_two', []);

            foreach ($maleNamestwo as $name) {
                if (!empty($name)) {
                    DB::table('male_rescuers_details')->insert([
                        'slip_id' => $id,
                        'male_name' => $name,
                        'type' => '2',
                        'created_at' => now(),
                    ]);
                }
            }

            foreach ($femaleNamestwo as $name) {
                if (!empty($name)) {
                    DB::table('women_rescuers_details')->insert([
                        'slip_id' => $id,
                        'women_name' => $name,
                        'type' => '2',
                        'created_at' => now(),
                    ]);
                }
            }

            // Store male and female names from the third set of fields
            $maleNamesthree = $request->input('male_name_three', []);
            $femaleNamesthree = $request->input('women_name_three', []);

            foreach ($maleNamesthree as $name) {
                DB::table('male_rescuers_details')->insert([
                    'slip_id' => $id,
                    'male_name' => $name,
                    'type' => '3',
                    'created_at' => now(),
                ]);
            }

            foreach ($femaleNamesthree as $name) {
                if (!empty($name)) {
                    DB::table('women_rescuers_details')->insert([
                        'slip_id' => $id,
                        'women_name' => $name,
                        'type' => '3',
                        'created_at' => now(),
                    ]);
                }
            }

            // Store male and female names from the fourth set of fields
            $maleNamesfour = $request->input('male_name_four', []);
            $femaleNamesfour = $request->input('women_name_four', []);

            foreach ($maleNamesfour as $name) {
                if (!empty($name)) {
                    DB::table('male_rescuers_details')->insert([
                        'slip_id' => $id,
                        'male_name' => $name,
                        'type' => '4',
                        'created_at' => now(),
                    ]);
                }
            }

            foreach ($femaleNamesfour as $name) {
                if (!empty($name)) {
                    DB::table('women_rescuers_details')->insert([
                        'slip_id' => $id,
                        'women_name' => $name,
                        'type' => '4',
                        'created_at' => now(),
                    ]);
                }
            }

            // Store male and female names from the five set of fields
            $maleNamesfive = $request->input('male_name_five', []);
            $femaleNamesfive = $request->input('women_name_five', []);

            foreach ($maleNamesfive as $name) {
                if (!empty($name)) {
                    DB::table('male_rescuers_details')->insert([
                        'slip_id' => $id,
                        'male_name' => $name,
                        'type' => '5',
                        'created_at' => now(),
                    ]);
                }
            }

            foreach ($femaleNamesfive as $name) {
                if (!empty($name)) {
                    DB::table('women_rescuers_details')->insert([
                        'slip_id' => $id,
                        'women_name' => $name,
                        'type' => '5',
                        'created_at' => now(),
                    ]);
                }
            }

            // Store male and female names from the six set of fields
            $maleNamessix = $request->input('male_name_six', []);
            $femaleNamessix = $request->input('women_name_six', []);

            foreach ($maleNamessix as $name) {
                if (!empty($name)) {
                    DB::table('male_rescuers_details')->insert([
                        'slip_id' => $id,
                        'male_name' => $name,
                        'type' => '6',
                        'created_at' => now(),
                    ]);
                }
            }

            foreach ($femaleNamessix as $name) {
                if (!empty($name)) {
                    DB::table('women_rescuers_details')->insert([
                        'slip_id' => $id,
                        'women_name' => $name,
                        'type' => '6',
                        'created_at' => now(),
                    ]);
                }
            }

            return response()->json(['success' => 'Vardi Ahawal Updated successfully!']);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error($e);
            if ($e->getCode() == 22007 || str_contains($e->getMessage(), '1292 Incorrect datetime value')) {
                if (preg_match("/for column ['`]([^'`]+)['`]/", $e->getMessage(), $matches)) {
                    $column = $matches[1];
                    return response()->json([
                        'errors' => [
                            $column => ['अवैध तारीख आणि वेळ स्वरूप (कृपया वैध 4-अंकी वर्ष प्रविष्ट करा). / Invalid date and time format.']
                        ]
                    ], 422);
                }
            }
            return response()->json(['error2' => 'Database error: ' . $e->getMessage()], 500);
        } catch (\Throwable $e) {
            \Log::error($e);
            return response()->json(['error2' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }

    public function view_vardi_ahaval(Request $request, $id)
    {
        // Retrieve data from the database (if needed for PDF content)
        $slipData = DB::table('slips')->where('slip_id', $id)->first();
        $vardiAhavalData = DB::table('vardi_ahaval_details')->where('slip_id', $id)->first();
        // dd($vardiAhavalData);
        $actionTakenData = DB::table('slip_action_form')->where('slip_id', $id)->first();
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
                'fire_stations.name',
            )
            ->join('fire_stations', 'additional_help_details.fire_station_name', '=', 'fire_stations.fire_station_id')
            ->join('vehicle_details', 'additional_help_details.vehicle_number', '=', 'vehicle_details.vehicle_id')
            ->where('additional_help_details.slip_id', $id)
            ->get();
        $workers_Details = [];
        if ($actionTakenData && !empty($actionTakenData->slip_action_form_id)) {
            $workers_Details = DB::table('on_field_worker_details')
                ->join('designations', 'on_field_worker_details.worker_designation', '=', 'designations.designation_id')
                ->where('on_field_worker_details.slip_action_form_id', $actionTakenData->slip_action_form_id)
                ->get();
        }
        $male_rescue_details = DB::table('male_rescuers_details')->where('slip_id', $id)->get()->groupBy('type');
        $woman_rescue_details = DB::table('women_rescuers_details')->where('slip_id', $id)->get()->groupBy('type');

        // Render the PDF view (adjust the view path based on your project structure)
        $pdfview = view('generateslips.vardi_ahaval_pdf', compact('slipData', 'vardiAhavalData', 'actionTakenData', 'additionalHelpDetails', 'workers_Details', 'male_rescue_details', 'woman_rescue_details'));

        // Create mPDF instance
        $pdf = new Mpdf();

        // Write the view content to the PDF
        $pdf->WriteHTML($pdfview->render());

        // Output the PDF to the browser
        return response($pdf->Output('vardi_ahaval.pdf', 'I'), 200)
            ->header('Content-Type', 'application/pdf');
    }
}
