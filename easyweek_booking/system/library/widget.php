<?php
namespace Opencart\System\Library\Extension\EasyweekBooking;
/**
 * Class Widget
 *
 * Rules of the EasyWeek booking widget shared by the admin and the storefront.
 *
 * @package Opencart\System\Library\Extension\EasyweekBooking
 */
class Widget {
	// Our own class: widget.js styles its internal trigger class as the floating button.
	public const TRIGGER_CLASS = 'easyweek-booking-button';
	public const LINK_CLASS = 'easyweek-booking-link';
	public const TYPES = ['embed', 'page', 'button'];
	public const POSITIONS = ['right', 'left'];

	// The host ends up in a script address, so only plain DNS names pass.
	private const LINK_PATTERN = '~^https://((?i)[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)*(?::[0-9]{1,5})?)(?:[/?#]\S*)?$~D';
	private const COLOUR_PATTERN = '~^#[0-9a-fA-F]{6}$~D';
	private const SIZE_PATTERN = '~^[1-9][0-9]{0,4}$~D';

	/**
	 * Is Booking Link
	 *
	 * @param string $url
	 *
	 * @return bool true for an https link with a host
	 */
	public static function isBookingLink(string $url): bool {
		return preg_match(self::LINK_PATTERN, $url) === 1;
	}

	/**
	 * Get Loader Url
	 *
	 * @param string $url a valid booking link
	 *
	 * @throws \InvalidArgumentException
	 *
	 * @return string address of widget.js, which lives on the host of the booking link
	 */
	public static function getLoaderUrl(string $url): string {
		if (preg_match(self::LINK_PATTERN, $url, $matches) !== 1) {
			throw new \InvalidArgumentException('Not an https booking link: ' . $url);
		}

		return 'https://' . strtolower($matches[1]) . '/widget.js';
	}

	/**
	 * Get Saved Link
	 *
	 * @param \Opencart\System\Engine\Config $config
	 *
	 * @return string the booking link of the settings, or an empty string while the extension is off or has no valid link
	 */
	public static function getSavedLink(\Opencart\System\Engine\Config $config): string {
		if (!$config->get('other_easyweek_booking_status')) {
			return '';
		}

		$url = $config->get('other_easyweek_booking_url');

		if (!is_string($url) || !self::isBookingLink($url)) {
			return '';
		}

		return $url;
	}

	/**
	 * Is Colour
	 *
	 * @param string $colour
	 *
	 * @return bool true for a hex colour #rrggbb
	 */
	public static function isColour(string $colour): bool {
		return preg_match(self::COLOUR_PATTERN, $colour) === 1;
	}

	/**
	 * Is Size
	 *
	 * @param string $size
	 *
	 * @return bool true for a whole number of pixels from 1 to 99999
	 */
	public static function isSize(string $size): bool {
		return preg_match(self::SIZE_PATTERN, $size) === 1;
	}
}
