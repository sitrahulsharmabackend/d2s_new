<?php

namespace App\Repositories\School;

use App\Models\SchoolGallery;
use DB;

class GalleryRepository
{
    protected $model;

    public function __construct(SchoolGallery $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->with('user')->where('school_id', getSchoolId())->latest()->get();
    }

    public function listApi($request)
    {
        $school_id = $request->school_id ?? getSchoolId();
        $limit = $request->limit ?? 10;

        $galleries = SchoolGallery::select(
                'id',
                'title',
                'path',
                DB::raw("CONCAT('" . url('/') . "/', image) as image_url")
            )
            ->where('school_id', $school_id)
            ->limit($limit)
            ->get()
            ->groupBy('path')
            ->map(function ($items, $path) {
                return [
                    'path' => str_replace('uploads/gallery/'.getSchoolId().'/', '', $path),
                    'images' => $items->values()
                ];
            })
            ->values();

        return $galleries;
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function store($request)
    {
        $data = $request->all();
         if($request->hasFile('photo')){
            $images = [];
            foreach($request->file('photo') as $file){
                $path = uploadCompressedImage($file, 'uploads/gallery/'.getSchoolId().'/'.makeSlug($request->title), 200);
                $images[] = $path;
            }
            $data['image'] = isset($images[0]) && !empty($images[0]) ? $images[0] : '';
        }

        return $this->model->create($data);
    }

    public function storeAPi($request)
    {
        $data = [];
        DB::beginTransaction();

        try {

            $school = $request->request_school_id ?? getSchoolId();

            $path = 'uploads/gallery/'.$school.'/'.makeSlug($request->title);
            if($request->file('images'))
            {
                foreach ($request->file('images') as $file) {
                    $fileName = uploadCompressedImage($file, $path, 200);
                    $gallery = SchoolGallery::create([
                        'school_id'   => $school,
                        'uploaded_by' => auth()->user()->id,
                        'title'       => $request->title,
                        'image'       => $fileName,
                        'path'        => $path,
                    ]);
                }
            }else{
                $fileName = uploadUrlFileUpdated($request->link, $path);
                    $gallery = SchoolGallery::create([
                        'school_id'   => $school,
                        'uploaded_by' => auth()->user()->id,
                        'title'       => $request->title,
                        'image'       => $fileName,
                        'path'        => $path,
                    ]);
            }

            DB::commit();
            return ['status'=> true,'msg'=>''];
        } catch (\Exception $e) {

            DB::rollBack();
            return ['status'=> false,'msg'=>'Something went wrong '.$e->getMessage()];
        }
    }

    public function update($id, $data)
    {
        $record = $this->model->find($id);
        if ($record) {
            $record->update($data);
        }
        return $record;
    }

    public function delete($id)
    {
        $record = $this->model->find($id);
        if ($record) {
            deleteImage($record->image);
            $record->delete();
        }
        return $record;
    }
}