@extends('admin.vwAdminMaster')

@section('content')

<style type="text/css">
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

    /*  Nestable  */
    a {
      text-decoration: none !important;
    }

    .dd3-content,
    .panel-heading {
      cursor: pointer;
      cursor: hand;
    }

    .dd3-handle {
      cursor: move;
    }

    textarea {
      resize: none;
    }

    #nestable {
      float: none;
    }

    .dd-item {
      position: relative;
    }

    .dd-item .jTrashNestable {
      position: absolute !important;
      top: 0;
      right: 0;
      float: none;
      text-indent: 0;
    }
</style>

<!-- Include Nestable CSS -->
<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/nestable2/1.6.0/jquery.nestable.min.css" rel="stylesheet"> -->
<!-- <link rel="stylesheet" type="text/css" href="https://s3-us-west-2.amazonaws.com/s.cdpn.io/102306/jquery.nestable.css"> -->
<link rel="stylesheet" type="text/css" href="{{ asset('public/backend') }}/css/jquery.nestable.css">

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
    <div id="kt_app_content_container" class="app-container  container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Configure - {{ $menuData->name }}</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminMenu') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update_menu" class="form" action="{{ route('adminDoUpdateMenuData') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            <div class="col-lg-9">
                                <label class="col-form-label fw-semibold fs-6">Select Menu Item</label>
                                <select class="form-select mb-2" name="menuItem" data-allow-clear="true" data-control="select2" data-hide-search="false" data-placeholder="Select Menu Item">
                                    <option value="">Select Menu Item</option>
                                    @if(!empty($menuItems))
                                    @foreach($menuItems as $menuItem)
                                        @php
                                            $isMegaMenu = '';
                                            $isClickable = '';
                                            if($menuItem->megamenu) {
                                                $isMegaMenu = "- Mega Menu";
                                            }

                                            if($menuItem->clickable) {
                                                $isClickable = "- Clickable";
                                            }
                                        @endphp
                                        <option value="{{ $menuItem->id }}">{{ $menuItem->name .' '. $isMegaMenu .' '. $isClickable }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="menuItemErr" class="text-danger"></span>
                                <span id="menuDataErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-3">
                                <label class="col-form-label fw-semibold fs-6">Action</label>
                                <div>
                                    <button id="addMenuItem" type="button" class="btn btn-primary">Add</button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-6">
                            <div class="dd" id="nestable">
                              <ol class="dd-list outer">
                                  @if(!empty($menuList))
                                    @foreach ($menuList as $item)
                                        @include('admin.components.menuItem', ['item' => $item])
                                    @endforeach
                                  @endif
                              </ol>
                            </div>
                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <textarea style="display: none;" name="menuData" id="nestable-output"></textarea>

                        <input type="hidden" name="id" value="{{ $menuData->id }}">

                        <button type="submit" class="btn btn-primary" id="kt_form_update_menu_submit">
                            <span class="indicator-label">Submit</span>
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

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    <!-- Include Nestable JS -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/nestable2/1.6.0/jquery.nestable.min.js"></script> -->
    <!-- <script type="text/javascript" src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/102306/jquery.nestable2.js"></script> -->
    <script type="text/javascript" src="{{ asset('public/backend') }}/js/jquery.nestable2.js"></script>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">
        // activate nestable
        $('#nestable').nestable({
            expandBtnHTML: '<button type="button" class="dd-hide" data-action="expand">Expand></button>',
            collapseBtnHTML: '<button type="button" class="dd-hide" data-action="collapse">Collapse</button>',
            maxDepth: 4
          })
          .on('change', updateOutput);

        $("#nestable").on("change", () => {
            updateOutput($('#nestable').data('output', $('#nestable-output')));
        });

        var updateOutput = function(e) {
          var list = e.length ? e : $(e.target),
            output = list.data('output');

          if (window.JSON) {
            if(list.nestable('serialize').length) {
                // output.html(window.JSON.stringify(list.nestable('serialize')));
                output.val(window.JSON.stringify(list.nestable('serialize')));
            } else {
                output.val('');
            }
          } else {
            //output.html('JSON browser support required for this demo.');
            output.val('');
          }
        };

        // // Add menu item
        $('#addMenuItem').on('click', function() {
            var menuId = $('select[name="menuItem"]').val();
            var menuName = $('select[name="menuItem"] option:selected').text();

            if (menuId) {
              var uid = (new Date().getTime()).toString(36);
              $('ol.outer').append(`
                <li class="dd-item dd3-item" data-mid="${menuId}" data-id="${uid}"><div class="dd-handle dd3-handle">Drag</div><div class="dd3-content">${menuName}</div><button class="jTrashNestable" type="button"><i class="fa fa-trash"></i></button></li>
              `);
              updateOutput($('#nestable').data('output', $('#nestable-output')));

            } else {
                //alert('Please select a menu item.');
                $("#menuItemErr").html("Please select a menu item.");

                var timeout = setTimeout(function() {
                    $("#menuItemErr").html("");
                    clearTimeout(timeout);
                }, 3000);
            }
        });

        // output initial serialised data
        updateOutput($('#nestable').data('output', $('#nestable-output')));

        $(document).on('click', '.jTrashNestable', function() {
          var li = $(this).closest('.dd-item')
          if (li.has("ol").length) {
            var children = li.find('li');
            li.replaceWith(children);
          } else {
            li.remove();
          }
          updateOutput($('#nestable').data('output', $('#nestable-output')));
        });

        // function updateTextarea() {
        //     let menuData = {!! json_encode($menuData->data ?? []) !!}; // Ensure it's an array
        //     $("#nestable-output").val(JSON.stringify(menuData, null, 2)); // Pretty format
        // }

        // updateTextarea();


        dataUrl = '{{ route("getAdminMenu") }}';
    </script>
    <script src="{{ asset('public/backend/js/admin/menu.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection