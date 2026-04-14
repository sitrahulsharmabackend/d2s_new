<?php
$students = [
    [
        "roll" => 7,
        "name" => "AARYA BANO",
        "father" => "NAFISH KHAN",
        "mother" => "RUKSAR BANO",
        "sr" => "2023007",
        "photo" => "images/student.jpg"
    ],
    [
        "roll" => 17,
        "name" => "AAKASH KHAN",
        "father" => "AARIF KHAN",
        "mother" => "RAIYAN BANO",
        "sr" => "3467",
        "photo" => "images/student.jpg"
    ],
    [
        "roll" => 17,
        "name" => "AAKASH KHAN",
        "father" => "AARIF KHAN",
        "mother" => "RAIYAN BANO",
        "sr" => "3467",
        "photo" => "images/student.jpg"
    ],
    [
        "roll" => 17,
        "name" => "AAKASH KHAN",
        "father" => "AARIF KHAN",
        "mother" => "RAIYAN BANO",
        "sr" => "3467",
        "photo" => "images/student.jpg"
    ],
    [
        "roll" => 17,
        "name" => "AAKASH KHAN",
        "father" => "AARIF KHAN",
        "mother" => "RAIYAN BANO",
        "sr" => "3467",
        "photo" => "images/student.jpg"
    ],
    [
        "roll" => 17,
        "name" => "AAKASH KHAN",
        "father" => "AARIF KHAN",
        "mother" => "RAIYAN BANO",
        "sr" => "3467",
        "photo" => "images/student.jpg"
    ],
    [
        "roll" => 17,
        "name" => "AAKASH KHAN",
        "father" => "AARIF KHAN",
        "mother" => "RAIYAN BANO",
        "sr" => "3467",
        "photo" => "images/student.jpg"
    ],
    [
        "roll" => 17,
        "name" => "AAKASH KHAN",
        "father" => "AARIF KHAN",
        "mother" => "RAIYAN BANO",
        "sr" => "3467",
        "photo" => "images/student.jpg"
    ],
    [
        "roll" => 17,
        "name" => "AAKASH KHAN",
        "father" => "AARIF KHAN",
        "mother" => "RAIYAN BANO",
        "sr" => "3467",
        "photo" => "images/student.jpg"
    ],
    // add more students...
];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Permission Cards</title>
<style>
body {
    margin: 0;
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 11px;
}
.main-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 4mm 6mm;
}
.main-table td { padding: 0; }

.card {
    border: 1px solid #000;
    padding: 8px;
    box-sizing: border-box;
    position: relative;
    page-break-inside: avoid;
}
.card-content { position: relative; z-index: 1; }

.watermark {
    position: absolute;
    top: 60px;
    left: 50%;
    margin-left: -55px;
    width: 110px;
    opacity: 0.10;
    z-index: 0;
}

.header-table { width: 100%; border-bottom: 1px solid #000; margin-bottom: 4px; }
.logo { width: 32px; }
.school { font-weight: bold; font-size: 13px; }
.address { font-size: 9px; }

.title { text-align: center; font-weight: bold; margin: 4px 0; }

.photo { width: 55px; height: 65px; border: 1px solid #000; }

.note { font-size: 9px; margin-top: 4px; }

.signs { width: 100%; font-size: 9px; margin-top: 6px; text-align: center; }
.signs td { width: 33%; }
.signs img { width: 40px; height: 16px; }
</style>
</head>
<body>

<?php
$cards_per_page = 6;
$cards_per_row = 2;
$counter = 0;

echo '<table class="main-table"><tr>';

foreach($students as $s){
    $counter++;

    echo '<td width="50%" valign="top">
        <div class="card">
            <img src="images/watermark.png" class="watermark">
            <div class="card-content">
                <table class="header-table">
                    <tr>
                        <td width="18%" valign="middle">
                            <img src="images/school-logo.png" class="logo">
                        </td>
                        <td width="82%" align="center">
                            <div class="school">AASHA INTERNATIONAL SCHOOL</div>
                            <div class="address">Fatehpur Bhanpur Jaipur (Raj.)</div>
                        </td>
                    </tr>
                </table>

                <div class="title">
                    PERMISSION CARD<br>(First Test Class-2nd)
                </div>

                <table width="100%">
                    <tr>
                        <td valign="top">
                            Roll No. : '.$s['roll'].'<br>
                            Name : '.$s['name'].'<br>
                            Father\'s Name : '.$s['father'].'<br>
                            Mother\'s Name : '.$s['mother'].'<br>
                            SR No. : '.$s['sr'].'
                        </td>
                        <td align="right" valign="top">
                            <img src="'.$s['photo'].'" class="photo">
                        </td>
                    </tr>
                </table>

                <div class="note">
                    Note: Duplicate or loss this card is compulsory for examination entry.
                </div>

                <table class="signs">
                    <tr>
                        <td><img src="images/sign-teacher.png"><br>Class Teacher</td>
                        <td><img src="images/sign-controller.png"><br>Controller</td>
                        <td><img src="images/sign-principal.png"><br>Principal</td>
                    </tr>
                </table>
            </div>
        </div>
    </td>';

    // New row after 2 cards
    if($counter % $cards_per_row == 0) echo '</tr><tr>';

    // Manual page break after 6 cards
    if($counter % $cards_per_page == 0 && $counter != count($students)){
        echo '</tr></table>';
        // Insert DOMPDF page break
        echo '<div style="page-break-after: always;"></div>';
        // Start new table for next page
        echo '<table class="main-table"><tr>';
    }
}

// Close last table
echo '</tr></table>';
?>

</body>
</html>
