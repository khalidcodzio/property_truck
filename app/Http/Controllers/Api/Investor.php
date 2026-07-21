<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\CommitteeModel;
use App\Models\DepartmentModel;

use App\Models\MeetingModel;
use App\Models\PdfModel;

use App\Models\InvestorContactModel;
use App\Models\InvestorModel;

class Investor extends Controller {	

	public function index($category, $subcategory=null) {

		if ($category == 'committee-compositions') {
			
			if (!empty($subcategory)) {
				
				return $this->commitmentDetail($subcategory);

			}

			return $this->committeeListing('committee-compositions');

		}

		if ($category == 'board-of-directors') {
			
			return $this->committeeListing('board-of-directors');
		}

		//check if the category exist in Meeting module
		$isMeetingExist = MeetingModel::where(['slug' => $category, 'isActive' => true])->first();

		if (!empty($isMeetingExist)) {
			return $this->meetingData($isMeetingExist);
		}

		//check if the category exist in investorContact module
		$isInvestorContactExist = InvestorContactModel::where(['slug' => $category, 'isActive' => true])->first();

		if (!empty($isInvestorContactExist)) {
			return $this->investorData($isInvestorContactExist);
		}

		return response()->json([
	        'data' => [],
	        'status' => 404,
	        'message' => 'Data not found',
	    ], 404);	    

	}

	private function commitmentDetail($subcategory) {

		$data = CommitteeModel::select('committee.*', 'department.title as departmentTitle')->join('department', 'committee.department', '=', 'department.id')->where(['committee.isActive' => true, 'committee.slug' => $subcategory])->first();

		if (!empty($data)) {
			
			$data->thumbnail = getImg($data->thumbnail);

			$getMetaData = getApiMetaData('committee', $data->id);

		    if (empty($getMetaData)) {

		    	$metaDataObj = [
			    	'admin_id' => adminId(),
				    'module' => 'committee',
				    'contentId' => $data->id,
				    'metaRobots' => 'index, follow',
				    'metaTitle' => $data->name,
				];

			    $isUpdated = updateMetaData($metaDataObj);
			    
		    }

			$data->meta = getApiMetaData('committee', $data->id);

			return response()->json([
		        'data' => $data,
		        'template' => 'committee-compositions',
		        'status' => 200,
		        'message' => 'The data has been fetched successfully',
		    ]);

		}

		return response()->json([
	        'data' => [],
	        'template' => 'committee-compositions',
	        'status' => 404,
	        'message' => 'Data not found',
	    ], 404);
	}

