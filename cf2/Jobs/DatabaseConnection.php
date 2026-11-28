<?php


namespace calderawp\calderaforms\cf2\Jobs;


class DatabaseConnection extends \WP_Queue\Connections\DatabaseConnection
{

	const QUEUED_JOBS_TABLE = 'cf_queue_jobs';
	const FAILED_JOBS_TABLE = 'cf_queue_failures';
	/**
	 * DatabaseQueue constructor.
	 *
	 * Creates database connection with cf prefixed tables
	 *
	 * @param \wpdb $wpdb
	 * @param array $allowed_job_classes Optional. Job classes that may be unserialized. Default: Caldera Forms' own jobs.
	 *
	 * @since 1.8.0
	 */
	public function __construct( $wpdb, array $allowed_job_classes = [] ) {
		if ( empty( $allowed_job_classes ) ) {
			$allowed_job_classes = static::default_allowed_job_classes();
		}

		parent::__construct( $wpdb, $allowed_job_classes );

		$this->jobs_table     = $this->database->prefix . static::QUEUED_JOBS_TABLE;
		$this->failures_table = $this->database->prefix . static::FAILED_JOBS_TABLE;
	}

	/**
	 * Job classes that may be unserialized from the queue table
	 *
	 * Serialized jobs only hold scalar properties (see \WP_Queue\Job::__sleep(), timestamps are excluded).
	 *
	 * @since 2.0.0
	 *
	 * @return string[]
	 */
	public static function default_allowed_job_classes() {
		$classes = array(
			DeleteFileJob::class,
			DeleteTransientJob::class,
		);

		/**
		 * Filter classes that may be unserialized from the Caldera Forms job queue
		 *
		 * @since 2.0.0
		 *
		 * @param string[] $classes Fully qualified class names
		 */
		$classes = apply_filters( 'caldera_forms_queue_allowed_job_classes', $classes );

		return array_values( array_filter( (array) $classes, 'is_string' ) );
	}

	/**
	 * Vitalize job, without crashing the worker when legacy or malformed timestamps are encountered
	 *
	 * @since 2.0.0
	 *
	 * @param mixed $raw_job
	 *
	 * @return \WP_Queue\Job|bool
	 */
	protected function vitalize_job( $raw_job ) {
		//never unserialize unrestricted: an empty allow-list means no class is allowed
		$options = array(
			'allowed_classes' => is_array( $this->allowed_job_classes ) ? $this->allowed_job_classes : array(),
		);

		$job = unserialize( $raw_job->job, $options );
		if ( ! is_a( $job, \WP_Queue\Job::class ) ) {
			$this->failure( $raw_job, new \WP_Queue\Exceptions\InvalidJobTypeException() );

			return false;
		}

		$job->set_id( $raw_job->id );
		$job->set_attempts( $raw_job->attempts );
		$job->set_reserved_at( $this->createCarbonInstance( $raw_job->reserved_at, true ) );
		$job->set_available_at( $this->createCarbonInstance( $raw_job->available_at ) );
		$job->set_created_at( $this->createCarbonInstance( $raw_job->created_at ) );

		return $job;
	}

	/**
	 * @param mixed $value
	 * @param bool  $allow_null
	 *
	 * @return \Carbon\Carbon|null
	 */
	protected function createCarbonInstance( $value, $allow_null = false ) {
		if ( $allow_null && empty( $value ) ) {
			return null;
		}

		try {
			return new \Carbon\Carbon( $value );
		} catch ( \Throwable $exception ) {
			return $allow_null ? null : new \Carbon\Carbon( gmdate( 'Y-m-d H:i:s' ) );
		}
	}
}