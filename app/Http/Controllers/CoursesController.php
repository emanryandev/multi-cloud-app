<?php

namespace App\Http\Controllers;

use App\Http\Requests\CoursesRequest;
use App\Http\Resources\CoursesResource;
use App\Models\courses;
use App\Services\CoursesService;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class CoursesController extends Controller
{
    protected $coursesService;

    /**
     * Display a listing of the resource.
     */
    public function __construct(CoursesService $coursesService)
    {
        $this->coursesService = $coursesService;
    }

    /**
     * @OA\Get(
     *      path="/api/courses",
     *      operationId="getCoursesList",
     *      tags={"Courses"},
     *      summary="الحصول على قائمة الكورسات",
     *      description="استرجاع جميع الكورسات مع إمكانية الفلترة بحالة الكورس",
     *      @OA\Parameter(
     *          name="status",
     *          in="query",
     *          description="حالة الكورس للفلترة (مثال: active, inactive)",
     *          required=false,
     *          @OA\Schema(type="string")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="تم استرجاع البيانات بنجاح"
     *       )
     * )
     */
    public function index(Request $request)
    {
        $requestStatus = $request->query('status');
        $data = $this->coursesService->IndexCourse($requestStatus);

        return CoursesResource::collection($data);
    }

    /**
     * @OA\Post(
     *      path="/api/courses",
     *      operationId="storeCourse",
     *      tags={"Courses"},
     *      summary="إنشاء كورس جديد",
     *      description="يستقبل بيانات الكورس الجديد ويقوم بحفظها في قاعدة البيانات",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"title"},
     *              @OA\Property(property="title", type="string", example="Mastering Laravel"),
     *              @OA\Property(property="description", type="string", example="شرح متقدم لبناء APIs"),
     *              @OA\Property(property="status", type="string", example="active")
     *          )
     *      ),
     *      @OA\Response(response=201, description="تم إنشاء الكورس بنجاح"),
     *      @OA\Response(response=422, description="خطأ في التحقق من صحة البيانات (Validation Error)")
     * )
     */
    public function store(CoursesRequest $request)
    {
        $clean = $request->validated();
        $data = $this->coursesService->CreateCourses($clean);

        return new CoursesResource($data);
    }

    /**
     * Display the specified resource.
     *
     * @OA\Get(
     *      path="/api/courses/{id}",
     *      operationId="getCourseById",
     *      tags={"Courses"},
     *      summary="عرض تفاصيل كورس معين",
     *      @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="رقم الكورس (ID)",
     *          required=true,
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(response=200, description="تمت العملية بنجاح"),
     *      @OA\Response(response=404, description="الكورس غير موجود")
     * )
     */
    public function show(int $id)
    {
        $data = $this->coursesService->CourseShow($id);

        return new CoursesResource($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @OA\Put(
     *      path="/api/courses/{id}",
     *      operationId="updateCourse",
     *      tags={"Courses"},
     *      summary="تحديث بيانات كورس",
     *      description="تحديث كل أو بعض بيانات كورس معين عن طريق الـ ID",
     *      @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="رقم الكورس (ID)",
     *          required=true,
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="title", type="string", example="Mastering Laravel 11"),
     *              @OA\Property(property="description", type="string", example="شرح محدث للإصدار الجديد"),
     *              @OA\Property(property="status", type="string", example="inactive")
     *          )
     *      ),
     *      @OA\Response(response=200, description="تم التحديث بنجاح"),
     *      @OA\Response(response=404, description="الكورس غير موجود"),
     *      @OA\Response(response=422, description="خطأ في التحقق من صحة البيانات")
     * )
     */
    public function update(CoursesRequest $request, int $id)
    {
        $clean = $request->validated();
        $data = $this->coursesService->CourseUpdate($id, $clean);

        return new CoursesResource($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @OA\Delete(
     *      path="/api/courses/{id}",
     *      operationId="deleteCourse",
     *      tags={"Courses"},
     *      summary="حذف كورس",
     *      description="حذف كورس من قاعدة البيانات باستخدام الـ ID",
     *      @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="رقم الكورس (ID)",
     *          required=true,
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(response=200, description="تم الحذف بنجاح"),
     *      @OA\Response(response=404, description="الكورس غير موجود")
     * )
     */
    public function destroy(int $id)
    {
        $data = $this->coursesService->CourseDestroy($id);

        return response()->json(['message' => 'Course deleted successfully'], 200);
    }
}
