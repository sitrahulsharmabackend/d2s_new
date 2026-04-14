<?php

// namespace App\Helpers;
use App\Exceptions\NotFoundException;
use App\Models\ClassAssignSchool;
use App\Models\SectionAssignSchool;
use App\Models\StaffPermission;
use App\Models\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use App\Repositories\School\TeacherRepository;
use Illuminate\Support\Str;
use Carbon\Carbon;

if(!function_exists('makeSlug') )
{
    function makeSlug($text)
    {
        return Str::slug($text);
    }
}

if(!function_exists('assignFeesTypes') )
{
    function assignFeesTypes()
    {
        return DB::table('fees_type_assign_schools')->join('fees_types','fees_types.id','=','fees_type_assign_schools.fees_type_id')->where('fees_type_assign_schools.status',1)->where('school_id',getSchoolId())->get(['fees_types.id','fees_types.name']);
    }
}

if(!function_exists('getReceiptNo') )
{
    function getReceiptNo($type)
    {
        $schoolId = session('school_id');

        $school = DB::table('schools')
            ->where('id', $schoolId)
            ->first();

        // $getNatureofFeesType = DB::table('set_fees_type_classes')->where(['school_id'=> $schoolId,'class_id'=>$class,'section_id'=>$section,'fees_type_assign_school_id'=>$feesid])->first();
        


        if ($type == 1) {
            $collectFees = DB::table('collection_fees_amount_students')
                ->where('school_id', $schoolId)
                // ->where('fees_id', $getNatureofFeesType->fees_type_assign_school_id)
                ->orderBy('transId', 'desc')
                ->first();

            return $collectFees 
                ? ((int)$collectFees->transId + 1) 
                : ((int)($school->reciept_no ?? 1));
        }

        if ($type == 3) {

            $collectFees = DB::table('collection_formal_fees_amount_students')
                ->where('school_id', $schoolId)
                ->orderBy('transId', 'desc')
                ->first();

            return $collectFees 
                ? ((int)$collectFees->transId + 1) 
                : ((int)($school->formal_reciept_no ?? 1));
        }

        // return 1;
    }
}

if(!function_exists('getCurrentSessionName'))
{
    function getCurrentSessionName()
    {
        $now = Carbon::now();

        if ($now->month >= 2) {
            $startYear = $now->year;
            $endYear = $now->year + 1;
        } else {
            $startYear = $now->year - 1;
            $endYear = $now->year;
        }

        return $startYear . '-' . substr($endYear, -2);
    }
}

if(!function_exists('sendNotification'))
{
    function sendNotification($db)
    {
        if ($db) {
                $recipientType = match ($db->type) {
                    'STUDENT' => 'student',
                    'TEACHER' => 'staff',
                    'SCHOOL'  => 'all_student_staff',
                    default   => 'all_students',
                };
                app(\App\Services\Notification\NotificationService::class)->send([
                'title' => $db->title,
                'message' => $db->message,
                'message_by' => $db->template_id ? 'TEMPLATE' : 'TEXT',
                'template_id' => $db->template_id ?? null,
                'send_via' => $db->send_via
                    ?  $db->send_via
                    : 'NOTIFICATION_FOR_APP',
                'recipient_type' => $recipientType,
                'mode' => 'SEND',
                'school_id' => $db->school_id,
                'session_id' => $db->session_id,
                'timing' => $db->schedule_type === 'NOW' ? 'NOW' : 'LATER',
                'schedule_at' => $db->schedule_type === 'LATER'
                    ? $db->schedule_at
                    : null,
                'filters' => $db->filter
            ]);
        }
    }
}

if(!function_exists('currentYear'))
{
    function currentYear()
    {
        $currentSessionName = getCurrentSessionName();
        $currentSession = Session::where('name', $currentSessionName)->first();

        return $currentSession;

    }
}

