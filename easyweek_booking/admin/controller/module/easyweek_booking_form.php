<?php
namespace Opencart\Admin\Controller\Extension\EasyweekBooking\Module;
use Opencart\System\Library\Extension\EasyweekBooking\Widget;

/**
 * Class EasyweekBookingForm
 *
 * Module with instances: the booking form inside a page, over the full screen height, or a link that opens it.
 *
 * @package Opencart\Admin\Controller\Extension\EasyweekBooking\Module
 */
class EasyweekBookingForm extends \Opencart\System\Engine\Controller {
	private const CODE = 'easyweek_booking.easyweek_booking_form';
	private const OPTIONS = ['type', 'url', 'width', 'height', 'text', 'title', 'status'];

	/**
	 * Index
	 *
	 * @return \Opencart\System\Engine\Action|null
	 */
	public function index(): ?\Opencart\System\Engine\Action {
		$this->load->language('extension/easyweek_booking/module/easyweek_booking_form');

		$this->document->setTitle($this->language->get('heading_title'));

		if (isset($this->request->get['module_id'])) {
			$module_id = (int)$this->request->get['module_id'];
		} else {
			$module_id = 0;
		}

		$url = $module_id ? '&module_id=' . $module_id : '';

		$data['breadcrumbs'] = [];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
		];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module')
		];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/easyweek_booking/module/easyweek_booking_form', 'user_token=' . $this->session->data['user_token'] . $url)
		];

		$data['save'] = $this->url->link('extension/easyweek_booking/module/easyweek_booking_form.save', 'user_token=' . $this->session->data['user_token'] . $url);
		$data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module');

		if ($module_id) {
			// Extension
			$this->load->model('setting/module');

			$module_info = $this->model_setting_module->getModule($module_id);

			if (!$module_info) {
				return new \Opencart\System\Engine\Action('error/not_found');
			}
		} else {
			$this->load->config('extension/easyweek_booking/easyweek_booking');

			$defaults = $this->config->get('easyweek_booking_form');

			if (!is_array($defaults)) {
				throw new \RuntimeException('EasyWeek Booking: system/config/easyweek_booking.php is missing from the extension.');
			}

			$module_info = [
				'name'  => '',
				'text'  => $this->language->get('text_default_text'),
				'title' => $this->language->get('text_default_title')
			] + $defaults;
		}

		// The name stays as OpenCart stored it, escaped: the module list prints it as it is.
		foreach (array_merge(['name'], self::OPTIONS) as $key) {
			$data[$key] = isset($module_info[$key]) ? (string)$module_info[$key] : '';
		}

		$data['module_id'] = $module_id;

		$data['types'] = [];

		foreach (Widget::TYPES as $type) {
			$data['types'][$type] = $this->language->get('text_' . $type);
		}

		if ($data['url'] === '' && !Widget::getSavedLink($this->config)) {
			$data['text_no_link'] = sprintf($this->language->get('text_no_link'), $this->url->link('extension/easyweek_booking/other/easyweek_booking', 'user_token=' . $this->session->data['user_token']));
		} else {
			$data['text_no_link'] = '';
		}

		$data['text_layout'] = sprintf($this->language->get('text_layout'), $this->url->link('design/layout', 'user_token=' . $this->session->data['user_token']));

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/easyweek_booking/module/easyweek_booking_form', $data));

		return null;
	}

	/**
	 * Save
	 *
	 * @return void
	 */
	public function save(): void {
		$this->load->language('extension/easyweek_booking/module/easyweek_booking_form');

		$json = [];

		if (!$this->user->hasPermission('modify', 'extension/easyweek_booking/module/easyweek_booking_form')) {
			$json['error']['warning'] = $this->language->get('error_permission');
		}

		$post = [];

		foreach (array_merge(['module_id', 'name'], self::OPTIONS) as $key) {
			if (isset($this->request->post[$key]) && is_string($this->request->post[$key])) {
				$post[$key] = $this->request->post[$key];
			} else {
				$json['error']['warning'] = $this->language->get('error_form');
			}
		}

		$module = [];

		if (count($post) == count(self::OPTIONS) + 2) {
			// OpenCart escapes request values; the name keeps that form, the options are stored as typed.
			$module = ['name' => $post['name']];

			foreach (self::OPTIONS as $key) {
				$module[$key] = html_entity_decode($post[$key], ENT_QUOTES, 'UTF-8');
			}

			if (!preg_match('~^[0-9]+$~D', $post['module_id']) || !in_array($module['status'], ['0', '1'], true)) {
				$json['error']['warning'] = $this->language->get('error_form');
			} elseif ((int)$post['module_id']) {
				// Extension
				$this->load->model('setting/module');

				if (!$this->model_setting_module->getModule((int)$post['module_id'])) {
					$json['error']['warning'] = $this->language->get('error_module');
				}
			}

			if ((oc_strlen($module['name']) < 3) || (oc_strlen($module['name']) > 64)) {
				$json['error']['name'] = $this->language->get('error_name');
			}

			if (!in_array($module['type'], Widget::TYPES, true)) {
				$json['error']['type'] = $this->language->get('error_type');
			}

			if ($module['url'] !== '' && !Widget::isBookingLink($module['url'])) {
				$json['error']['url'] = $this->language->get('error_url');
			}

			if (!Widget::isSize($module['width'])) {
				$json['error']['width'] = $this->language->get('error_width');
			}

			if (!Widget::isSize($module['height'])) {
				$json['error']['height'] = $this->language->get('error_height');
			}

			if (trim($module['text']) === '') {
				$json['error']['text'] = $this->language->get('error_text');
			}

			if (trim($module['title']) === '') {
				$json['error']['title'] = $this->language->get('error_title');
			}
		}

		if (!$json) {
			// Extension
			$this->load->model('setting/module');

			if (!(int)$post['module_id']) {
				$json['module_id'] = $this->model_setting_module->addModule(self::CODE, $module);
			} else {
				$this->model_setting_module->editModule((int)$post['module_id'], $module);
			}

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json, JSON_THROW_ON_ERROR));
	}
}
