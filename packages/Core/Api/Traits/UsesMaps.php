<?php
namespace Czone\Core\Api\Traits;

use Czone\Core\Api\Utils;

trait UsesMaps{

    protected function getRouteViaHere($origin, $destination, $waypoints = []) {
        if(!config('services.here.app_id') || !config('services.here.code')){
            throw new \Exception('Please set services.here.app_id and services.here.code values in the config files');
        }
        $request = array(
            'app_id' => config('services.here.app_id'),
            'app_code' => config('services.here.code'),
            'mode' => 'fastest;car',
            'representation' => 'display',
            'legAttributes' => 'length,travelTime'
        );

        $request["waypoint0"] = "geo!$origin->latitude,$origin->longitude";
        foreach ($waypoints as $key => $waypoint) {
            $request["waypoint" . ($key + 1)] = "geo!$waypoint->latitude,$waypoint->longitude";
        }
        $request["waypoint" . (count($waypoints) + 1)] = "geo!$destination->latitude,$destination->longitude";

        $params = array();
        foreach ($request as $key => $value) {
            $params[] = "$key=$value";
        }
        $url = 'http://route.cit.api.here.com/routing/7.2/calculateroute.json?' . implode("&", $params);

        $response = json_decode(Utils::getResponseFromUrl($url));
        $vertices = $this->parseHereResponse($response);
        return "LINESTRING(" . implode(",", $vertices) . ")";
    }

    public function parseHereResponse($response) {
        $tripLegs = @$response->response->route[0]->leg;
        $points = array();
        if(@$tripLegs){
            foreach ($tripLegs as $tripLeg) {
                foreach ($tripLeg->maneuver as $maneuver) {
                    for ($j = 0; $j < (count($maneuver->shape) - 1); $j+=50) {//Simplify route shape so as to keep the route data minimum, by using a skipping factor of 100
                        $point = explode(",", $maneuver->shape[$j]);
                        $points[] = array($point[0], $point[1]);
                    }
                }
            }
        }
        return $points;
    }

    protected function getRouteViaGoogle($origin, $destination, array $waypoints = []){
        if(is_array($origin)){
            $origin = (object)$origin;
        }
        if(is_array($destination)){
            $destination = (object)$destination;
        }
        $stops = array();
        foreach ($waypoints as $waypoint) {
            if(is_object($waypoint)){
                $waypoint = (object)$waypoint;
            }
            $stops[] = "$waypoint->latitude,$waypoint->longitude";
        }
        $data = array(
            'origin' => "$origin->latitude,$origin->longitude",
            'destination' => "$destination->latitude,$destination->longitude",
            'waypoints' => implode("|", $stops),
            'sensor' => 'false'
        );
        $params = array();
        foreach ($data as $key => $value) {
            $params[] = "$key=$value";
        }
        $url = 'https://maps.googleapis.com/maps/api/directions/json?' . implode("&", $params);

        $response = json_decode(Utils::getResponseFromUrl($url));

        $vertices = $this->parseGoogleResponse($response);

        foreach ($vertices as $key => $vertex) {
            $vertices[$key] = "$vertex[1] $vertex[0]";
        }

        if (count($vertices) == 1) {
            $vertices[] = $vertices[0];
        }

        return "LINESTRING(" . implode(",", $vertices) . ")";

    }


    protected function parseGoogleResponse($response) {
        if(!isset($response->routes[0])){
            //'No route found with the given arguments'
            return [];
        }
        $polyline = $response->routes[0]->overview_polyline->points;
        if (!$polyline) {
            throw new \Exception("Invalid polyline");
        }
        $vertices = $this->decodePolylineToArray($polyline);
        if (!$vertices || empty($vertices)) {
            throw new \Exception("Unable to decode polyline");
        }
        return $vertices;
    }


    protected function decodePolylineToArray($encoded) {
        $length = strlen($encoded);
        $index = 0;
        $points = array();
        $lat = 0;
        $lng = 0;

        while ($index < $length) {
            // Temporary variable to hold each ASCII byte.
            $b = 0;

            // The encoded polyline consists of a latitude value followed by a
            // longitude value.  They should always come in pairs.  Read the
            // latitude value first.
            $shift = 0;
            $result = 0;
            do {
                // The `ord(substr($encoded, $index++))` statement returns the ASCII
                //  code for the character at $index.  Subtract 63 to get the original
                // value. (63 was added to ensure proper ASCII characters are displayed
                // in the encoded polyline string, which is `human` readable)
                $b = ord(substr($encoded, $index++)) - 63;

                // AND the bits of the byte with 0x1f to get the original 5-bit `chunk.
                // Then left shift the bits by the required amount, which increases
                // by 5 bits each time.
                // OR the value into $results, which sums up the individual 5-bit chunks
                // into the original value.  Since the 5-bit chunks were reversed in
                // order during encoding, reading them in this way ensures proper
                // summation.
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            }
                // Continue while the read byte is >= 0x20 since the last `chunk`
                // was not OR'd with 0x20 during the conversion process. (Signals the end)
            while ($b >= 0x20);

            // Check if negative, and convert. (All negative values have the last bit
            // set)
            $dlat = (($result & 1) ? ~($result >> 1) : ($result >> 1));

            // Compute actual latitude since value is offset from previous value.
            $lat += $dlat;

            // The next values will correspond to the longitude for this point.
            $shift = 0;
            $result = 0;
            do {
                $b = ord(substr($encoded, $index++)) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20);

            $dlng = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $lng += $dlng;

            // The actual latitude and longitude values were multiplied by
            // 1e5 before encoding so that they could be converted to a 32-bit
            // integer representation. (With a decimal accuracy of 5 places)
            // Convert back to original values.
            $points[] = array($lat * 1e-5, $lng * 1e-5);
        }

        return $points;
    }
}