<?php


namespace calderawp\calderaforms\cf2\Jobs;


class Cron extends \WP_Queue\Cron
{
	/**
	 * Process any jobs in the queue, always unlocking the worker and logging errors instead of failing the request
	 *
	 * @since 2.0.0
	 */
	public function cron_worker() {
		if ( $this->is_worker_locked() ) {
			return;
		}

		$this->start_time = time();

		$this->lock_worker();

		try {
			while ( ! $this->time_exceeded() && ! $this->memory_exceeded() ) {
				if ( ! $this->worker->process() ) {
					break;
				}
			}
		} catch ( \Throwable $exception ) {
			error_log( sprintf( 'Caldera Forms queue worker error: %s in %s:%d', $exception->getMessage(), $exception->getFile(), $exception->getLine() ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Real failure logged for the site owner (queue worker error); kept for production diagnostics.
		} finally {
			$this->unlock_worker();
		}
	}
}
