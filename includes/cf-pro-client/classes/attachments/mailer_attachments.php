<?php


namespace calderawp\calderaforms\pro\attachments;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists( '\PHPMailer\PHPMailer\PHPMailer', false ) ) {
	require_once ABSPATH . WPINC . '/PHPMailer/PHPMailer.php';
	require_once ABSPATH . WPINC . '/PHPMailer/Exception.php';
}

/**
 * Class mailer_attachments
 *
 * Exposes the protected attachAll() method of WordPress core's PHPMailer.
 *
 * @package calderawp\calderaforms\pro\attachments
 */
class mailer_attachments extends \PHPMailer\PHPMailer\PHPMailer
{

	/** @inheritdoc */
	public function attachAll($disposition_type, $boundary)
	{
		return parent::attachAll($disposition_type, $boundary);
	}
}
