<?php

use Illuminate\Support\Facades\Route;

//Frontend
use App\Http\Controllers\Home;
use App\Http\Controllers\Blog as UserBlog;
use App\Http\Controllers\Auth as UserAuth;
use App\Http\Controllers\Customer;
use App\Http\Controllers\Cart;
use App\Http\Controllers\Checkout;
use App\Http\Controllers\Upload;

//Backend
use App\Http\Controllers\admin\Auth;
use App\Http\Controllers\admin\MediaManager;
use App\Http\Controllers\admin\Users;
use App\Http\Controllers\admin\WebsiteUsers;
use App\Http\Controllers\admin\Roles;
use App\Http\Controllers\admin\SiteSettings;
use App\Http\Controllers\admin\Homepage;
use App\Http\Controllers\admin\AboutPage;
use App\Http\Controllers\admin\CsrPage;
use App\Http\Controllers\admin\InvestorPage;
use App\Http\Controllers\admin\BlogPage;
use App\Http\Controllers\admin\Contact;
use App\Http\Controllers\admin\Newsletter;

/* Property Truck Start */

use App\Http\Controllers\admin\Amenity;
use App\Http\Controllers\admin\Country;
use App\Http\Controllers\admin\State;
use App\Http\Controllers\admin\City;
use App\Http\Controllers\admin\Area;
use App\Http\Controllers\admin\Property;
use App\Http\Controllers\admin\PropertyType;
use App\Http\Controllers\admin\PropertyCategory;

use App\Http\Controllers\admin\Banner;
use App\Http\Controllers\admin\Project;
use App\Http\Controllers\admin\PropertyPage;
use App\Http\Controllers\admin\Lead;
use App\Http\Controllers\admin\Enquiry;
use App\Http\Controllers\admin\Testimonial;
use App\Http\Controllers\admin\Client;
use App\Http\Controllers\admin\Advantage;

use App\Http\Controllers\admin\ProductFeature;
use App\Http\Controllers\admin\ProductBenefit;
use App\Http\Controllers\admin\ProductCertification;
use App\Http\Controllers\admin\ProductFaq;
use App\Http\Controllers\admin\ProductVideo;

use App\Http\Controllers\admin\OurValue;

use App\Http\Controllers\admin\Solution;
use App\Http\Controllers\admin\SolutionCategory;
use App\Http\Controllers\admin\SolutionSubCategory;

use App\Http\Controllers\admin\Newsroom;
use App\Http\Controllers\admin\PressRelease;
use App\Http\Controllers\admin\ResourceLibrary;

use App\Http\Controllers\admin\ContactPage;
use App\Http\Controllers\admin\NewsroomPage;
use App\Http\Controllers\admin\LifePage;

use App\Http\Controllers\admin\Blog;
use App\Http\Controllers\admin\BlogCategory;

use App\Http\Controllers\admin\Menu;
use App\Http\Controllers\admin\MenuItem;

use App\Http\Controllers\admin\Governance;
use App\Http\Controllers\admin\GovernanceCategory;

use App\Http\Controllers\admin\Committee;
use App\Http\Controllers\admin\Department;

use App\Http\Controllers\admin\Pdf;
use App\Http\Controllers\admin\Meeting;

use App\Http\Controllers\admin\Investor;
use App\Http\Controllers\admin\InvestorContact;

use App\Http\Controllers\admin\Redirect;
use App\Http\Controllers\admin\MetaData;

use App\Http\Controllers\admin\Page;

/* Property Truck END */

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::prefix('/')->group(function() {
    Route::get('/', [Home::class, 'index'])->name('homePage');
    Route::get('/about-us', [Home::class, 'about'])->name('aboutPage');
    Route::get('/contact-us', [Home::class, 'contact'])->name('contactPage');
    
    Route::get('/blogs', [UserBlog::class, 'index'])->name('blogPage');
    Route::get('/blogs/{slug}', [UserBlog::class, 'detail'])->name('blogDetailPage');
    
    Route::get('/buy-a-property', [Home::class, 'buyProperty'])->name('buyPropertyPage');
    Route::get('/buy-a-property-new', [Home::class, 'buyPropertyNew'])->name('buyPropertyPageNew');

    Route::get('/list-a-property', [Home::class, 'listProperty'])->name('listPropertyPage');
    Route::get('/mortgage-calculator', [Home::class, 'mortgageCalculator'])->name('mortgageCalculatorPage');
    Route::get('/roi-calculator', [Home::class, 'roiCalculator'])->name('roiCalculatorPage');

    //Route::get('/property', [Home::class, 'property'])->name('propertyPage');
    //Route::get('/property/detail', [Home::class, 'propertyDetail'])->name('propertyDetailPage');
    Route::get('/thank-you', [Home::class, 'thankyou'])->name('thankyouPage');
    Route::get('/forgot-password', [Home::class,'forgotPassword'])->name('userForgotPassword');
    Route::get('/reset-password/{token}', [Home::class,'resetPassword'])->name('userResetPassword');
    
    Route::post('/enquiry-form', [Home::class,'enquiryForm'])->name('enquiryForm');
    Route::post('/contact-form', [Home::class,'contactForm'])->name('contactForm');

    Route::post('/register', [UserAuth::class,'register'])->name('userRegister');
    Route::post('/login', [UserAuth::class,'login'])->name('userLogin');
    Route::post('/forgot-password', [UserAuth::class,'forgotPassword'])->name('doForgotPassword');
    Route::post('/reset-password', [UserAuth::class,'resetPassword'])->name('doResetPassword');
    Route::post('/otp/validate', [UserAuth::class,'validateOtp'])->name('userValidateOtp');
    Route::post('/otp/resend', [UserAuth::class,'resendOtp'])->name('userResendOtp');

    Route::middleware('userSessionCheck')->group(function(){
        // Route::get('/property/add', [Home::class, 'property'])->name('propertyPage');
        Route::post('/getPropertyCategoryList', [UserAuth::class,'getPropertyCategoryList'])->name('getPropertyCategoryList');
        Route::post('/getPropertyTypeList', [UserAuth::class,'getPropertyTypeList'])->name('getPropertyTypeList');
        Route::post('/getNeighbourhood', [UserAuth::class,'getNeighbourhood'])->name('getNeighbourhood');
        Route::post('/property/add', [UserAuth::class,'addProperty'])->name('addProperty');
        // Route::get('/property/edit/{propertyId}', [UserAuth::class,'editProperty'])->name('editroperty');
        Route::post('/property/update', [UserAuth::class,'updateProperty'])->name('updateProperty');
        Route::post('/property/document/delete', [UserAuth::class,'deletePropertyDocument'])->name('deletePropertyDocument');

        Route::prefix('user')->group(function() {
            Route::get('/dashboard', [UserAuth::class,'dashboard'])->name('userDashboard');

            Route::get('/account-settingsOld', [UserAuth::class,'accountSettingsOld'])->name('userAccountSettingsOld');
            Route::get('/account-settings', [UserAuth::class,'accountSettings'])->name('userAccountSettings');

            Route::post('/profile/update', [UserAuth::class,'updateProfile'])->name('userProfileUpdate');
            Route::post('/profile/email/update', [UserAuth::class,'updateEmail'])->name('userProfileEmailUpdate');
            Route::post('/profile/password/update', [UserAuth::class,'updatePassword'])->name('userProfilePasswordUpdate');

            Route::get('/property', [UserAuth::class,'manageProperty'])->name('userManageProperty');
            //Route::get('/propertyOld', [UserAuth::class,'managePropertyOld'])->name('userManageProperty2');

            Route::get('/property/add', [Home::class, 'property'])->name('propertyPage');
            Route::get('/property/leads', [UserAuth::class, 'managePropertyLeads'])->name('userManagePropertyLeads');
            Route::get('/property/leads/get', [UserAuth::class, 'getPropertyLeads'])->name('userGetPropertyLeads');

            Route::get('/property/edit/{propertyId}', [UserAuth::class,'editProperty'])->name('editroperty');

            Route::get('/property/get', [UserAuth::class, 'getProperty'])->name('getUserProperty');
            Route::post('/property/delete', [UserAuth::class, 'deleteProperty'])->name('deleteUserProperty');

            Route::get('/logout', [UserAuth::class,'logout'])->name('userLogout');
        });

    });

});

