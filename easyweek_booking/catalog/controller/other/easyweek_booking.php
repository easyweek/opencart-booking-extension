<?php
namespace Opencart\Catalog\Controller\Extension\EasyweekBooking\Other;
use Opencart\System\Library\Extension\EasyweekBooking\Widget;

/**
 * Class EasyweekBooking
 *
 * Adds widget.js and its start call to every storefront page.
 *
 * @package Opencart\Catalog\Controller\Extension\EasyweekBooking\Other
 */
class EasyweekBooking extends \Opencart\System\Engine\Controller {
	/**
	 * Footer
	 *
	 * Event view/common/footer/after, registered on install.
	 *
	 * @param string               $route
	 * @param array<string, mixed> $data
	 * @param string               $output
	 *
	 * @return void
	 */
	public function footer(string &$route, array &$data, string &$output): void {
		$url = Widget::getSavedLink($this->config);

		if (!$url) {
			return;
		}

		$position = strripos($output, '</body>');

		if ($position === false) {
			$this->log->write('EasyWeek Booking: the footer template of the theme has no </body>, so the booking widget is not added.');

			return;
		}

		$loader = Widget::getLoaderUrl($url);

		$script = [
			// A booking form module on this page may have added the loader already.
			'loader'  => isset($data['scripts'][$loader]) ? '' : $loader,
			'options' => json_encode($this->getOptions($url), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR)
		];

		$output = substr_replace($output, $this->load->view('extension/easyweek_booking/other/easyweek_booking', $script), $position, 0);
	}

	/**
	 * Get Options
	 *
	 * @param string $url
	 *
	 * @return array<string, mixed> options for new EasyWeekWidget(), key order url, trigger, button
	 */
	private function getOptions(string $url): array {
		$options = [
			'url'     => $url,
			'trigger' => '.' . Widget::TRIGGER_CLASS
		];

		if ($this->config->get('other_easyweek_booking_floating_button')) {
			$button = $this->getButton();

			if ($button !== null) {
				$options['button'] = $button;
			}
		}

		return $options;
	}

	/**
	 * Get Button
	 *
	 * @return array<string, bool|string>|null the floating button, or null when a saved value cannot be used
	 */
	private function getButton(): ?array {
		$text = $this->config->get('other_easyweek_booking_button_text');
		$position = $this->config->get('other_easyweek_booking_position');
		$background = $this->config->get('other_easyweek_booking_button_background');

		if (!is_string($text) || trim($text) === '' || !in_array($position, Widget::POSITIONS, true) || !is_string($background) || ($background !== '' && !Widget::isColour($background))) {
			$this->log->write('EasyWeek Booking: the floating button is off because a saved setting is not valid. Open Extensions › Extensions › Other › EasyWeek Booking and save the settings.');

			return null;
		}

		$button = [
			'text'     => $text,
			'showText' => (bool)$this->config->get('other_easyweek_booking_show_text'),
			'position' => $position
		];

		if ($background !== '') {
			$button['background'] = $background;
		}

		return $button;
	}
}
