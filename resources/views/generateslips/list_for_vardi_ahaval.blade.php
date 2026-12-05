<x-admin.layout>
    <x-slot name="title">Vardi Ahaval List</x-slot>
    <x-slot name="heading">Vardi Ahaval List (वर्दी अहवाल यादी)</x-slot>
    {{-- <x-slot name="subheading">Test</x-slot> --}}

    {{-- Additional Help Form --}}
    <div class="row" id="additionalhelp" style="display: none">
        <div class="col">
            <form class="form-horizontal form-bordered" action="{{ route('store_additional') }}" id="additional-help-store"
                method="POST">
                @csrf
                <input type="hidden" name="slip_id" id="slip_id" value="">
                <section class="card">
                    <header class="card-header">
                        <h4 class="card-title">Additional Help</h4>
                    </header>
                    <div class="card-body py-2">
                        <!--Additinal Help Section -->
                        <div class="form-group row" id="additional-help-container">
                            <div class="additional-help">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label for="fire_station[]" class="control-label">Fire Station Name (फायर
                                            स्टेशनचे नाव):</label>
                                        <select class="form-control" name="fire_station[]" required>
                                            <option value="">--Select Fire Station--</option>
                                            @foreach ($fire_station_list as $list)
                                                <option value="{{ $list->fire_station_id }}">{{ $list->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="no_of_fireman[]" class="control-label">No Of FireMan (फायरमनची
                                            संख्या):</label>
                                        <input class="form-control" type="number" name="no_of_fireman[]" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="vehicle_no[]" class="control-label">Vehicle Number (वाहन
                                            क्रमांक):</label>
                                        <select class="form-control" name="vehicle_no[]" required>
                                            <option value="">--Select Vehicle Number--</option>
                                            @foreach ($vehicle_list as $list)
                                                <option value="{{ $list->vehicle_id }}">{{ $list->vehicle_number }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="inform_call_datetime[]" class="control-label">Inform Call Date &
                                            Time (कॉलची तारीख आणि वेळ):</label>
                                        <input class="form-control" type="datetime-local" name="inform_call_time[]" min="1900-01-01T00:00" max="2099-12-31T23:59"
                                            required>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="departure_vehicle_datetime[]" class="control-label">Departure
                                            Vehicle Date & Time (वाहन सुटण्याची तारीख आणि वेळ):</label>
                                        <input class="form-control" type="datetime-local" min="1900-01-01T00:00" max="2099-12-31T23:59"
                                            name="departure_vehicle_datetime[]" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="vehicle_arrival_datetime[]" class="control-label">Vehicle Arrival
                                            Date & Time (वाहन येण्याची तारीख आणि वेळ):</label>
                                        <input class="form-control" type="datetime-local" min="1900-01-01T00:00" max="2099-12-31T23:59"
                                            name="vehicle_arrival_datetime[]" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="vehicle_return_to_firestation_datetime[]"
                                            class="control-label">Vehicle Return To Fire Station Date & Time (वाहन
                                            अग्निशमन केंद्रावर परतण्याची तारीख आणि वेळ):</label>
                                        <input class="form-control" type="datetime-local" min="1900-01-01T00:00" max="2099-12-31T23:59"
                                            name="vehicle_return_to_firestation_datetime[]" required>
                                    </div>
                                </div>
                                <br>
                                <hr>
                            </div>
                        </div>
                        <br>
                        <div class="form-group row">
                            <div class="col-md-3">
                                <button type="button" class="btn btn-warning" id="addMore">Add More</button>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-warning" id="remove">Remove</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-primary" type="submit">Submit</button>
                        <a class="btn btn-success" href="{{ route('action_taken_slips_list') }}">Cancel</a>
                    </div>
                </section>
            </form>
        </div>
    </div>


    {{-- Occurance Book  --}}
    <div class="row" id="occurance-book" style="display:none;">
        <div class="col-sm-12">
            <div class="card">
                <form class="theme-form" action="{{ route('store_occurance_book') }}" method="POST"
                    name="occurance_book_store" id="store-occurance-book" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="slip_id_new" id="slip_id_new" value="">
                    <div class="card-body">
                        <div class="mb-3 row">
                            <div class="col-md-4">
                                <label class="col-form-label" for="datetime_new">Date & Time (तारीख वेळ) <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="datetime_new" name="datetime_new"
                                    type="datetime-local" min="1900-01-01T00:00" max="2099-12-31T23:59" required>
                                <span class="text-danger error-text datetime_new_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="description">Description<span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="description" name="description" type="text"
                                    placeholder="Enter Description" required>
                                <span class="text-danger error-text description_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="remark">Remark<span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="remark" name="remark" type="text"
                                    placeholder="Enter Remark" required>
                                <span class="text-danger error-text remark_err"></span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" id="occurancebookSubmit">Submit</button>
                        {{-- <button type="reset" class="btn btn-warning">Reset</button> --}}
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- vardi ahaval Form --}}
    <div class="row" id="editContainer" style="display:none;">
        <div class="col">
            <form class="form-horizontal form-bordered" action="{{ route('store_vardi_ahaval') }}" method="POST"
                id="editForm" novalidate>
                {{-- added by mayur novalidate attribute. --}}
                @csrf
                <input type="hidden" id="edit_model_id_new" name="edit_model_id_new" value="">
                <section class="card">
                    {{-- Vardi ( वर्दी ) --}}
                    <header class="card-header">
                        <h4 class="card-title text-center"><b>Vardi ( वर्दी )</b></h4>
                    </header>

                    <div class="card-body py-2">


                        <div class="mb-3 row">
                              <div class="col-md-4">
                                <label class="col-form-label" for="space_loss">Vardi's Type / Call Type ( कॉलचा प्रकार
                                    )</label>
                                {{-- <input class="form-control" id="space_loss" name="space_loss" type="text" placeholder="Enter Estimated Space Loss"> --}}
                                <select name="space_loss" id="space_loss" class="form-control">
                                    <option value="">--Select Vardi's Type / Call Type--</option>
                                    <option value="अस्सल">अस्सल</option>
                                    <option value="बोगस">बोगस</option>
                                </select>
                                <span class="text-danger error-text space_loss_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_name">Caller Name ( वर्दी
                                    देण्याऱ्याचे नाव ) <span class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_name" name="vardi_name" type="text"
                                    placeholder="Enter Name of Vardi Issuer">
                                <span class="text-danger error-text vardi_name_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_contact_no">Caller Contact No (
                                    दुरध्वनी क्रमांक ) <span class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_contact_no" name="vardi_contact_no"
                                    type="text" placeholder="Enter Vardi Issuer's No" maxlength="10"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                <span class="text-danger error-text vardi_contact_no_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_place">Address of the place of occurrence (
                                    घटनास्थळाचा पत्ता ) <span class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_place" name="vardi_place" type="text"
                                    placeholder="Enter Address of the place of occurrence">
                                <span class="text-danger error-text vardi_place_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_business">vardi's business ( धंदा )</label>
                                <input class="form-control" id="vardi_business" name="vardi_business" type="text"
                                    placeholder="Enter vardi's business">
                                <span class="text-danger error-text vardi_business_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vaparkarta_name">Vardi's Tenant Name ( भाडेकऱ्यांचे
                                    नाव )</label>
                                <input class="form-control" id="vaparkarta_name" name="vaparkarta_name"
                                    type="text" placeholder="Enter Vardi's Tenant Name">
                                <span class="text-danger error-text vaparkarta_name_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="owner_name"> Owner's Name ( मालकाचे नाव )</label>
                                <input class="form-control" id="owner_name" name="owner_name" type="text"
                                    placeholder="Enter vardi's Owner Name">
                                <span class="text-danger error-text owner_name_err"></span>
                            </div>
                            {{-- <div class="col-md-4">
                                <label class="col-form-label" for="first_vehicle_departing_date_time">Vardi's Uniform
                                    Time ( वर्दीची वेळ ) <span class="text-danger">*</span></label>
                                <input class="form-control" id="first_vehicle_departing_date_time"
                                    name="first_vehicle_departing_date_time" type="datetime-local">
                                <span class="text-danger error-text first_vehicle_departing_date_time_err"></span>
                            </div> --}}

                             <div class="col-md-4">
                                <label class="col-form-label" for="vardi_time">Call Receiving Time ( वर्दीची वेळ ) <span class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_time" name="vardi_time" type="datetime-local" min="1900-01-01T00:00" max="2099-12-31T23:59">
                                <span class="text-danger error-text vardi_time_err"></span>
                            </div>

                            {{-- <div class="col-md-4">
                                <label class="col-form-label" for="time_of_arrival_at_the_scene">Vardi's Time of first
                                    vehicle release on uniform (वर्दीवर पहिले वाहन सोडल्याची वेळ)<span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="time_of_arrival_at_the_scene"
                                    name="time_of_arrival_at_the_scene" type="datetime-local">
                                <span class="text-danger error-text time_of_arrival_at_the_scene_err"></span>
                            </div> --}}
                            <div class="col-md-4">
                                <label class="col-form-label" for="first_vehicle_departing_date_time">Vehicle Departure Date & Time (वर्दीवर पहिले वाहन सोडल्याची वेळ)<span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="first_vehicle_departing_date_time"
                                    name="first_vehicle_departing_date_time" type="datetime-local" min="1900-01-01T00:00" max="2099-12-31T23:59">
                                <span class="text-danger error-text first_vehicle_departing_date_time_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="distance">Distance from the main fire
                                    station/substation of the incident site (approximate) / ( घटना स्थळाचे मुख्य
                                    अग्निशमक / उपकेंद्रापासून अंतर (अंदाजे) ) <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="distance" name="distance" type="number"
                                    placeholder="Distance Of Incident Site From Fire Station In KM">
                                <span class="text-danger error-text distance_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_km">Total Distance Covered in Km / ( कि.मी ) <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_km" name="vardi_km" type="text"
                                    placeholder="Enter Vardi km">
                                <span class="text-danger error-text vardi_km_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="property_description">Vardi's Damage description / ( नुकसान
                                    झालेले वर्णन ) <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="property_description" name="property_description" type="text"
                                    placeholder="Enter Vardi Damage Description"></textarea>
                                <span class="text-danger error-text property_description_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_construction">Vardi's Construction etc / (
                                    बांधकाम इत्यादी ) <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="vardi_construction" name="vardi_construction" type="text"
                                    placeholder="Enter Vardi Construction etc"></textarea>
                                <span class="text-danger error-text vardi_construction_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_insurance">Vardi's Insurance is/is not / (
                                    विमा आहे / नाही ) <span class="text-danger">*</span></label>
                                <select name="vardi_insurance" id="vardi_insurance" class="form-control">
                                    <option value="">--Select Vardi's Insurance--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                                <span class="text-danger error-text vardi_insurance_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_uniform_type">Vardi's uniform type / ( वर्दी
                                    प्रकार ) <span class="text-danger">*</span></label>
                                {{-- <input class="form-control" id="distance" name="distance" type="number" placeholder="Distance Of Incident Site From Fire Station In KM"> --}}
                                <select name="vardi_uniform_type" id="vardi_uniform_type" class="form-control">
                                    <option value="">--Select Vardi's Uniform Type--</option>
                                    <option value="आग">आग</option>
                                    <option value="विमोचन">विमोचन</option>
                                    <option value="वृक्ष">वृक्ष</option>
                                    <option value="गॅस लिक">गॅस लिक</option>
                                    <option value="डेडबॉडी">डेडबॉडी</option>
                                    <option value="ऑइल">ऑइल</option>
                                    <option value="इतर">इतर</option>
                                </select>
                                {{-- आग / विमोचन / वृक्ष / गॅस लिक / डेडबॉडी / ऑइल / इतर --}}
                                <span class="text-danger error-text vardi_uniform_type_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_approximate">Vardi's Approximate reason for
                                    uniform (fire/rescue) / ( वर्दीचे (आग / रेस्क्यू) अंदाजे कारण ) <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_approximate" name="vardi_approximate"
                                    type="text"
                                    placeholder="Enter Vardi's Approximate reason for uniform (fire/rescue)">
                                <span class="text-danger error-text vardi_approximate_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="reason_of_fire">Reason of Fire (आगीचे कारण) <span class="text-danger">*</span></label>
                                <select name="reason_of_fire" id="reason_of_fire" class="form-control">
                                    <option value="">--Select Reason of Fire--</option>
                                    <option value="Natural">Natural (नैसर्गिक)</option>
                                    <option value="Human">Human (मानवी)</option>
                                </select>
                                <span class="text-danger error-text reason_of_fire_err"></span>
                            </div>
                        </div>

                    </div>
                    <hr>
                    <header class="card-header">
                        <h4 class="card-title text-center"><b>Vardi's Information about financial losses(वित्तहानी
                                बाबतची माहिती)</b></h4>
                    </header>
                    <div class="card-body py-2">
                        <div class="mb-3 row">
                            <div class="col-md-4">
                                <label class="col-form-label" for="direct_financial_loss">Direct financial loss
                                    (प्रत्यक्ष वित्तहानी ) <span class="text-danger">*</span></label>
                                {{-- <input class="form-control" id="property_description" name="property_description" type="text" placeholder="Enter Property Description Of The Fire Location"> --}}
                                <input class="form-control" name="direct_financial_loss" id="direct_financial_loss"
                                    placeholder="Enter Direct Financial Loss">
                                <span class="text-danger error-text direct_financial_loss_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="financial_loss_saved">Salvage
                                    (वाचविलेली वित्तहानी ) <span class="text-danger">*</span></label>
                                {{-- <input class="form-control" id="property_description" name="property_description" type="text" placeholder="Enter Property Description Of The Fire Location"> --}}
                                <input class="form-control" name="financial_loss_saved" id="financial_loss_saved"
                                    placeholder="Enter Financial Loss Saved">
                                <span class="text-danger error-text financial_loss_saved_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="structural_damage_to_build">Structural damage to
                                    the building (इमारतीतील वास्तूचे नुकसान ) <span
                                        class="text-danger">*</span></label>
                                {{-- <input class="form-control" id="property_description" name="property_description" type="text" placeholder="Enter Property Description Of The Fire Location"> --}}
                                <input class="form-control" name="structural_damage_to_build"
                                    id="structural_damage_to_build"
                                    placeholder="Enter Structural Damage To The Building">
                                <span class="text-danger error-text structural_damage_to_build_err"></span>
                            </div>
                        </div>
                    </div>
                    <hr>
                    {{-- Vardi Details( वर्दीची सविस्तर माहिती  )  --}}
                    <header class="card-header">
                        <h4 class="card-title text-center"><b>Incident Details( घटनेची सविस्तर माहिती )</b></h4>
                    </header>

                    <div class="card-body py-2">

                        <div class="mb-3 row">
                            {{-- <div class="col-md-4">
                                <label class="col-form-label" for="property_description">Vardi's Information about
                                    fire damage (आगीमुळे झालेल्या नुकसानाची माहिती ) <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" name="property_description" id="property_description"
                                    placeholder="Enter Vardi's Information About Fire Damage"></textarea>
                                <span class="text-danger error-text property_description_err"></span>
                            </div> --}}
                            {{-- <div class="col-md-4">
                                    <label class="col-form-label" for="type_of_fire">Type of fire ( आगीचा प्रकार ) <span class="text-danger">*</span></label>
                                    <select class="form-control" name="type_of_fire" id="type_of_fire">
                                        <option value="">--Select Type Of Fire--</option>
                                        <option value="A-solid">A-solid</option>
                                        <option value="B-liquid">B-liquid</option>
                                        <option value="C-gas">C-gas</option>
                                        <option value="D-metal">D-metal</option>
                                        <option value="E-Electrical">E-Electrical</option>
                                    </select>
                                    <span class="text-danger error-text type_of_fire_err"></span>
                                </div> --}}
                            {{-- <div class="col-md-4">
                                    <label class="col-form-label" for="limit_of_fire">Limit of fire ( आगीची मर्यदा )</label>
                                    <select class="form-control" name="limit_of_fire" id="limit_of_fire">
                                        <option value="">--Select Type Of Fire--</option>
                                        <option value="Low">Low(कमी)</option>
                                        <option value="Medium">Medium(मध्यम)</option>
                                        <option value="High">High(उच्च)</option>
                                    </select>
                                    <input class="form-control" id="limit_of_fire" name="limit_of_fire" type="text" placeholder="Enter Limit Of Fire">
                                    <span class="text-danger error-text limit_of_fire_err"></span>
                                </div> --}}
                            {{-- <div class="col-md-4">
                                    <label class="col-form-label" for="possible_cause_of_fire">Date and time the vehicle was left at the scene ( घटनास्थळी वाहन सोडलेली दिनांक व वेळ ) <span class="text-danger">*</span></label>
                                    <input class="form-control" id="possible_cause_of_fire" name="possible_cause_of_fire" type="text" placeholder="Enter Possible Cause Of Fire">
                                    <input class="form-control" name="possible_cause_of_fire" id="possible_cause_of_fire" placeholder="Date and time the vehicle was left at the scene" cols="30" rows="3">
                                    <span class="text-danger error-text possible_cause_of_fire_err"></span>
                                </div> --}}
                            {{-- <div class="col-md-4">
                                <label class="col-form-label" for="possible_cause_of_fire"> Date and time the vehicle
                                    was left at the scene (घटनास्थळी वाहन सोडलेली दिनांक व वेळ)<span
                                        class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="datetime-local" name="possible_cause_of_fire"
                                    id="possible_cause_of_fire" placeholder="Select date and time" required>
                                <span class="text-danger error-text possible_cause_of_fire_err"></span>
                            </div> --}}
                            <div class="col-md-4">
                                <label class="col-form-label" for="time_of_departure_from_scene">Departure Date & Time(घटनास्थळी वाहन सोडलेली दिनांक व वेळ)<span
                                        class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="datetime-local" name="time_of_departure_from_scene"
                                    id="time_of_departure_from_scene" min="1900-01-01T00:00" max="2099-12-31T23:59" placeholder="Select date and time" required>
                                <span class="text-danger error-text time_of_departure_from_scene_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="total_time">Total time worked on site (
                                    घटनास्थळी एकूण काम केलेली वेळ ) <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="total_time"
                                    id="total_time" placeholder="Enter Total Time">
                                <span class="text-danger error-text total_time_err"></span>
                            </div>
                            {{-- <div class="col-md-4">
                                <label class="col-form-label" for="total_hour">hours minutes ( तास मिनिटे
                                    )</label>
                                <input class="form-control" id="total_hour" name="total_hour"
                                    type="text" placeholder="Enter hours minute">
                                <span class="text-danger error-text total_hour_err"></span>
                            </div> --}}
                            <div class="col-md-4">
                                <label class="col-form-label" for="officer_name_present_at_last_moment"> Name of the officer left at
                                    the scene ( घटनास्थळी सोडलेल्या अधिकाऱ्याचे नाव ) <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="officer_name_present_at_last_moment" name="officer_name_present_at_last_moment" type="text"
                                    placeholder="Enter Vardi's Name of the officer left at the scene">
                                <span class="text-danger error-text officer_name_present_at_last_moment_err"></span>
                            </div>

                            {{-- <div class="col-md-4">
                                <label class="col-form-label" for="property_loss">Vardi's Fire station name ( अग्निशमन
                                    केंद्राचे नाव )</label>
                                <input class="form-control" id="property_loss" name="property_loss" type="text"
                                    placeholder="Enter Vardi's Fire station name">
                                <span class="text-danger error-text property_loss_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="officer_name_present_at_last_moment">Type of
                                    vehicle ( वाहनाचा प्रकार ) <span class="text-danger">*</span></label>
                                <input class="form-control" id="officer_name_present_at_last_moment"
                                    name="officer_name_present_at_last_moment" type="text"
                                    placeholder="Enter Type of vehicle ( वाहनाचा प्रकार ) ">
                                <span class="text-danger error-text officer_name_present_at_last_moment_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="time_of_departure_from_scene">Registration No (
                                    नोंदणी क्रमांक ) <span class="text-danger">*</span></label>
                                <input class="form-control" id="time_of_departure_from_scene"
                                    name="time_of_departure_from_scene" type="text"
                                    placeholder="Enter Registration Number">
                                <span class="text-danger error-text time_of_departure_from_scene_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="total_time">Turnout time ( टर्न आऊट घेतल्याची वेळ )
                                    <span class="text-danger">*</span></label>
                                <input class="form-control" id="total_time" name="total_time" type="time"
                                    placeholder="Enter TurnOut Time">
                                <span class="text-danger error-text total_time_err"></span>
                            </div> --}}
                            {{-- <div class="col-md-4">
                                <label class="col-form-label" for="total_hour">Vardi's Time to reach the scene ( घटना
                                    स्थळी पोहोचण्याची वेळ ) <span class="text-danger">*</span></label>
                                <input class="form-control" id="total_hour" name="total_hour" type="time"
                                    placeholder="Enter Vardi's Time to reach the scene">
                                <span class="text-danger error-text total_hour_err"></span>
                            </div> --}}
                            <div class="col-md-4">
                                <label class="col-form-label" for="time_of_arrival_at_the_scene">Arrival Time ( घटना
                                    स्थळी पोहोचण्याची वेळ ) <span class="text-danger">*</span></label>
                                <input class="form-control" id="time_of_arrival_at_the_scene" name="time_of_arrival_at_the_scene"
                                    type="datetime-local" min="1900-01-01T00:00" max="2099-12-31T23:59">
                                <span class="text-danger error-text time_of_arrival_at_the_scene_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_leaving_time">Time at departure from that scene ( घटनास्थळ सोडल्याची वेळ )<span class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_leaving_time" name="vardi_leaving_time"
                                    type="datetime-local" min="1900-01-01T00:00" max="2099-12-31T23:59">
                                <span class="text-danger error-text vardi_leaving_time_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_return_time">Time of arrival at the fire station ( घटनास्थळ वरून फायर स्टेशनला परत आल्याची वेळ )<span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_return_time" name="vardi_return_time"
                                    type="datetime-local" min="1900-01-01T00:00" max="2099-12-31T23:59">
                                <span class="text-danger error-text vardi_return_time_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_total_distance">Total distance covered ( एकूण
                                    अंतर )<span class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_total_distance" name="vardi_total_distance"
                                    type="text" placeholder="Enter Vardi's total distance">
                                <span class="text-danger error-text vardi_total_distance_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_pump_run">Pumping Hours ( किती तास पंप चालविला ? )<span class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_pump_run" name="vardi_pump_run" type="text"
                                    placeholder="Vardi's How many hours did the pump run?">
                                <span class="text-danger error-text vardi_pump_run_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_officer_name">Officer - Title / Name (
                                    अधिकारी - हुद्दा / नाव )<span class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_officer_name" name="vardi_officer_name"
                                    type="text" placeholder="Enter Officer - Title / Name">
                                <span class="text-danger error-text vardi_officer_name_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="vardi_employee_name">Employee - Title / Name (
                                    कर्मचारी - हुद्दा / नाव )<span class="text-danger">*</span></label>
                                <input class="form-control" id="vardi_employee_name" name="vardi_employee_name"
                                    type="text" placeholder="Enter Employee - Title / Name">
                                <span class="text-danger error-text vardi_employee_name_err"></span>
                            </div>
                            {{-- <div class="col-md-4"></div>
                                <div class="col-md-6">
                                    <label class="col-form-label" for="is_in_panvel">Is it within the limits of Panvel Municipal Corporation? ( पनवेल महानगरपालिकेच्या हद्दीत आहे का ? ) <span class="text-danger">*</span></label>
                                    <select class="form-control" name="is_in_panvel" id="is_in_panvel">
                                        <option value="">Select Option</option>
                                        <option value="yes">Yes / होय</option>
                                        <option value="No">No / नाही</option>
                                    </select>
                                    <span class="text-danger error-text is_in_panvel_err"></span>
                                </div>

                                <div class="col-md-6" id="addressDiv" style="display: none">
                                    <label class="col-form-label" for="address">Address ( पत्ता ) <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="address" id="address" cols="30" rows="2"></textarea>
                                    <span class="text-danger error-text address_err"></span>
                                </div>
                            </div> --}}

                        </div>

                        <hr>
                        {{-- Rescuers And Rescuers From Fire( आगीमधुन विमोचन व वाचवलेल्या व्यक्ती )  --}}
                        <header class="card-header">
                            <h4 class="card-title text-center"><b>Rescuers Done By Other Department/NGO/Person( आगीमधुन
                                    विमोचन व वाचवलेल्या व्यक्ती )</b></h4>
                        </header>

                        <div class="card-body py-2">

                            {{-- <div class="mb-3 row">
                                <h4 class="card-title text-center">Rescue Work Done By Other Than Fire Department
                                    (अग्निशमन दलाचा मदतीशिवाय सुटका केलेल्या व्यक्ती - पुरुष / स्त्री)</h4>
                                <hr>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="male_one">Male Number(पुरुष संख्या) <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" id="male_one" name="male_one" type="number"
                                        placeholder="Enter Male Numbers">
                                    <span class="text-danger error-text male_one_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="woman_one">Woman Number(स्त्री संख्या) <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" id="woman_one" name="woman_one" type="number"
                                        placeholder="Enter Woman Numbers">
                                    <span class="text-danger error-text woman_one_err"></span>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <div class="col-md-3">
                                    <label class="col-form-label" for="male_name">Male Name</label>
                                    <input class="form-control" id="male_name" name="male_name[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text male_name_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="male_age">Male Age</label>
                                    <input class="form-control" name="male_age[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-3">
                                    <label class="col-form-label" for="women_name">Women Name</label>
                                    <input class="form-control" id="women_name" name="women_name[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text women_name_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="women_age">Women Age</label>
                                    <input class="form-control" name="women_age[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-success mt-5" id="add-field">Add</button>
                                </div>
                            </div>
                            <div id="additional-fields"></div>

                            <div class="mb-3 row">
                                <h4 class="card-title text-center">A Rescue Operation Performed By The Fire Department
                                    Without The Use Of A Rescue Vehicle (अग्निशमन दलाने अग्निशमन दलाकडील वाहनांच्या
                                    मदतीशिवाय सुटका करण्यात आलेल्या व्यक्ती - पुरुष / स्त्री)</h4>
                                <hr>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="male_two">Male Number (पुरुष संख्या) <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" id="male_two" name="male_two" type="number"
                                        placeholder="Enter Male Numbers">
                                    <span class="text-danger error-text male_two_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="woman_two">Woman Number (स्त्री संख्या) <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" id="woman_two" name="woman_two" type="number"
                                        placeholder="Enter Woman Numbers">
                                    <span class="text-danger error-text woman_two_err"></span>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <div class="col-md-3">
                                    <label class="col-form-label" for="male_name_two">Male Name</label>
                                    <input class="form-control" id="male_name_two" name="male_name_two[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text male_name_two_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="male_age_two">Male Age</label>
                                    <input class="form-control" name="male_age_two[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-3">
                                    <label class="col-form-label" for="women_name_two">Women Name</label>
                                    <input class="form-control" id="women_name_two" name="women_name_two[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text women_name_two_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="women_age_two">Women Age</label>
                                    <input class="form-control" name="women_age_two[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-success mt-5"
                                        id="add-field-two">Add</button>
                                </div>
                            </div>
                            <div id="additional-fields-two"></div> --}}

                            <div class="mb-3 row">
                                <h4 class="card-title text-center">A Rescue Operation Performed By The Fire Department (अग्निशमन विभागामार्फत झालेल्या बचावकार्याने सुटका करण्यात आलेले व्यक्ती - पुरुष / स्त्री)</h4>
                                <hr>
                                <div class="col-md-12">
                                    <label class="col-form-label" for="rescue_operation_description">Rescue Operation Description (बचावकार्याचे वर्णन)</label>
                                    <textarea class="form-control" id="rescue_operation_description" name="rescue_operation_description" rows="3" placeholder="Enter Rescue Operation Description"></textarea>
                                    <span class="text-danger error-text rescue_operation_description_err"></span>
                                </div>
                                {{-- <div class="col-md-4">
                                    <label class="col-form-label" for="male_three">Male Number (पुरुष संख्या) <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" id="male_three" name="male_three" type="number"
                                        placeholder="Enter Male Numbers">
                                    <span class="text-danger error-text male_three_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="woman_three">Woman Number (स्त्री संख्या) <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" id="woman_three" name="woman_three" type="number"
                                        placeholder="Enter Woman Numbers">
                                    <span class="text-danger error-text woman_three_err"></span>
                                </div> --}}
                            </div>
                            {{-- <div class="mb-3 row">
                                  <div class="col-md-3">
                                    <label class="col-form-label" for="male_name_three">Male Name</label>
                                    <input class="form-control" id="male_name_three" name="male_name_three[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text male_name_three_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="male_age_three">Male Age</label>
                                    <input class="form-control" name="male_age_three[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-3">
                                    <label class="col-form-label" for="women_name_three">Women Name</label>
                                    <input class="form-control" id="women_name_three" name="women_name_three[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text women_name_three_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="women_age_three">Women Age</label>
                                    <input class="form-control" name="women_age_three[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-success mt-5"
                                        id="add-field-three">Add</button>
                                </div>
                            </div>
                            <div id="additional-fields-three"></div> --}}

                        </div>

                        <hr>
                        {{-- Rescuers And Rescuers From Fire( आगीमधुन विमोचन व वाचवलेल्या व्यक्ती )  --}}
                        <header class="card-header">
                            <h4 class="card-title text-center"><b>Information About The Injured( मृत / जखमी - पुरुष /
                                    स्त्री - अग्निशमन / इतर )</b></h4>
                        </header>

                        <div class="card-body py-2">

                            <div class="mb-3 row">
                                <h4 class="card-title text-center">Fatal (मयत)</h4>
                                <hr>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="deceased_male">Male Number (पुरुष संख्या )
                                        <span class="text-danger">*</span></label>
                                    <input class="form-control" id="deceased_male" name="deceased_male"
                                        type="number" placeholder="Enter Deceased Male Numbers">
                                    <span class="text-danger error-text deceased_male_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="deceased_woman">Woman Number (स्त्री संख्या )
                                        <span class="text-danger">*</span></label>
                                    <input class="form-control" id="deceased_woman" name="deceased_woman"
                                        type="number" placeholder="Enter Woman Numbers">
                                    <span class="text-danger error-text deceased_woman_err"></span>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <div class="col-md-3">
                                    <label class="col-form-label" for="male_name_four">Male Name</label>
                                    <input class="form-control" id="male_name_four" name="male_name_four[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text male_name_four_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="male_age_four">Male Age</label>
                                    <input class="form-control" name="male_age_four[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-3">
                                    <label class="col-form-label" for="women_name_four">Women Name</label>
                                    <input class="form-control" id="women_name_four" name="women_name_four[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text women_name_four_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="women_age_four">Women Age</label>
                                    <input class="form-control" name="women_age_four[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-success mt-5"
                                        id="add-field-four">Add</button>
                                </div>
                            </div>
                            <div id="additional-fields-four"></div>

                            <div class="mb-3 row">
                                <h4 class="card-title text-center">Injured (जखमी)</h4>
                                <hr>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="wounded_male">Male Number (पुरुष संख्या ) <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" id="wounded_male" name="wounded_male" type="number"
                                        placeholder="Enter Male Numbers">
                                    <span class="text-danger error-text wounded_male_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="wounded_woman">Woman Number (स्त्री संख्या )
                                        <span class="text-danger">*</span></label>
                                    <input class="form-control" id="wounded_woman" name="wounded_woman"
                                        type="number" placeholder="Enter Woman Numbers">
                                    <span class="text-danger error-text wounded_woman_err"></span>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <div class="col-md-3">
                                    <label class="col-form-label" for="male_name_five">Male Name</label>
                                    <input class="form-control" id="male_name_five" name="male_name_five[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text male_name_five_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="male_age_five">Male Age</label>
                                    <input class="form-control" name="male_age_five[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-3">
                                    <label class="col-form-label" for="women_name_five">Women Name</label>
                                    <input class="form-control" id="women_name_five" name="women_name_five[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text women_name_five_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="women_age_five">Women Age</label>
                                    <input class="form-control" name="women_age_five[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-success mt-5"
                                        id="add-field-five">Add</button>
                                </div>
                            </div>
                            <div id="additional-fields-five"></div>

                            <div class="mb-3 row">
                                <h4 class="card-title text-center">Critically Injured (गंभीर जखमी)</h4>
                                <hr>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="casualty_male">Male Number (पुरुष संख्या )
                                        <span class="text-danger">*</span></label>
                                    <input class="form-control" id="casualty_male" name="casualty_male"
                                        type="number" placeholder="Enter Male Numbers">
                                    <span class="text-danger error-text casualty_male_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="casualty_woman">Woman Number (स्त्री संख्या )
                                        <span class="text-danger">*</span></label>
                                    <input class="form-control" id="casualty_woman" name="casualty_woman"
                                        type="number" placeholder="Enter Woman Numbers">
                                    <span class="text-danger error-text casualty_woman_err"></span>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <div class="col-md-3">
                                    <label class="col-form-label" for="male_name_six">Male Name</label>
                                    <input class="form-control" id="male_name_six" name="male_name_six[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text male_name_six_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="male_age_six">Male Age</label>
                                    <input class="form-control" name="male_age_six[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-3">
                                    <label class="col-form-label" for="women_name_six">Women Name</label>
                                    <input class="form-control" id="women_name_six" name="women_name_six[]"
                                        placeholder="Enter Name" type="text" multiple>
                                    <span class="text-danger error-text women_name_six_err"></span>
                                </div>
                                <div class="col-md-2">
                                    <label class="col-form-label" for="women_age_six">Women Age</label>
                                    <input class="form-control" name="women_age_six[]" placeholder="Enter Age"
                                        type="number">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-success mt-5"
                                        id="add-field-six">Add</button>
                                </div>
                            </div>
                            <div id="additional-fields-six"></div>

                        </div>

                        <hr>
                        <div class="mb-3 row">
                            <div class="col-md-4">
                                <label class="col-form-label" for="book_no">Occurance Book No( घटना पुस्तक क्रं ) <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="book_no" name="book_no" type="number"
                                    placeholder="Enter Occurance Book No">
                                <span class="text-danger error-text book_no_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="page_no">Page No( पृष्ठ क्रं ) <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="page_no" name="page_no" type="number"
                                    placeholder="Enter Page No">
                                <span class="text-danger error-text page_no_err"></span>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button class="btn btn-primary" id="editSubmit">Submit</button>
                            <button type="reset" class="btn btn-warning">Reset</button>
                        </div>
                </section>
            </form>
        </div>
    </div>



    {{-- Listing Table --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <form action="{{ route('vardi_ahaval_filter') }}" method="GET" class="row">
                            @csrf
                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label for="start-date">Start Date</label>
                                    <input required type="date" class="form-control" name="start_date"
                                        id="start-date"
                                        @if (request()->has('start_date')) value="{{ request('start_date') }}" @endif>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="end-date">End Date</label>
                                    <input required type="date" class="form-control" name="end_date"
                                        id="end-date"
                                        @if (request()->has('end_date')) value="{{ request('end_date') }}" @endif>
                                </div>
                                <div class="col-md-3">
                                    <label for="status" class="control-label">Status</label>
                                    <select class="form-control" name="status">
                                        <option value="">---Select Status---</option>
                                        <option value="1" @if (request('status') == '1') selected @endif>Vardi
                                            Ahaval Submitted</option>
                                        <option value="0" @if (request('status') == '0') selected @endif>Vardi
                                            Ahaval Not Submitted</option>
                                    </select>
                                </div>
                                <div class="col-md-3" style="margin-top: 43px;">
                                    <button type="submit" id="apply-filter" class="btn btn-primary">Apply
                                        Filter</button>
                                    <a class="btn btn-success" href="{{ route('vardi_ahaval_list') }}">Clear</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @php
                    $serialNumber = 1;
                @endphp
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="buttons-datatables" class="table table-bordered nowrap align-middle"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Caller Name</th>
                                    <th>Caller Mobile Number</th>
                                    <th>Date</th>
                                    <th>Slip Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($slip_list as $list)
                                    <tr>
                                        <td>{{ $serialNumber++ }}</td>
                                        <td>{{ $list->caller_name }}</td>
                                        <td>{{ $list->caller_mobile_no }}</td>
                                        <td>{{ $list->slip_date }}</td>
                                        <td>{{ $list->slip_status }}</td>
                                        <td>
                                            @can('actionpermissions.view_generate_slip')
                                                <button class="view-element btn btn-secondary px-2 py-1" title="View Slip"
                                                    data-id="{{ $list->slip_id }}"><i data-feather="eye"></i></button>
                                            @endcan
                                            @can('actionpermissions.create_vardi_book')
                                                @if ($list->is_vardi_ahaval_submitted == '0')
                                                    <button class="edit-element btn btn-secondary px-2 py-1"
                                                        title="Create Vardi Ahaval" data-id="{{ $list->slip_id }}"><i
                                                            data-feather="edit"></i> Report (वर्दी अहवाल)</button>
                                                @endif
                                            @endcan
                                            @can('actionpermissions.download_vardi_ahaval')
                                                @if ($list->is_vardi_ahaval_submitted == '1')
                                                    {{-- <button class="download-pdf btn btn-secondary px-2 py-1"
                                                        title="Download PDF"
                                                        data-id="{{ $list->slip_id }}"
                                                        data-pdf-file-name="{{ $list->vardi_ahaval_pdf_name }}"
                                                >
                                                    <i data-feather="download"></i>
                                                </button> --}}
                                                    <a href="{{ route('view_vardi_ahaval', $list->slip_id) }}"
                                                        class=" btn btn-secondary px-2 py-1" target="blank"><i
                                                            data-feather="download"></i></a>
                                                @endif
                                            @endcan
                                            @can('edit.vardiahaval')
                                                @if ($list->is_vardi_ahaval_submitted == '1')
                                                    <a href="{{ route('edit_vardi_ahaval', $list->slip_id) }}"
                                                        class="btn btn-warning px-2 py-1">Edit Vardi Ahaval</a>
                                                @endif
                                            @endcan
                                            @can('edit.occurancebook')
                                                <a href="{{ route('edit_occurance_book', $list->slip_id) }}"
                                                    class="btn btn-info edit-occurance-book-element px-2 py-1"
                                                    title="Edit Occurance Book">Edit Occurance Book</a>
                                            @endcan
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

    {{-- Generated Slip View model --}}
    <div class="modal fade" id="viewSlipModal" tabindex="-1" role="dialog" aria-labelledby="viewSlipModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewSlipModalLabel">View Slip Details</h5>
                    <button type="button" class="close btn btn-secondary btn-sm" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Slip details will be displayed here -->
                    <div id="slipDetails"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>





</x-admin.layout>

{{-- Current Date & Time --}}
<script>
    const now = new Date();
    const year = now.getFullYear();
    const month = (now.getMonth() + 1).toString().padStart(2, '0');
    const day = now.getDate().toString().padStart(2, '0');
    const hours = now.getHours().toString().padStart(2, '0');
    const minutes = now.getMinutes().toString().padStart(2, '0');

    const formattedDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;
    document.getElementById('datetime_new').value = formattedDateTime;
</script>

{{-- for pdf --}}
<script>
    $(document).ready(function() {
        $("#buttons-datatables").on("click", ".download-pdf", function(e) {
            e.preventDefault();
            var pdfFileName = $(this).data("pdf-file-name");
            var pdfUrl = "{{ url('/vardi_ahaval/') }}/" + pdfFileName;

            // Open the PDF in a new tab/window
            window.open(pdfUrl, '_blank');
        });
    });
</script>

{{-- View Generated Slip  --}}
<script>
    $(document).ready(function() {
        // Event listener for "View Slip" button click
        $('.view-element').on('click', function() {
            var slipId = $(this).data('id');

            // Fetch slip details from the JSON endpoint
            $.ajax({
                url: '/view-action-taken-slip/' + slipId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    // Generate HTML table with the predefined headers
                    var tableHtml =
                        '<h3 class="text-center"> Slip Details (स्लिप तपशील) </h3><br>';
                    tableHtml += '<table class="table table-bordered">';

                    // Use predefined headers
                    tableHtml += '<thead><tr>';
                    tableHtml += '<th scope="col">Slip Date (स्लिप तारीख)</th>';
                    tableHtml += '<th scope="col">Caller Name (कॉलरचे नाव)</th>';
                    tableHtml +=
                        '<th scope="col">Caller Mobile Number (कॉलर मोबाईल नंबर)</th>';
                    tableHtml += '<th scope="col">Incident Location (घटनेचे ठिकाण)</th>';
                    tableHtml += '<th scope="col">LandMark (लँडमार्क)</th>';
                    tableHtml += '<th scope="col">Incident Reason (घटनेचे कारण)</th>';
                    tableHtml += '<th scope="col">Slip Status (स्लिप स्थिती)</th>';
                    tableHtml += '</tr></thead>';

                    // Create table body
                    tableHtml += '<tbody>';
                    tableHtml += '<tr>';
                    tableHtml += '<th scope="row">' + data.slip_data.slip_date + '</th>';
                    tableHtml += '<td>' + data.slip_data.caller_name + '</td>';
                    tableHtml += '<td>' + data.slip_data.caller_mobile_no + '</td>';
                    tableHtml += '<td>' + data.slip_data.incident_location_address +
                    '</td>';
                    tableHtml += '<td>' + data.slip_data.land_mark + '</td>';
                    tableHtml += '<td>' + data.slip_data.incident_reason + '</td>';
                    tableHtml += '<td>' + data.slip_data.slip_status + '</td>';
                    tableHtml += '</tr>';
                    tableHtml += '</tbody></table>';

                    // Table 2: Slip Action Form Details
                    tableHtml +=
                        '<br><h3 class="text-center"> Slip Action Form Details (स्लिप अँक्शन फॉर्म तपशील) </h3><br>';
                    tableHtml += '<table class="table table-bordered">';
                    tableHtml += '<thead><tr>';
                    // ... (headers here)
                    tableHtml +=
                    '<th scope="col">Call Date & Time (कॉल तारीख आणि वेळ)</th>';
                    tableHtml += '<th scope="col">Name of the Centre (केंद्राचे नाव)</th>';
                    tableHtml += '<th scope="col">Type of vehicle (वाहनाचा प्रकार)</th>';
                    tableHtml += '<th scope="col">Vehicle No (वाहनाचा नंबर)</th>';
                    tableHtml +=
                        '<th scope="col">Vehicle Departure Date & Time (वाहन सुटण्याची तारीख आणि वेळ)</th>';
                    tableHtml +=
                        '<th scope="col">Arrival Time (पोहचल्याची तारीख आणि वेळ)</th>';
                    tableHtml +=
                        '<th scope="col">Time of departure from the scene (घटनास्तळावरुन निघाल्याची तारीख आणि वेळ)</th>';
                    tableHtml +=
                        '<th scope="col">Time of arrival at the centre (केंद्रामध्ये आल्याची वेळ)</th>';
                    tableHtml += '<th scope="col">Total Distance In KM (एकूण अतंर)</th>';
                    tableHtml += '<th scope="col">Pumping hours (पंपिंग तास)</th>';
                    // ... (remaining headers here)
                    tableHtml += '</tr></thead>';
                    tableHtml += '<tbody>';
                    // ... (slip_action_form_data here)
                    tableHtml += '<tr>';
                    tableHtml += '<td>' + data.slip_action_form_data.call_time + '</td>';
                    tableHtml += '<td>' + data.slip_action_form_data.center_name + '</td>';
                    tableHtml += '<td>' + data.slip_action_form_data.type_of_vehicle +
                        '</td>';
                    tableHtml += '<td>' + data.slip_action_form_data.number_of_vehicle +
                        '</td>';
                        // ... (remaining data here)
                    tableHtml += '<td>' + data.slip_action_form_data
                        .vehicle_departure_time + '</td>';
                    tableHtml += '<td>' + data.slip_action_form_data.vehicle_arrival_time +
                        '</td>';
                    tableHtml += '<td>' + data.slip_action_form_data
                        .vehicle_departure_from_scene_time + '</td>';
                    tableHtml += '<td>' + data.slip_action_form_data
                        .vehicle_arrival_at_center_time + '</td>';
                    tableHtml += '<td>' + data.slip_action_form_data.total_distance +
                        '</td>';
                    tableHtml += '<td>' + data.slip_action_form_data.pumping_hours +
                    '</td>';
                    // ... (remaining data here)
                    tableHtml += '</tr>';
                    tableHtml += '</tbody></table>';

                    // Table 3: Worker Details
                    tableHtml +=
                        '<br><h3 class="text-center"> Worker Details (कामगार तपशील) </h3><br>';
                    tableHtml += '<table class="table table-bordered">';
                    tableHtml += '<thead><tr>';
                    tableHtml += '<th scope="col">Worker Name (कर्मचारीच नाव)</th>';
                    tableHtml +=
                        '<th scope="col">Worker Designation (कर्मचारीचं पदनाम)</th>';
                    tableHtml += '</tr></thead>';
                    tableHtml += '<tbody>';
                    // Loop through worker details
                    data.worker_details.forEach(function(worker) {
                        tableHtml += '<tr>';
                        tableHtml += '<td>' + worker.worker_name + '</td>';
                        tableHtml += '<td>' + worker.designation_name + '</td>';
                        tableHtml += '</tr>';
                    });
                    tableHtml += '</tbody></table>';

                    // Table 4: Additional Help Details
                    if (data.additional_help_details && data.additional_help_details
                        .length > 0) {
                        tableHtml +=
                            '<br><h3 class="text-center"> Additional Help Details (अतिरिक्त मदत तपशील) </h3><br>';
                        tableHtml += '<table class="table table-bordered">';
                        tableHtml += '<thead><tr>';
                        tableHtml +=
                            '<th scope="col">Fire Station Name (फायर स्टेशनचे नाव)</th>';
                        tableHtml += '<th scope="col">Type Of Vehicle (वाहन प्रकार)</th>';
                        tableHtml += '<th scope="col">Vehicle Number (वाहन क्रमांक)</th>';
                        tableHtml += '<th scope="col">No Of Fireman (फायरमनची संख्या)</th>';
                        tableHtml +=
                            '<th scope="col">Inform Call DateTime (कॉलची तारीख वेळ)</th>';
                        tableHtml +=
                            '<th scope="col">Vehicle Departure DateTime (वाहन सुटण्याची तारीख वेळ)</th>';
                        tableHtml +=
                            '<th scope="col">Vehicle Arrival DateTime (वाहनाच्या आगमनाची तारीख वेळ)</th>';
                        tableHtml +=
                            '<th scope="col">Vehicle Return DateTime (वाहन परतीची तारीख वेळ)</th>';
                        tableHtml +=
                            '<th scope="col">Time to return to the center (केंद्रावर परतण्याची वेळ)</th>';
                        tableHtml += '<th scope="col">Total K.M (एकूण कि.मी)</th>';
                        tableHtml += '<th scope="col">Pumping Hours (पंपिंग तास)</th>';
                        tableHtml += '</tr></thead>';
                        tableHtml += '<tbody>';
                        // Loop through worker details
                        data.additional_help_details.forEach(function(help) {
                            tableHtml += '<tr>';
                            tableHtml += '<td>' + help.name + '</td>';
                            tableHtml += '<td>' + help.type_of_vehicle + '</td>';
                            tableHtml += '<td>' + help.vehicle_number + '</td>';
                            tableHtml += '<td>' + help.no_of_fireman + '</td>';
                            tableHtml += '<td>' + help.inform_call_time + '</td>';
                            tableHtml += '<td>' + help.vehicle_departure_time +
                                '</td>';
                            tableHtml += '<td>' + help.vehicle_arrival_time +
                                '</td>';
                            tableHtml += '<td>' + help.vehicle_return_time +
                            '</td>';
                            tableHtml += '<td>' + help
                                .vehicle_return_to_center_time + '</td>';
                            tableHtml += '<td>' + help.total_distance + '</td>';
                            tableHtml += '<td>' + help.pumping_hours + '</td>';
                            tableHtml += '</tr>';
                        });
                        tableHtml += '</tbody></table>';
                    } else {
                        tableHtml +=
                            '<p class="text-center">No Additional Help Details available</p>';
                    }

                    // Table 5: Occurrence Book Details
                    if (data.occurance_book_details && Object.keys(data
                            .occurance_book_details).length > 0) {
                        tableHtml +=
                            '<br><h3 class="text-center"> Occurrence Book Details (घटना पुस्तक तपशील) </h3><br>';
                        tableHtml += '<table class="table table-bordered">';
                        tableHtml += '<thead><tr>';
                        tableHtml +=
                            '<th scope="col">Occurrence Book Date (घटना पुस्तक तारीख)</th>';
                        tableHtml +=
                            '<th scope="col">Occurrence Book Description (घटना पुस्तक वर्णन)</th>';
                        tableHtml +=
                            '<th scope="col">Occurrence Book Remark (घटना पुस्तक टिप्पणी)</th>';
                        tableHtml += '</tr></thead>';
                        tableHtml += '<tbody>';

                        tableHtml += '<tr>';
                        tableHtml += '<td>' + data.occurance_book_details
                            .occurance_book_date + '</td>';
                        tableHtml += '<td>' + data.occurance_book_details
                            .occurance_book_description + '</td>';
                        tableHtml += '<td>' + data.occurance_book_details
                            .occurance_book_remark + '</td>';
                        tableHtml += '</tr>';

                        tableHtml += '</tbody></table>';
                    } else {
                        tableHtml +=
                            '<p class="text-center">No Occurrence Book Details available</p>';
                    }

                    // Table 6: Occurrence Book Files
                    if (data.occuranceBookPhotos && data.occuranceBookPhotos.length > 0) {
                        tableHtml +=
                            '<br><h3 class="text-center">Occurrence Book File Details (घटना पुस्तक फाइल तपशील)</h3><br>';
                        tableHtml += '<table class="table table-bordered">';
                        tableHtml += '<thead><tr>';
                        tableHtml +=
                            '<th scope="col">Occurrence Book files (घटना पुस्तक फाइल्स)</th>';
                        tableHtml += '</tr></thead>';
                        tableHtml += '<tbody>';

                        data.occuranceBookPhotos.forEach(photo => {
                            tableHtml += '<tr>';
                            tableHtml += '<td><a href="{{ asset('storage') }}/' + photo
                                .photo_path +
                                '" target="_blank">View Document</a></td>';
                            tableHtml += '</tr>';
                        });

                        tableHtml += '</tbody></table>';
                    } else {
                        tableHtml +=
                            '<p class="text-center">No Occurrence Book Files Details available</p>';
                    }

                    // Display table in the modal
                    $('#slipDetails').html(tableHtml);

                    // Show the modal
                    $('#viewSlipModal').modal('show');
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });
    });
</script>

{{-- Additional Help Form --}}
<script>
    // JavaScript to handle "Take Action" button click
    $(document).ready(function() {
        $('.action-element').on('click', function() {
            // Display the form
            var slip_id = $(this).data('id');
            $('#slip_id').val(slip_id);
            $('#additionalhelp').show();
        });

        var additionalHelpTemplate = $('#additional-help-container .additional-help').clone();

        $('#addMore').on('click', function() {
            var newAdditionalHelp = additionalHelpTemplate.clone();
            $('#additional-help-container').append(newAdditionalHelp);
        });

        $('#remove').on('click', function() {
            $('#additional-help-container .additional-help:last').remove();
        });


        // submitting form
        $('#additional-help-store').submit(function(event) {
            // Prevent the default form submission
            event.preventDefault();

            // Serialize the form data
            var formData = $(this).serialize();

            // Make an AJAX request
            $.ajax({
                url: $(this).attr('action'), // Get the form action attribute
                type: 'POST',
                data: formData,
                success: function(data) {

                    if (!data.error2)
                        swal("Successful!", data.success, "success")
                        .then((action) => {
                            window.location.href =
                                '{{ route('action_taken_slips_list') }}';
                        });
                    else
                        swal("Error!", data.error2, "error");


                },
                error: function(error) {
                    // Handle error response
                    console.log(error);
                }
            });
        });

    });
</script>

{{-- Occurance Book Form --}}
<script>
    // JavaScript to handle "Take Action" button click
    $(document).ready(function() {
        $('.occurance-book-element').on('click', function() {
            // Display the form
            var slip_id = $(this).data('id');
            $('#slip_id_new').val(slip_id);
            $('#occurance-book').show();
        });

        // submitting form
        $('#store-occurance-book').submit(function(event) {
            // Prevent the default form submission
            event.preventDefault();

            // Serialize the form data
            var formData = $(this).serialize();

            // Make an AJAX request
            $.ajax({
                url: $(this).attr('action'), // Get the form action attribute
                type: 'POST',
                data: formData,
                success: function(data) {

                    if (!data.error2)
                        swal("Successful!", data.success, "success")
                        .then((action) => {
                            window.location.href =
                                '{{ route('action_taken_slips_list') }}';
                        });
                    else
                        swal("Error!", data.error2, "error");


                },
                error: function(error) {
                    // Handle error response
                    console.log(error);
                }
            });
        });

    });
</script>

<!-- get slip data -->
<script>
    function parse24HourParts(hStr, mStr, ampm) {
        let h = parseInt(hStr, 10);
        let m = String(mStr).padStart(2, '0');
        if (ampm) {
            let p = ampm.toUpperCase().trim();
            if (p === 'PM' && h < 12) h += 12;
            if (p === 'AM' && h === 12) h = 0;
        }
        return {
            h: String(h).padStart(2, '0'),
            m: m
        };
    }

    function formatDateTimeLocal(str, fallbackBase) {
        if (!str) return '';
        str = String(str).trim();

        // Match DD-MM-YYYY or DD/MM/YYYY with optional seconds and optional AM/PM
        let dmyMatch = str.match(/^(\d{1,2})[-/](\d{1,2})[-/](\d{4})[T ](\d{1,2}):(\d{2})(?::\d{2})?(?:\s*(AM|PM|am|pm))?/i);
        if (dmyMatch) {
            let day = String(dmyMatch[1]).padStart(2, '0');
            let month = String(dmyMatch[2]).padStart(2, '0');
            let year = dmyMatch[3];
            let t = parse24HourParts(dmyMatch[4], dmyMatch[5], dmyMatch[6]);
            return `${year}-${month}-${day}T${t.h}:${t.m}`;
        }

        // Match YYYY-MM-DD or YYYY/MM/DD with optional seconds and optional AM/PM
        let ymdMatch = str.match(/^(\d{4})[-/](\d{1,2})[-/](\d{1,2})[T ](\d{1,2}):(\d{2})(?::\d{2})?(?:\s*(AM|PM|am|pm))?/i);
        if (ymdMatch) {
            let year = ymdMatch[1];
            let month = String(ymdMatch[2]).padStart(2, '0');
            let day = String(ymdMatch[3]).padStart(2, '0');
            let t = parse24HourParts(ymdMatch[4], ymdMatch[5], ymdMatch[6]);
            return `${year}-${month}-${day}T${t.h}:${t.m}`;
        }

        // Match time only: HH:mm with optional seconds and AM/PM
        let timeOnlyMatch = str.match(/^(\d{1,2}):(\d{2})(?::\d{2})?(?:\s*(AM|PM|am|pm))?$/i);
        if (timeOnlyMatch) {
            let t = parse24HourParts(timeOnlyMatch[1], timeOnlyMatch[2], timeOnlyMatch[3]);
            let baseDate = '';
            if (fallbackBase && String(fallbackBase).includes('T')) {
                baseDate = String(fallbackBase).split('T')[0];
            } else if (fallbackBase && String(fallbackBase).includes('-')) {
                baseDate = String(fallbackBase).split(' ')[0];
            } else {
                let now = new Date();
                baseDate = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
            }
            return `${baseDate}T${t.h}:${t.m}`;
        }

        let d = new Date(str);
        if (!isNaN(d.getTime())) {
            let year = d.getFullYear();
            let month = String(d.getMonth() + 1).padStart(2, '0');
            let day = String(d.getDate()).padStart(2, '0');
            let hours = String(d.getHours()).padStart(2, '0');
            let minutes = String(d.getMinutes()).padStart(2, '0');
            return `${year}-${month}-${day}T${hours}:${minutes}`;
        }
        return '';
    }

    function formatTime(str) {
        if (!str) return '';
        str = String(str).trim();

        if (str.includes('T')) {
            let parts = str.split('T');
            if (parts[1]) str = parts[1];
        } else if (str.includes(' ')) {
            let parts = str.split(' ');
            if (parts[1]) str = parts[1] + (parts[2] ? ' ' + parts[2] : '');
        }

        let timeMatch = str.match(/(\d{1,2}):(\d{2})(?::\d{2})?(?:\s*(AM|PM|am|pm))?/i);
        if (timeMatch) {
            let t = parse24HourParts(timeMatch[1], timeMatch[2], timeMatch[3]);
            return `${t.h}:${t.m}`;
        }

        let d = new Date(str);
        if (!isNaN(d.getTime())) {
            let hours = String(d.getHours()).padStart(2, '0');
            let minutes = String(d.getMinutes()).padStart(2, '0');
            return `${hours}:${minutes}`;
        }
        return '';
    }

    function format24HourTime(d) {
        if (!d || isNaN(d.getTime())) return '';
        let hours = String(d.getHours()).padStart(2, '0');
        let minutes = String(d.getMinutes()).padStart(2, '0');
        let seconds = String(d.getSeconds()).padStart(2, '0');
        return `${hours}:${minutes}:${seconds}`;
    }

    $("#buttons-datatables").on("click", ".edit-element", function(e) {
        e.preventDefault();
        var model_id = $(this).attr("data-id");
        var url = "{{ route('slip_details', ':model_id') }}";

        // Ensure Officer and Employee fields start cleared
        $("#editForm input[name='officer_name_present_at_last_moment'], #editForm #officer_name_present_at_last_moment").val('');
        $("#editForm input[name='vardi_officer_name'], #editForm #vardi_officer_name").val('');
        $("#editForm input[name='vardi_employee_name'], #editForm #vardi_employee_name").val('');
        // Ensure Total time worked on site and hours minutes fields start cleared (no auto fill, allow manual entry)
        $("#editForm input[name='total_time'], #editForm #total_time").val('');
        $("#editForm input[name='total_hour'], #editForm #total_hour").val('');

        $.ajax({
            url: url.replace(':model_id', model_id),
            type: 'GET',
            data: {
                '_token': "{{ csrf_token() }}"
            },
            success: function(data, textStatus, jqXHR) {
                editFormBehaviour();
                if (!data.error && data.slip_data) {
                    var slip = data.slip_data;
                    var workers = data.worker_data || [];

                    // 1. Slip ID
                    $("#editForm input[name='edit_model_id_new']").val(slip.slip_id || '');

                    // 2. Caller / Vardi Details
                    $("#editForm input[name='vardi_name']").val(slip.caller_name || '');
                    $("#editForm input[name='vardi_contact_no']").val(slip.caller_mobile_no || '');
                    $("#editForm input[name='vardi_place']").val(slip.incident_location_address || '');

                    if (slip.incident_reason) {
                        $("#editForm input[name='vardi_approximate']").val(slip.incident_reason);

                        // Also attempt matching vardi_uniform_type dropdown if present
                        let reason = slip.incident_reason.trim();
                        if ($("#editForm select[name='vardi_uniform_type'] option[value='" + reason + "']").length > 0) {
                            $("#editForm select[name='vardi_uniform_type']").val(reason);
                        } else if (reason.toLowerCase().includes('fire') || reason.includes('आग')) {
                            $("#editForm select[name='vardi_uniform_type']").val('आग');
                        }
                    }

                    // 3. Call Date & Time -> vardi_time (कॉल तारीख आणि वेळ - 24 hr)
                    let callTimeFormatted = formatDateTimeLocal(slip.call_time || slip.slip_date);
                    if (callTimeFormatted) {
                        $("#editForm input[name='vardi_time'], #editForm #vardi_time").val(callTimeFormatted);
                    }

                    // 4. Vehicle Departure Date & Time -> first_vehicle_departing_date_time (वाहन सुटण्याची तारीख आणि वेळ - 24 hr)
                    let depTimeFormatted = formatDateTimeLocal(slip.vehicle_departure_time, callTimeFormatted);
                    if (depTimeFormatted) {
                        $("#editForm input[name='first_vehicle_departing_date_time'], #editForm #first_vehicle_departing_date_time").val(depTimeFormatted);
                    }

                    // 5. Vehicle Arrival DateTime -> time_of_arrival_at_the_scene (वाहन घटनास्थळी पोहोचण्याची वेळ - 24 hr)
                    let arrTimeFormatted = formatDateTimeLocal(slip.vehicle_arrival_time, depTimeFormatted || callTimeFormatted);
                    if (arrTimeFormatted) {
                        $("#editForm input[name='time_of_arrival_at_the_scene'], #editForm #time_of_arrival_at_the_scene").val(arrTimeFormatted);
                    }

                    // 6. Time of departure from scene -> time_of_departure_from_scene (घटनास्थळी वाहन सोडलेली दिनांक व वेळ - 24 hr)
                    let depSceneFormatted = formatDateTimeLocal(slip.vehicle_departure_from_scene_time, arrTimeFormatted || depTimeFormatted || callTimeFormatted);
                    if (depSceneFormatted) {
                        $("#editForm input[name='time_of_departure_from_scene'], #editForm #time_of_departure_from_scene").val(depSceneFormatted);
                    }

                    // 7. Time of departure from scene -> vardi_leaving_time (घटनास्थळ सोडल्याची वेळ - 24 hr)
                    if (depSceneFormatted) {
                        $("#editForm input[name='vardi_leaving_time'], #editForm #vardi_leaving_time").val(depSceneFormatted);
                    }

                    // 8. Time of arrival at center -> vardi_return_time (केंद्रामध्ये आल्याची वेळ / घटनास्थळ वरून फायर स्टेशनला परत आल्याची वेळ - 24 hr)
                    let rawReturnTime = slip.vehicle_arrival_at_center_time || slip.vehicle_return_to_center_time || slip.vehicle_return_time || slip.vardi_return_time;
                    let returnTimeFormatted = formatDateTimeLocal(rawReturnTime, depSceneFormatted || arrTimeFormatted || depTimeFormatted || callTimeFormatted);
                    if (returnTimeFormatted) {
                        $("#editForm input[name='vardi_return_time'], #editForm #vardi_return_time").val(returnTimeFormatted);
                    }

                    // 9. Total Distance In KM -> distance, vardi_km, vardi_total_distance (एकूण अतंर)
                    if (slip.total_distance !== null && slip.total_distance !== undefined && slip.total_distance !== '') {
                        $("#editForm input[name='distance'], #editForm #distance").val(slip.total_distance);
                        $("#editForm input[name='vardi_km'], #editForm #vardi_km").val(slip.total_distance);
                        $("#editForm input[name='vardi_total_distance'], #editForm #vardi_total_distance").val(slip.total_distance);
                    }

                    // 10. Pumping hours -> vardi_pump_run (पंपिंग तास)
                    var $pumpInput = $("#editForm input[name='vardi_pump_run'], #editForm #vardi_pump_run");
                    if (slip.pumping_hours !== null && slip.pumping_hours !== undefined && String(slip.pumping_hours).trim() !== '') {
                        $pumpInput.val(slip.pumping_hours);
                        if ($pumpInput[0]) $pumpInput[0].dataset.autoCalculated = 'false';
                    } else {
                        if ($pumpInput[0]) $pumpInput[0].dataset.autoCalculated = 'true';
                    }

                    // 11. Officer & Employee details should NOT be auto-filled
                    $("#editForm input[name='officer_name_present_at_last_moment'], #editForm #officer_name_present_at_last_moment").val('');
                    $("#editForm input[name='vardi_officer_name'], #editForm #vardi_officer_name").val('');
                    $("#editForm input[name='vardi_employee_name'], #editForm #vardi_employee_name").val('');

                    // 12. Total time worked on site & hours minutes should NOT be auto-filled (manual entry by admin and user)
                    $("#editForm input[name='total_time'], #editForm #total_time").val('');
                    $("#editForm input[name='total_hour'], #editForm #total_hour").val('');
                    if (typeof updateTotalTime === 'function') {
                        updateTotalTime();
                    }
                    $("#editForm input[name='time_of_arrival_at_the_scene']").trigger('change');
                    $("#editForm input[name='time_of_departure_from_scene']").trigger('change');
                    $("#editForm input[name='vardi_leaving_time']").trigger('change');
                } else if (data.error) {
                    alert(data.error);
                }
            },
            error: function(error, jqXHR, textStatus, errorThrown) {
                alert("Something went wrong");
            },
        });
    });
</script>

{{-- store vardi ahaval --}}
<script>
    $(document).ready(function() {
        $('#editSubmit').on('click', function(e) {
            console.log("Submit button clicked!");
        });

        function displayVardiErrors(errors) {
            $('.error-text').text('');
            $('.form-control').removeClass('is-invalid');
            let firstErr = null;

            console.error("=== FORM VALIDATION ERRORS ===", errors);
            $.each(errors, function(field, messages) {
                console.warn("Validation error on field [" + field + "]:", messages);
                let cleanField = field.replace(/\.\d+/g, '').replace('[]', '');
                $('.' + cleanField + '_err').text(Array.isArray(messages) ? messages[0] : messages);
                let $input = $("#editForm [name='" + cleanField + "'], #editForm [name='" + field + "'], #editForm #" + cleanField);
                $input.addClass('is-invalid');
                if (!firstErr && $input.length && $input.is(':visible')) {
                    firstErr = $input;
                }
            });

            if (firstErr) {
                $('html, body').animate({ scrollTop: firstErr.offset().top - 120 }, 400);
                firstErr.focus();
            }
        }

        // Auto-correct datetime-local if year has more than 4 digits (e.g. 82026 -> 2026)
        $('#editForm, #additional-help-store, #store-occurance-book').on('input change blur', 'input[type="datetime-local"]', function() {
            let val = $(this).val();
            if (val) {
                let match = val.match(/^(\d{5,})(-\d{2}-\d{2}.*)$/);
                if (match) {
                    let fixedYear = match[1].slice(-4);
                    $(this).val(fixedYear + match[2]);
                }
                $(this).removeClass('is-invalid');
                let name = $(this).attr('name');
                if (name) {
                    let clean = name.replace('[]', '');
                    $('.' + clean + '_err').text('');
                }
            }
        });

        // submitting form
        $('#editForm').submit(function(event) {
            // Prevent the default form submission
            event.preventDefault();
            console.log("Form submit event triggered!");

            // Clear previous errors
            $('.error-text').text('');
            $('.form-control').removeClass('is-invalid');

            // Client-side verification for valid 4-digit years in datetime fields
            let hasDateError = false;
            let firstDateErrField = null;
            $(this).find('input[type="datetime-local"]').each(function() {
                let val = $(this).val();
                let name = $(this).attr('name');
                if (val) {
                    let yearMatch = val.match(/^(\d+)-/);
                    if (!yearMatch || yearMatch[1].length !== 4 || parseInt(yearMatch[1]) < 1900 || parseInt(yearMatch[1]) > 2099) {
                        let cleanName = name ? name.replace('[]', '') : '';
                        $('.' + cleanName + '_err').text('कृपया वैध तारीख आणि वेळ निवडा (वर्ष ४ अंकी असावे) / Please select a valid date & time.');
                        $(this).addClass('is-invalid');
                        hasDateError = true;
                        if (!firstDateErrField) firstDateErrField = $(this);
                    }
                }
            });

            if (hasDateError) {
                if (firstDateErrField) {
                    $('html, body').animate({ scrollTop: firstDateErrField.offset().top - 120 }, 400);
                    firstDateErrField.focus();
                }
                return false;
            }

            // Serialize the form data
            var formData = $(this).serialize();
            console.log("Form data being sent:", formData);

            // Make an AJAX request
            $.ajax({
                url: $(this).attr('action'), // Get the form action attribute
                type: 'POST',
                data: formData,
                success: function(data) {
                    console.log("Server response:", data);
                    if (!data.error2) {
                        if (data.errors) {
                            displayVardiErrors(data.errors);
                        } else if (data.success) {
                            console.log("Submission successful:", data.success);
                            swal("Successful!", data.success, "success")
                                .then((action) => {
                                    window.location.href = '{{ route('vardi_ahaval_list') }}';
                                });
                        }
                    } else {
                        console.error("Server error:", data.error2);
                        swal("Error!", data.error2, "error");
                    }
                },
                statusCode: {
                    422: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            displayVardiErrors(xhr.responseJSON.errors);
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            swal("Validation Error", xhr.responseJSON.message, "error");
                        }
                    },
                    500: function(xhr) {
                        let msg = "Something went wrong please try again";
                        if (xhr.responseJSON && xhr.responseJSON.error2) {
                            msg = xhr.responseJSON.error2;
                        }
                        swal("Error occured!", msg, "error");
                    }
                },
                error: function(xhr) {
                    if (xhr.status !== 422 && xhr.status !== 500) {
                        console.error("AJAX Error:", xhr);
                        swal("Error!", "Something went wrong please try again", "error");
                    }
                }
            });
        });
    });
</script>

{{-- vardi ahval pdf --}}
<script>
    $(document).ready(function() {
        $('.pdf-element').on('click', function() {
            var slipId = $(this).data('id');

            // Make an Ajax request to generate the PDF
            $.ajax({
                url: '/generate-vardi-ahaval-pdf/' + slipId,
                method: 'GET',
                success: function(response) {
                    // If the PDF is generated successfully, show a confirmation
                    console.log('PDF generated successfully');
                    if (confirm('PDF generated successfully. Do you want to open it?')) {
                        // Open the PDF in a new tab or window
                        window.open(response.pdfUrl, '_blank');
                    }
                },
                error: function(error) {
                    console.error('Error generating PDF', error);
                    alert('Error generating PDF. Please try again.');
                }
            });
        });
    });
</script>

{{-- time calculation --}}
<script>
    // Get the input elements for site arrival and departure
    var vehicleArrivalAtScene = document.getElementById('time_of_arrival_at_the_scene');
    var timeOfDeparture = document.getElementById('time_of_departure_from_scene');
    var vardiLeavingTime = document.getElementById('vardi_leaving_time');
    var totalTimeInput = document.getElementById('total_time');
    var totalHourInput = document.getElementById('total_hour');
    var pumpRunInput = document.getElementById('vardi_pump_run');

    if (pumpRunInput) {
        pumpRunInput.addEventListener('input', function() {
            this.dataset.autoCalculated = 'false';
        });
    }

    // Attach event listeners to detect changes in the arrival and departure fields
    if (vehicleArrivalAtScene) {
        vehicleArrivalAtScene.addEventListener('change', updateTotalTime);
        vehicleArrivalAtScene.addEventListener('input', updateTotalTime);
    }
    if (timeOfDeparture) {
        timeOfDeparture.addEventListener('change', updateTotalTime);
        timeOfDeparture.addEventListener('input', updateTotalTime);
    }
    if (vardiLeavingTime) {
        vardiLeavingTime.addEventListener('change', updateTotalTime);
        vardiLeavingTime.addEventListener('input', updateTotalTime);
    }

    // Also jQuery event listeners on form inputs
    $(document).on('change input', "#editForm input[name='time_of_arrival_at_the_scene'], #editForm input[name='time_of_departure_from_scene'], #editForm input[name='vardi_leaving_time']", function() {
        updateTotalTime();
    });

    function updateTotalTime() {
        var arrivalElem = document.getElementById('time_of_arrival_at_the_scene') || document.querySelector("#editForm input[name='time_of_arrival_at_the_scene']");
        var departureElem = document.getElementById('time_of_departure_from_scene') || document.querySelector("#editForm input[name='time_of_departure_from_scene']");
        var leavingElem = document.getElementById('vardi_leaving_time') || document.querySelector("#editForm input[name='vardi_leaving_time']");
        var totalTimeElem = document.getElementById('total_time') || document.querySelector("#editForm input[name='total_time']");
        var totalHourElem = document.getElementById('total_hour') || document.querySelector("#editForm input[name='total_hour']");
        var pumpElem = document.getElementById('vardi_pump_run') || document.querySelector("#editForm input[name='vardi_pump_run']");

        var startVal = arrivalElem && arrivalElem.value ? arrivalElem.value : '';
        var endVal = (departureElem && departureElem.value) ? departureElem.value : (leavingElem && leavingElem.value ? leavingElem.value : '');

        if (!startVal || !endVal) return;

        // Get the values from the input fields
        var startTime = new Date(startVal);
        var endTime = endVal.includes('T')
            ? new Date(endVal)
            : new Date(`${startVal.split('T')[0]}T${endVal}`);

        if (isNaN(startTime.getTime()) || isNaN(endTime.getTime())) return;

        // Check if end date is earlier than start date (yesterday's start date and today's end date / midnight crossing)
        if (endTime < startTime) {
            // Adjust the end date to tomorrow
            endTime.setDate(endTime.getDate() + 1);
        }

        // Calculate the time difference
        var timeDiff = endTime - startTime;

        var dateObject = new Date(startTime);
        var dateObjectTwo = new Date(endTime);

        // Strict 24-hour format without AM/PM
        var timeone = format24HourTime(dateObject);
        var timetwo = format24HourTime(dateObjectTwo);

        // Total time worked on site & hours minutes are NOT auto-filled; allow manual entry by admin and user
        if (!isNaN(timeDiff) && timeDiff >= 0) {
            var formattedDiff = formatTimeDifference(timeDiff);

            // Auto-update Pumping hours (पंपिंग तास) if not manually specified
            if (pumpElem && (!pumpElem.value || pumpElem.dataset.autoCalculated === 'true')) {
                pumpElem.value = formattedDiff;
                pumpElem.dataset.autoCalculated = 'true';
            }
        }
    }

    function formatTimeDifference(timeDiff) {
        // Format the time difference in HH:mm 24-hour format
        var hours = Math.floor(timeDiff / 3600000);
        var minutes = Math.floor((timeDiff % 3600000) / 60000);
        return (hours < 10 ? '0' : '') + hours + ':' + (minutes < 10 ? '0' : '') + minutes;
    }
</script>

<script>
    document.getElementById('is_in_panvel').addEventListener('change', function() {
        var addressDiv = document.getElementById('addressDiv');
        if (this.value === 'No') {
            addressDiv.style.display = 'block';
        } else {
            addressDiv.style.display = 'none';
        }
    });
</script>

{{-- add more functionlity for rescures name --}}
<script>
    document.getElementById('add-field').addEventListener('click', function() {
        var additionalDiv = document.getElementById('additional-fields');
        var newInputField = document.createElement('div');
        newInputField.className = 'mb-3 row';
        newInputField.innerHTML = `
            <div class="col-md-3">
                <input class="form-control" name="male_name[]" type="text" placeholder="Enter Name">
                <span class="text-danger error-text male_name_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="male_age[]" type="number" placeholder="Enter Age">
            </div>
            <div class="col-md-3">
                <input class="form-control" name="women_name[]" type="text" placeholder="Enter Name">
                <span class="text-danger error-text women_name_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="women_age[]" type="number" placeholder="Enter Age">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-photo">Remove</button>
            </div>
        `;
        additionalDiv.appendChild(newInputField);

        // Add event listener to the remove button
        newInputField.querySelector('.remove-photo').addEventListener('click', function() {
            additionalDiv.removeChild(newInputField);
        });
    });

    // two
    document.getElementById('add-field-two').addEventListener('click', function() {
        var additionalDiv = document.getElementById('additional-fields-two');
        var newInputField = document.createElement('div');
        newInputField.className = 'mb-3 row';
        newInputField.innerHTML = `
            <div class="col-md-3">
                <input class="form-control" name="male_name_two[]" placeholder="Enter Name" type="text">
                <span class="text-danger error-text male_name_two_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="male_age_two[]" placeholder="Enter Age" type="number">
            </div>
            <div class="col-md-3">
                <input class="form-control" name="women_name_two[]" placeholder="Enter Name" type="text">
                <span class="text-danger error-text women_name_two_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="women_age_two[]" placeholder="Enter Age" type="number">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-photo">Remove</button>
            </div>
        `;
        additionalDiv.appendChild(newInputField);

        // Add event listener to the remove button
        newInputField.querySelector('.remove-photo').addEventListener('click', function() {
            additionalDiv.removeChild(newInputField);
        });
    });

    // three
    document.getElementById('add-field-three').addEventListener('click', function() {
        var additionalDiv = document.getElementById('additional-fields-three');
        var newInputField = document.createElement('div');
        newInputField.className = 'mb-3 row';
        newInputField.innerHTML = `
            <div class="col-md-3">
                <input class="form-control" name="male_name_three[]" placeholder="Enter Name" type="text">
                <span class="text-danger error-text male_name_three_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="male_age_three[]" placeholder="Enter Age" type="number">
            </div>
            <div class="col-md-3">
                <input class="form-control" name="women_name_three[]" placeholder="Enter Name" type="text">
                <span class="text-danger error-text women_name_three_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="women_age_three[]" placeholder="Enter Age" type="number">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-photo">Remove</button>
            </div>
        `;
        additionalDiv.appendChild(newInputField);

        // Add event listener to the remove button
        newInputField.querySelector('.remove-photo').addEventListener('click', function() {
            additionalDiv.removeChild(newInputField);
        });
    });

    // four
    document.getElementById('add-field-four').addEventListener('click', function() {
        var additionalDiv = document.getElementById('additional-fields-four');
        var newInputField = document.createElement('div');
        newInputField.className = 'mb-3 row';
        newInputField.innerHTML = `
            <div class="col-md-3">
                <input class="form-control" name="male_name_four[]" placeholder="Enter Name" type="text">
                <span class="text-danger error-text male_name_four_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="male_age_four[]" placeholder="Enter Age" type="number">
            </div>
            <div class="col-md-3">
                <input class="form-control" name="women_name_four[]" placeholder="Enter Name" type="text">
                <span class="text-danger error-text women_name_four_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="women_age_four[]" placeholder="Enter Age" type="number">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-photo">Remove</button>
            </div>
        `;
        additionalDiv.appendChild(newInputField);

        // Add event listener to the remove button
        newInputField.querySelector('.remove-photo').addEventListener('click', function() {
            additionalDiv.removeChild(newInputField);
        });
    });

    // five
    document.getElementById('add-field-five').addEventListener('click', function() {
        var additionalDiv = document.getElementById('additional-fields-five');
        var newInputField = document.createElement('div');
        newInputField.className = 'mb-3 row';
        newInputField.innerHTML = `
            <div class="col-md-3">
                <input class="form-control" name="male_name_five[]" placeholder="Enter Name" type="text">
                <span class="text-danger error-text male_name_five_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="male_age_five[]" placeholder="Enter Age" type="number">
            </div>
            <div class="col-md-3">
                <input class="form-control" name="women_name_five[]" placeholder="Enter Name" type="text">
                <span class="text-danger error-text women_name_five_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="women_age_five[]" placeholder="Enter Age" type="number">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-photo">Remove</button>
            </div>
        `;
        additionalDiv.appendChild(newInputField);

        // Add event listener to the remove button
        newInputField.querySelector('.remove-photo').addEventListener('click', function() {
            additionalDiv.removeChild(newInputField);
        });
    });

    // six
    document.getElementById('add-field-six').addEventListener('click', function() {
        var additionalDiv = document.getElementById('additional-fields-six');
        var newInputField = document.createElement('div');
        newInputField.className = 'mb-3 row';
        newInputField.innerHTML = `
            <div class="col-md-3">
                <input class="form-control" name="male_name_six[]" placeholder="Enter Name" type="text">
                <span class="text-danger error-text male_name_six_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="male_age_six[]" placeholder="Enter Age" type="number">
            </div>
            <div class="col-md-3">
                <input class="form-control" name="women_name_six[]" placeholder="Enter Name" type="text">
                <span class="text-danger error-text women_name_six_err"></span>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="women_age_six[]" placeholder="Enter Age" type="number">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-photo">Remove</button>
            </div>
        `;
        additionalDiv.appendChild(newInputField);

        // Add event listener to the remove button
        newInputField.querySelector('.remove-photo').addEventListener('click', function() {
            additionalDiv.removeChild(newInputField);
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#vardi_contact_no').on('input', function() {
            let mobile = $(this).val();

            // Restrict input length to 10 digits
            if (mobile.length > 10) {
                $(this).val(mobile.substring(0, 10));
            }

            // Validate if input is exactly 10 digits
            if (mobile.length === 10 && !/^\d{10}$/.test(mobile)) {
                $('.vardi_contact_no_err').text('Invalid mobile number.');
            } else {
                $('.vardi_contact_no_err').text('');
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const field = document.getElementById('possible_cause_of_fire');
        const now = new Date();
        const localISOTime = now.toISOString().slice(0, 16); // Format: YYYY-MM-DDTHH:MM
        field.value = localISOTime;
    });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {

    const spaceLossSelect = document.getElementById('space_loss');
    const editForm = document.getElementById('editForm');

    if (!spaceLossSelect || !editForm) return;

    // ✅ All fields required when "अस्सल"
    const requiredFieldIds = [

        // Main Info
        'vardi_name', 'vardi_contact_no', 'vardi_place',
        'first_vehicle_departing_date_time',
        'time_of_arrival_at_the_scene',
        'distance', 'vardi_km',
        'vardi_construction', 'vardi_insurance',
        'vardi_uniform_type', 'vardi_approximate', 'reason_of_fire',

        // Financial
        'direct_financial_loss',
        'financial_loss_saved',
        'structural_damage_to_build',

        // Details
        'property_description',
        // 'possible_cause_of_fire',
        'officer_name_present_at_last_moment',
        'time_of_departure_from_scene',
        'total_time',
        // 'total_hour',
        'vardi_time',
        'vardi_leaving_time',
        'vardi_return_time',
        'vardi_total_distance',
        'vardi_pump_run',
        'vardi_officer_name',
        'vardi_employee_name',

        // 🔹 Rescue Section Counts
        'male_one', 'woman_one',
        'male_two', 'woman_two',
        'male_three', 'woman_three',

        // 🔹 Deceased Section
        'deceased_male', 'deceased_woman',

        // 🔹 Injured Section
        'wounded_male', 'wounded_woman',

        // 🔹 Casualty Section
        'casualty_male', 'casualty_woman',

        // Book
        'book_no',
        'page_no'
    ];

    function toggleValidation() {

        const isBogus = spaceLossSelect.value === 'बोगस';

        requiredFieldIds.forEach(id => {

            const element = document.getElementById(id);
            if (!element) return;

            const label = document.querySelector(`label[for="${id}"]`);
            const star = label ? label.querySelector('.text-danger') : null;

            if (isBogus) {
                element.removeAttribute('required');
                element.classList.remove('is-invalid');
                if (star) star.style.display = 'none';
                // Clear error message text added by Mayur
                const errorSpan = document.querySelector('.' + id + '_err');
                if (errorSpan) errorSpan.textContent = '';
            } else {
                element.setAttribute('required', 'required');
                if (star) star.style.display = 'inline';
            }
        });
    }

    spaceLossSelect.addEventListener('change', toggleValidation);
    toggleValidation();
});
</script>
