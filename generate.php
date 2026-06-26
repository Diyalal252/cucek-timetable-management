<?php

$departments = ["CSE", "IT", "ECE", "EEE", "CIVIL"];
$days = ["Mon", "Tue", "Wed", "Thu", "Fri"];

$subjects = [
    "CSE" => ["Programming", "DBMS", "OS", "DCN", "AI", "Maths", "Web Tech", "Cyber Security"],
    "IT" => ["Java", "Python", "DBMS", "Networks", "Cloud", "Web Tech", "SE", "Data Science"],
    "ECE" => ["Signals", "Digital Electronics", "Microcontrollers", "Communication", "VLSI", "DSP", "Maths"],
    "EEE" => ["Power Systems", "Machines", "Control Systems", "Power Electronics", "Measurements", "Electrical Lab"],
    "CIVIL" => ["Surveying", "Fluid Mechanics", "Structural Analysis", "Transportation", "Geotechnics", "Concrete Tech"]
];

$data = [
    "admin" => [
        "email" => "kashi@gmail.com",
        "password" => "Kashi123@"
    ],
    "master" => [],
    "substitutions" => []
];

foreach ($departments as $dept) {

    for ($sem = 1; $sem <= 8; $sem++) {

        $classId = $dept . "_S" . $sem . "_A";
        $data["master"][$classId] = [];

        for ($d = 0; $d < count($days); $d++) {

            for ($p = 1; $p <= 6; $p++) {

                $subjectList = $subjects[$dept];
                $subject = $subjectList[array_rand($subjectList)];

                $data["master"][$classId][$days[$d] . "_" . $p] =
                    $subject . " (Prof. " . chr(rand(65, 90)) . ")";
            }
        }
    }
}

file_put_contents(
    "data.json",
    json_encode($data, JSON_PRETTY_PRINT)
);

echo "Timetable generated successfully!";
?>