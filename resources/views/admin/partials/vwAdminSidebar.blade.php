<div id="kt_app_sidebar" class="app-sidebar  flex-column " 
data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle"      
>
    <div class="app-sidebar-header d-none d-lg-flex px-6 pt-8 pb-4" id="kt_app_sidebar_header">    
        <button type="button" data-kt-element="selected" class="btn btn-outline btn-custom btn-flex w-100" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-start" data-kt-menu-offset="0px, -1px">
            <span class="flex-center flex-shrink-0 w-40px me-3">
                <img alt="Logo" src="{{ getImg(setting('admin_logo')); }}" data-kt-element="logo" class="h-30px"/>
            </span>    
           <!--  <span class="d-flex flex-column align-items-start flex-grow-1">
                <span class="fs-5 fw-bold text-white text-uppercase" data-kt-element="title">{{ setting('website_name') }}</span>
            </span>     -->    
        </button>
    </div>

    <!--begin::Navs-->
    <div class="app-sidebar-navs flex-column-fluid mx-2" id="kt_app_sidebar_navs">    
        <div 
        id="kt_app_sidebar_navs_wrappers" 
        class="hover-scroll-y my-2"        
        data-kt-scroll="true"
        data-kt-scroll-activate="true"
        data-kt-scroll-height="auto"     
        data-kt-scroll-dependencies="#kt_app_sidebar_header, #kt_app_sidebar_footer"
        data-kt-scroll-wrappers="#kt_app_sidebar_navs" 
        data-kt-scroll-offset="5px">
            <div id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false" class="menu menu-column menu-rounded menu-sub-indention menu-active-bg">

                @can('read', 'dashboard')
                <div class="menu-item here">            
                    <a href="{{ route('adminDashboard') }}" class="menu-link {{ $menu == 'dashboard'? 'active':''; }}">                
                        <span class="menu-icon">
                            <i class="ki-outline ki-home-2 fs-2"></i>                
                        </span>
                        <span class="menu-title">Dashboards</span>
                    </a>            
                </div>
                @endcan

                @can('read', 'media')
                <div class="menu-item here">            
                    <a href="{{ route('adminMedia') }}" class="menu-link {{ $menu == 'media'? 'active':''; }}">                
                        <span class="menu-icon">
                            <i class="ki-outline ki-picture fs-2"></i>                
                        </span>
                        <span class="menu-title">Media Manager</span>
                    </a>            
                </div>
                @endcan
                
                @if(can('read', 'users') || can('read', 'websiteUsers') || can('read', 'roles'))
                @php $cmsMenu = ['users', 'roles', 'websiteUsers']; @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">User Roles & Permissions</span>
                        <span  class="menu-arrow"></span>
                    </span>


                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'users')
                            <a class="menu-link"  href="{{ route('adminUsers') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Users</span>
                            </a>
                            @endcan

                            @can('read', 'websiteUsers')
                            <a class="menu-link"  href="{{ route('adminWebsiteUsers') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Website Users</span>
                            </a>
                            @endcan

                            @can('read', 'roles')
                            <a class="menu-link"  href="{{ route('adminRoles') }}" >
                                <span  class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Roles & Permissions</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'property'))
                @php $cmsMenu = ['property', 'propertyPage']; @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Property</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'property')
                            <a class="menu-link"  href="{{ route('adminProperty') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Property</span>
                            </a>
                            @endcan

                            @can('read', 'propertyPage')
                            <a class="menu-link"  href="{{ route('adminPropertyPage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Property Pages</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'propertyCategory'))
                @php $cmsMenu = ['propertyCategory']; @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Property Category</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'propertyCategory')
                            <a class="menu-link"  href="{{ route('adminPropertyCategory') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Property Category</span>
                            </a>
                            @endcan

                            @can('read', 'propertyCategory')
                            <a class="menu-link"  href="{{ route('adminAddPropertyCategory') }}" >
                                <span  class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Property Category</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'propertyType'))
                @php $cmsMenu = ['propertyType']; @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Property Type</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'propertyType')
                            <a class="menu-link"  href="{{ route('adminPropertyType') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Property Type</span>
                            </a>
                            @endcan

                            @can('read', 'propertyType')
                            <a class="menu-link"  href="{{ route('adminAddPropertyType') }}" >
                                <span  class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Property Type</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                

                @if(can('read', 'amenity'))
                @php $cmsMenu = ['amenity']; @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Amenities</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'amenity')
                            <a class="menu-link"  href="{{ route('adminAmenity') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Amenities</span>
                            </a>
                            @endcan

                            @can('read', 'amenity')
                            <a class="menu-link"  href="{{ route('adminAddAmenity') }}" >
                                <span  class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Amenity</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'country'))
                @php $cmsMenu = ['country']; @endphp
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Countries</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'country')
                            <a class="menu-link"  href="{{ route('adminCountry') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Countries</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif

                @if(can('read', 'state'))
                @php $cmsMenu = ['state']; @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Province</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'state')
                            <a class="menu-link"  href="{{ route('adminState') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Province</span>
                            </a>
                            @endcan

                            @can('read', 'state')
                            <a class="menu-link"  href="{{ route('adminAddState') }}" >
                                <span  class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Province</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'city'))
                @php $cmsMenu = ['city']; @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Cities</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'city')
                            <a class="menu-link"  href="{{ route('adminCity') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Cities</span>
                            </a>
                            @endcan

                            @can('read', 'city')
                            <a class="menu-link"  href="{{ route('adminAddCity') }}" >
                                <span  class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add City</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'area'))
                @php $cmsMenu = ['area']; @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Neighbourhood/Area</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'area')
                            <a class="menu-link"  href="{{ route('adminArea') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Neighbourhood/Area</span>
                            </a>
                            @endcan

                            @can('read', 'area')
                            <a class="menu-link"  href="{{ route('adminAddArea') }}" >
                                <span  class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Neighbourhood/Area</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'project'))
                @php
                    $menuList = ['projects'];
                @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $menuList))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Projects</span>
                        <span  class="menu-arrow"></span>
                    </span>


                    <div  class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'project')
                            <a class="menu-link"  href="{{ route('adminProject') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Projects</span>
                            </a>
                            @endcan

                            @can('read', 'project')
                            <a class="menu-link"  href="{{ route('adminAddProject') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Project</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'lead'))
                @php
                    $menuList = ['leads'];
                @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $menuList))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Leads</span>
                        <span  class="menu-arrow"></span>
                    </span>


                    <div  class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'lead')
                            <a class="menu-link"  href="{{ route('adminLead') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Leads</span>
                            </a>
                            @endcan
                                                        
                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'enquiry'))
                @php
                    $menuList = ['enquiries'];
                @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $menuList))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Enquiry</span>
                        <span  class="menu-arrow"></span>
                    </span>


                    <div  class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'enquiry')
                            <a class="menu-link"  href="{{ route('adminEnquiry') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Enquiry</span>
                            </a>
                            @endcan
                                                        
                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'redirect'))
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ ($menu == 'redirect')? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Redirection</span>
                        <span  class="menu-arrow"></span>
                    </span>


                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'redirect')
                            <a class="menu-link"  href="{{ route('adminRedirect') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Redirection</span>
                            </a>
                            @endcan

                            @can('read', 'redirect')
                            <a class="menu-link"  href="{{ route('adminAddRedirect') }}" >
                                <span  class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Redirection</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif

                @if(can('read', 'menu') || can('read', 'menuItem') || can('read', 'homepage'))
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ ($menu == 'menu' || $menu == 'menuItem')? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Menus</span>
                        <span  class="menu-arrow"></span>
                    </span>


                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'menu')
                            <a class="menu-link"  href="{{ route('adminMenu') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Menu</span>
                            </a>
                            @endcan

                            @can('read', 'menuItem')
                            <a class="menu-link"  href="{{ route('adminMenuItem') }}" >
                                <span  class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Menu Items</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif

                @if(can('read', 'banner'))
                @php $cmsMenu = ['banner']; @endphp
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Multi Banner</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                            
                            @can('read', 'banner')
                            <a class="menu-link"  href="{{ route('adminBanner') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Banners</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif

                @if(can('read', 'banner') || can('read', 'project'))
                @php $cmsMenu = ['projects', 'homepage']; @endphp
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Home</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item">

                            @can('read', 'project')
                            <a class="menu-link"  href="{{ route('adminProject') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Projects</span>
                            </a>
                            @endcan

                            @can('read', 'homepage')
                            <a class="menu-link"  href="{{ route('adminHomepage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage CMS</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif

                @if(can('read', 'aboutPage'))
                @php $cmsMenu = ['about-page']; @endphp
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">About</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item">
                            
                            @can('read', 'aboutPage')
                            <a class="menu-link"  href="{{ route('adminAboutPage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage CMS</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif

                @if(can('read', 'contactPage'))
                @php $cmsMenu = ['contact-page']; @endphp
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Contact</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'contactPage')
                            <a class="menu-link"  href="{{ route('adminContactPage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage CMS</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif

                @if(can('read', 'csrPage'))
                @php $cmsMenu = ['csr-page']; @endphp
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">CSR</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'csrPage')
                            <a class="menu-link"  href="{{ route('adminCsrPage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Cms</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif
                
                @can('read', 'lifePage')
                @php
                    $menuList = ['lifePage', 'ourValue'];
                @endphp
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $menuList))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">People</span>
                        <span  class="menu-arrow"></span>
                    </span>


                    <div  class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'lifePage')
                            <a class="menu-link"  href="{{ route('adminLifePage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage CMS</span>
                            </a>
                            @endcan

                            @can('read', 'ourValue')
                            <a class="menu-link"  href="{{ route('adminOurValue') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Values</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endcan

                @if(can('read', 'solution') || can('read', 'solutionCategory') || can('read', 'testimonial') || can('read', 'solutionSubCategory') || can('read', 'advantage') || can('read', 'solution') || can('read', 'client') || can('read', 'project', 'productFeature', 'productBenefit', 'productCertification', 'productFaq', 'productVideo'))
                @php
                    $menuList = ['solutions', 'testimonial', 'solution-category', 'solution-sub-category', 'advantage', 'projects', 'client', 'productFeature', 'productBenefit', 'productCertification', 'productFaq', 'productVideo'];
                @endphp
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $menuList))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Solutions</span>
                        <span  class="menu-arrow"></span>
                    </span>


                    <div  class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'solution')
                            <a class="menu-link"  href="{{ route('adminSolution') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Products</span>
                            </a>
                            @endcan

                            @can('read', 'productFeature')
                            <a class="menu-link"  href="{{ route('adminProductFeature') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Features</span>
                            </a>
                            @endcan

                            @can('read', 'productBenefit')
                            <a class="menu-link"  href="{{ route('adminProductBenefit') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Benefit</span>
                            </a>
                            @endcan

                            @can('read', 'productCertification')
                            <a class="menu-link"  href="{{ route('adminProductCertification') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Certification</span>
                            </a>
                            @endcan

                            @can('read', 'productFaq')
                            <a class="menu-link"  href="{{ route('adminProductFaq') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage FAQ</span>
                            </a>
                            @endcan

                            @can('read', 'productVideo')
                            <a class="menu-link"  href="{{ route('adminProductVideo') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Videos</span>
                            </a>
                            @endcan

                            @can('read', 'solutionCategory')
                            <a class="menu-link"  href="{{ route('adminSolutionCategory') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Category</span>
                            </a>
                            @endcan

                            @can('read', 'testimonial')
                            <a class="menu-link"  href="{{ route('adminTestimonial') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Testimonials</span>
                            </a>
                            @endcan

                            @can('read', 'client')
                            <a class="menu-link"  href="{{ route('adminClient') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Clients</span>
                            </a>
                            @endcan

                            @can('read', 'project')
                            <a class="menu-link"  href="{{ route('adminProject') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Projects</span>
                            </a>
                            @endcan

                            @can('read', 'solutionSubCategory')
                            <a class="menu-link"  href="{{ route('adminSolutionSubCategory') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Sub Category</span>
                            </a>
                            @endcan

                            @can('read', 'advantage')
                            <a class="menu-link"  href="{{ route('adminAdvantage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Advantages</span>
                            </a>
                            @endcan

                            @can('read', 'solution')
                            <a class="menu-link"  href="{{ route('adminAddSolution') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Product</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif

                @if(can('read', 'blog') || can('read', 'blogCategory') || can('read', 'blogPage'))
                @php
                    $menuList = ['blog', 'blog-category', 'blog-page'];
                @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $menuList))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Blogs</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div  class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'blog')
                            <a class="menu-link"  href="{{ route('adminBlog') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Blogs</span>
                            </a>
                            @endcan

                            @can('read', 'blogCategory')
                            <a class="menu-link"  href="{{ route('adminBlogCategory') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Category</span>
                            </a>
                            @endcan

                            @can('read', 'blog')
                            <a class="menu-link"  href="{{ route('adminAddBlog') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Blog</span>
                            </a>
                            @endcan

                            @can('read', 'blogPage')
                            <a class="menu-link"  href="{{ route('adminBlogPage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage CMS</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                @if(can('read', 'newsroom') || can('read', 'pressRelease') || can('read', 'resourceLibrary') || can('read', 'newsroomPage'))
                @php $menus = ['newsroom', 'newsroom-page', 'press-release', 'resource-library']; @endphp
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $menus))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Newsroom</span>
                        <span  class="menu-arrow"></span>
                    </span>


                    <div  class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'newsroom')
                            <a class="menu-link"  href="{{ route('adminNewsroom') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Newsroom</span>
                            </a>
                            @endcan

                            @can('read', 'pressRelease')
                            <a class="menu-link"  href="{{ route('adminPressRelease') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Press Release</span>
                            </a>
                            @endcan

                            @can('read', 'resourceLibrary')
                            <a class="menu-link"  href="{{ route('adminResourceLibrary') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Resource Library</span>
                            </a>
                            @endcan

                            @can('read', 'newsroomPage')
                            <a class="menu-link"  href="{{ route('adminNewsroomPage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Cms</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif

                @if(can('read', 'investor') || can('read', 'investorPage') || can('read', 'governance') || can('read', 'governanceCategory')  || can('read', 'committee') || can('read', 'department') || can('read', 'pdf') || can('read', 'meeting') || can('read', 'investorContact') || can('read', 'investor'))
                @php
                    $menuList = ['governance', 'governance-category', 'committee', 'department', 'pdf', 'meeting', 'investor-page', 'investor', 'investorContact'];
                @endphp
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $menuList))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Investor</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div  class="menu-sub menu-sub-accordion" >

                        @can('read', 'investorPage')
                        <a class="menu-link"  href="{{ route('adminInvestorPage') }}" >
                            <span  class="menu-icon">
                                <i class="ki-outline ki-home-2 fs-2" style="color:white;"></i>
                            </span>
                            <span  class="menu-title">Manage CMS</span>
                        </a>
                        @endcan
                        
                        @can('read', 'governance')
                        @php
                            $submenuList = ['governance', 'governance-category'];
                        @endphp
                        <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $submenuList))? 'show':'' }} menu-accordion" >
                    
                            <span class="menu-link" >
                                <span  class="menu-icon" >
                                    <i class="ki-outline ki-home-2 fs-2"></i>
                                </span>
                                <span  class="menu-title">Investor Sections</span>
                                <span  class="menu-arrow"></span>
                            </span>

                            <div  class="menu-sub menu-sub-accordion" >
                                <div  class="menu-item" >

                                    @can('read', 'governance')
                                    <a class="menu-link"  href="{{ route('adminGovernance') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Manage Investor Links</span>
                                    </a>
                                    @endcan

                                    @can('read', 'governanceCategory')
                                    <a class="menu-link"  href="{{ route('adminGovernanceCategory') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Manage Category</span>
                                    </a>
                                    @endcan

                                    @can('read', 'governance')
                                    <a class="menu-link"  href="{{ route('adminAddGovernance') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Add Investor Tab</span>
                                    </a>
                                    @endcan

                                </div>
                            </div>
                        </div>
                        @endcan

                        @can('read', 'committee')
                        @php
                            $submenuList = ['committee', 'department'];
                        @endphp
                        <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $submenuList))? 'show':'' }} menu-accordion" >
                            
                            <span class="menu-link" >
                                <span  class="menu-icon" >
                                    <i class="ki-outline ki-home-2 fs-2"></i>
                                </span>
                                <span  class="menu-title">Committee</span>
                                <span  class="menu-arrow"></span>
                            </span>

                            <div  class="menu-sub menu-sub-accordion" >
                                <div  class="menu-item" >

                                    @can('read', 'committee')
                                    <a class="menu-link"  href="{{ route('adminCommittee') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Manage Committee</span>
                                    </a>
                                    @endcan

                                    @can('read', 'department')
                                    <a class="menu-link"  href="{{ route('adminDepartment') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Manage Department</span>
                                    </a>
                                    @endcan

                                    @can('read', 'committee')
                                    <a class="menu-link"  href="{{ route('adminAddCommittee') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Add Committee</span>
                                    </a>
                                    @endcan

                                </div>
                            </div>
                        </div>
                        @endcan

                        @if(can('read', 'pdf') || can('read', 'meeting') || can('read', 'investorPage'))
                        @php
                            $submenuList = ['pdf', 'meeting'];
                        @endphp
                        <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $submenuList))? 'show':'' }} menu-accordion" >
                            
                            <span class="menu-link" >
                                <span  class="menu-icon" >
                                    <i class="ki-outline ki-home-2 fs-2"></i>
                                </span>
                                <span  class="menu-title">Investor PDFs</span>
                                <span  class="menu-arrow"></span>
                            </span>

                            <div  class="menu-sub menu-sub-accordion" >
                                <div  class="menu-item" >

                                    @can('read', 'pdf')
                                    <a class="menu-link"  href="{{ route('adminPdf') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Manage Pdf</span>
                                    </a>
                                    @endcan

                                    @can('read', 'meeting')
                                    <a class="menu-link"  href="{{ route('adminMeeting') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Manage Pages</span>
                                    </a>
                                    @endcan

                                    @can('read', 'meeting')
                                    <a class="menu-link"  href="{{ route('adminAddMeeting') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Add Page</span>
                                    </a>
                                    @endcan

                                </div>
                            </div>
                        </div>
                        @endcan

                        @can('read', 'investorContact')
                        <div  data-kt-menu-trigger="click"  class="menu-item here {{ ($menu == 'investor' || $menu == 'investorContact')? 'show':'' }} menu-accordion" >
                            
                            <span class="menu-link" >
                                <span  class="menu-icon" >
                                    <i class="ki-outline ki-home-2 fs-2"></i>
                                </span>
                                <span  class="menu-title">Investor Contact</span>
                                <span  class="menu-arrow"></span>
                            </span>

                            <div  class="menu-sub menu-sub-accordion" >
                                <div  class="menu-item" >

                                    @can('read', 'investorContact')
                                    <a class="menu-link"  href="{{ route('adminInvestorContact') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Manage Contact</span>
                                    </a>
                                    @endcan

                                    @can('read', 'investor')
                                    <a class="menu-link"  href="{{ route('adminInvestor') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Manage Investor</span>
                                    </a>
                                    @endcan

                                    @can('read', 'investorContact')
                                    <a class="menu-link"  href="{{ route('adminInvestorContact') }}" >
                                        <span  class="menu-bullet" >
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span  class="menu-title">Add Contact</span>
                                    </a>
                                    @endcan

                                </div>
                            </div>
                        </div>
                        @endcan

                    </div>
                </div> -->
                @endif

                @if(can('read', 'contactEnquiry') || can('read', 'newsletterEnquiry'))
                <!-- <div  data-kt-menu-trigger="click"  class="menu-item here {{ ($menu == 'contact' || $menu == 'newsletter')? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Enquiry</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div  class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'contactEnquiry')
                            <a class="menu-link"  href="{{ route('adminContact') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Contact Enquiry</span>
                            </a>
                            @endcan

                            @can('read', 'newsletterEnquiry')
                            <a class="menu-link"  href="{{ route('adminNewsletter') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Newsletter Enquiry</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div> -->
                @endif

                @if(can('read', 'page'))
                @php
                    $menuList = ['page'];
                @endphp
                <div  data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $menuList))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Pages</span>
                        <span  class="menu-arrow"></span>
                    </span>


                    <div  class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >

                            @can('read', 'page')
                            <a class="menu-link"  href="{{ route('adminPage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Pages</span>
                            </a>
                            @endcan

                            @can('read', 'page')
                            <a class="menu-link"  href="{{ route('adminAddPage') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Page</span>
                            </a>
                            @endcan

                        </div>
                    </div>
                </div>
                @endif

                @can('read', 'site_settings')
                <div class="menu-item here">            
                    <a href="{{ route('adminSiteSetting') }}" class="menu-link {{ $menu == 'site-settings'? 'active':''; }}">
                        <span class="menu-icon">
                            <i class="ki-outline ki-gear fs-2"></i>                
                        </span>
                        <span class="menu-title">Site Settings</span>
                    </a>            
                </div>
                @endcan

                @can('read', 'cache')
                <div class="menu-item here">            
                    <a onclick="purgeCache()" href="#" class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-outline ki-eraser fs-2"></i>                
                        </span>
                        <span id="cacheTitle" class="menu-title">Purge Cache</span>
                    </a>            
                </div>
                @endcan
                
            </div>
        </div>
    </div>
    <!--end::Navs-->
</div>