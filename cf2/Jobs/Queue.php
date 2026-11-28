<?php


namespace calderawp\calderaforms\cf2\Jobs;


class Queue extends \WP_Queue\Queue
{
	/**
	 * Create a cron worker that does not leave the worker locked when a job throws
	 *
	 * @since 2.0.0
	 *
	 * @param int $attempts
	 * @param int $interval
	 *
	 * @return \WP_Queue\Cron
	 */
	public function cron( $attempts = 3, $interval = 5 ) {
		if ( is_null( $this->cron ) ) {
			$this->cron = new Cron( get_class( $this->connection ), $this->worker( $attempts ), $interval );
			$this->cron->init();
		}

		return $this->cron;
	}
}
