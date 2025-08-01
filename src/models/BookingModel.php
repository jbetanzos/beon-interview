<?php

namespace Src\models;

use Src\helpers\Helpers;

class BookingModel {

	private $bookingData;

    private function getHelpers(): Helpers {
        return new Helpers();
    }

	function __construct() {
		$string = file_get_contents(dirname(__DIR__) . '/../scripts/bookings.json');
		$this->bookingData = json_decode($string, true);
	}

	public function getBookings() {
		return $this->bookingData;
	}

    public function addBooking($booking) {
        $bookings = $this->getBookings();
        $booking['id'] = end($bookings)['id'] + 1; // Assign a new ID

        if ($this->discount10Percent($booking['clientid'])) {
            $booking['price'] = round($booking['price'] * 0.9);
        }

        $bookings[] = $booking;

        $this->getHelpers()->putJson($bookings, 'bookings');

        return $booking;
    }

    public function discount10Percent(int $clientId) {
        $dogs = (new DogModel())->getDogsByClientId($clientId);
        $dogAge = 0;

        foreach ($dogs as $dog) {
            $dogAge += $dog['age'];
        }

        $avg = $dogAge/count($dogs);
        if ( $avg < 10.0) {
            return true;
        }

        return false;
    }
}