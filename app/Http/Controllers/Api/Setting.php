<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\BlogModel;
use App\Models\BlogCategoryModel;
use App\Models\CmsModel;
use App\Models\SettingModel;
use App\Models\MenuModel;
use App\Models\MenuItemModel;


class Setting extends Controller {

	public function api() {
		$setting = new SettingModel();

		$headerMenu = MenuModel::where(['isActive' => true, 'assign' => 'header'])->pluck('data')->first();
		$headerMenu = json_decode($headerMenu, true);

		$footerMenu1 = MenuModel::where(['isActive' => true, 'assign' => 'footer-1'])->pluck('data')->first();
		$footerMenu1 = json_decode($footerMenu1, true);

		$footerMenu3 = MenuModel::where(['isActive' => true, 'assign' => 'footer-3'])->pluck('data')->first();
		$footerMenu3 = json_decode($footerMenu3, true);

		$data = [
			'websiteName' => $setting->getSetting('website_name'),
			'websiteLogo' => getImg($setting->getSetting('website_logo')),
			'websiteLogo2' => getImg($setting->getSetting('website_logo_2')),
			'footerLogo' => getImg($setting->getSetting('footer_logo')),
			'favicon' => getImg($setting->getSetting('favicon')),
			'copyright' => $setting->getSetting('copyright'),

			'footerDescription' => $setting->getSetting('footerDescription'),
		    'footerAddress' => $setting->getSetting('footerAddress'),
		    'cinNo' => $setting->getSetting('cinNo'),
		    'mobileNumber' => $setting->getSetting('mobileNumber'),
		    'tollFreeNumber' => $setting->getSetting('tollFreeNumber'),
		    'mailAddress' => $setting->getSetting('mailAddress'),

			'scripts' => [
				'header' => $setting->getSetting('header_scripts'),
				'body' => $setting->getSetting('body_scripts'),
				'footer' => $setting->getSetting('footer_scripts'),
				'css' => $setting->getSetting('custom_css'),
				'js' => $setting->getSetting('custom_js'),
			],

			'social' => [
				'facebook' => $setting->getSetting('facebook_url'),
				'twitter' => $setting->getSetting('twitter_url'),
				'linkedin' => $setting->getSetting('linkedin_url'),
				'youtube' => $setting->getSetting('youtube_url'),
				'instagram' => $setting->getSetting('instagram_url'),
				'whatsapp' => $setting->getSetting('whatsapp_url'),
			],

			'reachUsButtonName' => $setting->getSetting('reachUsButtonName'),
			'reachUsButtonLink' => $setting->getSetting('reachUsButtonLink'),

			'header' => $this->fetchMenuItemDetails($headerMenu),
			'footer1' => $this->fetchMenuItemDetails($footerMenu1),
			'footer3' => $this->fetchMenuItemDetails($footerMenu3),
		];

		return response()->json([
	        'data' => $data,
	        'status' => 200,
	        'message' => 'The setting retrieved successfully',
	    ]);
	}

	// private function fetchMenuItemDetails($menu) {
	//     foreach ($menu as &$item) {
	//         // Fetch menu item details from MenuItemModel using `mid`
	//         $menuItem = MenuItemModel::find($item['mid']);

	//         if ($menuItem) {
	//             // Add menu item details to the current item
	//             $item['name'] = $menuItem->name;
	//             $item['link'] = $menuItem->link;
	//             $item['description'] = $menuItem->description;
	//             $item['thumbnail'] = $menuItem->thumbnail;
	//             $item['clickable'] = $menuItem->clickable;
	//             $item['megamenu'] = $menuItem->megamenu;

	//             // Process submenus if they exist
	//             $item['submenu1'] = $this->fetchSubmenuDetails($menuItem->submenu1);
	//             $item['submenu2'] = $this->fetchSubmenuDetails($menuItem->submenu2);
	//             $item['submenu3'] = $this->fetchSubmenuDetails($menuItem->submenu3);
	//             $item['submenu4'] = $this->fetchSubmenuDetails($menuItem->submenu4);
	//         }

	//         // Recursively process children
	//         if (!empty($item['children'])) {
	//             $item['children'] = $this->fetchMenuItemDetails($item['children']);
	//         }
	//     }

	//     return $menu;
	// }