Route::prefix(config('admin.path'))->middleware('web')->group(function () {
    
    Route::get('/', [Auth::class,'index'])->name('adminLogin');
    Route::get('/two-step-verification', [Auth::class,'twoStepVerify'])->name('adminTwoStep');
    Route::get('/forgot-password', [Auth::class,'forgotPassword'])->name('adminForgotPassword');
    Route::get('/reset-password/{token}', [Auth::class,'resetPassword'])->name('adminResetPassword');

    Route::post('/doLogin', [Auth::class,'doLogin'])->name('adminDoLogin');
    Route::post('/doCheckTwoStep', [Auth::class,'doCheckTwoStep'])->name('adminDoCheckTwoStep');
    Route::post('/doResendOTP', [Auth::class,'doResendOTP'])->name('adminDo/ResendOTP');
    Route::post('/doForgotPassword', [Auth::class,'doForgotPassword'])->name('adminDoForgotPassword');
    Route::post('/doResetPassword', [Auth::class,'doResetPassword'])->name('adminDoResetPassword');

    Route::middleware('adminSessionCheck')->group(function(){

        Route::get('/logout', [Auth::class,'logout'])->name('adminLogout');
        Route::get('/dashboard', [Auth::class,'dashboard'])->name('adminDashboard');
        Route::get('/account-settings', [Auth::class,'accountSettings'])->name('adminAccountSettings');
        Route::post('/doUpdateProfile', [Auth::class,'doUpdateProfile'])->name('adminDoUpdateProfile');
        Route::post('/doUpdateEmail', [Auth::class,'doUpdateEmail'])->name('adminDoUpdateEmail');
        Route::post('/doChangePassword', [Auth::class,'doChangePassword'])->name('adminDoChangePassword');
        Route::post('/doUpdateTwoStep', [Auth::class,'doUpdateTwoStep'])->name('adminDoUpdateTwoStep');

        //Media
        Route::prefix('media')->group(function() {
            Route::get('/', [MediaManager::class, 'index'])->name('adminMedia');
            Route::get('/getMedia', [MediaManager::class, 'getMedia'])->name('adminGetMedia');

            Route::get('/edit/{id}', [MediaManager::class, 'edit'])->name('adminMediaEdit');
            Route::post('/doUpdateMedia', [MediaManager::class, 'doUpdateMedia'])->name('adminMediaDoUpdate');

            Route::post('/doUpload', [MediaManager::class, 'doUpload'])->name('adminMediaDoUpload');
            Route::post('/doUpdateAlt', [MediaManager::class, 'doUpdateAlt'])->name('adminDoUpdateAlt');
            Route::post('/doSingleMediaDel', [MediaManager::class, 'doSingleMediaDel'])->name('adminDoSingleMediaDel');
            Route::post('/doMediaBulkDelete', [MediaManager::class, 'doMediaBulkDelete'])->name('adminDoMediaBulkDelete');
        });

        //Users
        Route::prefix('users')->group(function() {
            Route::get('/', [Users::class, 'index'])->name('adminUsers');
            Route::get('/get', [Users::class, 'get'])->name('getAdminUsers');

            Route::get('/add', [Users::class, 'add'])->name('adminAddUser');
            Route::get('/edit/{id}', [Users::class, 'edit'])->name('adminEditUser');

            Route::post('/doAdd', [Users::class, 'doAdd'])->name('adminDoAddUser');
            Route::post('/doUpdate', [Users::class, 'doUpdate'])->name('adminDoUpdateUser');
            Route::post('/doDelete', [Users::class, 'doDelete'])->name('adminDeleteUser');
            Route::post('/doBulkDelete', [Users::class, 'doBulkDelete'])->name('adminBulkDeleteUser');
        });

        Route::prefix('website-users')->group(function() {
            Route::get('/', [WebsiteUsers::class, 'index'])->name('adminWebsiteUsers');
            Route::get('/get', [WebsiteUsers::class, 'get'])->name('getAdminWebsiteUsers');

            Route::get('/add', [WebsiteUsers::class, 'add'])->name('adminAddWebsiteUsers');
            Route::get('/edit/{id}', [WebsiteUsers::class, 'edit'])->name('adminEditWebsiteUsers');
            Route::get('/login/{id}', [WebsiteUsers::class, 'login'])->name('adminLoginWebsiteUsers');

            Route::post('/doAdd', [WebsiteUsers::class, 'doAdd'])->name('adminDoAddWebsiteUsers');
            Route::post('/doUpdate', [WebsiteUsers::class, 'doUpdate'])->name('adminDoUpdateWebsiteUsers');
            Route::post('/doDelete', [WebsiteUsers::class, 'doDelete'])->name('adminDeleteWebsiteUsers');
            Route::post('/doBulkDelete', [WebsiteUsers::class, 'doBulkDelete'])->name('adminBulkDeleteWebsiteUsers');
        });

        //Roles & Permission
        Route::prefix('roles')->group(function() {
            Route::get('/', [Roles::class, 'index'])->name('adminRoles');
            Route::get('/get', [Roles::class, 'get'])->name('getAdminRoles');
            Route::get('/add', [Roles::class, 'add'])->name('adminAddRole');
            Route::get('/edit/{id}', [Roles::class, 'edit'])->name('adminEditRole');

            Route::post('/doAdd', [Roles::class, 'doAdd'])->name('adminDoAddRole');
            Route::post('/doUpdate', [Roles::class, 'doUpdate'])->name('adminDoUpdateRole');
            Route::post('/doDelete', [Roles::class, 'doDelete'])->name('adminDeleteRole');
            Route::post('/doBulkDelete', [Roles::class, 'doBulkDelete'])->name('adminBulkDeleteRole');
        });

        //Category
        Route::prefix('category')->group(function() {
            Route::get('/', [Category::class, 'index'])->name('adminCategory');
            Route::get('/get', [Category::class, 'get'])->name('getAdminCategory');

            Route::get('/add', [Category::class, 'add'])->name('adminAddCategory');
            Route::get('/edit/{id}', [Category::class, 'edit'])->name('adminEditCategory');

            Route::post('/doAdd', [Category::class, 'doAdd'])->name('adminDoAddCategory');
            Route::post('/doUpdate', [Category::class, 'doUpdate'])->name('adminDoUpdateCategory');
            Route::post('/doDelete', [Category::class, 'doDelete'])->name('adminDeleteCategory');
            Route::post('/doBulkDelete', [Category::class, 'doBulkDelete'])->name('adminBulkDeleteCategory');
        });

        //Contact
        Route::prefix('contact')->group(function() {
            Route::get('/', [Contact::class, 'index'])->name('adminContact');
            Route::get('/get', [Contact::class, 'get'])->name('getAdminContact');
            Route::get('/downloadContactEnq', [Contact::class, 'downloadContactEnq'])->name('adminDownloadContactEnq');
            Route::get('/view/{id}', [Contact::class, 'view'])->name('adminViewEnquiry');
            Route::post('/doDelete', [Contact::class, 'doDelete'])->name('adminDeleteContact');
            Route::post('/doBulkDelete', [Contact::class, 'doBulkDelete'])->name('adminBulkDeleteContact');
        });

        //Newsletter
        Route::prefix('newsletter')->group(function() {
            Route::get('/', [Newsletter::class, 'index'])->name('adminNewsletter');
            Route::get('/get', [Newsletter::class, 'get'])->name('getAdminNewsletter');
            Route::get('/downloadNewsletter', [Newsletter::class, 'downloadNewsletter'])->name('adminDownloadNewsletter');
            Route::post('/doDelete', [Newsletter::class, 'doDelete'])->name('adminDeleteNewsletter');
            Route::post('/doBulkDelete', [Newsletter::class, 'doBulkDelete'])->name('adminBulkDeleteNewsletter');
        });

        Route::prefix('banners')->group(function() {
            Route::get('/', [Banner::class, 'index'])->name('adminBanner');
            Route::get('/get', [Banner::class, 'get'])->name('getAdminBanner');
            Route::get('/add', [Banner::class, 'add'])->name('adminAddBanner');
            Route::get('/edit/{id}', [Banner::class, 'edit'])->name('adminEditBanner');
            Route::post('/doAdd', [Banner::class, 'doAdd'])->name('adminDoAddBanner');
            Route::post('/doUpdate', [Banner::class, 'doUpdate'])->name('adminDoUpdateBanner');
            Route::post('/doDelete', [Banner::class, 'doDelete'])->name('adminDeleteBanner');
            Route::post('/doBulkDelete', [Banner::class, 'doBulkDelete'])->name('adminBulkDeleteBanner');
        });

        Route::prefix('redirection')->group(function() {
            Route::get('/', [Redirect::class, 'index'])->name('adminRedirect');
            Route::get('/get', [Redirect::class, 'get'])->name('getAdminRedirect');
            Route::get('/add', [Redirect::class, 'add'])->name('adminAddRedirect');
            Route::get('/edit/{id}', [Redirect::class, 'edit'])->name('adminEditRedirect');
            Route::post('/doAdd', [Redirect::class, 'doAdd'])->name('adminDoAddRedirect');
            Route::post('/doUpdate', [Redirect::class, 'doUpdate'])->name('adminDoUpdateRedirect');
            Route::post('/doDelete', [Redirect::class, 'doDelete'])->name('adminDeleteRedirect');
            Route::post('/doBulkDelete', [Redirect::class, 'doBulkDelete'])->name('adminBulkDeleteRedirect');
        });

        Route::prefix('meta')->group(function() {
            Route::post('/doUpdate', [MetaData::class, 'doUpdate'])->name('adminDoUpdateMetaData');
        });

        // Route::prefix('projects')->group(function() {
        //     Route::get('/', [Project::class, 'index'])->name('adminProject');
        //     Route::get('/get', [Project::class, 'get'])->name('getAdminProject');
        //     Route::get('/add', [Project::class, 'add'])->name('adminAddProject');
        //     Route::get('/edit/{id}', [Project::class, 'edit'])->name('adminEditProject');
        //     Route::post('/doAdd', [Project::class, 'doAdd'])->name('adminDoAddProject');
        //     Route::post('/doUpdate', [Project::class, 'doUpdate'])->name('adminDoUpdateProject');
        //     Route::post('/doDelete', [Project::class, 'doDelete'])->name('adminDeleteProject');
        //     Route::post('/doBulkDelete', [Project::class, 'doBulkDelete'])->name('adminBulkDeleteProject');

        //     Route::get('/getProductAmenities', [Project::class, 'getProductAmenities'])->name('getProductAmenities');
        // });

        Route::prefix('testimonials')->group(function() {
            Route::get('/', [Testimonial::class, 'index'])->name('adminTestimonial');
            Route::get('/get', [Testimonial::class, 'get'])->name('getAdminTestimonial');
            Route::get('/add', [Testimonial::class, 'add'])->name('adminAddTestimonial');
            Route::get('/edit/{id}', [Testimonial::class, 'edit'])->name('adminEditTestimonial');
            Route::post('/doAdd', [Testimonial::class, 'doAdd'])->name('adminDoAddTestimonial');
            Route::post('/doUpdate', [Testimonial::class, 'doUpdate'])->name('adminDoUpdateTestimonial');
            Route::post('/doDelete', [Testimonial::class, 'doDelete'])->name('adminDeleteTestimonial');
            Route::post('/doBulkDelete', [Testimonial::class, 'doBulkDelete'])->name('adminBulkDeleteTestimonial');
        });

        Route::prefix('client')->group(function() {
            Route::get('/', [Client::class, 'index'])->name('adminClient');
            Route::get('/get', [Client::class, 'get'])->name('getAdminClient');
            Route::get('/add', [Client::class, 'add'])->name('adminAddClient');
            Route::get('/edit/{id}', [Client::class, 'edit'])->name('adminEditClient');
            Route::post('/doAdd', [Client::class, 'doAdd'])->name('adminDoAddClient');
            Route::post('/doUpdate', [Client::class, 'doUpdate'])->name('adminDoUpdateClient');
            Route::post('/doDelete', [Client::class, 'doDelete'])->name('adminDeleteClient');
            Route::post('/doBulkDelete', [Client::class, 'doBulkDelete'])->name('adminBulkDeleteClient');
        });

        Route::prefix('product')->group(function(){

            Route::prefix('feature')->group(function() {
                Route::get('/', [ProductFeature::class, 'index'])->name('adminProductFeature');
                Route::get('/get', [ProductFeature::class, 'get'])->name('getAdminProductFeature');
                Route::get('/add', [ProductFeature::class, 'add'])->name('adminAddProductFeature');
                Route::get('/edit/{id}', [ProductFeature::class, 'edit'])->name('adminEditProductFeature');
                Route::post('/doAdd', [ProductFeature::class, 'doAdd'])->name('adminDoAddProductFeature');
                Route::post('/doUpdate', [ProductFeature::class, 'doUpdate'])->name('adminDoUpdateProductFeature');
                Route::post('/doDelete', [ProductFeature::class, 'doDelete'])->name('adminDeleteProductFeature');
                Route::post('/doBulkDelete', [ProductFeature::class, 'doBulkDelete'])->name('adminBulkDeleteProductFeature');
            });

            Route::prefix('benefit')->group(function() {
                Route::get('/', [ProductBenefit::class, 'index'])->name('adminProductBenefit');
                Route::get('/get', [ProductBenefit::class, 'get'])->name('getAdminProductBenefit');
                Route::get('/add', [ProductBenefit::class, 'add'])->name('adminAddProductBenefit');
                Route::get('/edit/{id}', [ProductBenefit::class, 'edit'])->name('adminEditProductBenefit');
                Route::post('/doAdd', [ProductBenefit::class, 'doAdd'])->name('adminDoAddProductBenefit');
                Route::post('/doUpdate', [ProductBenefit::class, 'doUpdate'])->name('adminDoUpdateProductBenefit');
                Route::post('/doDelete', [ProductBenefit::class, 'doDelete'])->name('adminDeleteProductBenefit');
                Route::post('/doBulkDelete', [ProductBenefit::class, 'doBulkDelete'])->name('adminBulkDeleteProductBenefit');
            });

            Route::prefix('certification')->group(function() {
                Route::get('/', [ProductCertification::class, 'index'])->name('adminProductCertification');
                Route::get('/get', [ProductCertification::class, 'get'])->name('getAdminProductCertification');
                Route::get('/add', [ProductCertification::class, 'add'])->name('adminAddProductCertification');
                Route::get('/edit/{id}', [ProductCertification::class, 'edit'])->name('adminEditProductCertification');
                Route::post('/doAdd', [ProductCertification::class, 'doAdd'])->name('adminDoAddProductCertification');
                Route::post('/doUpdate', [ProductCertification::class, 'doUpdate'])->name('adminDoUpdateProductCertification');
                Route::post('/doDelete', [ProductCertification::class, 'doDelete'])->name('adminDeleteProductCertification');
                Route::post('/doBulkDelete', [ProductCertification::class, 'doBulkDelete'])->name('adminBulkDeleteProductCertification');
            });

            Route::prefix('faq')->group(function() {
                Route::get('/', [ProductFaq::class, 'index'])->name('adminProductFaq');
                Route::get('/get', [ProductFaq::class, 'get'])->name('getAdminProductFaq');
                Route::get('/add', [ProductFaq::class, 'add'])->name('adminAddProductFaq');
                Route::get('/edit/{id}', [ProductFaq::class, 'edit'])->name('adminEditProductFaq');
                Route::post('/doAdd', [ProductFaq::class, 'doAdd'])->name('adminDoAddProductFaq');
                Route::post('/doUpdate', [ProductFaq::class, 'doUpdate'])->name('adminDoUpdateProductFaq');
                Route::post('/doDelete', [ProductFaq::class, 'doDelete'])->name('adminDeleteProductFaq');
                Route::post('/doBulkDelete', [ProductFaq::class, 'doBulkDelete'])->name('adminBulkDeleteProductFaq');
            });

            Route::prefix('video')->group(function() {
                Route::get('/', [ProductVideo::class, 'index'])->name('adminProductVideo');
                Route::get('/get', [ProductVideo::class, 'get'])->name('getAdminProductVideo');
                Route::get('/add', [ProductVideo::class, 'add'])->name('adminAddProductVideo');
                Route::get('/edit/{id}', [ProductVideo::class, 'edit'])->name('adminEditProductVideo');
                Route::post('/doAdd', [ProductVideo::class, 'doAdd'])->name('adminDoAddProductVideo');
                Route::post('/doUpdate', [ProductVideo::class, 'doUpdate'])->name('adminDoUpdateProductVideo');
                Route::post('/doDelete', [ProductVideo::class, 'doDelete'])->name('adminDeleteProductVideo');
                Route::post('/doBulkDelete', [ProductVideo::class, 'doBulkDelete'])->name('adminBulkDeleteProductVideo');
            });
            
        });

        Route::prefix('solution')->group(function() {
            Route::get('/', [Solution::class, 'index'])->name('adminSolution');
            Route::get('/get', [Solution::class, 'get'])->name('getAdminSolution');
            Route::post('/getSubCategory', [Solution::class, 'getSubCategory'])->name('getSubCategory');

            Route::get('/getProductFeatures', [Solution::class, 'getProductFeatures'])->name('getProductFeatures');
            Route::get('/getProductBenefits', [Solution::class, 'getProductBenefits'])->name('getProductBenefits');
            Route::get('/getProductCertification', [Solution::class, 'getProductCertification'])->name('getProductCertification');
            Route::get('/getProductFaq', [Solution::class, 'getProductFaq'])->name('getProductFaq');
            Route::get('/getProductVideo', [Solution::class, 'getProductVideo'])->name('getProductVideo');
            

            Route::get('/add', [Solution::class, 'add'])->name('adminAddSolution');
            Route::get('/edit/{id}', [Solution::class, 'edit'])->name('adminEditSolution');
            Route::post('/doAdd', [Solution::class, 'doAdd'])->name('adminDoAddSolution');        
            Route::post('/doUpdate', [Solution::class, 'doUpdate'])->name('adminDoUpdateSolution');
            Route::post('/doDelete', [Solution::class, 'doDelete'])->name('adminDeleteSolution');
            Route::post('/doBulkDelete', [Solution::class, 'doBulkDelete'])->name('adminBulkDeleteSolution');
        });

        Route::prefix('projects')->group(function() {
            Route::get('/', [Project::class, 'index'])->name('adminProject');
            Route::get('/get', [Project::class, 'get'])->name('getAdminProject');
            Route::post('/getSubCategory', [Project::class, 'getSubCategory'])->name('getSubCategory');

            Route::get('/getProductFeatures', [Project::class, 'getProductFeatures'])->name('getProductFeatures');
            Route::get('/getProductBenefits', [Project::class, 'getProductBenefits'])->name('getProductBenefits');
            Route::get('/getProductCertification', [Project::class, 'getProductCertification'])->name('getProductCertification');
            Route::get('/getProductFaq', [Project::class, 'getProductFaq'])->name('getProductFaq');
            Route::get('/getProductVideo', [Project::class, 'getProductVideo'])->name('getProductVideo');
            

            Route::get('/add', [Project::class, 'add'])->name('adminAddProject');
            Route::get('/edit/{id}', [Project::class, 'edit'])->name('adminEditProject');
            Route::post('/doAdd', [Project::class, 'doAdd'])->name('adminDoAddProject');        
            Route::post('/doUpdate', [Project::class, 'doUpdate'])->name('adminDoUpdateProject');
            Route::post('/doDelete', [Project::class, 'doDelete'])->name('adminDeleteProject');
            Route::post('/doBulkDelete', [Project::class, 'doBulkDelete'])->name('adminBulkDeleteProject');

            Route::get('/getProductAmenities', [Project::class, 'getProductAmenities'])->name('getProductAmenities');
        });

        Route::prefix('property-page')->group(function() {
            Route::get('/', [PropertyPage::class, 'index'])->name('adminPropertyPage');
            Route::get('/get', [PropertyPage::class, 'get'])->name('getAdminPropertyPage');
            Route::post('/getSubCategory', [PropertyPage::class, 'getSubCategory'])->name('getSubCategory');            

            Route::get('/add', [PropertyPage::class, 'add'])->name('adminAddPropertyPage');
            Route::get('/edit/{id}', [PropertyPage::class, 'edit'])->name('adminEditPropertyPage');
            Route::post('/doAdd', [PropertyPage::class, 'doAdd'])->name('adminDoAddPropertyPage');        
            Route::post('/doUpdate', [PropertyPage::class, 'doUpdate'])->name('adminDoUpdatePropertyPage');
            Route::post('/doDelete', [PropertyPage::class, 'doDelete'])->name('adminDeletePropertyPage');
            Route::post('/doBulkDelete', [PropertyPage::class, 'doBulkDelete'])->name('adminBulkDeletePropertyPage');

            Route::get('/getProperties', [PropertyPage::class, 'getProperties'])->name('getProperties');
        });

        Route::prefix('lead')->group(function() {
            Route::get('/', [Lead::class, 'index'])->name('adminLead');
            Route::get('/get', [Lead::class, 'get'])->name('getAdminLead');
            Route::get('/view/{id}', [Lead::class, 'view'])->name('adminViewLead');
            // Route::get('/add', [Lead::class, 'add'])->name('adminAddLead');
            // Route::get('/edit/{id}', [Lead::class, 'edit'])->name('adminEditLead');
            // Route::post('/doAdd', [Lead::class, 'doAdd'])->name('adminDoAddLead');        
            // Route::post('/doUpdate', [Lead::class, 'doUpdate'])->name('adminDoUpdateLead');
            Route::post('/doDelete', [Lead::class, 'doDelete'])->name('adminDeleteLead');
            Route::post('/doBulkDelete', [Lead::class, 'doBulkDelete'])->name('adminBulkDeleteLead');
        });

        Route::prefix('enquiry')->group(function() {
            Route::get('/', [Enquiry::class, 'index'])->name('adminEnquiry');
            Route::get('/get', [Enquiry::class, 'get'])->name('getAdminEnquiry');
            Route::get('/view/{id}', [Enquiry::class, 'view'])->name('adminViewEnquiry');
            Route::post('/doDelete', [Enquiry::class, 'doDelete'])->name('adminDeleteEnquiry');
            Route::post('/doBulkDelete', [Enquiry::class, 'doBulkDelete'])->name('adminBulkDeleteEnquiry');
        });

        Route::prefix('page')->group(function() {
            Route::get('/', [Page::class, 'index'])->name('adminPage');
            Route::get('/get', [Page::class, 'get'])->name('getAdminPage');
            Route::get('/add', [Page::class, 'add'])->name('adminAddPage');
            Route::get('/edit/{id}', [Page::class, 'edit'])->name('adminEditPage');
            Route::post('/doAdd', [Page::class, 'doAdd'])->name('adminDoAddPage');        
            Route::post('/doUpdate', [Page::class, 'doUpdate'])->name('adminDoUpdatePage');
            Route::post('/doDelete', [Page::class, 'doDelete'])->name('adminDeletePage');
            Route::post('/doBulkDelete', [Page::class, 'doBulkDelete'])->name('adminBulkDeletePage');
        });

        Route::prefix('advantage')->group(function() {
            Route::get('/', [Advantage::class, 'index'])->name('adminAdvantage');
            Route::get('/get', [Advantage::class, 'get'])->name('getAdminAdvantage');
            Route::get('/add', [Advantage::class, 'add'])->name('adminAddAdvantage');
            Route::get('/edit/{id}', [Advantage::class, 'edit'])->name('adminEditAdvantage');
            Route::post('/doAdd', [Advantage::class, 'doAdd'])->name('adminDoAddAdvantage');        
            Route::post('/doUpdate', [Advantage::class, 'doUpdate'])->name('adminDoUpdateAdvantage');
            Route::post('/doDelete', [Advantage::class, 'doDelete'])->name('adminDeleteAdvantage');
            Route::post('/doBulkDelete', [Advantage::class, 'doBulkDelete'])->name('adminBulkDeleteAdvantage');
        });

        Route::prefix('our-value')->group(function() {
            Route::get('/', [OurValue::class, 'index'])->name('adminOurValue');
            Route::get('/get', [OurValue::class, 'get'])->name('getAdminOurValue');
            Route::get('/add', [OurValue::class, 'add'])->name('adminAddOurValue');
            Route::get('/edit/{id}', [OurValue::class, 'edit'])->name('adminEditOurValue');
            Route::post('/doAdd', [OurValue::class, 'doAdd'])->name('adminDoAddOurValue');        
            Route::post('/doUpdate', [OurValue::class, 'doUpdate'])->name('adminDoUpdateOurValue');
            Route::post('/doDelete', [OurValue::class, 'doDelete'])->name('adminDeleteOurValue');
            Route::post('/doBulkDelete', [OurValue::class, 'doBulkDelete'])->name('adminBulkDeleteOurValue');
        });

        Route::prefix('solution-category')->group(function() {
            Route::get('/', [SolutionCategory::class, 'index'])->name('adminSolutionCategory');
            Route::get('/get', [SolutionCategory::class, 'get'])->name('getAdminSolutionCategory');

            Route::get('/getSolutionTestimonial', [SolutionCategory::class, 'getSolutionTestimonial'])->name('getAdminSolutionTestimonial');
            Route::get('/getSolutionAdvantage', [SolutionCategory::class, 'getSolutionAdvantage'])->name('getAdminSolutionAdvantage');
            Route::get('/getSolutionProject', [SolutionCategory::class, 'getSolutionProject'])->name('getAdminSolutionProject');
            Route::get('/getSolutionClient', [SolutionCategory::class, 'getSolutionClient'])->name('getAdminSolutionClient');

            Route::get('/add', [SolutionCategory::class, 'add'])->name('adminAddSolutionCategory');
            Route::get('/edit/{id}', [SolutionCategory::class, 'edit'])->name('adminEditSolutionCategory');
            Route::post('/doAdd', [SolutionCategory::class, 'doAdd'])->name('adminDoAddSolutionCategory');        
            Route::post('/doUpdate', [SolutionCategory::class, 'doUpdate'])->name('adminDoUpdateSolutionCategory');
            Route::post('/doDelete', [SolutionCategory::class, 'doDelete'])->name('adminDeleteSolutionCategory');
            Route::post('/doBulkDelete', [SolutionCategory::class, 'doBulkDelete'])->name('adminBulkDeleteSolutionCategory');
        });

        Route::prefix('solution-sub-category')->group(function() {
            Route::get('/', [SolutionSubCategory::class, 'index'])->name('adminSolutionSubCategory');
            Route::get('/get', [SolutionSubCategory::class, 'get'])->name('getAdminSolutionSubCategory');
            Route::get('/add', [SolutionSubCategory::class, 'add'])->name('adminAddSolutionSubCategory');
            Route::get('/edit/{id}', [SolutionSubCategory::class, 'edit'])->name('adminEditSolutionSubCategory');
            Route::post('/doAdd', [SolutionSubCategory::class, 'doAdd'])->name('adminDoAddSolutionSubCategory');        
            Route::post('/doUpdate', [SolutionSubCategory::class, 'doUpdate'])->name('adminDoUpdateSolutionSubCategory');
            Route::post('/doDelete', [SolutionSubCategory::class, 'doDelete'])->name('adminDeleteSolutionSubCategory');
            Route::post('/doBulkDelete', [SolutionSubCategory::class, 'doBulkDelete'])->name('adminBulkDeleteSolutionSubCategory');
        });

        Route::prefix('blog')->group(function() {
            Route::get('/', [Blog::class, 'index'])->name('adminBlog');
            Route::get('/get', [Blog::class, 'get'])->name('getAdminBlog');
            Route::get('/add', [Blog::class, 'add'])->name('adminAddBlog');
            Route::get('/edit/{id}', [Blog::class, 'edit'])->name('adminEditBlog');
            Route::post('/doAdd', [Blog::class, 'doAdd'])->name('adminDoAddBlog');        
            Route::post('/doUpdate', [Blog::class, 'doUpdate'])->name('adminDoUpdateBlog');
            Route::post('/doDelete', [Blog::class, 'doDelete'])->name('adminDeleteBlog');
            Route::post('/doBulkDelete', [Blog::class, 'doBulkDelete'])->name('adminBulkDeleteBlog');
        });

        Route::prefix('menu')->group(function() {
            Route::get('/', [Menu::class, 'index'])->name('adminMenu');
            Route::get('/get', [Menu::class, 'get'])->name('getAdminMenu');
            Route::get('/add', [Menu::class, 'add'])->name('adminAddMenu');
            Route::get('/edit/{id}', [Menu::class, 'edit'])->name('adminEditMenu');
            Route::get('/configure/{id}', [Menu::class, 'configure'])->name('adminConfigureMenu');
            Route::post('/doAdd', [Menu::class, 'doAdd'])->name('adminDoAddMenu');        
            Route::post('/doUpdate', [Menu::class, 'doUpdate'])->name('adminDoUpdateMenu');
            Route::post('/doUpdateData', [Menu::class, 'doUpdateData'])->name('adminDoUpdateMenuData');
            Route::post('/doDelete', [Menu::class, 'doDelete'])->name('adminDeleteMenu');
            Route::post('/doBulkDelete', [Menu::class, 'doBulkDelete'])->name('adminBulkDeleteMenu');
        });

        Route::prefix('menu-item')->group(function() {
            Route::get('/', [MenuItem::class, 'index'])->name('adminMenuItem');
            Route::get('/get', [MenuItem::class, 'get'])->name('getAdminMenuItem');
            Route::get('/add', [MenuItem::class, 'add'])->name('adminAddMenuItem');
            Route::get('/edit/{id}', [MenuItem::class, 'edit'])->name('adminEditMenuItem');
            Route::post('/doAdd', [MenuItem::class, 'doAdd'])->name('adminDoAddMenuItem');        
            Route::post('/doUpdate', [MenuItem::class, 'doUpdate'])->name('adminDoUpdateMenuItem');
            Route::post('/doDelete', [MenuItem::class, 'doDelete'])->name('adminDeleteMenuItem');
            Route::post('/doBulkDelete', [MenuItem::class, 'doBulkDelete'])->name('adminBulkDeleteMenuItem');
        });

        Route::prefix('blog-category')->group(function() {
            Route::get('/', [BlogCategory::class, 'index'])->name('adminBlogCategory');
            Route::get('/get', [BlogCategory::class, 'get'])->name('getAdminBlogCategory');
            Route::get('/add', [BlogCategory::class, 'add'])->name('adminAddBlogCategory');
            Route::get('/edit/{id}', [BlogCategory::class, 'edit'])->name('adminEditBlogCategory');
            Route::post('/doAdd', [BlogCategory::class, 'doAdd'])->name('adminDoAddBlogCategory');        
            Route::post('/doUpdate', [BlogCategory::class, 'doUpdate'])->name('adminDoUpdateBlogCategory');
            Route::post('/doDelete', [BlogCategory::class, 'doDelete'])->name('adminDeleteBlogCategory');
            Route::post('/doBulkDelete', [BlogCategory::class, 'doBulkDelete'])->name('adminBulkDeleteBlogCategory');
        });

        Route::prefix('governance')->group(function() {
            Route::get('/', [Governance::class, 'index'])->name('adminGovernance');
            Route::get('/get', [Governance::class, 'get'])->name('getAdminGovernance');
            Route::get('/getGovernancePage', [Governance::class, 'getPage'])->name('getAdminGovernancePage');
            Route::get('/add', [Governance::class, 'add'])->name('adminAddGovernance');
            Route::get('/edit/{id}', [Governance::class, 'edit'])->name('adminEditGovernance');
            Route::post('/doAdd', [Governance::class, 'doAdd'])->name('adminDoAddGovernance');        
            Route::post('/doUpdate', [Governance::class, 'doUpdate'])->name('adminDoUpdateGovernance');
            Route::post('/doDelete', [Governance::class, 'doDelete'])->name('adminDeleteGovernance');
            Route::post('/doBulkDelete', [Governance::class, 'doBulkDelete'])->name('adminBulkDeleteGovernance');
        });

        Route::prefix('governance-category')->group(function() {
            Route::get('/', [GovernanceCategory::class, 'index'])->name('adminGovernanceCategory');
            Route::get('/get', [GovernanceCategory::class, 'get'])->name('getAdminGovernanceCategory');
            Route::get('/add', [GovernanceCategory::class, 'add'])->name('adminAddGovernanceCategory');
            Route::get('/edit/{id}', [GovernanceCategory::class, 'edit'])->name('adminEditGovernanceCategory');
            Route::post('/doAdd', [GovernanceCategory::class, 'doAdd'])->name('adminDoAddGovernanceCategory');        
            Route::post('/doUpdate', [GovernanceCategory::class, 'doUpdate'])->name('adminDoUpdateGovernanceCategory');
            Route::post('/doDelete', [GovernanceCategory::class, 'doDelete'])->name('adminDeleteGovernanceCategory');
            Route::post('/doBulkDelete', [GovernanceCategory::class, 'doBulkDelete'])->name('adminBulkDeleteGovernanceCategory');
        });


        Route::prefix('committee')->group(function() {
            Route::get('/', [Committee::class, 'index'])->name('adminCommittee');
            Route::get('/get', [Committee::class, 'get'])->name('getAdminCommittee');
            Route::get('/add', [Committee::class, 'add'])->name('adminAddCommittee');
            Route::get('/edit/{id}', [Committee::class, 'edit'])->name('adminEditCommittee');
            Route::post('/doAdd', [Committee::class, 'doAdd'])->name('adminDoAddCommittee');        
            Route::post('/doUpdate', [Committee::class, 'doUpdate'])->name('adminDoUpdateCommittee');
            Route::post('/doDelete', [Committee::class, 'doDelete'])->name('adminDeleteCommittee');
            Route::post('/doBulkDelete', [Committee::class, 'doBulkDelete'])->name('adminBulkDeleteCommittee');
        });

        Route::prefix('department')->group(function() {
            Route::get('/', [Department::class, 'index'])->name('adminDepartment');
            Route::get('/get', [Department::class, 'get'])->name('getAdminDepartment');
            Route::get('/add', [Department::class, 'add'])->name('adminAddDepartment');
            Route::get('/edit/{id}', [Department::class, 'edit'])->name('adminEditDepartment');
            Route::post('/doAdd', [Department::class, 'doAdd'])->name('adminDoAddDepartment');        
            Route::post('/doUpdate', [Department::class, 'doUpdate'])->name('adminDoUpdateDepartment');
            Route::post('/doDelete', [Department::class, 'doDelete'])->name('adminDeleteDepartment');
            Route::post('/doBulkDelete', [Department::class, 'doBulkDelete'])->name('adminBulkDeleteDepartment');
        });

        Route::prefix('pdf')->group(function() {
            Route::get('/', [Pdf::class, 'index'])->name('adminPdf');
            Route::get('/get', [Pdf::class, 'get'])->name('getAdminPdf');
            Route::get('/add', [Pdf::class, 'add'])->name('adminAddPdf');
            Route::get('/edit/{id}', [Pdf::class, 'edit'])->name('adminEditPdf');
            Route::post('/doAdd', [Pdf::class, 'doAdd'])->name('adminDoAddPdf');        
            Route::post('/doUpdate', [Pdf::class, 'doUpdate'])->name('adminDoUpdatePdf');
            Route::post('/doDelete', [Pdf::class, 'doDelete'])->name('adminDeletePdf');
            Route::post('/doBulkDelete', [Pdf::class, 'doBulkDelete'])->name('adminBulkDeletePdf');
        });

        Route::prefix('meeting')->group(function() {
            Route::get('/', [Meeting::class, 'index'])->name('adminMeeting');
            Route::get('/get', [Meeting::class, 'get'])->name('getAdminMeeting');
            Route::get('/getPdf', [Meeting::class, 'getPdf'])->name('getAdminMeetingPdf');
            Route::get('/add', [Meeting::class, 'add'])->name('adminAddMeeting');
            Route::get('/edit/{id}', [Meeting::class, 'edit'])->name('adminEditMeeting');
            Route::post('/doAdd', [Meeting::class, 'doAdd'])->name('adminDoAddMeeting');        
            Route::post('/doUpdate', [Meeting::class, 'doUpdate'])->name('adminDoUpdateMeeting');
            Route::post('/doDelete', [Meeting::class, 'doDelete'])->name('adminDeleteMeeting');
            Route::post('/doBulkDelete', [Meeting::class, 'doBulkDelete'])->name('adminBulkDeleteMeeting');
        });

        Route::prefix('investor')->group(function() {
            Route::get('/', [Investor::class, 'index'])->name('adminInvestor');
            Route::get('/get', [Investor::class, 'get'])->name('getAdminInvestor');
            Route::get('/getPdf', [Investor::class, 'getPdf'])->name('getAdminInvestorPdf');
            Route::get('/add', [Investor::class, 'add'])->name('adminAddInvestor');
            Route::get('/edit/{id}', [Investor::class, 'edit'])->name('adminEditInvestor');
            Route::post('/doAdd', [Investor::class, 'doAdd'])->name('adminDoAddInvestor');        
            Route::post('/doUpdate', [Investor::class, 'doUpdate'])->name('adminDoUpdateInvestor');
            Route::post('/doDelete', [Investor::class, 'doDelete'])->name('adminDeleteInvestor');
            Route::post('/doBulkDelete', [Investor::class, 'doBulkDelete'])->name('adminBulkDeleteInvestor');
        });

        Route::prefix('investor-contact')->group(function() {
            Route::get('/', [InvestorContact::class, 'index'])->name('adminInvestorContact');
            Route::get('/get', [InvestorContact::class, 'get'])->name('getAdminInvestorContact');
            Route::get('/getInvestor', [InvestorContact::class, 'getInvestor'])->name('getAdminContactInvestor');
            Route::get('/add', [InvestorContact::class, 'add'])->name('adminAddInvestorContact');
            Route::get('/edit/{id}', [InvestorContact::class, 'edit'])->name('adminEditInvestorContact');
            Route::post('/doAdd', [InvestorContact::class, 'doAdd'])->name('adminDoAddInvestorContact');        
            Route::post('/doUpdate', [InvestorContact::class, 'doUpdate'])->name('adminDoUpdateInvestorContact');
            Route::post('/doDelete', [InvestorContact::class, 'doDelete'])->name('adminDeleteInvestorContact');
            Route::post('/doBulkDelete', [InvestorContact::class, 'doBulkDelete'])->name('adminBulkDeleteInvestorContact');
        });

        Route::prefix('newsroom')->group(function() {
            Route::get('/', [Newsroom::class, 'index'])->name('adminNewsroom');
            Route::get('/get', [Newsroom::class, 'get'])->name('getAdminNewsroom');
            Route::get('/add', [Newsroom::class, 'add'])->name('adminAddNewsroom');
            Route::get('/edit/{id}', [Newsroom::class, 'edit'])->name('adminEditNewsroom');
            Route::post('/doAdd', [Newsroom::class, 'doAdd'])->name('adminDoAddNewsroom');        
            Route::post('/doUpdate', [Newsroom::class, 'doUpdate'])->name('adminDoUpdateNewsroom');
            Route::post('/doDelete', [Newsroom::class, 'doDelete'])->name('adminDeleteNewsroom');
            Route::post('/doBulkDelete', [Newsroom::class, 'doBulkDelete'])->name('adminBulkDeleteNewsroom');
        });

        Route::prefix('press-release')->group(function() {
            Route::get('/', [PressRelease::class, 'index'])->name('adminPressRelease');
            Route::get('/get', [PressRelease::class, 'get'])->name('getAdminPressRelease');
            Route::get('/add', [PressRelease::class, 'add'])->name('adminAddPressRelease');
            Route::get('/edit/{id}', [PressRelease::class, 'edit'])->name('adminEditPressRelease');
            Route::post('/doAdd', [PressRelease::class, 'doAdd'])->name('adminDoAddPressRelease');        
            Route::post('/doUpdate', [PressRelease::class, 'doUpdate'])->name('adminDoUpdatePressRelease');
            Route::post('/doDelete', [PressRelease::class, 'doDelete'])->name('adminDeletePressRelease');
            Route::post('/doBulkDelete', [PressRelease::class, 'doBulkDelete'])->name('adminBulkDeletePressRelease');
        });

        Route::prefix('resource-library')->group(function() {
            Route::get('/', [ResourceLibrary::class, 'index'])->name('adminResourceLibrary');
            Route::get('/get', [ResourceLibrary::class, 'get'])->name('getAdminResourceLibrary');
            Route::get('/add', [ResourceLibrary::class, 'add'])->name('adminAddResourceLibrary');
            Route::get('/edit/{id}', [ResourceLibrary::class, 'edit'])->name('adminEditResourceLibrary');
            Route::post('/doAdd', [ResourceLibrary::class, 'doAdd'])->name('adminDoAddResourceLibrary');        
            Route::post('/doUpdate', [ResourceLibrary::class, 'doUpdate'])->name('adminDoUpdateResourceLibrary');
            Route::post('/doDelete', [ResourceLibrary::class, 'doDelete'])->name('adminDeleteResourceLibrary');
            Route::post('/doBulkDelete', [ResourceLibrary::class, 'doBulkDelete'])->name('adminBulkDeleteResourceLibrary');
        });

        //Site Settings
        Route::prefix('site-settings')->group(function() {
            Route::get('/', [SiteSettings::class, 'index'])->name('adminSiteSetting');
            Route::get('/purge-cache', [SiteSettings::class, 'purgeCache'])->name('adminPurgeCache');
            Route::post('/doUpdateGeneralSetting', [SiteSettings::class, 'doUpdateGeneralSetting'])->name('adminDoUpdateGeneralSetting');
            Route::post('/doUpdateScripts', [SiteSettings::class, 'doUpdateScripts'])->name('adminDoUpdateScripts');
            Route::post('/doUpdateSocialIcons', [SiteSettings::class, 'doUpdateSocialIcons'])->name('adminDoUpdateSocialIcons');
            Route::post('/doUpdateSMTP', [SiteSettings::class, 'doUpdateSMTP'])->name('adminDoUpdateSMTP');
        });

        //Homepge
        Route::prefix('homepage')->group(function() {
            Route::get('/', [Homepage::class, 'index'])->name('adminHomepage');
            Route::post('/doUpdateHomeFeatures', [Homepage::class, 'doUpdateHomeFeatures'])->name('adminDoUpdateHomeFeatures');
            Route::post('/doUpdateHomeCsr', [Homepage::class, 'doUpdateHomeCsr'])->name('adminDoUpdateHomeCsr');
            Route::post('/doUpdateHomeAbout', [Homepage::class, 'doUpdateHomeAbout'])->name('adminDoUpdateHomeAbout');
            Route::post('/doUpdateHomeAnnouncement', [Homepage::class, 'doUpdateHomeAnnouncement'])->name('adminDoUpdateHomeAnnouncement');
        });

        //About Page
        Route::prefix('about-page')->group(function() {
            Route::get('/', [AboutPage::class, 'index'])->name('adminAboutPage');
            Route::post('/doUpdateAboutBanner', [AboutPage::class, 'doUpdateAboutBanner'])->name('adminDoUpdateAboutBanner');
            Route::post('/doUpdateAboutWhoWeAre', [AboutPage::class, 'doUpdateAboutWhoWeAre'])->name('adminDoUpdateAboutWhoWeAre');
            Route::post('/doUpdateAboutPurpose', [AboutPage::class, 'doUpdateAboutPurpose'])->name('adminDoUpdateAboutPurpose');
            Route::post('/doUpdateCompanyProfile', [AboutPage::class, 'doUpdateCompanyProfile'])->name('adminDoUpdateAboutCompanyProfile');

            Route::post('/doUpdateHomeMission', [AboutPage::class, 'doUpdateHomeMission'])->name('adminDoUpdateHomeMission');
            
        });

        //CMS
        Route::prefix('cms')->group(function() {
            //Contact
            Route::get('/contact', [ContactPage::class, 'contact'])->name('adminContactPage');
            Route::post('/doUpdateContactBanner', [ContactPage::class, 'doUpdateContactBanner'])->name('adminDoUpdateContactBanner');
            Route::post('/doUpdateContactInformation', [ContactPage::class, 'doUpdateContactInformation'])->name('adminDoUpdateContactInformation');
            Route::post('/doUpdateOfficeInformation', [ContactPage::class, 'doUpdateOfficeInformation'])->name('adminDoUpdateOfficeInformation');
            Route::post('/doUpdateContactForm', [ContactPage::class, 'doUpdateContactForm'])->name('adminDoUpdateContactForm');

            //Newsroom
            Route::get('/newsroom', [NewsroomPage::class, 'index'])->name('adminNewsroomPage');
            Route::post('/doUpdateNewsroomBanner', [NewsroomPage::class, 'doUpdateNewsroomBanner'])->name('adminDoUpdateNewsroomBanner');

            //Life@BirlaNU
            Route::get('/life', [LifePage::class, 'index'])->name('adminLifePage');
            Route::post('/doUpdateLifeBanner', [LifePage::class, 'doUpdateLifeBanner'])->name('adminDoUpdateLifeBanner');
            Route::post('/doUpdateLifeFoundation', [LifePage::class, 'doUpdateLifeFoundation'])->name('adminDoUpdateLifeFoundation');
            Route::post('/doUpdateLifePeople', [LifePage::class, 'doUpdateLifePeople'])->name('adminDoUpdateLifePeople');
            Route::post('/doUpdateLifeEmployee', [LifePage::class, 'doUpdateLifeEmployee'])->name('adminDoUpdateLifeEmployee');

            //Blog
            Route::get('/blog', [BlogPage::class, 'index'])->name('adminBlogPage');
            Route::post('/doUpdateBlogCms', [BlogPage::class, 'doUpdateBlogCms'])->name('adminDoUpdateBlogCms');

            //Investor
            Route::get('/investor', [InvestorPage::class, 'index'])->name('adminInvestorPage');
            Route::post('/doUpdateInvestorBanner', [InvestorPage::class, 'doUpdateBanner'])->name('adminDoUpdateInvestorBanner');
            Route::post('/doUpdateInvestorFinancialInfo', [InvestorPage::class, 'doUpdateInvestorFinancialInfo'])->name('adminDoUpdateInvestorFinancialInfo');
            Route::post('/doUpdateInvestorInsight', [InvestorPage::class, 'doUpdateInvestorInsight'])->name('adminDoUpdateInvestorInsight');
            Route::post('/doUpdateInvestorGovernance', [InvestorPage::class, 'doUpdateInvestorGovernance'])->name('adminDoUpdateInvestorGovernance');

            //csr
            Route::get('/csr', [CsrPage::class, 'index'])->name('adminCsrPage');
            Route::post('/doUpdateCsrBanner', [CsrPage::class, 'doUpdateBanner'])->name('adminDoUpdateCsrBanner');
            Route::post('/doUpdateCsrAbout', [CsrPage::class, 'doUpdateAbout'])->name('adminDoUpdateCsrAbout');
            Route::post('/doUpdateCsrHealth', [CsrPage::class, 'doUpdateHealth'])->name('adminDoUpdateCsrHealth');
            Route::post('/doUpdateCsrCommunitiy', [CsrPage::class, 'doUpdateCommunitiy'])->name('adminDoUpdateCsrCommunitiy');
        });

        //New

        Route::prefix('property-type')->group(function() {
            Route::get('/', [PropertyType::class, 'index'])->name('adminPropertyType');
            Route::get('/get', [PropertyType::class, 'get'])->name('getAdminPropertyType');

            Route::post('/getPropertyCategory', [PropertyType::class, 'getPropertyCategory'])->name('getAdminPropertyCategoryByType');


            Route::get('/add', [PropertyType::class, 'add'])->name('adminAddPropertyType');
            Route::get('/edit/{id}', [PropertyType::class, 'edit'])->name('adminEditPropertyType');
            Route::post('/doAdd', [PropertyType::class, 'doAdd'])->name('adminDoAddPropertyType');
            Route::post('/doUpdate', [PropertyType::class, 'doUpdate'])->name('adminDoUpdatePropertyType');
            Route::post('/doDelete', [PropertyType::class, 'doDelete'])->name('adminDeletePropertyType');
            Route::post('/doBulkDelete', [PropertyType::class, 'doBulkDelete'])->name('adminBulkDeletePropertyType');
        });

        Route::prefix('property')->group(function() {
            Route::get('/', [Property::class, 'index'])->name('adminProperty');
            Route::get('/get', [Property::class, 'get'])->name('getAdminProperty');
            Route::get('/add', [Property::class, 'add'])->name('adminAddProperty');
            
            Route::get('/edit/{id}', [Property::class, 'edit'])->name('adminEditProperty');
            Route::get('/view/{id}', [Property::class, 'view'])->name('adminViewProperty');

            Route::post('/doAdd', [Property::class, 'doAdd'])->name('adminDoAddProperty');
            Route::post('/doUpdate', [Property::class, 'doUpdate'])->name('adminDoUpdateProperty');
            Route::post('/doDelete', [Property::class, 'doDelete'])->name('adminDeleteProperty');

            Route::post('/doUpdateStatus', [Property::class, 'doUpdateStatus'])->name('adminDoUpdatePropertyStatus');
            Route::post('/doUpdateAdminStatus', [Property::class, 'doUpdateAdminStatus'])->name('adminDoUpdatePropertyAdminStatus');

            Route::post('/doBulkDelete', [Property::class, 'doBulkDelete'])->name('adminBulkDeleteProperty');
        });

        Route::prefix('property-category')->group(function() {
            Route::get('/', [PropertyCategory::class, 'index'])->name('adminPropertyCategory');
            Route::get('/get', [PropertyCategory::class, 'get'])->name('getAdminPropertyCategory');
            Route::get('/add', [PropertyCategory::class, 'add'])->name('adminAddPropertyCategory');
            Route::get('/edit/{id}', [PropertyCategory::class, 'edit'])->name('adminEditPropertyCategory');
            Route::post('/doAdd', [PropertyCategory::class, 'doAdd'])->name('adminDoAddPropertyCategory');
            Route::post('/doUpdate', [PropertyCategory::class, 'doUpdate'])->name('adminDoUpdatePropertyCategory');
            Route::post('/doDelete', [PropertyCategory::class, 'doDelete'])->name('adminDeletePropertyCategory');
            Route::post('/doBulkDelete', [PropertyCategory::class, 'doBulkDelete'])->name('adminBulkDeletePropertyCategory');
        });

        Route::prefix('amenity')->group(function() {
            Route::get('/', [Amenity::class, 'index'])->name('adminAmenity');
            Route::get('/get', [Amenity::class, 'get'])->name('getAdminAmenity');
            Route::get('/add', [Amenity::class, 'add'])->name('adminAddAmenity');
            Route::get('/edit/{id}', [Amenity::class, 'edit'])->name('adminEditAmenity');
            Route::post('/doAdd', [Amenity::class, 'doAdd'])->name('adminDoAddAmenity');
            Route::post('/doUpdate', [Amenity::class, 'doUpdate'])->name('adminDoUpdateAmenity');
            Route::post('/doDelete', [Amenity::class, 'doDelete'])->name('adminDeleteAmenity');
            Route::post('/doBulkDelete', [Amenity::class, 'doBulkDelete'])->name('adminBulkDeleteAmenity');
        });

        Route::prefix('country')->group(function() {
            Route::get('/', [Country::class, 'index'])->name('adminCountry');
            Route::get('/get', [Country::class, 'get'])->name('getAdminCountry');
            Route::get('/add', [Country::class, 'add'])->name('adminAddCountry');
            Route::get('/edit/{id}', [Country::class, 'edit'])->name('adminEditCountry');
            Route::post('/doAdd', [Country::class, 'doAdd'])->name('adminDoAddCountry');
            Route::post('/doUpdate', [Country::class, 'doUpdate'])->name('adminDoUpdateCountry');
            Route::post('/doDelete', [Country::class, 'doDelete'])->name('adminDeleteCountry');
            Route::post('/doBulkDelete', [Country::class, 'doBulkDelete'])->name('adminBulkDeleteCountry');
        });

        Route::prefix('state')->group(function() {
            Route::get('/', [State::class, 'index'])->name('adminState');
            Route::get('/get', [State::class, 'get'])->name('getAdminState');
            Route::get('/add', [State::class, 'add'])->name('adminAddState');
            Route::get('/edit/{id}', [State::class, 'edit'])->name('adminEditState');
            Route::post('/doAdd', [State::class, 'doAdd'])->name('adminDoAddState');
            Route::post('/doUpdate', [State::class, 'doUpdate'])->name('adminDoUpdateState');
            Route::post('/doDelete', [State::class, 'doDelete'])->name('adminDeleteState');
            Route::post('/doBulkDelete', [State::class, 'doBulkDelete'])->name('adminBulkDeleteState');
        });

        Route::prefix('city')->group(function() {
            Route::get('/', [City::class, 'index'])->name('adminCity');
            Route::get('/get', [City::class, 'get'])->name('getAdminCity');
            Route::post('/fetchStates', [City::class, 'fetchStates'])->name('fetchStates');

            Route::get('/add', [City::class, 'add'])->name('adminAddCity');
            Route::get('/edit/{id}', [City::class, 'edit'])->name('adminEditCity');
            Route::post('/doAdd', [City::class, 'doAdd'])->name('adminDoAddCity');
            Route::post('/doUpdate', [City::class, 'doUpdate'])->name('adminDoUpdateCity');
            Route::post('/doDelete', [City::class, 'doDelete'])->name('adminDeleteCity');
            Route::post('/doBulkDelete', [City::class, 'doBulkDelete'])->name('adminBulkDeleteCity');
        });

        Route::prefix('area')->group(function() {
            Route::get('/', [Area::class, 'index'])->name('adminArea');
            Route::get('/get', [Area::class, 'get'])->name('getAdminArea');
            Route::post('/fetchStates', [Area::class, 'fetchStates'])->name('fetchStates');
            Route::post('/fetchCities', [Area::class, 'fetchCities'])->name('fetchCities');

            Route::get('/add', [Area::class, 'add'])->name('adminAddArea');
            Route::get('/edit/{id}', [Area::class, 'edit'])->name('adminEditArea');
            Route::post('/doAdd', [Area::class, 'doAdd'])->name('adminDoAddArea');
            Route::post('/doUpdate', [Area::class, 'doUpdate'])->name('adminDoUpdateArea');
            Route::post('/doDelete', [Area::class, 'doDelete'])->name('adminDeleteArea');
            Route::post('/doBulkDelete', [Area::class, 'doBulkDelete'])->name('adminBulkDeleteArea');
        });

    });

});

Route::get('/projects/{slug}', [Home::class, 'projectDetail'])->name('projectDetailPage');
Route::get('/{slug}', [Home::class, 'propertyListingPage'])->name('propertyListingPage');
Route::get('/{city}/{property}', [Home::class, 'propertyDetail'])->name('propertyDetailPage');