	private function committeeListing($template="committee-compositions") {
		$firstSectionDeparment = CommitteeModel::select('department.id', 'department.title')
	    ->join('department', 'committee.department', '=', 'department.id')
	    ->where('committee.isActive', 1)
	    ->where('committee.visibility', 1)
	    ->where('department.isActive', 1)
	    ->groupBy('committee.department')
	    ->orderBy('department.displayOrder', 'asc')
	    ->first();

	    if ($template == 'committee-compositions') {
	    	
	    	$otherDepartment = CommitteeModel::select('department.id', 'department.title', 'department.slug')
		    ->join('department', 'committee.department', '=', 'department.id')
		    ->where('committee.isActive', 1)->where('committee.visibility', 1)->where('department.isActive', 1);

		    // Ensure `$firstSectionDeparment` exists before using its ID
			if ($firstSectionDeparment) {
			    $otherDepartment->where('committee.department', '!=', $firstSectionDeparment->id);
			}

			$otherDepartment = $otherDepartment
		    ->groupBy('committee.department')
		    ->orderBy('department.displayOrder', 'asc')
		    ->get();

	    }

	    $firstSectionCommittee = [];

	    if (!empty($firstSectionDeparment)) {
	    	
	    	$firstSectionCommittee = CommitteeModel::select('committee.*', 'department.title as departmentTitle')
		    ->join('department', 'committee.department', '=', 'department.id')
		    ->where(['committee.isActive' => 1, 'committee.visibility' => 1, 'committee.department' => $firstSectionDeparment->id, 'department.isActive' => 1])
		    ->orderBy('committee.displayOrder', 'asc')
		    ->get()->map(function ($firstSecCommittee) {
	            return [
	            	'id' => $firstSecCommittee->id,
	                'department' => $firstSecCommittee->department,
	                'name' => $firstSecCommittee->name,
	                'slug' => $firstSecCommittee->slug,
	                'position' => $firstSecCommittee->position,
	                'designation' => $firstSecCommittee->designation,
	                'din' => $firstSecCommittee->din,
	                'shortDescription' => $firstSecCommittee->shortDescription,
	                'description' => $firstSecCommittee->description,
	                'thumbnail' => getImg($firstSecCommittee->thumbnail),
	                'isActive' => $firstSecCommittee->isActive,
	                'visibility' => $firstSecCommittee->visibility,
	                'displayOrder' => $firstSecCommittee->displayOrder,
	                'departmentTitle' => $firstSecCommittee->departmentTitle,

	                'pageHeading' => $firstSecCommittee->pageHeading,
	            ];
	        });

	    }

	    if ($template == 'committee-compositions') {
	    	$otherCommittees = [];

		    if ($otherDepartment->isNotEmpty()) {

		    	$departmentIds = $otherDepartment->pluck('id')->toArray();
		    	
		    	$committees = CommitteeModel::select('committee.*', 'department.title as departmentTitle', 'department.slug as departmentSlug')
			    ->join('department', 'committee.department', '=', 'department.id')
			    ->where(['committee.isActive' => 1, 'committee.visibility' => 1, 'department.isActive' => 1])
			    ->whereIn('committee.department', $departmentIds)
			    ->orderBy('committee.displayOrder', 'asc')
			    ->get();

			    // Group committees under their respective departments
			    $otherCommittees = $committees->groupBy('departmentSlug')->map(function ($committees) {
			        return $committees->map(function ($committee) {
			            return [
			                'id' => $committee->id,
			                'department' => $committee->department,
			                'name' => $committee->name,
			                'slug' => $committee->slug,
			                'position' => $committee->position,
			                'designation' => $committee->designation,
			                'din' => $committee->din,
			                'shortDescription' => $committee->shortDescription,
			                'description' => $committee->description,
			                'thumbnail' => getImg($committee->thumbnail),
			                'isActive' => $committee->isActive,
			                'visibility' => $committee->visibility,
			                'displayOrder' => $committee->displayOrder,
			                'departmentTitle' => $committee->departmentTitle,
			                'departmentSlug' => $committee->departmentSlug,
			                'pageHeading' => $committee->pageHeading,
			            ];
			        });
			    });

		    }
	    }

	    $data = [
        	'firstDeparment' => $firstSectionDeparment,
        	'firstCommittees' => $firstSectionCommittee,
        ];

        if ($template == 'committee-compositions') {
        	$data['otherDepartment'] = $otherDepartment;
        	$data['otherCommittees'] = $otherCommittees;
        }

        if ($template == 'board-of-directors') {
        	$data['meta'] = [
	        	'metaTitle' => $firstSectionDeparment->title,
	        	'metaRobots' => 'index, follow',
	        ];
        } elseif ($template == 'committee-compositions') {
        	$data['meta'] = [
	        	'metaTitle' => 'Committee Compositions',
	        	'metaRobots' => 'index, follow',
	        ];
        }

	    return response()->json([
	        'data' => $data,
	        'template' => $template,
	        'status' => 200,
	        'message' => 'The data fetched successfully',
	    ]);
	}

