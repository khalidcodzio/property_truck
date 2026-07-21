@extends('admin.vwAdminMaster')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<style type="text/css">

    .highlight {
        padding: unset !important;
    }

    .border {
        padding: 10px;
    }

    .section-row {
        border: 1px solid gray;
        border-radius: 10px;
        padding: 2rem 1rem;
        width: 98%;
        margin: auto;
    }
    
    main {
      position: relative;
      width: 100%;
      min-height: 100vh;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    #sortable {
      position: relative;
      display: flex;
      flex-direction: row;
      align-items: center;
      justify-content: left;
      width: 80%;
      height: 200px;
/*      margin: 0 10%;*/
    }
    #sortable .draggable {
      width: 200px;
      height: 200px;
      cursor: grab;
      display: flex;
      align-items: center;
      justify-content: left;
      font-size: 72px;
      margin: 0 5px;
      color: #fff;
    }
    #sortable .black {
      background: black;
    }


    #stories-div > div{
        position:relative;
    }

    #journey-div > div{
        position:relative;
    }

    #team-div > div{
        position:relative;
    }

    #addMoreJourneyBtn, #addMoreTeamBtn {
        display: inline-block;
        width: fit-content;
    }

    .remove-recent-awards{
        width: 38px;
        height: 38px;
        position: absolute;
         background: #fff; 
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        color: red;
        border: 1px solid red;
        border-radius: 100%;
        right: -14px;
        top: -14px;
    }

    .remove-customer-stories {
        width: 38px;
        height: 38px;
        position: absolute;
         background: #fff; 
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        color: red;
        border: 1px solid red;
        border-radius: 100%;
        right: -14px;
        top: -14px;
    }

    #stories-div {
        justify-content: space-between;
        display: grid;
        grid-template-columns: 22.5% 22.5% 22.5% 22.5%;
        gap: 2%;
    }

    .stories-inner-div {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .stories-inner-sub-div {
        display: block;
        text-align: center;
        margin: 16px 0;
    }
</style>

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
    <div id="kt_app_content_container" class="app-container container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Lead Details</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminLead') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <div class="card-body border-top p-9">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <th>Enquiry Type</th>
                                <td>{{ ucwords($lead->enquiryType) }}</td>
                            </tr>
                            <tr>
                                <th>Project/Property Title</th>
                                <td><a target="_blank" href="{{ $viewUrl }}">{{ $propertyData->title }}</a></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $lead->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $lead->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                                <td>{{ $lead->phone }}</td>
                            </tr>
                            <tr>
                                <th>Page</th>
                                <td>{{ $lead->page }}</td>
                            </tr>
                            <tr>
                                <th>Message</th>
                                <td>{{ $lead->message }}</td>
                            </tr>
                            <tr>
                                <th>Date</th>
                                <td>{{ date('d-m-Y', strtotime($lead->created_at)) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
    
    <!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script> -->

    <script type="text/javascript"></script>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">
        dataUrl = '{{ route("getAdminSolution") }}';
    </script>
    <script src="{{ asset('public/backend/js/admin/project.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection