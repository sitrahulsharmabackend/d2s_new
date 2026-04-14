<?php

namespace App\Services;
use Illuminate\Support\Str;
use DB;

class CommonService
{
    public function createSlug($title, $table_name, $column_name, $id = 0)
    {
        $title = strtoupper($title);
        $title = substr($title,0,50);
        $slug = Str::slug($title);

        $allSlugs = $this->getRelatedSlugs($slug, $table_name, trim($column_name), $id);

        if (! $allSlugs->contains($column_name, $slug)){
            return $slug;
        }

        for ($i = 1; $i <= 100; $i++) {
            $newSlug = $slug.'-'.$i;
            if (! $allSlugs->contains($column_name, $newSlug)) {
                return $newSlug;
            }
        }

        throw new \Exception('Can not create a unique slug');
    }

    protected function  getRelatedSlugs($slug, $table_name, $column_name, $id = 0)
    {
        return DB::table($table_name)->select($column_name)->where($column_name, 'like', $slug.'%')
            ->where('id', '<>', $id)
            ->get();
    }
}
