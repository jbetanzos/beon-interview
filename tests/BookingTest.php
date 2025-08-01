<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Src\controllers\Booking;

class BookingTest extends TestCase {

	private $booking;

	/**
	 * Setting default data
	 * @throws \Exception
	 */
	public function setUp(): void {
		parent::setUp();
		$this->booking = new Booking();
	}

	/** @test */
	public function getBookings() {
		$results = $this->booking->getBookings();

		$this->assertIsArray($results);
		$this->assertIsNotObject($results);

		$this->assertEquals($results[0]['id'], 1);
		$this->assertEquals($results[0]['clientid'], 1);
		$this->assertEquals($results[0]['price'], 200);
		$this->assertEquals($results[0]['checkindate'], '2021-08-04 15:00:00');
		$this->assertEquals($results[0]['checkoutdate'], '2021-08-11 15:00:00');
	}

    /** @test */
    public function addBooking() {
        $booking = [
            'clientid' => 2,
            'price' => 400.0,
            'checkindate' => '2025-08-05 12:00:00',
            'checkoutdate' => '2025-08-08 12:00:00'
        ];

        $newBooking = $this->booking->addBooking($booking);
        $results = $this->booking->getBookings();

        $this->assertIsArray($results);
        $this->assertIsNotObject($results);
        $this->assertEquals(end($results)['id'], $newBooking['id']);
        $this->assertEquals(end($results)['clientid'], $newBooking['clientid']);
        $this->assertEquals(end($results)['price'], $newBooking['price']);
        $this->assertEquals(end($results)['checkindate'], $newBooking['checkindate']);
        $this->assertEquals(end($results)['checkoutdate'], $newBooking['checkoutdate']);
    }
}