	// /**
	//  * Fetch details for submenus (submenu1, submenu2, submenu3, submenu4).
	//  */
	// private function fetchSubmenuDetails($submenu) {
	//     if (empty($submenu)) {
	//         return [];
	//     }

	//     // Decode the JSON array of `mid` values
	//     $submenuIds = json_decode($submenu, true);

	//     if (!is_array($submenuIds)) {
	//         return [];
	//     }

	//     $submenuDetails = [];

	//     // Fetch details for each `mid` in the submenu
	//     foreach ($submenuIds as $mid) {
	//         $menuItem = MenuItemModel::find($mid);

	//         if ($menuItem) {
	//             $submenuDetails[] = [
	//                 'id' => $mid,
	//                 'name' => $menuItem->name,
	//                 'link' => $menuItem->link,
	//                 'description' => $menuItem->description,
	//                 'thumbnail' => $menuItem->thumbnail,
	//                 'clickable' => $menuItem->clickable,
	//                 'megamenu' => $menuItem->megamenu,
	//             ];
	//         }
	//     }

	//     return $submenuDetails;
	// }

	private function fetchMenuItemDetails($menu) {

		if (empty($menu)) {
			return [];
		}

	    foreach ($menu as &$item) {
	        // Fetch menu item details from MenuItemModel using `mid`
	        $menuItem = MenuItemModel::find($item['mid']);

	        if ($menuItem) {
	            // Add menu item details to the current item
	            $item['name'] = $menuItem->name;
	            $item['link'] = $menuItem->link;
	            $item['clickable'] = $menuItem->clickable;
	            $item['megamenu'] = $menuItem->megamenu;
	            

	            // Add description only if it exists
	            if (!empty($menuItem->description)) {
	                $item['description'] = $menuItem->description;
	            }

	            // Add thumbnail only if it exists
	            if (!empty($menuItem->thumbnail)) {
	                $item['thumbnail'] = getImg($menuItem->thumbnail);
	            }

	            // Process submenus if they exist
	            $submenu1 = $this->fetchSubmenuDetails($menuItem->submenu1);
	            if (!empty($submenu1)) {
	                $item['submenu1'] = $submenu1;
	                //$item['submenuList'][] = $submenu1;
	            }

	            $submenu2 = $this->fetchSubmenuDetails($menuItem->submenu2);
	            if (!empty($submenu2)) {
	                $item['submenu2'] = $submenu2;
	                //$item['submenuList'][] = $submenu2;
	            }

	            $submenu3 = $this->fetchSubmenuDetails($menuItem->submenu3);
	            if (!empty($submenu3)) {
	                $item['submenu3'] = $submenu3;
	                //$item['submenuList'][] = $submenu3;
	            }

	            $submenu4 = $this->fetchSubmenuDetails($menuItem->submenu4);
	            if (!empty($submenu4)) {
	                $item['submenu4'] = $submenu4;
	                //$item['submenuList'][] = $submenu4;
	            }
	        }

	        // Recursively process children
	        if (!empty($item['children'])) {
	            $item['children'] = $this->fetchMenuItemDetails($item['children']);
	        }
	    }

	    return $menu;
	}

	private function fetchSubmenuDetails($submenu) {
	    if (empty($submenu)) {
	        return [];
	    }

	    // Decode the JSON array of `mid` values
	    $submenuIds = json_decode($submenu, true);

	    if (!is_array($submenuIds)) {
	        return [];
	    }

	    $submenuDetails = [];

	    // Fetch details for each `mid` in the submenu
	    foreach ($submenuIds as $mid) {
	        $menuItem = MenuItemModel::find($mid);

	        if ($menuItem) {
	            $submenuItem = [
	                'id' => $mid,
	                'name' => $menuItem->name,
	                'link' => $menuItem->link,
	                'clickable' => $menuItem->clickable,
	                'megamenu' => $menuItem->megamenu,
	            ];

	            // Add description only if it exists
	            if (!empty($menuItem->description)) {
	                $submenuItem['description'] = $menuItem->description;
	            }

	            // Add thumbnail only if it exists
	            if (!empty($menuItem->thumbnail)) {
	                $submenuItem['thumbnail'] = $menuItem->thumbnail;
	            }

	            $submenuDetails[] = $submenuItem;
	        }
	    }

	    return $submenuDetails;
	}

}