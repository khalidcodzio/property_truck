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

                <div class="menu-item here">            
                    <a href="{{ route('userDashboard') }}" class="menu-link {{ $menu == 'dashboard'? 'active':''; }}">                
                        <span class="menu-icon">
                            <i class="ki-outline ki-home-2 fs-2"></i>                
                        </span>
                        <span class="menu-title">Dashboards</span>
                    </a>
                </div>

                @php $cmsMenu = ['property']; @endphp
                <div data-kt-menu-trigger="click"  class="menu-item here {{ (in_array($menu, $cmsMenu))? 'show':'' }} menu-accordion" >
                    
                    <span class="menu-link" >
                        <span  class="menu-icon" >
                            <i class="ki-outline ki-home-2 fs-2"></i>
                        </span>
                        <span  class="menu-title">Property</span>
                        <span  class="menu-arrow"></span>
                    </span>

                    <div class="menu-sub menu-sub-accordion" >
                        <div  class="menu-item" >
                        
                            <a class="menu-link"  href="{{ route('userManageProperty') }}" >
                                <span  class="menu-bullet" >
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Manage Property</span>
                            </a>

                            <a class="menu-link" href="{{ route('propertyPage') }}" target="_blank">
                                <span  class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span  class="menu-title">Add Property</span>
                            </a>

                        </div>
                    </div>
                </div>

                <div class="menu-item here">            
                    <a href="{{ route('userAccountSettings') }}" class="menu-link {{ $menu == 'account-settings'? 'active':''; }}">
                        <span class="menu-icon">
                            <i class="ki-outline ki-gear fs-2"></i>                
                        </span>
                        <span class="menu-title">Account Settings</span>
                    </a>            
                </div>

                <div class="menu-item here">            
                    <a href="{{ route('userLogout') }}" class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-outline ki-eraser fs-2"></i>                
                        </span>
                        <span class="menu-title">Logout</span>
                    </a>            
                </div>
                
            </div>
        </div>
    </div>
    <!--end::Navs-->
</div>