if(!function_exists('hasStaffPermission') )
{
    function hasStaffPermission($type,$page,$access = 'view')
    {
        $user = auth()->user();

        if(!$user){
            return false;
        }

        if(in_array(strtoupper($user->role->constant), ['SUPER_ADMIN','SCHOOL'])) {
            return true;
        }

        $permission = StaffPermission::where([
            'staff_id'=>$user->id,
            'school_id'=>getSchoolId(),
            'type'=>$type,
            'page'=>$page
        ])->first();

        if(!$permission){
            return false;
        }

        $accessList = json_decode($permission->access,true);

        return in_array($access,$accessList ?? []);

    }
}

if (!function_exists('getAllowedClasses')) {

    function getAllowedClasses($type, $page, $staffId = null)
    {
        $user = auth()->user();
        // User check
        if (!$user) {
            return [
                'class_ids'   => [],
                'section_ids' => [],
                'raw'         => []
            ];
        }

        // SUPER ADMIN / SCHOOL bypass
        if (in_array(strtoupper($user->role->constant), ['SUPER_ADMIN', 'SCHOOL'])) {
            return [
                'class_ids'   => [],
                'section_ids' => [],
                'raw'         => [],
                'is_all'      => true 
            ];
        }

        $staffId  = $staffId ?? $user->id;
        $schoolId = session('school_id') ?? request()->request_school_id;
        $permission = StaffPermission::where([
            'staff_id'  => $staffId,
            'school_id' => $schoolId,
            'type'      => strtolower($type),
            'page'      => $page
        ])->first();

        $result = [
            'class_ids'   => [],
            'section_ids' => [],
            'raw'         => [],
            'is_all'      => false
        ];

        if (!$permission || empty($permission->class_id)) {
            return $result;
        }

        $classSections = json_decode($permission->class_id, true);

        foreach ($classSections as $cs) {

            if (strpos($cs, '_') !== false) {
                [$class, $section] = explode('_', $cs);

                $result['class_ids'][]   = (int) $class;
                $result['section_ids'][] = (int) $section;
                $result['raw'][]         = $cs;
            }
        }

        return $result;
    }
}

