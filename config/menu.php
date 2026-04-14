<?php
return [
    [
        'title' => 'Dashboard',
        'icon' => 'icon-1.png',
        'route' => 'dashboard',
        'roles' => [1, 2],
    ],
    [
        'title' => 'Master',
        'icon' => 'icon-1.png',
        'route' => '#',
        'roles' => [1],
        'children' => [
            [
                'title' => 'State',
                'route' => 'state.index',
            ],
            [
                'title' => 'City',
                'route' => 'city.index',
            ],
            [
                'title' => 'Session',
                'route' => 'session.index',
            ],
        ],
    ],
    [
        'title' => 'School Management',
        'icon' => 'icon-1.png',
        'route' => '#',
        'roles' => [1],
        'children' => [
            [
                'title' => 'School',
                'route' => 'school.index',
            ],
            [
                'title' => 'Class',
                'route' => 'class.index',
            ],
            [
                'title' => 'Section',
                'route' => 'section.index',
            ],
            [
                'title' => 'Subject',
                'route' => 'subject.index',
            ],
            [
                'title' => 'School Admin Permission',
                'route' => '#',
            ],
        ],
    ],
    [
        'title' => 'Fees Management',
        'icon' => 'icon-1.png',
        'route' => '#',

        'roles' => [1],
        'children' => [
            [
                'title' => 'Fees Type',
                'route' => 'feestype.index',
            ],
            [
                'title' => 'Installments',
                'route' => 'installment.index',
            ],
        ],
    ],
    [
        'title' => 'School Management',
        'icon' => 'icon-1.png',
        'route' => '#',

        'roles' => [2],
        'children' => [
            [
                'title' => 'Student',
                'route' => 'student.index',
                'permission' => 'student.index',
            ],
            [
                'title' => 'Class',
                'route' => 'school.class.index',
                'permission' => 'school.class.index',
            ],
            [
                'title' => 'Section',
                'route' => 'school.section.index',
                'permission' => 'school.section.index',
            ],
            [
                'title' => 'Subject',
                'route' => 'subjects.index',
                'permission' => 'subjects.index',
            ],
            [
                'title' => 'Bus',
                'route' => 'bus.index',
                'permission' => 'bus.index',
            ],
            [
                'title' => 'Bus Route',
                'route' => 'bus-route.index',
                'permission' => 'bus-route.index',
            ],
            [
                'title' => 'Hostel',
                'route' => 'hostel.index',
                'permission' => 'hostel.index',
            ],
        ],
    ],
    [
        'title' => 'Fees Management',
        'icon' => 'icon-1.png',
        'route' => '#',

        'roles' => [2],
        'children' => [
            [
                'title' => 'Assign Fees & Installment',
                'route' => 'fees.index',
                'permission' => 'fees.index',
            ],
            [
                'title' => 'Discount',
                'route' => '#',
            ],
            [
                'title' => 'Delay Fees Fine',
                'route' => '#',
            ],
            [
                'title' => 'Collect Fees',
                'route' => 'fees-collection.index',
                'permission' => 'fees-collection.index',
            ],
        ],
    ],
    [
        'title' => 'Teacher Management',
        'icon' => 'icon-1.png',
        'route' => '#',

        'roles' => [2],
        'children' => [
            [
                'title' => 'Manage Staff',
                'route' => 'teacher.index',
                'permission' => 'teacher.index',
            ],
            [
                'title' => 'Staff Role',
                'route' => '#',
            ],
            [
                'title' => 'Staff Attendance',
                'route' => '#',
            ],
            [
                'title' => 'Homework',
                'route' => 'homework.index',
                'permission' => 'homework.index',
            ],
        ],
    ],
    [
        'title' => 'Alert Management',
        'icon' => 'icon-1.png',
        'route' => '#',

        'roles' => [2],
        'children' => [
            [
                'title' => 'Suvichar',
                'route' => '#',
            ],
            [
                'title' => 'Notice Board Templates',
                'route' => 'notice-board-template.index',
                'permission' => 'notice-board-template.index',
            ],
            [
                'title' => 'Notice Board/Circular',
                'route' => 'notice-boards.index',
                'permission' => 'notice-boards.index',
            ],
            [
                'title' => 'Remark To Student',
                'route' => '#',
            ],
            [
                'title' => 'App Related Alert',
                'route' => '#',
            ],
        ],
    ],
];

?>