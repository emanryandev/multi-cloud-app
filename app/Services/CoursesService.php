<?php

namespace App\Services;

use App\Models\courses;

class CoursesService
{
    public function CreateCourses(array $data)
    {
        return courses::create($data);
    }

    public function IndexCourse($status = null)
    {
        if ($status) {
            return courses::where('status', $status)->get();
        }

        return courses::all();
    }

    public function CourseShow(int $id)
    {
        return courses::findOrFail($id);
    }

    public function CourseUpdate(int $id, array $data)
    {
        $clean = courses::findOrFail($id);

        $clean->update($data);

        return $clean;
    }

    public function CourseDestroy(int $id)
    {
        return courses::findOrFail($id)->delete();
    }
}
