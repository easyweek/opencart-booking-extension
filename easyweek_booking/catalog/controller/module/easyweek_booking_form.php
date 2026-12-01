<?php
namespace Opencart\Catalog\Controller\Extension\EasyweekBooking\Module;
use Opencart\System\Library\Extension\EasyweekBooking\Widget;

/**
 * Class EasyweekBookingForm
 *
 * The booking form inside the page, over the full screen height, or a link that opens it.
 *
 * @package Opencart\Catalog\Controller\Extension\EasyweekBooking\Module
 */
class EasyweekBookingForm extends \Opencart\System\Engine\Controller {
	/**
	 * Index
	 *
	 * @param array<string, mixed> $setting options of the module, as saved in the admin
	 *
	 * @return string
	 */
	public function index(array $setting): string {
		foreach (['name', 'type', 'url', 'width', 'height', 'text', 'title'] as $key) {
			if (!isset($setting[$key]) || !is_string($setting[$key])) {
				return $this->skip($setting, 'the option ' . $key . ' is missing');
			}
		}

		if (!in_array($setting['type'], Widget::TYPES, true)) {
			return $this->skip($setting, 'show as must be embed, page or button');
		}

		if ($setting['url'] !== '' && !Widget::isBookingLink($setting['url'])) {
			return $this->skip($setting, 'its booking link must start with https://');
		}

		if (!Widget::isSize($setting['width']) || !Widget::isSize($setting['height'])) {
			return $this->skip($setting, 'width and height must be numbers of pixels');
		}

		if (trim($setting['text']) === '' || trim($setting['title']) === '') {
			return $this->skip($setting, 'the link text and the form title cannot be empty');
		}

		$saved = Widget::getSavedLink($this->config);

		$url = $setting['url'] !== '' ? $setting['url'] : $saved;

		// No link of its own and none in the settings: visitors see nothing, the module form in the admin says why.
		if ($url === '') {
			return '';
		}

		$data['type'] = $setting['type'];
		$data['url'] = $url;
		$data['width'] = (int)$setting['width'];
		$data['height'] = (int)$setting['height'];
		$data['text'] = $setting['text'];
		$data['title'] = $setting['title'];

		if ($setting['type'] == 'button') {
			// widget.js opens the saved booking link only, so a link of its own stays a plain link.
			$data['link_class'] = ($saved !== '' && $url === $saved) ? Widget::TRIGGER_CLASS : Widget::LINK_CLASS;
		} elseif ($saved === '') {
			// Without a saved link the footer event adds no loader, so the frame brings its own once per page.
			$this->document->addScript(Widget::getLoaderUrl($url), 'footer');
		}

		return $this->load->view('extension/easyweek_booking/module/easyweek_booking_form', $data);
	}

	/**
	 * Skip
	 *
	 * @param array<string, mixed> $setting
	 * @param string               $problem
	 *
	 * @return string nothing for the page, the reason in System › Maintenance › Error Logs
	 */
	private function skip(array $setting, string $problem): string {
		$name = isset($setting['name']) && is_string($setting['name']) ? html_entity_decode($setting['name'], ENT_QUOTES, 'UTF-8') : '';

		$this->log->write('EasyWeek Booking: the booking form module "' . $name . '" is not shown, ' . $problem . '. Open it in Extensions › Extensions › Modules and save it.');

		return '';
	}
}
