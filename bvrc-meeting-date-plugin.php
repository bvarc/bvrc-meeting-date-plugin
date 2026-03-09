<?php 
/* 
Plugin Name: BVRC Monthly Meeting Dates 
Description: Displays the next meeting dates, which occur on the first Thursday of each month, 
and automatically updates after 9 PM local time on the current meeting date. 
Version: 1.1
Author: Roger Dickey, KJ4QIS
*/ 

function bvrc_get_next_meeting_date() { 
    // Set timezone 
    date_default_timezone_set('America/Chicago'); 

    $now = new DateTime(); 

    // Calculate the first Thursday of the current month 
    $first_thursday = new DateTime('first thursday of this month'); 
	
	
    // ---- SPECIAL OVERRIDE FOR JANUARY ----
    // If the calculated date is January 1st (New Year's Day), use January 8th instead.
    if ($first_thursday->format('n') == 1 && $first_thursday->format('j') == 1) {
        $first_thursday = new DateTime($first_thursday->format('Y') . '-01-08');
    }
    // ---------------------------------------

    // If it's after 9 PM on the meeting day, move to the first Thursday of the next month 
    if ($now > (clone $first_thursday)->setTime(21, 0)) { 
        $first_thursday = new DateTime('first thursday of next month'); 
    }


    return $first_thursday->format('l, F j, Y'); 
} 

// Shortcode to display the next meeting date 
function bvrc_display_next_meeting_date() { 
    return bvrc_get_next_meeting_date(); 
} 

add_shortcode('next_meeting_date', 'bvrc_display_next_meeting_date');
