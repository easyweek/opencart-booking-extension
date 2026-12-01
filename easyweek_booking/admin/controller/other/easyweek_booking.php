<?php
namespace Opencart\Admin\Controller\Extension\EasyweekBooking\Other;
use Opencart\System\Library\Extension\EasyweekBooking\Widget;

/**
 * Class EasyweekBooking
 *
 * Settings of the booking widget: the booking link and the floating button.
 *
 * @package Opencart\Admin\Controller\Extension\EasyweekBooking\Other
 */
class EasyweekBooking extends \Opencart\System\Engine\Controller {
	private const CODE = 'other_easyweek_booking';
	private const EVENT = 'easyweek_booking';
	private const KEYS = ['status', 'url', 'floating_button', 'button_text', 'show_text', 'position', 'button_background'];

	/**
	 * Index
	 *
	 * @return void
	 */
	public function index(): void {
		$this->load->language('extension/easyweek_booking/other/easyweek_booking');

		$this->document->setTitle($this->language->get('heading_title'));

		$data['breadcrumbs'] = [];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
		];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=other')
		];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/easyweek_booking/other/easyweek_booking', 'user_token=' . $this->session->data['user_token'])
		];

		$data['save'] = $this->url->link('extension/easyweek_booking/other/easyweek_booking.save', 'user_token=' . $this->session->data['user_token']);
		$data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=other');

		$data['text_form_module'] = sprintf($this->language->get('text_form_module'), $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module'), $this->url->link('design/layout', 'user_token=' . $this->session->data['user_token']));

		// Values are stored as typed, the template escapes them.
		foreach (self::KEYS as $key) {
			$data[$key] = (string)$this->config->get(self::CODE . '_' . $key);
		}

		$url = (string)$this->config->get(self::CODE . '_url');

		$data['positions'] = [
			'right' => $this->language->get('text_right'),
			'left'  => $this->language->get('text_left')
		];

		$data['has_link'] = Widget::isBookingLink($url);

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/easyweek_booking/other/easyweek_booking', $data));
	}

	/**
	 * Save
	 *
	 * @return void
	 */
	public function save(): void {
		$this->load->language('extension/easyweek_booking/other/easyweek_booking');

		$json = [];

		if (!$this->user->hasPermission('modify', 'extension/easyweek_booking/other/easyweek_booking')) {
			$json['error']['warning'] = $this->language->get('error_permission');
		}

		$setting = [];

		foreach (self::KEYS as $key) {
			$name = self::CODE . '_' . $key;

			if (isset($this->request->post[$name]) && is_string($this->request->post[$name])) {
				$setting[$key] = html_entity_decode($this->request->post[$name], ENT_QUOTES, 'UTF-8');
			} else {
				$json['error']['warning'] = $this->language->get('error_form');
			}
		}

		if (count($setting) == count(self::KEYS)) {
			foreach (['status', 'floating_button', 'show_text'] as $key) {
				if (!in_array($setting[$key], ['0', '1'], true)) {
					$json['error']['warning'] = $this->language->get('error_form');
				}
			}

			// Empty is allowed: the extension then adds nothing to the storefront.
			if ($setting['url'] !== '' && !Widget::isBookingLink($setting['url'])) {
				$json['error']['url'] = $this->language->get('error_url');
			}

			// Screen readers read the text even when it is hidden, so it cannot be empty.
			if (trim($setting['button_text']) === '') {
				$json['error']['button_text'] = $this->language->get('error_button_text');
			}

			if (!in_array($setting['position'], Widget::POSITIONS, true)) {
				$json['error']['position'] = $this->language->get('error_position');
			}

			if ($setting['button_background'] !== '' && !Widget::isColour($setting['button_background'])) {
				$json['error']['button_background'] = $this->language->get('error_button_background');
			}
		}

		if (!$json) {
			$data = [];

			foreach ($setting as $key => $value) {
				$data[self::CODE . '_' . $key] = $value;
			}

			// Setting
			$this->load->model('setting/setting');

			$this->model_setting_setting->editSetting(self::CODE, $data);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json, JSON_THROW_ON_ERROR));
	}

	/**
	 * Install
	 *
	 * Called by Extensions › Extensions › Other: writes the documented defaults and registers the storefront event.
	 *
	 * @return void
	 */
	public function install(): void {
		if ($this->user->hasPermission('modify', 'extension/other')) {
			$this->load->language('extension/easyweek_booking/other/easyweek_booking');

			$this->load->config('extension/easyweek_booking/easyweek_booking');

			$defaults = $this->config->get('easyweek_booking_setting');

			if (!is_array($defaults)) {
				throw new \RuntimeException('EasyWeek Booking: system/config/easyweek_booking.php is missing from the extension.');
			}

			$data = [];

			foreach ($defaults as $key => $value) {
				$data[self::CODE . '_' . $key] = $value;
			}

			$data[self::CODE . '_button_text'] = $this->language->get('text_default_button_text');

			// Setting
			$this->load->model('setting/setting');

			$this->model_setting_setting->editSetting(self::CODE, $data);

			// Event
			$this->load->model('setting/event');

			$this->model_setting_event->deleteEventByCode(self::EVENT);

			$this->model_setting_event->addEvent([
				'code'        => self::EVENT,
				'description' => 'EasyWeek Booking: widget script and floating button on every storefront page',
				'trigger'     => 'catalog/view/common/footer/after',
				'action'      => 'extension/easyweek_booking/other/easyweek_booking.footer',
				'status'      => 1,
				'sort_order'  => 0
			]);
		}
	}

	/**
	 * Uninstall
	 *
	 * OpenCart deletes the settings itself; the event is ours to remove.
	 *
	 * @return void
	 */
	public function uninstall(): void {
		if ($this->user->hasPermission('modify', 'extension/other')) {
			// Event
			$this->load->model('setting/event');

			$this->model_setting_event->deleteEventByCode(self::EVENT);
		}
	}
}
