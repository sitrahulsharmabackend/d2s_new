<?php
namespace App\Http\Controllers\Api\Students;

use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\GalleryRepository;
use Illuminate\Http\Request;
use App\Models\SchoolGallery;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class SchoolGalleryController extends ApiBaseController
{
    protected $galleryRepository;
    public $data = [];

    public function __construct(GalleryRepository $galleryRepository)
    {
        $this->galleryRepository = $galleryRepository;
    }

    public function list(Request $request)
    {
        $request->merge(['school_id'=>$request->request_school_id]);
        $res = $this->galleryRepository->listApi($request);
        return $this->success($res);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'link' => 'nullable|url',
            'photo' => 'nullable|array|max:5',
            'photo.*' => 'image|mimes:jpeg,png,jpg'
        ]);

        if ($validator->fails()) {
            ValidationError($validator);
        }


        $res = $this->galleryRepository->storeAPi($request);
        if($res['status'])
        {
            return $this->success([], 'Image uploaded successfully');
        }
        return $this->error($res['msg']);
        
    }

    public function deleteFile(Request $request)
    {

        try {
            if( $this->galleryRepository->delete($request->id) ) {
                return $this->success([], 'Gallery deleted successfully');
            }else{
                return $this->error('Something went wrong');
            }


        } catch (\Exception $e) {
            return $this->error('Something went wrong');
        }
    }
}