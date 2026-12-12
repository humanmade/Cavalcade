<?php
namespace HM\Cavalcade\Tests;

use WP_UnitTestCase;

/**
 * Test unscheduling events.
 */
class Tests_Unscheduling extends WP_UnitTestCase {
	function set_up() {
		parent::set_up();
		// make sure the schedule is clear
		_set_cron_array( [] );
	}

	function tear_down() {
		// make sure the schedule is clear
		_set_cron_array( [] );
		parent::tear_down();
	}

	/**
	 * Unscheduling a hook removes more than one batch of events.
	 *
	 * @ticket 125
	 */
	function test_unschedule_hook_removes_more_than_100_events() {
		$timestamp = time() + HOUR_IN_SECONDS;

		for ( $i = 0; $i < 150; $i++ ) {
			wp_schedule_single_event( $timestamp + $i, 'cavalcade_unschedule_many', [ $i ] );
		}

		$this->assertNotFalse( wp_next_scheduled( 'cavalcade_unschedule_many', [ 149 ] ) );

		$unscheduled = wp_unschedule_hook( 'cavalcade_unschedule_many' );

		$this->assertSame( 150, $unscheduled );
		$this->assertFalse( wp_next_scheduled( 'cavalcade_unschedule_many', [ 0 ] ) );
		$this->assertFalse( wp_next_scheduled( 'cavalcade_unschedule_many', [ 149 ] ) );
	}
}
