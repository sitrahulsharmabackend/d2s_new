<?php

return [
    // master password
    'MASTER_PASSWORD' => 'Masterpassword123',
    'gender' => [
        'MALE' => 'Male',
        'FEMALE' => 'Female',
        // 'OTHERS' => 'Others',
    ],
    'religion' => [
        'Hindu' => 'Hindu',
        'Muslim' => 'Muslim',
        'Christian' => 'Christian',
        'Sikh' => 'Sikh',
        'Buddhist' => 'Buddhist',
        'Other' => 'Other',
    ],
    'categories' => [
        'General' => 'General',
        'OBC' => 'OBC',
        'SC' => 'SC',
        'ST' => 'ST',
        'EWS' => 'EWS',
    ],
    'allot_type' => [
        'BUS' => 'Bus',
        'HOSTALAR' => 'Hostalar',
        'DAY_SCHOLAR' => 'Day Scholar',
    ],
    'registration_type' => [
        'Admission' => 'Admission',
        'Enquiry' => 'Enquiry'
    ],
    'PaymentMode'=> [
        1 => 'Cash',
        2 =>'Cheque',
        3 => 'UPI',
        4 => 'Online Transfer'
    ],
    'rural_urban' => [
        'RURAL' => 'Rural',
        'URBAN' => 'Urban'
    ],
    'rte_non_rte' => [
        'NON-RTE' => 'NON-RTE',
        'RTE' => 'RTE'
    ],
    'social_category' => [
        'GENERAL' => 'General',
        'OBC' => 'OBC',
        'ST' => 'ST',
        'SC' => 'SC',
        'SBC' => 'SBC',
        'EWS' => 'EWS',
        'MBC' => 'MBC',
        'MINI' => 'MINI',
        'OTHER' => 'OTHER',
    ],
    'blood_group' => [
        'A+' => 'A+',
        'A-' => 'A-',
        'B+' => 'B+',
        'B-' => 'B-',
        'O+' => 'O+',
        'AB+' => 'AB+',
        'AB-' => 'AB-',
        'Under Investigation' => 'Under Investigation',
    ],
    'type_of_fees_type' => [
        // '1' => 'Part of Installment',
        '2' => 'Authentic Reciept No',
        '3' => 'Formal Reciept No.',
    ],
    'type' => [
        'SCHOOL' => 'School (All)',
        'STUDENT' => 'Student',
        'TEACHER' => 'Teacher',
    ],
    'schedule_type' => [
        'NOW' => 'Now',
        'LATER' => 'Later'
    ],
    'send_via_notice' => [
        // 'ALL' => 'All type',
        // 'TEXT_MESSAGE' => 'Text message',
        // 'WHATSAPP' => 'Whatsapp',
        'NOTIFICATION_FOR_APP' => 'Notification for app',
    ],
    'notice_type' => [
        ['id' => 1,  'name' => 'Gallery'],
        ['id' => 2,  'name' => 'Exam Schedule'],
        ['id' => 3,  'name' => 'ExamResult'],
        ['id' => 4,  'name' => 'Syllabus'],
        ['id' => 5,  'name' => 'Test'],
        ['id' => 6,  'name' => 'Survey'],
        ['id' => 7,  'name' => 'HolidayEvent'],
        ['id' => 8,  'name' => 'Knowledge'],
        ['id' => 9,  'name' => 'FeeStructure'],
        ['id' => 10, 'name' => 'SubjectTeacher'],
        ['id' => 11, 'name' => 'TimeTable'],
        ['id' => 12, 'name' => 'Administrator'],
        ['id' => 13, 'name' => 'Prayer'],
        ['id' => 14, 'name' => 'Uniform'],
        ['id' => 15, 'name' => 'Timing'],
        ['id' => 16, 'name' => 'Vehicle'],
        ['id' => 17, 'name' => 'News'],
        ['id' => 18, 'name' => 'Downloads'],
        ['id' => 19, 'name' => 'UserAccess'],
        ['id' => 20, 'name' => 'Tours'],
        ['id' => 21, 'name' => 'Other'],
    ],
    'student_type' => [
        // ['id' => 8, 'name' => 'All Students', 'constant' => 'STUDENT'],
        // ['id' => 9, 'name' => 'Hostler Students', 'constant' => 'HOSTLER_STUDENT'],
        ['id' => 10, 'name' => 'Viecle Students', 'constant' => 'VIECLE_STUDENT'],
        ['id' => 11, 'name' => 'Class', 'constant' => 'CLASS'],
    ],
    'document_type' => [
        'AADHAR' => 'Aadhar Card',
        'ADDRESS_PROOF' => 'Address Proof',
        'ANTI_RAGGING_AFFIDAVIT' => 'Anti-Ragging Affidavit',
        'ATTENDANCE_RECORD' => 'Attendance Record',
        'BIRTH_CERTIFICATE' => 'Birth Certificate',
        'BONA_FIDE_CERTIFICATE' => 'Bona Fide Certificate',
        'CASTE_CERTIFICATE' => 'Caste Certificate',
        'CHARACTER_CERTIFICATE' => 'Character Certificate',
        'CUSTODY_DOCUMENT' => 'Custody Document',
        'DISABILITY_CERTIFICATE' => 'Disability Certificate',
        'DOMICILE_CERTIFICATE' => 'Domicile Certificate',
        'ENTRANCE_EXAM_SCORE' => 'Entrance Exam Scorecard',
        'EXTRACURRICULAR_CERTIFICATE' => 'Extracurricular Certificate',
        'FEE_RECEIPT' => 'Fee Receipt',
        'GAP_CERTIFICATE' => 'Gap Certificate',
        'GUARDIAN_CONSENT_LETTER' => 'Guardian Consent Letter',
        'INCOME_CERTIFICATE' => 'Income Certificate',
        'LANGUAGE_PROFICIENCY_CERTIFICATE' => 'Language Proficiency Certificate',
        'LIBRARY_CLEARANCE' => 'Library Clearance Certificate',
        'MEDICAL_CERTIFICATE' => 'Medical Certificate',
        'MIGRATION_CERTIFICATE' => 'Migration Certificate',
        'NON_OBJECTION_CERTIFICATE' => 'Non-Objection Certificate (NOC)',
        'PAN_CARD' => 'PAN Card',
        'PARENT_ID_PROOF' => 'Parent/Guardian ID Proof',
        'PASSPORT' => 'Passport',
        'PASSPORT_PHOTO' => 'Passport Size Photo',
        'PREVIOUS_SCHOOL_REPORT_CARD' => 'Previous School Report Card',
        'PROVISIONAL_CERTIFICATE' => 'Provisional Certificate',
        'SCHOLARSHIP_LETTER' => 'Scholarship Approval Letter',
        'SCHOOL_ID_CARD' => 'School ID Card',
        'SPORTS_CERTIFICATE' => 'Sports Certificate',
        'TENTH_MARKSHEET' => '10th Marksheet',
        'TRANSFER_CERTIFICATE' => 'Transfer Certificate',
        'TWELFTH_MARKSHEET' => '12th Marksheet',
        'UNDERTAKING_LETTER' => 'Undertaking Letter',
        'VACCINATION_CERTIFICATE' => 'Vaccination Certificate',
        'VISA_DOCUMENT' => 'Visa Document'
    ],

    'menuChildren' => [
            'school' => [
                'student' => 'Student',
                'class' => 'Class',
                'section' => 'Section',
                'subject' => 'Subject',
                'bus' => 'Bus',
                'bus_route' => 'Bus Route',
                // 'hostel' => 'Hostel',
            ],

            'fees' => [
                'assign_fees' => 'Assign Fees & Installment',
                'discount' => 'Discount',
                'late_fees' => 'Late Fees',
                'collect_fees' => 'Collect Fees',
                'fees_report' => 'Fees Report',
            ],

            'staff' => [
                'manage_staff' => 'Manage Staff',
                'staff_role' => 'Staff Role',
            ],

            'alert' => [
                'suvichar' => 'Suvichar',
                'notice_board' => 'Notice Board/Circular',
                // 'remark' => 'remark',
            ],

            'class' => [
                'homework' => 'Homework',
                'attendance' => 'Attendance',
                'attendance_report' => 'Attendance Report',
                'subject_teacher' => 'Subject Teacher',
                'class_timetable' => 'Class Timetable',
            ],

            'exam' => [
                'exam_schedule' => 'Exam Schedule',
                'exam_max_marks' => 'Exam Max Marks',
                'exam_marks' => 'Exam Marks',
                'admit_card' => 'Admit Card',
            ],

            'upload' => [
                'gallery' => 'Gallery',
            ],

            'school_info' => [
                'school_info' => 'School Info',
                'book_uniform_store' => 'Book/Uniform Store',
                'add_holiday' => 'add_holiday',
            ],
            'report' => [
                'student_report' => 'Student Report',
                'day_wise_absent' => 'Day Wise Absent',
                'class_report' => 'Class Report',
            ]
        ],
];