if (!function_exists('uploadCompressedImage')) {

    function uploadCompressedImage($file, $folder = 'upload', $maxSizeKB = 200, $oldFilePath = null)
    {
        $destinationPath = public_path($folder);

        if ($oldFilePath) {
                $oldPath = public_path($oldFilePath);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $filename = time().'_'.uniqid().'.jpg';

        $fileTmpPath = $file->getRealPath();
        $imageInfo = getimagesize($fileTmpPath);

        $mime = $imageInfo['mime'];

        // Create image resource based on mime type
        switch ($mime) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($fileTmpPath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($fileTmpPath);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($fileTmpPath);
                break;
            default:
                return null; // unsupported format
        }

        // Compress image
        $quality = 90;
        $tempPath = $destinationPath.'/'.$filename;

        do {
            imagejpeg($image, $tempPath, $quality);
            $sizeKB = filesize($tempPath) / 1024;
            $quality -= 5;
        } while ($sizeKB > $maxSizeKB && $quality > 10);

        imagedestroy($image);

        return $folder.'/'.$filename;
    }
}

if (!function_exists('deleteImage')) {

    function deleteImage($path)
    {
        $fullPath = public_path($path);
        if ($path && file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}

if (! function_exists('isActiveMenu')) {
    function isActiveMenu($routePatterns)
    {
        foreach ((array) $routePatterns as $pattern) {
            if (request()->routeIs($pattern)) {
                return 'active';
            }
        }

        return '';
    }
}
if (! function_exists('teacherPassword')) {
    function teacherPassword($form)
    {
        $prefix = substr($form->email, 0, 4);
        $digits = substr($form->contact, -4);
        $password = $prefix . $digits;

        return $password;
    }
}

if (! function_exists('uploadFile')) {
    function uploadFile($file, $folder = 'uploads', $oldFilePath = null)
    {
        if ($file) {
            if ($oldFilePath) {
                $oldPath = public_path($oldFilePath);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $destinationPath = public_path($folder);
            if (! File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $fileName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($destinationPath, $fileName);

            return $folder.'/'.$fileName;
        }

        return $oldFilePath;  // Return old file path if no new file is uploaded
    }
}

if (! function_exists('uploadUrlFile')) {
    function uploadUrlFile($url, $folder = 'uploads', $oldFilePath = null)
    {
        try {
            $response = Http::head($url);
            $contentType = $response->header('Content-Type');
            if (str_starts_with($contentType, 'image/')) {
                if ($url) {
                    $fileContents = file_get_contents($url);
                    $fileName = time().'_'.uniqid().'_'.basename($url);
                    $savePath = public_path($folder.$fileName);
                    File::ensureDirectoryExists(public_path($folder));
                    file_put_contents($savePath, $fileContents);

                    return $folder.'/'.$fileName;
                }
            }

            return $oldFilePath;  // Return old file path if no new file is uploaded
        } catch (\Exception $e) {
            return $oldFilePath;  // Invalid URL or connection issue
        }
    }
}


if( ! function_exists('uploadUrlFileUpdated') )
{
    function uploadUrlFileUpdated($url, $folder = 'uploads/school/gallery', $oldFilePath = null)
    {
        try {

            if (!$url) {
                return $oldFilePath;
            }

            // Download image using Laravel HTTP client (better than file_get_contents)
            $response = Http::withoutVerifying()->timeout(15)->get($url);

            if (!$response->successful()) {
                return $oldFilePath;
            }

            $contentType = $response->header('Content-Type');

            // Validate image mime type
            if (!$contentType || !str_starts_with($contentType, 'image/')) {
                return $oldFilePath;
            }

            // Get extension from mime
            $extension = explode('/', $contentType)[1] ?? 'jpg';

            // Clean extension (remove extra like jpeg; charset=binary)
            $extension = explode(';', $extension)[0];

            $fileName = time() . '_' . Str::random(10) . '.' . $extension;

            $directory = public_path($folder);

            // Ensure folder exists
            File::ensureDirectoryExists($directory);

            $savePath = $directory . '/' . $fileName;

            file_put_contents($savePath, $response->body());

            return $folder . '/' . $fileName;

        } catch (\Exception $e) {
            return $oldFilePath;
        }
    }
}

if (!function_exists('deleteFile')) {

    function deleteFile($filePath)
    {
        try {

            if (!$filePath) {
                return false;
            }

            $fullPath = public_path($filePath);
            // echo $fullPath;die;
            if (File::exists($fullPath)) {
                File::delete($fullPath);
                return true;
            }

            return false;

        } catch (\Exception $e) {
            return false;
        }
    }
}

if (! function_exists('greet_user')) {
    function is_superadmin_loggedin()
    {
        return 'Hello, '.(Auth::check() ? Auth::user()->name : 'Guest').'!';
    }
}

if (! function_exists('format_date')) {
    function format_date($date, $format = 'd-m-Y')
    {
        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (! function_exists('getSchoolId')) {
    function getSchoolId()
    {
        $school_id = 0;
        $user = auth()->user();
        if ($user->role_id == 2) {
            $school_id = $user->school ? $user->school->id : 0;
        } elseif ($user->role_id > 2) {
            $school_id = auth()->user()->teacher ? auth()->user()->teacher->school_id : 0;
        }

        return $school_id;
    }
}

if (! function_exists('amountInWords')) {

    function amountInWords($amount)
    {
        $formatter = new NumberFormatter('en_IN', NumberFormatter::SPELLOUT);

        return ucfirst($formatter->format($amount));
    }
}

if (! function_exists('convertUrlToBase64')) {
    function convertUrlToBase64($imageUrl = null)
    {
        $resp = ['status' => false, 'message' => 'Something went wrong!', 'base64_image' => '', 'image_url' => $imageUrl];
        try {
            if ($imageUrl == null) {
                $resp['message'] = 'Image URL is required.';

                return $resp;
            }
            $imageData = file_get_contents($imageUrl);

            if ($imageData === false) {
                $resp['message'] = 'Could not retrieve image from URL.';

                return $resp;
            }

            // Get the MIME type of the image (optional but recommended for data URI)
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->buffer($imageData);

            // Encode the image data to Base64
            $base64Image = base64_encode($imageData);

            // Construct the data URI
            $dataUri = "data:{$mimeType};base64,{$base64Image}";

            $resp['status'] = true;
            $resp['message'] = 'Image successfully converted to Base64.';
            $resp['base64_image'] = $dataUri;

            return $resp;
        } catch (\Exception $e) {
            $resp['message'] = 'An error occurred during conversion: '.$e->getMessage();

            return $resp;
        }
    }
}

if (! function_exists('getSessionId')) {
    function getSessionId()
    {
        $school_id = 0;
        $user = auth()->user();
        if ($user->role_id == 2) {
            $school_id = $user->school ? $user->school->id : 0;
        } elseif ($user->role_id > 2) {
            $school_id = auth()->user()->teacher ? auth()->user()->teacher->school_id : 0;
        }

        return $school_id;
    }
}

if (! function_exists('authUserId')) {
    function authUserId()
    {
        $user_id = 0;
        $user = auth()->user();
        if ($user) {
            $user_id = $user->id;
        }

        return $user_id;
    }
}

if (! function_exists('authStudentId')) {
    function authStudentId()
    {
        $user_id = 0;
        $user = auth()->user();
        if ($user) {
            $user_id = $user->id;
        }

        return $user_id;
    }
}

if (! function_exists('getSchoolByClassSection')) {
    function getSchoolByClassSection($school_id = 0, $session = null)
    {
        $classData = [];

        $query = ClassAssignSchool::select(
            'class_assign_schools.class_id',
            'class_assign_schools.school_id',
            DB::raw('COALESCE(NULLIF(classes.name, ""), NULLIF(classes.ordinal_name, ""), NULLIF(classes.roman_name, ""), NULLIF(classes.cardinal_name, "")) as class_name')
        )
            ->join('classes', 'classes.id', '=', 'class_assign_schools.class_id');
        if ($school_id > 0) {
            $query->where('class_assign_schools.school_id', $school_id);
        }

        $classData = $query->get()->map(function ($item) {
            $sections = SectionAssignSchool::select('id as section_id', 'name as section_name')
                ->where('class_id', $item->class_id)
                ->where('school_id', $item->school_id)
                ->get();

            if ($sections->isEmpty()) {
                $item->section_id = 0;
                $item->section_name = '';
                $item->class_section_name = $item->class_name;
                $item->class_section_id = $item->class_id.'_0';
            } else {
                $firstSection = $sections->first();
                $item->section_id = $firstSection->section_id;
                $item->section_name = $firstSection->section_name;
                $item->class_section_name = $item->class_name.($firstSection->section_name != '' ? " ($firstSection->section_name)" : '');
                $item->class_section_id = $item->class_id.'_'.$firstSection->section_id;
            }

            if ($sections->count() > 1) {
                $item->section_id = 0;
                $item->section_name = '';

                return $sections->map(function ($section) use ($item) {
                    return [
                        'class_id' => $item->class_id,
                        'school_id' => $item->school_id,
                        'class_name' => $item->class_name,
                        'section_id' => $section->section_id,
                        'section_name' => $section->section_name,
                        'class_section_name' => $item->class_name.($section->section_name != '' ? " ($section->section_name)" : ''),
                        'class_section_id' => $item->class_id.'_'.$section->section_id,
                    ];
                });
            }

            return $item;
        });

        $classData = $classData->flatten(1);

        return $classData->sortBy('class_section_name')->values()->toArray();
    }
}

if (! function_exists('getSchoolByClass')) {
    function getSchoolByClass($school_id = 0)
    {
        $classData = [];

        $query = ClassAssignSchool::select(
            'class_assign_schools.class_id as id',
            'class_assign_schools.school_id',
            DB::raw('COALESCE(NULLIF(classes.name, ""), NULLIF(classes.ordinal_name, ""), NULLIF(classes.roman_name, ""), NULLIF(classes.cardinal_name, "")) as name')
        )
            ->join('classes', 'classes.id', '=', 'class_assign_schools.class_id');
        if ($school_id > 0) {
            $query->where('class_assign_schools.school_id', $school_id);
        }

        $classData = $query->get();

        return $classData->sortBy('name')->values()->toArray();
    }
}

if (! function_exists('resolveImageFull')) {

    /**
     * Resolve image full path or URL
     */
    function resolveImageFull(?string $path, ?string $type = '', bool $returnFullUrl = false): string
    {
        // Default image if path is empty or file missing
        if (! $path || ! file_exists(public_path($path))) {
            return public_path('images/default.jpg'); // fallback default image
        }
        if ($returnFullUrl) {
            return url($path); // http://yourdomain.com/images/student.jpg
        }

        // Return full local path for file access
        return public_path($path); // C:\xampp\htdocs\project\public\images\student.jpg
    }

}


if (! function_exists('defaultImageFull')) {

    /**
     * Resolve image full path or URL
     */
    function defaultImageFull(): string
    {
        return url('/').'/images/default.jpg';
    }

}

if (! function_exists('getSchoolByClassSectionName')) {
    function getSchoolByClassSectionName($class_id, $section_id = 0, $school_id = 0)
    {
        if ($school_id < 1) {
            $school_id = session('school_id');
        }

        $query = ClassAssignSchool::select(
            'class_assign_schools.class_id as id',
            'class_assign_schools.school_id',
            DB::raw("
COALESCE(
    NULLIF(
        CASE class_assign_schools.pattern
            WHEN 'ORDINAL' THEN classes.ordinal_name
            WHEN 'ROMAN_NUMBER' THEN classes.roman_name
            WHEN 'CARDINAL' THEN classes.cardinal_name
            ELSE classes.name
        END
    , ''),
    NULLIF(classes.ordinal_name, ''),
    NULLIF(classes.roman_name, ''),
    NULLIF(classes.cardinal_name, '')
) AS name
")
        )
            ->join('classes', 'classes.id', '=', 'class_assign_schools.class_id');
        if ($school_id > 0) {
            $query->where('class_assign_schools.school_id', $school_id);
        }
        if ($class_id > 0) {
            $query->where('class_assign_schools.class_id', $class_id);
        }

        $classData = $query->first();
        $name = $classData->name ?? '';
        if ($classData && $section_id > 0) {
            $sections = SectionAssignSchool::select('id as section_id', 'name')
                ->where('class_id', $classData->id)
                ->where('school_id', $classData->school_id)
                ->where('id', $section_id)
                ->first();
            $name .= $sections ? ' ('.$sections->name.')' : '';
        }

        return $name;
    }
}



if (! function_exists('getTeacherSubjects')) {
    function getTeacherSubjects($teacher_id)
    {
        return app(TeacherRepository::class)
            ->getTeacherBySubject($teacher_id);
    }
}


if (! function_exists('getSchoolSubjectsByClass')) {
    function getSchoolSubjectsByClass($school_id)
    {
        return app(TeacherRepository::class)
            ->getTeacherBySubject($teacher_id);
    }
}


if (! function_exists('AuthenticationError')) {
    function AuthenticationError($message)
    {
        throw new \Exception($message, 401);
    }
}

if (! function_exists('NotFoundError')) {
    function NotFoundError($message)
    {
        throw new NotFoundException($message);
    }
}

if (! function_exists('ValidationError')) {
    function ValidationError($validator)
    {
        throw new ValidationException($validator);
    }
}

if (! function_exists('globalConfig')) {
    function globalConfig($key, $default = null)
    {
        return Config::get($key, $default);
    }
}


if (!function_exists('encrypt_string')) {
    function encrypt_string($value)
    {
        return encrypt($value);
    }
}

if (!function_exists('decrypt_string')) {
    function decrypt_string($value)
    {
        try {
            return decrypt($value);
        } catch (\Exception $e) {
            return null; // ya error handle karo
        }
    }
}
