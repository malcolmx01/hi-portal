<?php

use Carbon\Carbon;

function feedback_trainer()
{
	return [
		'f1' => "Objectives were relevant to the overall goal",
		'f2' => "Content/input was relevant to the objectives",
		'f3' => "Content/input was accurate",
		'f4' => "The methodology/process was aligned to the objectives",
		'f5' => "Time allotment was adequate relative to the importance of the activity",
		'f6' => "Asked stimulating questions",
		'f7' => "Processed participants' questions, answers and output as well",
		'f8' => "Maintained positive working/learning environment",
		'f9' => "Spoke clearly",
		'f10' => "Demonstrated mastery of the topic",
		'f11' => "Managed time well"
	];
}

function feedback_venue()
{
	return [
		'v1' => 'Adequately lit',
		'v2' => 'Well ventilated',
		'v3' => 'Adequeate soundproofing',
		'v4' => 'With sufficient space for the activity',
		'v5' => 'Clean',
		'v6' => 'Equipment were serviceable',
		'v7' => 'Clean comfort rooms'
	];
}

function feedback_meal()
{
	return [
		'm1' => 'High quality',
		'm2' => 'Sufficient quantity',
		'm3' => 'Sufficient variety',
		'm4' => 'Generally healthy',
		'm5' => 'Served on time'
	];
}

function feedback_accomodation()
{
	return [
		'a1' => 'With sufficient space',
		'a2' => 'Clean',
		'a3' => 'Clean comfort rooms',
		'a4' => 'Internet access is usable'
	];
}

function feedback_mgmt_team()
{
	return [
		'pmt1' => 'Courteous',
		'pmt2' => 'Efficient',
		'pmt3' => 'Responsive to the needs of participants'
	];
}


function getFormattedNumber(
    $value,
    $locale = 'en_US',
    $style = NumberFormatter::DECIMAL,
    $precision = 2,
    $groupingUsed = true,
    $currencyCode = 'PHP'
) {
    $formatter = new NumberFormatter($locale, $style);
    $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $precision);
    $formatter->setAttribute(NumberFormatter::GROUPING_USED, $groupingUsed);
    if ($style == NumberFormatter::CURRENCY) {
        $formatter->setTextAttribute(NumberFormatter::CURRENCY_CODE, $currencyCode);
    }

    return $formatter->format($value);
}


function getOffice($id) {

	$office = "ABC+ PROJECT - RTI INTERNATIONAL";
	if($id==2) {
		$address = "ABC+ Project Regional Office, Rawis, Legazpi City";
		$city = "Region V";
	} elseif($id==3) {
		$address = "ABC+ Project Regional Office, Duran St. Iloilo City";
		$city = "Region VI";
	}else {
		$address = "2nd and 3rd Floor, L Orosa Building, 1010 Meralco Ave.";
		$city = "San Antonio, Pasig, Metro Manila";
	}

	return ['office' => $office, 'address' => $address, 'city' => $city];
}


function getDateRangeOld($start, $end)
{
    if(date('d',strtotime($start))==date('d',strtotime($end))) {
        return date('F j, Y', strtotime( $start)); 
    } elseif(date('n',strtotime($start))==date('n',strtotime($end))) {
        return date('F j', strtotime($start)).' - '.date('j, Y', strtotime($end)); 
    } else {
    	if(date('Y',strtotime($start))==date('Y',strtotime($end))){
    		return date('M j', strtotime($start)).' - '.date('M j, Y', strtotime($end)); 
    	} else {
    		return date('M j, Y', strtotime($start)).' - '.date('M j, Y', strtotime($end)); 
    	}
       
    }
}

function getDateRange($start_date, $end_date): string
{
    if (empty($start_date)) {
        return '';
    }

    $start = Carbon::parse($start_date);
    $end = empty($end_date) ? $start->copy() : Carbon::parse($end_date);

    if ($start->isSameDay($end)) {
        return $start->format('F j, Y');
    }

    // Same month + year: October 2 - 5, 2026
    if ($start->isSameMonth($end) && $start->year === $end->year) {
        return $start->format('F j') . ' - ' . $end->format('j, Y');
    }

    // Same year: October 30 - November 2, 2026
    if ($start->year === $end->year) {
        return $start->format('F j') . ' - ' . $end->format('F j, Y');
    }

    // Different year: December 30, 2025 - January 2, 2026
    return $start->format('F j, Y') . ' - ' . $end->format('F j, Y');
}



function splitHtmlParagraphByWordCount($html, $wordCount) {  
    // Check if the word count is valid  
    if ($wordCount <= 0) {  
        throw new InvalidArgumentException('Word count must be greater than zero.');  
    }  

    // Use preg_match_all to get all words and preserve HTML tags  
    preg_match_all('/(<[^>]+>|[^<>\s]+)/', $html, $matches);  
    $elements = $matches[0]; // This will contain both text and HTML tags  

    $result = [];  
    $currentChunk = [];  
    $currentWordCount = 0;  

    foreach ($elements as $element) {  
        // Count words in the current element  
        if (preg_match('/<[^>]+>/', $element)) {  
            // If it's an HTML tag, we add it directly  
            $currentChunk[] = $element;  
        } else {  
            // If it's a word or text, count it  
            $currentWordCount += str_word_count($element);  
            $currentChunk[] = $element;  
        }  

        // Check if we have reached or exceeded the word count  
        if ($currentWordCount >= $wordCount) {  
            // Join current chunk into one string and reset the variables  
            $result[] = implode(' ', $currentChunk);  
            $currentChunk = [];  
            $currentWordCount = 0;  
        }  
    }  

    // If there are still elements in the current chunk, add them to the result  
    if (!empty($currentChunk)) {  
        $result[] = implode(' ', $currentChunk);  
    }  

    return $result;  
}  