	private function meetingData($data) {
	    // $meetings = collect(json_decode($data->meetings) ?? [])
	    //     ->map(function ($meeting) {
	    //         $pdfs = PdfModel::whereIn('id', $meeting->pdfs)
	    //             ->where('isActive', true)
	    //             ->get()
	    //             ->map(fn($pdf) => [
	    //                 'id' => $pdf->id,
	    //                 'title' => $pdf->title,
	    //                 'externalLink' => $pdf->externalLink,
	    //                 'pdf' => getImg($pdf->pdf),
	    //             ]);

	    //         return [
	    //             'name' => $meeting->name,
	    //             'pdfs' => $pdfs,
	    //         ];
	    //     });

	    $meetings = collect(json_decode($data->meetings) ?? [])
	    ->map(function ($meeting) {
	        if (!is_array($meeting->pdfs)) {
	            $meeting->pdfs = [$meeting->pdfs]; // Ensure it's an array
	        }

	        // Check if pdfs array is empty
	        if (empty($meeting->pdfs)) {
	            return [
	                'name' => $meeting->name,
	                'pdfs' => [], // Return empty array when no PDFs
	            ];
	        }

	        $orderedIds = implode(',', $meeting->pdfs);

	        $pdfs = PdfModel::whereIn('id', $meeting->pdfs)
	            ->where('isActive', true)
	            ->orderByRaw("FIELD(id, $orderedIds)") // Ensures sorting order
	            ->get()
	            ->map(fn($pdf) => [
	                'id' => $pdf->id,
	                'title' => $pdf->title,
	                'externalLink' => $pdf->externalLink,
	                'pdf' => getImg($pdf->pdf),
	                'media' => getImg($pdf->pdf),
	                'ext' => getMediaExt($pdf->pdf),
	            ]);

	        return [
	            'name' => $meeting->name,
	            'pdfs' => $pdfs,
	        ];
	    });

	    $getMetaData = getApiMetaData('investorPdfPage', $data->id);

	    if (empty($getMetaData)) {

	    	$metaDataObj = [
		    	'admin_id' => adminId(),
			    'module' => 'investorPdfPage',
			    'contentId' => $data->id,
			    'metaRobots' => 'index, follow',
			    'metaTitle' => $data->title,
			];

		    $isUpdated = updateMetaData($metaDataObj);
	    }

	    return response()->json([
	        'data' => [
	            'title' => $data->title,
	            'slug' => $data->slug,
	            'isActive' => $data->isActive,
	            'meetings' => $meetings,
	            'meta' => getApiMetaData('investorPdfPage', $data->id),
	        ],
	        'template' => 'meeting',
	        'status' => 200,
	        'message' => 'The data fetched successfully',
	    ]);
	}

	private function investorData($data) {
	    // Function to process sections
	    $processSection = function ($section) {
	        if (empty($section)) {
	            return null;
	        }

	        $section = json_decode($section);
	        if (empty($section->investors)) {
	            return [
	                'heading' => $section->heading ?? '',
	                'status' => (int) ($section->status ?? 0),
	                'investors' => [],
	            ];
	        }

	        $investors = InvestorModel::where('isActive', 1)
	            ->whereIn('id', $section->investors)
	            ->get()
	            ->map(fn($investor) => [
	                'id' => $investor->id,
	                'name' => $investor->name,
	                'designation' => $investor->designation,
	                'address' => $investor->address,
	                'thumbnail' => getImg($investor->thumbnail),
	                'phone1' => $investor->phone1,
	                'phone2' => $investor->phone2,
	                'email1' => $investor->email1,
	                'email2' => $investor->email2,
	            ]);

	        return [
	            'heading' => $section->heading ?? '',
	            'status' => (int) ($section->status ?? 0),
	            'investors' => $investors,
	        ];
	    };

	    $getMetaData = getApiMetaData('investorContact', $data->id);

	    if (empty($getMetaData)) {

	    	$metaDataObj = [
		    	'admin_id' => adminId(),
			    'module' => 'investorContact',
			    'contentId' => $data->id,
			    'metaRobots' => 'index, follow',
			    'metaTitle' => $data->title,
			];

		    $isUpdated = updateMetaData($metaDataObj);
	    }

	    return response()->json([
	        'data' => [
	            'title' => $data->title,
	            'slug' => $data->slug,
	            'isActive' => $data->isActive,
	            'section1' => $processSection($data->section1),
	            'section2' => json_decode($data->section2) ?? null,
	            'section3' => $processSection($data->section3),
	            'meta' => getApiMetaData('investorContact', $data->id),
	        ],
	        'template' => 'investor',
	        'status' => 200,
	        'message' => 'The data fetched successfully',
	    ]);
	}

}