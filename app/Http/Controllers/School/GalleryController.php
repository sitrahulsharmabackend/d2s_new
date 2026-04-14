<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Repositories\School\GalleryRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\DataTables;

class GalleryController extends Controller
{
    protected $galleryRepository;
    public $data = [];

    public function __construct(GalleryRepository $galleryRepository)
    {
        $this->galleryRepository = $galleryRepository;

        $this->data['headerelements'] = array(
            'css' => array(
                 'vendor/dropify/css/dropify.min.css'
            ),
            'js' => array(
                'vendor/dropify/js/dropify.min.js',
                'js/gallery.js'
            ),
        );

        $this->data['page_setting']['name'] = 'School';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Gallery', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School', 'url' => route('school.gallery.index')];

        $this->data['title'] = 'Gallery';
    }

    public function index(Request $request)
    {
        $this->data['galleries'] = $this->galleryRepository->all();
        return view('school.gallery.index', $this->data);
    }

    public function create()
    {
        return view('school.gallery.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'nullable|url',
            'photo' => 'nullable|array|max:5',
            'photo.*' => 'image|mimes:jpeg,png,jpg'
        ]);

        $this->galleryRepository->store($request);

        return response()->json([
            'status' => true,
            'message' => 'Book/Uniform Store saved successfully'
        ]);

    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->galleryRepository->delete($id)) {
            return redirect()->route('school.gallery.index')->with('success', 'Gallery Image deleted successfully!');
        }
    }
}
