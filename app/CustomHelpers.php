<?php

// namespace App;

use Illuminate\Http\Request;


use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cookie;
//use Request;

use App\Models\AdminModel;
use App\Models\UserModel;
use App\Models\MediaModel;
use App\Models\SettingModel;

use App\Models\PdfModel;
use App\Models\InvestorModel;
use App\Models\MenuItemModel;
use App\Models\RedirectModel;
use App\Models\MetaDataModel;
use App\Models\PropertyDocsModel;

function getImg($imageId) {
    $mediaData = MediaModel::find($imageId);
    if (!empty($mediaData)) {
        return url('public/').'/'.$mediaData->path;
    }
    return '';
}

function getImg2($imageId) {
    $mediaData = MediaModel::find($imageId);
    if (!empty($mediaData)) {
        return url('public/').'/'.$mediaData->path;
    }
    return null;
}

function getImgNew($imageId) {
    $mediaData = MediaModel::find($imageId);
    if (!empty($mediaData)) {
        if ($mediaData->ext == 'pdf') {
        	return url('public/pdf.png');
        } 

        return url('public/').'/'.$mediaData->path;

    }
    return asset('frontend/default.png'); // Assuming 'public/frontend/default.png'
}

function getMediaExt($imageId) {
	$mediaData = MediaModel::where('id', $imageId)->first();
	if (!empty($mediaData)) {
		return $mediaData->ext;
	} else {
		return '';
	}
}

// Project Related Function End

function isUserLoggedIn($col='') {
	$userSess = Session::get('user');
	if (!empty($userSess)) {
		$userId = $userSess['id'];
		$userData = UserModel::where(['id' => $userId, 'status' => true])->first();

		if (!empty($userData)) {
			
			if (!empty($col)) {
				return $userData->{$col};
			}

			return true;

		} else {
			Session::forget('user');
			return false;
		}

	}

	return false;
}

function getUserAvatarData($name) {
    // Extract initials (first letter of first 2 words)
    $words = explode(' ', trim($name));
    $initials = strtoupper(substr($words[0], 0, 1));
    if (count($words) > 1) {
        $initials .= strtoupper(substr($words[1], 0, 1));
    }

    // Generate a consistent color hash
    $colors = [
        'bg-red-500', 'bg-green-500', 'bg-blue-500', 'bg-yellow-500',
        'bg-purple-500', 'bg-pink-500', 'bg-indigo-500', 'bg-teal-500',
        'bg-orange-500', 'bg-rose-500'
    ];

    $index = ord(strtoupper($initials[0])) % count($colors);
    $bgColor = $colors[$index];

    return [
        'initials' => $initials,
        'bgColor' => $bgColor,
    ];
}

function getUserName($name) {
    $words = explode(' ', trim($name));
    $result = $words[0]; // First word completely

    if (count($words) > 1) {
        $result .= ' ' . strtoupper(substr($words[1], 0, 1)); // First letter of second word
    }

    return $result;
}

function adminInfo($col='') {
	
	$adminSess = Session::get('adminSess');

	if (!empty($adminSess)) {
		
		$getAdminDetail = AdminModel::select('admins.*', 'roles.role_name', 'roles.permissions', 'media.path', 'media.alt')
		->join('roles', 'admins.role_id', '=', 'roles.id')
		->leftJoin('media', 'admins.profile', '=', 'media.id')
		->where('admins.id', $adminSess['adminId'])
		->first();

		if ($adminSess) {
			if (!empty($col)) {
				return $getAdminDetail->{$col};
			} else {
				return $getAdminDetail;
			}
		}

	} else {
		return false;
	}
	
}

function adminInfoById($id, $col='') {
	
	$getAdminDetail = AdminModel::select('admins.*', 'roles.role_name', 'roles.permissions', 'media.path', 'media.alt')
		->join('roles', 'admins.role_id', '=', 'roles.id')
		->leftJoin('media', 'admins.profile', '=', 'media.id')
		->where('admins.id', $id)
		->first();

	if (!empty($getAdminDetail)) {
		if (!empty($col)) {
			return $getAdminDetail->{$col};
		} else {
			return $getAdminDetail;
		}
	} else {
		return false;
	}
	
}

function adminId() {
	$adminSess = Session::get('adminSess');
	if (!empty($adminSess)) {
		return $adminSess['adminId'];
	} else {
		return false;
	}
}

function userInfo($col='') {
	
	$userSess = Session::get('userSess');

	if (!empty($userSess)) {
		
		$getUserDetail = UserModel::select('users.*', 'media.path', 'media.alt', 'badges.badge_img')
		->leftJoin('media', 'users.profile_picture', '=', 'media.id')
		->leftJoin('badges', 'users.badge_id', '=', 'badges.id')
		->where('users.id', $userSess['userId'])
		->first();

		if ($userSess) {
			if (!empty($col)) {
				return $getUserDetail->{$col};
			} else {
				return $getUserDetail;
			}
		}

	} else {
		return false;
	}
	
}

function userInfoById($id) {
	
	return UserModel::select('users.*', 'media.path', 'media.alt')
	->leftJoin('media', 'users.profile_picture', '=', 'media.id')
	->where('users.id', $id)
	->first();
}

function checkPermission($module, $permission) {
	$getAdminData = adminInfo();

	//super admin role id is 1
	if ($getAdminData->role_id == 1) {
		
		return true;

	} else {

		$getPermission = $getAdminData->permissions;

		if (!empty($getPermission)) {
			
			$getPermission = json_decode($getPermission);

			if (isset($getPermission->{$module}->{$permission}) && $getPermission->{$module}->{$permission}) {
				return true;
			}

			return false;

		} else {
			return false;
		}

	}
}

if (!function_exists('validateSlug')) {
	function validateSlug($tbl, $col, $slug, $id=null) {

		if (empty($id)) {
			$isSlugExist = DB::table($tbl)->where($col, 'like', $slug.'%')->select($col);
		} else {
			$isSlugExist = DB::table($tbl)->where($col, 'like', $slug.'%')->where('id', '!=', $id)->select($col);
		}

		$totalRow = $isSlugExist->count();
		$result = $isSlugExist->get();

		$data = array();

		if ($totalRow) {
			foreach ($result as $row) {
				$data[] = $row->{$col};
			}
		}

		if(in_array($slug, $data)) {
	    	$count = 0;
	    	while( in_array( ($slug . '-' . ++$count ), $data) );
	    	$slug = $slug . '-' . $count;
	   	}

	   	return $slug;
	}
}

if (!function_exists('validateMediaSlug')) {
	function validateMediaSlug($tbl, $col, $slug, $id=null) {

		if (empty($id)) {
			$isSlugExist = DB::table($tbl)
			->where($col, 'like', $slug.'%')
			->where('year', '=', date('Y'))
			->where('month', '=', date('m'))
			->where('date', '=', date('d'))
			->select($col);
		} else {
			$isSlugExist = DB::table($tbl)
			->where($col, 'like', $slug.'%')
			->where('year', '=', date('Y'))
			->where('month', '=', date('m'))
			->where('date', '=', date('d'))
			->where('id', '!=', $id)
			->select($col);
		}

		$totalRow = $isSlugExist->count();
		$result = $isSlugExist->get();

		$data = array();

		if ($totalRow) {
			foreach ($result as $row) {
				$data[] = $row->{$col};
			}
		}

		if(in_array($slug, $data)) {
	    	$count = 0;
	    	while( in_array( ($slug . '-' . ++$count ), $data) );
	    	$slug = $slug . '-' . $count;
	   	}

	   	return $slug;
	}
}

function formatSize($bytes){ 
	$kb = 1024;
	$mb = $kb * 1024;
	$gb = $mb * 1024;
	$tb = $gb * 1024;

	if (($bytes >= 0) && ($bytes < $kb)) {
		return $bytes . ' B';
	} elseif (($bytes >= $kb) && ($bytes < $mb)) {
		return ceil($bytes / $kb) . ' KB';
	} elseif (($bytes >= $mb) && ($bytes < $gb)) {
		return ceil($bytes / $mb) . ' MB';
	} elseif (($bytes >= $gb) && ($bytes < $tb)) {
		return ceil($bytes / $gb) . ' GB';
	} elseif ($bytes >= $tb) {
		return ceil($bytes / $tb) . ' TB';
	} else {
		return $bytes . ' B';
	}
}

function folderSize($dir){
	$total_size = 0;
	$count = 0;
	$dir_array = scandir($dir);
  	foreach($dir_array as $key=>$filename){
    	if($filename!=".." && $filename!="."){
       		if(is_dir($dir."/".$filename)){
          		$new_foldersize = foldersize($dir."/".$filename);
          		$total_size = $total_size+ $new_foldersize;
	        }else if(is_file($dir."/".$filename)){
	          	$total_size = $total_size + filesize($dir."/".$filename);
	         	$count++;
	        }
   		}
   	}
	return $total_size;
}

function setting($field) {
	$setting = new SettingModel();
	$data = $setting->getSetting($field);
	
	if (isset($data)) {
		return $data;
	}

	return false;
}

function addhttp($url) {
    if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
        $url = "https://" . $url;
    }
    return $url;
}

function can($permission, $module) {
	if (!empty($permission) && !empty($module)) {
		
		$adminData = adminInfo();

		if (!empty($adminData)) {
			
			if ($adminData->role_id == 1) {
				return true;
			}

			if (!empty($adminData->permissions)) {
				
				$getPermission = json_decode($adminData->permissions);

				if (isset($getPermission->{$module}->{$permission})) {
					return true;
				} else {
					return false;				
				}

			}

			return false;

		} else {
			return false;
		}

	} else {
		return false;
	}
}

function getPropertyImages($id, $limit = null) {
    $query = PropertyDocsModel::where('propertyId', $id)
        ->where('document', 'image');

    if (!empty($limit)) {
        $query->limit($limit);
    }

    return $query->get();
}


