<?php

namespace App\Http\Controllers\admin;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

use App\Models\MetaDataModel;
use App\Models\AdminModel;

class MetaData extends Controller {

	private $status = array();

	public function doUpdate(Request $request) {
		if ($request->ajax()) {

			$module = $request->post('module');

			if (!can('update', $module)){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);
			}

	        $validator = Validator::make($request->post(), [
	        	'module' => 'required',
	        	'contentId' => 'sometimes|nullable|numeric',
	        	'metaRobots' => 'sometimes|nullable',
	        	'metaTitle' => 'required',
	        	'metaDescription' => 'sometimes|nullable',
	        	'canonicalUrl' => 'sometimes|nullable',
	        	'ogTitle' => 'sometimes|nullable',
	        	'ogDescription' => 'sometimes|nullable',
	        	'ogUrl' => 'sometimes|nullable',
	        	'twitterTitle' => 'sometimes|nullable',
	        	'twitterDescription' => 'sometimes|nullable',
	        	'schemaData' => 'sometimes|nullable',
	        	'ogImage' => 'sometimes|nullable|numeric',
	        	'twitterImage' => 'sometimes|nullable|numeric',
	        ]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

	            $this->status = array(
					'error' => true,
					'eType' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				);

	        } else {

	        	$contentId = $request->post('contentId');

	        	// Determine query conditions based on module type
			    $query = MetaDataModel::where('module', $module);

			    if (!empty($contentId)) {
			        $query->where('contentId', $contentId);
			    }

			    $data = [
			    	'admin_id' => adminId(),
				    'module' => $request->post('module'),
				    'contentId' => $request->post('contentId'),
				    'metaRobots' => $request->post('metaRobots'),
				    'metaTitle' => $request->post('metaTitle'),
				    'metaDescription' => $request->post('metaDescription'),
				    'canonicalUrl' => $request->post('canonicalUrl'),
				    'ogTitle' => $request->post('ogTitle'),
				    'ogDescription' => $request->post('ogDescription'),
				    'ogUrl' => $request->post('ogUrl'),
				    'twitterTitle' => $request->post('twitterTitle'),
				    'twitterDescription' => $request->post('twitterDescription'),
				    'schemaData' => $request->post('schemaData'),
				    'ogImage' => $request->post('ogImage'),
				    'twitterImage' => $request->post('twitterImage'),
				];

			    $isUpdated = updateMetaData($data);

			    return response()->json(['error' => false, 'msg' => "The meta data updated successfully"], 200);

	        }

		} else {
			$this->status = array(
				'error' => true,
				'eType' => 'final',
				'msg' => 'Something went wrong'
			);
		}

		echo json_encode($this->status);
	}

}