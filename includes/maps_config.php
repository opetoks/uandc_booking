<?php
/**
 * Google Maps Configuration
 * Replace with your actual Google Maps API key
 */

// Google Maps API Key - Get from Google Cloud Console
define('GOOGLE_MAPS_API_KEY', 'YOUR_GOOGLE_MAPS_API_KEY_HERE');

/**
 * Enhanced location geocoding function
 * Use this if you want to add coordinates to your locations table
 */
function geocodeLocation($locationName) {
    $apiKey = GOOGLE_MAPS_API_KEY;
    $address = urlencode($locationName . ', Rwanda'); // Adjust country as needed
    
    $url = "https://maps.googleapis.com/maps/api/geocode/json?address={$address}&key={$apiKey}";
    
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    
    if ($data['status'] == 'OK' && !empty($data['results'])) {
        $location = $data['results'][0]['geometry']['location'];
        return [
            'lat' => $location['lat'],
            'lng' => $location['lng'],
            'formatted_address' => $data['results'][0]['formatted_address']
        ];
    }
    
    return null;
}

/**
 * Get map center coordinates based on locations
 */
function getMapCenter($locations) {
    if (empty($locations)) {
        // Default center (Rwanda)
        return ['lat' => -1.9441, 'lng' => 30.0619];
    }
    
    $latSum = 0;
    $lngSum = 0;
    $count = 0;
    
    foreach ($locations as $location) {
        if (isset($location['latitude']) && isset($location['longitude']) && 
            $location['latitude'] && $location['longitude']) {
            $latSum += $location['latitude'];
            $lngSum += $location['longitude'];
            $count++;
        }
    }
    
    if ($count > 0) {
        return [
            'lat' => $latSum / $count,
            'lng' => $lngSum / $count
        ];
    }
    
    // Default center if no coordinates available
    return ['lat' => -1.9441, 'lng' => 30.0619];
}
?>