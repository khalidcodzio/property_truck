@extends('admin.vwAdminMaster')

@section('content')

<style type="text/css">

    th {
        font-weight: bold !important;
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
</style>

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
    <div id="kt_app_content_container" class="app-container  container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">View Property</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminProperty') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">       
                <div class="card-body border-top p-9">
                    <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateProperty') }}">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Property Id</th>
                                    <td>{{ $property->propertyId }}</td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $property->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $property->email }}</td>
                                </tr>
                                <tr>
                                    <th>Number</th>
                                    <td>{{ $property->number }}</td>
                                </tr>
                                <tr>
                                    <th>Title</th>
                                    <td>
                                        <input type="text" name="title" value="{{ $property->title }}" class="form-control">
                                        <span id="titleErr" class="text-danger"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Slug</th>
                                    <td>
                                        <input type="text" name="slug" value="{{ str_replace('-'.$property->propertyId, '', $property->slug); }}" class="form-control">
                                        <span id="slugErr" class="text-danger"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td>{{ $property->description }}</td>
                                </tr>
                                <tr>
                                    <th>Listing Type</th>
                                    <td>{{ ucwords($property->listingType) }}</td>
                                </tr>
                                <tr>
                                    <th>Country</th>
                                    <td>{{ $property->country->country }}</td>
                                </tr>
                                <tr>
                                    <th>State</th>
                                    <td>{{ $property->state->state }}</td>
                                </tr>
                                <tr>
                                    <th>City</th>
                                    <td>{{ $property->city->city }}</td>
                                </tr>
                                <tr>
                                    <th>Area</th>
                                    <td>
                                        @if($propertyNeighbourhoodList->count())
                                            @foreach($propertyNeighbourhoodList as $propertyNeighbourhood)
                                                <li>{{ $propertyNeighbourhood->neighbourhood->name }}</li>
                                            @endforeach
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Property Category</th>
                                    <td>{{ $property->category->name }}</td>
                                </tr>
                                <tr>
                                    <th>Property Type</th>
                                    <td>{{ $property->type->name }}</td>
                                </tr>
                                <tr>
                                    <th>Bedrooms</th>
                                    <td>{{ $property->bedrooms }}</td>
                                </tr>
                                <tr>
                                    <th>Bathrooms</th>
                                    <td>{{ $property->bathrooms }}</td>
                                </tr>
                                <tr>
                                    <th>Is Furnished?</th>
                                    <td>{{ $property->isFurnished? 'Yes':'No'; }}</td>
                                </tr>
                                <tr>
                                    <th>Listed By</th>
                                    <td>{{ ucwords($property->listedBy) }}</td>
                                </tr>
                                <tr>
                                    <th>Occupancy Status</th>
                                    <td>{{ ucwords($property->occupancyStatus) }}</td>
                                </tr>
                                <tr>
                                    <th>Covered Area</th>
                                    <td>{{ $property->coveredArea }}</td>
                                </tr>
                                <tr>
                                    <th>Total Size</th>
                                    <td>{{ $property->totalSize }}</td>
                                </tr>
                                <tr>
                                    <th>Unit</th>
                                    <td>{{ $property->units }}</td>
                                </tr>
                                <tr>
                                    <th>Price</th>
                                    <td>{{ $property->price }}</td>
                                </tr>
                                <tr>
                                    <th>Property Location</th>
                                    <td>{{ $property->propertyLocation }}</td>
                                </tr>
                                <tr>
                                    <th>Annual Community Fee</th>
                                    <td>{{ $property->acf }}</td>
                                </tr>
                                <tr>
                                    <th>Buyer Transfer Fee</th>
                                    <td>{{ $property->btf }}</td>
                                </tr>
                                <tr>
                                    <th>Seller Transfer Fee</th>
                                    <td>{{ $property->stf }}</td>
                                </tr>
                                <tr>
                                    <th>Maintenance Fee</th>
                                    <td>{{ $property->mf }}</td>
                                </tr>
                                <tr>
                                    <th>Amenities</th>
                                    <td>
                                        @if($propertyAmenityList->count())
                                            @foreach($propertyAmenityList as $propertyAmenity)
                                                <li>{{ $propertyAmenity->amenity->title }}</li>
                                            @endforeach
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Images</th>
                                    <td>
                                        @if(!empty($propertyImages))
                                            @foreach($propertyImages as $propertyImage)
                                                <img style="width: 200px" src="{{ url('public/'.$propertyImage->path) }}">
                                            @endforeach
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Youtube Url</th>
                                    <td>
                                        @if(!empty($youtubeUrl))
                                            <a target="_blank" class="btn btn-primary btn-sm" href="{{ $youtubeUrl }}">Open</a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>EID</th>
                                    <td>
                                        @if(!empty($eid))
                                            <a target="_blank" class="btn btn-primary btn-sm" href="{{ url('public/'.$eid) }}">Open</a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Passport</th>
                                    <td>
                                        @if(!empty($passport))
                                            <a target="_blank" class="btn btn-primary btn-sm" href="{{ url('public/'.$passport) }}">Open</a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Title Deed</th>
                                    <td>
                                        @if(!empty($titleDeed))
                                            <a target="_blank" class="btn btn-primary btn-sm" href="{{ url('public/'.$titleDeed) }}">Open</a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status</th>
                                    <td>{{ ucwords($property->status) }}</td>
                                </tr>
                                <tr>
                                    <th>Admin Status</th>
                                    <td>
                                        <div class="form-group col-md-3">
                                            <select name="adminStatus" class="form-control">
                                                <option {{ $property->adminStatus == 'approved'? 'selected':'' }} value="approved">Approved</option>
                                                <option {{ $property->adminStatus == 'pending'? 'selected':'' }} value="pending">Pending</option>
                                                <option {{ $property->adminStatus == 'reject'? 'selected':'' }} value="reject">Reject</option>
                                            </select>
                                            <span id="adminStatusErr" class="text-danger"></span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Admin Status Remark</th>
                                    <td>
                                        <div class="form-group col-md-3">
                                            <input type="text" name="statusRemark" class="form-control" value="{{ $property->statusRemark }}">
                                            <span id="statusRemarkErr" class="text-danger"></span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-end py-6 px-9">

                            <input type="hidden" name="id" value="{{ $property->id }}">

                            <button type="submit" class="btn btn-primary" id="kt_form_update_submit">
                                <span class="indicator-label">Update</span>
                                <span class="indicator-progress">
                                    Please wait...    
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">
        dataUrl = '{{ route("getAdminProperty") }}';
    </script>
    <script src="{{ asset('public/backend/js/admin/property.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection