<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * CDN integrations for jsdelivr
 *
 * @package Caldera_Forms
 * @author    Josh Pollock <Josh@CalderaWP.com>
 * @license   GPL-2.0+
 * @link
 * @copyright 2017 CalderaWP LLC
 */

class Caldera_Forms_CDN_Jsdelivr extends Caldera_Forms_CDN {

	protected $combines = array(
		'scripts' => array(),
		'styles'  => array()
	);

	/**
	 * @inheritdoc
	 * @since 1.5.3
	 */
	public function cdn_url( ){
		return '//cdn.jsdelivr.net/gh/CalderaWP/Caldera-Forms@' . $this->cdn_version . '/'; // phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- Optional CDN for the original project's built assets, off unless enabled in settings.
	}

	/**
	 * @inheritdoc
	 * @since 1.5.3
	 */
	public function add_hooks(){
		add_action( 'wp_footer', array( $this, 'radar_tag' ) );

		parent::add_hooks();
	}

	/**
	 * @inheritdoc
	 * @since 1.5.3
	 */
	public function remove_hooks(){
		remove_action( 'wp_footer', array( $this, 'radar_tag' ) );
		parent::remove_hooks();
	}

	/**
	 * Add the radar tag for CDN network
	 *
	 * @see: https://github.com/jsdelivr/jsdelivr#contribute-performance-data
	 *
	 * @uses "wp_footer"
	 *
	 * @since 1.5.3
	 */
	public function radar_tag(){
		echo '<script async src="' . esc_attr( $this->protocol ) . '//radar.cedexis.com/1/11475/radar.js"></script>'; // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- Third-party async radar beacon printed in wp_footer; wp_enqueue_script would change the markup.
	}


	/**
	 * Add scripts/style slugs to list to be combined
	 *
	 * @since 1.5.3
	 *
	 * @param $slug
	 * @param bool $script
	 */
	public function add_to_combiner( $slug, $script = true ){
		if( $script ){
			$this->combines[ 'scripts' ] = $slug;
		}else {
			$this->combines[ 'styles' ] = $slug;
		}
	}



}