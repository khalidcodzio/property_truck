@extends('admin.vwAdminMaster')

@section('content')

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
    <div id="kt_app_content_container" class="app-container  container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Details</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminContact') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form" class="form" action="">
                    <div class="card-body border-top p-9">

                       <table class="table table-bordered">
                            <tr>
                               <th>Name</th>
                               <td>{{ $contact->name }}</td>
                            </tr>
                            <tr>
                               <th>Email</th>
                               <td>{{ $contact->email ?? '-' }}</td>
                            </tr>
                            <tr>
                               <th>Phone</th>
                               <td>{{ $contact->phone }}</td>
                            </tr>
                            <tr>
                               <th>Enquiry Type</th>
                               <td>{{ $contact->enquiryType }}</td>
                            </tr>
                            <tr>
                               <th>Enquiry</th>
                               <td>{{ $contact->enquiry }}</td>
                            </tr>
                            <tr>
                               <th>Message</th>
                               <td>{{ $contact->message ?? '-' }}</td>
                            </tr>
                            <tr>
                               <th>Date & Time</th>
                               <td>{{ date('d-m-Y h:i:s A', strtotime($contact->created_at)); }}</td>
                            </tr>
                       </table>

                    </div>      
                </form>
            </div>
        </div>

    </div>
</div>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">
        dataUrl = '{{ route("getAdminContact") }}';        
    </script>
    <script src="{{ asset('public/backend/js/admin/contact.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection