<?php
function format_fullname($fname, $mname, $lname, $suffix, $is_reversed, $is_capital){
    if($is_reversed == 1){
        $fullname = "$lname $suffix, $fname $mname";
    }else{
        $fullname = "$fname $mname $lname $suffix";
    }

    if($is_capital == 1){
        return strtoupper($fullname);
    }

    return $fullname;
}

function compare_date($date1, $date2){
    if($date1 == $date2){
        $msg = "Date: $date1";
    }else{
        $msg = "Period covered from $date1 to $date2";
    }
    return $msg;
}

function format_report_date($d, $type){
    switch($type){
        case 1:
            return date('l, F d, Y', strtotime($d));
        case 2:
            return date('d F Y - l', strtotime($d));
        case 3:
            if(date('Y-m-d', strtotime($d)) == date('Y-m-d')){
                return "Today is " . date('l, F d, Y', strtotime($d));
            }else{
                return date('l, F d, Y', strtotime($d));
            }
        default:
            return '0000-00-00';
    }
}

?>