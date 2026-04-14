<?php

namespace App\Imports;

use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class SchoolImport implements ToCollection
{
    protected array $errors = [];

    public function collection(Collection $rows)
    {
        // Header row
        $headers = $rows->shift();

        $requiredHeaders = [
            'state_id', 'city_id', 'name', 'school_code', 'address', 'website',
            'contactno', 'email', 'mobile_app', 'playstore_name',
            'latitute', 'longitute', 'logo',
            'reciept_no', 'srno_code', 'recieptno_code',
            'principal_sign', 'exam_incharge_sign'
        ];

        // ================= HEADER VALIDATION =================
        foreach ($requiredHeaders as $header) {
            if (!$headers->contains($header)) {
                $this->errors[] = [
                    'row' => 1,
                    'column' => $header,
                    'message' => 'Missing required column'
                ];
            }
        }

        if (!empty($this->errors)) {
            throw new \Exception(json_encode($this->errors));
        }

        $seenEmails = [];
        // ================= FIRST PASS: VALIDATION =================
        foreach ($rows as $index => $row) {
            $row = $row->map(function ($value) {
                return is_string($value) ? trim($value) : $value;
            });

            $excelRow = $index + 2;

            // Required fields
            if (empty($row[0]) || empty($row[1]) || empty($row[2]) || empty($row[4]) || empty($row[7])) {
                $this->errors[] = [
                    'row' => $excelRow,
                    'column' => 'basic',
                    'message' => 'State, City, Name, Adress, Email required'
                ];
                continue;
            }

            // Email
            if (!filter_var($row[7], FILTER_VALIDATE_EMAIL)) {
                $this->errors[] = [
                    'row' => $excelRow,
                    'column' => 'email',
                    'message' => 'Invalid email format'
                ];
            } elseif (in_array(strtolower($row[7]), $seenEmails)) {
                $this->errors[] = [
                    'row' => $excelRow,
                    'column' => 'email',
                    'message' => 'Duplicate email in Excel file'
                ];
            } else if (School::where('email', $row[7])->exists()) {
                $this->errors[] = [
                    'row' => $excelRow,
                    'column' => 'email',
                    'message' => 'Email already exists'
                ];
            } else {
                // Mark email as seen
                $seenEmails[] = strtolower($row[7]);
            }

            // Contact
            if (!preg_match('/^\d{10,15}$/', $row[6])) {
                $this->errors[] = [
                    'row' => $excelRow,
                    'column' => 'contactno',
                    'message' => 'Invalid contact number'
                ];
            }

            // Duplicate school code
            // if (School::where('code', $row[3])->exists()) {
            //     $this->errors[] = [
            //         'row' => $excelRow,
            //         'column' => 'school_code',
            //         'message' => 'School code already exists'
            //     ];
            // }

            // Latitude / Longitude
            if (!is_numeric($row[10]) || !is_numeric($row[11])) {
                $this->errors[] = [
                    'row' => $excelRow,
                    'column' => 'lat/long',
                    'message' => 'Latitude / Longitude must be numeric'
                ];
            }
        }

        // ================= STOP IF ERROR =================
        if (!empty($this->errors)) {
            throw new \Exception(json_encode($this->errors));
        }

        // ================= SECOND PASS: INSERT =================
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $row = $row->map(function ($value) {
                    return is_string($value) ? trim($value) : $value;
                });

                $db = new School();

                $db->state_id = $row[0];
                $db->city_id = $row[1];
                $db->name = $row[2];
                $db->code = $row[3];
                $db->address = $row[4];
                $db->website = $row[5];
                $db->contact_no = $row[6];
                $db->email = $row[7];
                $db->mobile_app = $row[8];
                $db->playstore_name = $row[9];
                $db->latitude = $row[10];
                $db->longitude = $row[11];
                $db->school_logo = 'uploads/school/logos/'.$row[12];
                $db->reciept_no = $row[13];
                $db->sr_no_auto_start = $row[14];
                $db->reciept_no_code = $row[15];
                $db->principal_sign_img = 'uploads/school/principal_sign/'.$row[16];
                $db->exam_incharge_sign_img = 'uploads/school/exam_incharge_sign/'.$row[17];

                $db->save();

                if ($db->save()) {
                    $user = new User();
                    $user->name = $db->name;
                    $user->email = $db->email;
                    $user->role_id = 2;
                    $user->created_by = Auth::user()->id;
                    $user->save();

                    $user->updatePassword();

                    // $plainPassword = User::updatePassword($user);
                    // update user id
                    $db->user_id = $user->id;
                    $db->save();
                }
            }
        });
    }
}