// function getPdf($ids) {
//     if (!is_array($ids)) {
//         $ids = [$ids]; // Convert single ID to an array
//     }
//     return PdfModel::whereIn('id', $ids)->get();
// }

function getPdf($ids = []) { 
    if (!is_array($ids)) {
        $ids = [$ids]; // Convert single ID to an array
    }

    if (empty($ids)) {
        return []; // Return an empty array when no IDs are provided
    }

    $orderedIds = implode(',', $ids); // Convert to a comma-separated string

    return PdfModel::whereIn('id', $ids)
        ->orderByRaw("FIELD(id, $orderedIds)") // Ensures sorting order
        ->get();
}

function getInvestor($ids) {
    if (!is_array($ids)) {
        $ids = [$ids]; // Convert single ID to an array
    }
    return InvestorModel::whereIn('id', $ids)->get();
}

function calculateReadTime($content, $wordsPerMinute = 200) {
    // Remove HTML tags and count words
    $wordCount = str_word_count(strip_tags($content));

    // Calculate read time in minutes (rounded up)
    $minutes = ceil($wordCount / $wordsPerMinute);

    return $minutes . ' minute read';
}

function getMenuItemName($id) {
	$menuItem = MenuItemModel::where('id', $id)->first();

	if (!empty($menuItem)) {

		$isMegaMenu = '';
        $isClickable = '';
        if($menuItem->megamenu) {
            $isMegaMenu = "- Mega Menu";
        }

        if($menuItem->clickable) {
            $isClickable = "- Clickable";
        }

		return $menuItem->name .' '. $isMegaMenu .' '. $isClickable;
	}

	return $id;
}

function updateHtaccess() {
    $htaccessPath = public_path('media/.htaccess'); // Adjust if necessary
    $redirections = RedirectModel::all(); // Fetch all redirections from DB

    if ($redirections->isEmpty()) {
        file_put_contents($htaccessPath, '');
        return true;
    }

    // Start building .htaccess content
    $htaccessContent = "<IfModule mod_rewrite.c>\n";
    $htaccessContent .= "    RewriteEngine On\n\n";

    foreach ($redirections as $redirect) {
        $oldUrl = trim($redirect->oldUrl, '/'); // Remove leading/trailing slashes
        $newUrl = trim($redirect->newUrl, '/');
        
        $htaccessContent .= "    RewriteRule ^" . preg_quote($oldUrl, '/') . "$ /public/media/$newUrl [L,R=301]\n";
    }

    $htaccessContent .= "</IfModule>\n\n";

    // Add cache-control rules for PDFs
    $htaccessContent .= "<IfModule mod_headers.c>\n";
    $htaccessContent .= "    <FilesMatch \"\\.(pdf)$\">\n";
    $htaccessContent .= "        Header set Cache-Control \"no-store, no-cache, must-revalidate, max-age=0\"\n";
    $htaccessContent .= "        Header set Pragma \"no-cache\"\n";
    $htaccessContent .= "        Header set Expires \"0\"\n";
    $htaccessContent .= "    </FilesMatch>\n";
    $htaccessContent .= "</IfModule>\n";

    // Save .htaccess file
    file_put_contents($htaccessPath, $htaccessContent);

    return true;
}

function getMetaData($module, $contentId = null) {
    return MetaDataModel::where('module', $module)
        ->when(!is_null($contentId), function ($query) use ($contentId) {
            return $query->where('contentId', $contentId);
        })
        ->first();
}

function getApiMetaData($module, $contentId = null) {
    $metaData = MetaDataModel::where('module', $module)
        ->when(!is_null($contentId), function ($query) use ($contentId) {
            return $query->where('contentId', $contentId);
        })
        ->select([
            'metaTitle', 'metaDescription', 'canonicalUrl',
            'ogTitle', 'ogDescription', 'ogUrl', 'ogImage', 
            'twitterTitle', 'twitterDescription', 'twitterImage', 
            'schemaData', 'twitterCard', 'metaRobots'
        ]) // Excluding id, adminId, module, contentId, created_at, updated_at
        ->first();

    if ($metaData) {
        $metaData->ogImage = getImg2($metaData->ogImage);
        $metaData->twitterImage = getImg2($metaData->twitterImage);
    }

    return $metaData;
}

function updateMetaData($data) {
    $query = MetaDataModel::where('module', $data['module']);

    if (!empty($data['contentId'])) {
        $query->where('contentId', $data['contentId']);
    }

    return $query->first()
        ? tap($query->first())->update($data)  // Update if exists
        : MetaDataModel::create($data);       // Create if not exists
}

function deleteMetaData($module, $contentId = null) {
    $query = MetaDataModel::where('module', $module);

    if (!is_null($contentId)) {
    	
        if (is_array($contentId)) {
            $query->whereIn('contentId', $contentId); // Delete multiple
        } else {
            $query->where('contentId', $contentId); // Delete single
        }

        return $query->delete(); // Deletes matching records and returns the count of deleted rows
    }
}