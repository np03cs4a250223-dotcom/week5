
<?php

function formatDuration($weeks) {
    if ($weeks == 1) {
        return "1 week";
    } else {
        return $weeks . " weeks";
    }
}

function getCoursesByLevel($courses, $level) {
    return array_filter($courses, function($course) use ($level) {
        return $course["category"]["Level"] == $level;
    });
}

function getCourseSummaries($courses) {
    return array_map(function($course) {
        return $course["title"] . " (" . $course["category"]["Length"] . ")";
    }, $courses);
}

function getTotalWeeks($courses) {
    $total = 0;

    foreach ($courses as $course) {
        $total += (int) $course["category"]["Length"];
    }

    return $total;
}

?>
