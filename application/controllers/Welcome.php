<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');

		// Baseline HTTP security headers for all controller responses
		$this->output->set_header('X-Frame-Options: SAMEORIGIN');
		$this->output->set_header('X-Content-Type-Options: nosniff');
		$this->output->set_header('Referrer-Policy: strict-origin-when-cross-origin');
		$this->output->set_header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
	}

	public function index()
	{
		$data = array('meta' => $this->_build_meta('home'));
		$this->load->view('header', $data);
		$this->load->view('home', $data);
		$this->load->view('footer', $data);
	}

	public function about()
	{
		$data = array('meta' => $this->_build_meta('about'));
		$this->load->view('header', $data);
		$this->load->view('about', $data);
		$this->load->view('footer', $data);
	}

	public function contact()
	{
		$data = array(
			'meta'            => $this->_build_meta('contact'),
			'contact_success' => $this->session->flashdata('contact_success'),
			'contact_error'   => $this->session->flashdata('contact_error'),
			'contact_errors'  => $this->session->flashdata('contact_errors'),
			'contact_old'     => $this->session->flashdata('contact_old') ?: array()
		);
		$this->load->view('header', $data);
		$this->load->view('contact', $data);
		$this->load->view('footer', $data);
	}

	public function submit_contact()
	{
		if ($this->input->method(TRUE) !== 'POST')
		{
			show_error('Method Not Allowed', 405);
			return;
		}

		$this->load->library('form_validation');

		$this->form_validation->set_rules('full_name', 'Full Name', 'trim|required|min_length[2]|max_length[100]');
		$this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email|max_length[150]');
		$this->form_validation->set_rules('phone', 'Phone Number', 'trim|required|callback__validate_contact_phone');
		$this->form_validation->set_rules('message', 'Message / Requirement', 'trim|required|min_length[10]|max_length[2000]');

		$raw_interests = $this->input->post('product_interest', FALSE);
		$allowed_interests = array(
			'Thermal Paper Rolls',
			'Barcode & Shipping Labels',
			'Custom Printed Rolls',
			'KOT Rolls'
		);
		$selected_interests = array();
		if (is_array($raw_interests))
		{
			foreach ($raw_interests as $item)
			{
				$clean_item = trim((string) $item);
				if (in_array($clean_item, $allowed_interests, TRUE))
				{
					$selected_interests[] = $clean_item;
				}
			}
		}

		$old_input = array(
			'full_name'        => trim((string) $this->input->post('full_name', FALSE)),
			'email'            => trim((string) $this->input->post('email', FALSE)),
			'phone'            => trim((string) $this->input->post('phone', FALSE)),
			'product_interest' => $selected_interests,
			'message'          => trim((string) $this->input->post('message', FALSE))
		);

		if ($this->form_validation->run() === FALSE)
		{
			$this->session->unset_userdata(array('contact_success', 'contact_error', 'contact_errors'));
			$this->session->set_flashdata('contact_errors', validation_errors('<li>', '</li>'));
			$this->session->set_flashdata('contact_old', $old_input);
			redirect(base_url('Contact'));
			return;
		}

		// Strip header injection characters
		$full_name = str_replace(array("\r", "\n"), ' ', $old_input['full_name']);
		$email     = str_replace(array("\r", "\n"), '', $old_input['email']);
		$phone     = $this->_normalize_phone($old_input['phone']);
		$message   = $old_input['message'];

		// Duplicate submission guard (60-second cooldown for identical payloads)
		$submission_hash = md5($full_name.'|'.$email.'|'.$phone.'|'.$message);
		$last_hash = $this->session->userdata('last_contact_hash');
		$last_time = (int) $this->session->userdata('last_contact_time');

		if ($last_hash === $submission_hash && (time() - $last_time) < 60)
		{
			$this->session->unset_userdata(array('contact_success', 'contact_error', 'contact_errors'));
			$this->session->set_flashdata('contact_error', 'This enquiry was already submitted moments ago. Please wait a minute before sending again.');
			$this->session->set_flashdata('contact_old', $old_input);
			redirect(base_url('Contact'));
			return;
		}

		$interests_text = ! empty($selected_interests) ? implode(', ', $selected_interests) : 'Not specified';
		$email_subject  = 'New PaperOn Bulk Enquiry from '.$full_name;
		$email_body     = "New Contact Enquiry - PaperOn\n"
			."----------------------------------------\n"
			."Full Name: {$full_name}\n"
			."Email: {$email}\n"
			."Phone: {$phone}\n"
			."Product Interest: {$interests_text}\n"
			."Submitted At: ".date('Y-m-d H:i:s')."\n\n"
			."Message:\n{$message}\n";

		$mail_result = $this->_send_smtp_notification($email_subject, $email_body, $email, $full_name);

		$this->_append_protected_log('contact_enquiries.php', array(
			'timestamp'        => date('c'),
			'full_name'        => $full_name,
			'email'            => $email,
			'phone'            => $phone,
			'product_interest' => $selected_interests,
			'message'          => $message,
			'email_sent'       => $mail_result['sent'],
			'mail_reason'      => $mail_result['reason']
		));

		$this->session->unset_userdata(array('contact_success', 'contact_error', 'contact_errors'));
		if ($mail_result['sent'])
		{
			$this->session->set_userdata('last_contact_hash', $submission_hash);
			$this->session->set_userdata('last_contact_time', time());
			$this->session->set_flashdata('contact_success', 'Thank you! Your message has been sent to our team. We will get back to you within 2 hours.');
		}
		else
		{
			$this->session->set_flashdata('contact_old', $old_input);
			$this->session->set_flashdata('contact_error', 'We could not send your enquiry email because our mail server is currently unavailable. Please contact us directly on WhatsApp (+91 96958 16979) or email paperonindia@gmail.com.');
		}

		redirect(base_url('Contact'));
	}

	public function submit_offer()
	{
		if ($this->input->method(TRUE) !== 'POST')
		{
			return $this->_json_response(405, array(
				'ok'      => FALSE,
				'message' => 'Method not allowed.'
			));
		}

		$raw_phone = trim((string) $this->input->post('phone', FALSE));
		if ($raw_phone === '')
		{
			return $this->_json_response(400, array(
				'ok'      => FALSE,
				'message' => 'Please enter your 10-digit mobile number.'
			));
		}

		$normalized = $this->_normalize_indian_mobile($raw_phone);
		if ($normalized === FALSE)
		{
			return $this->_json_response(400, array(
				'ok'      => FALSE,
				'message' => 'Please enter a valid 10-digit Indian mobile number (starting with 6, 7, 8, or 9).'
			));
		}

		// Duplicate submission guard (60-second cooldown)
		$last_phone = $this->session->userdata('last_offer_phone');
		$last_time  = (int) $this->session->userdata('last_offer_time');
		if ($last_phone === $normalized && (time() - $last_time) < 60)
		{
			return $this->_json_response(429, array(
				'ok'      => FALSE,
				'message' => 'A request for +91 '.$normalized.' was already received. Our sales team will contact you shortly.'
			));
		}

		$subject = 'New PaperOn Bulk Offer Callback Request';
		$body    = "Bulk Offer Enquiry - PaperOn\n"
			."----------------------------------------\n"
			."Mobile: +91 {$normalized}\n"
			."Requested At: ".date('Y-m-d H:i:s')."\n";

		$mail_result = $this->_send_smtp_notification($subject, $body);

		$logged = $this->_append_protected_log('offer_enquiries.php', array(
			'timestamp'   => date('c'),
			'phone'       => '+91'.$normalized,
			'email_sent'  => $mail_result['sent'],
			'mail_reason' => $mail_result['reason']
		));

		if ( ! $logged && ! $mail_result['sent'])
		{
			return $this->_json_response(500, array(
				'ok'      => FALSE,
				'message' => 'Unable to process your request right now. Please message us directly on WhatsApp (+91 96958 16979).'
			));
		}

		if ($mail_result['reason'] === 'smtp_send_failed')
		{
			return $this->_json_response(502, array(
				'ok'      => FALSE,
				'message' => 'Mail server delivery failed. Your number was saved, or you can message us on WhatsApp (+91 96958 16979) for immediate wholesale pricing.'
			));
		}

		$this->session->set_userdata('last_offer_phone', $normalized);
		$this->session->set_userdata('last_offer_time', time());

		$msg = $mail_result['sent']
			? 'Thank you! Your bulk discount enquiry for +91 '.$normalized.' has been sent to our sales team.'
			: 'Thank you! Your bulk discount enquiry for +91 '.$normalized.' has been recorded. Our team will reach out shortly with applicable wholesale pricing.';

		return $this->_json_response(200, array(
			'ok'      => TRUE,
			'message' => $msg
		));
	}

	public function refund()
	{
		$data = array('meta' => $this->_build_meta('refund'));
		$this->load->view('header', $data);
		$this->load->view('refund', $data);
		$this->load->view('footer', $data);
	}

	public function privacy()
	{
		$data = array('meta' => $this->_build_meta('privacy'));
		$this->load->view('header', $data);
		$this->load->view('privacy', $data);
		$this->load->view('footer', $data);
	}

	public function terms()
	{
		$data = array('meta' => $this->_build_meta('terms'));
		$this->load->view('header', $data);
		$this->load->view('terms', $data);
		$this->load->view('footer', $data);
	}

	public function _validate_contact_phone($phone)
	{
		$digits = preg_replace('/\D+/', '', (string) $phone);
		if (strlen($digits) === 12 && strpos($digits, '91') === 0)
		{
			$digits = substr($digits, 2);
		}
		elseif (strlen($digits) === 11 && strpos($digits, '0') === 0)
		{
			$digits = substr($digits, 1);
		}

		if (preg_match('/^[6-9]\d{9}$/', $digits) || (strlen($digits) >= 10 && strlen($digits) <= 15))
		{
			return TRUE;
		}

		$this->form_validation->set_message('_validate_contact_phone', 'Please enter a valid 10-digit Indian mobile number or phone number.');
		return FALSE;
	}

	private function _normalize_indian_mobile($raw)
	{
		$digits = preg_replace('/\D+/', '', (string) $raw);
		if (strlen($digits) === 12 && strpos($digits, '91') === 0)
		{
			$digits = substr($digits, 2);
		}
		elseif (strlen($digits) === 13 && strpos($digits, '091') === 0)
		{
			$digits = substr($digits, 3);
		}
		elseif (strlen($digits) === 11 && strpos($digits, '0') === 0)
		{
			$digits = substr($digits, 1);
		}

		return preg_match('/^[6-9]\d{9}$/', $digits) ? $digits : FALSE;
	}

	private function _normalize_phone($raw)
	{
		$mobile = $this->_normalize_indian_mobile($raw);
		if ($mobile !== FALSE)
		{
			return '+91 '.$mobile;
		}
		return trim((string) $raw);
	}

	private function _send_smtp_notification($subject, $body, $reply_to_email = '', $reply_to_name = '')
	{
		$this->config->load('email', TRUE);
		$smtp_host = (string) $this->config->item('smtp_host', 'email');
		$smtp_user = (string) $this->config->item('smtp_user', 'email');
		$smtp_pass = (string) $this->config->item('smtp_pass', 'email');
		$recipient = getenv('CONTACT_RECIPIENT_EMAIL') ?: 'paperonindia@gmail.com';

		if ($smtp_host === '' || $smtp_user === '' || $smtp_pass === '')
		{
			log_message('error', 'SMTP notification skipped: SMTP_HOST, SMTP_USER, or SMTP_PASS is not configured.');
			return array('sent' => FALSE, 'reason' => 'smtp_not_configured');
		}

		$this->load->library('email');
		$this->email->clear(TRUE);
		$this->email->from($smtp_user, 'PaperOn Website');
		$this->email->to($recipient);
		if ($reply_to_email !== '')
		{
			$this->email->reply_to($reply_to_email, $reply_to_name);
		}
		$this->email->subject($subject);
		$this->email->message($body);

		set_error_handler(function ($errno, $errstr, $errfile, $errline) {
			log_message('error', 'SMTP PHP error ['.$errno.']: '.$errstr.' in '.$errfile.':'.$errline);
			return TRUE;
		});
		ob_start();
		$sent = FALSE;
		try
		{
			$sent = $this->email->send(FALSE);
		}
		finally
		{
			if (ob_get_level() > 0)
			{
				ob_end_clean();
			}
			restore_error_handler();
		}

		if ( ! $sent)
		{
			log_message('error', 'SMTP email delivery failed: '.$this->email->print_debugger(array('headers')));
			return array('sent' => FALSE, 'reason' => 'smtp_send_failed');
		}

		return array('sent' => TRUE, 'reason' => 'sent');
	}

	private function _append_protected_log($filename, array $record)
	{
		$path = APPPATH.'logs'.DIRECTORY_SEPARATOR.$filename;
		$is_new = ! file_exists($path);
		$prefix = $is_new ? "<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>\n" : '';
		$line = $prefix.json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n";
		return @file_put_contents($path, $line, FILE_APPEND | LOCK_EX) !== FALSE;
	}

	private function _json_response($status, array $payload)
	{
		$payload['csrf_name'] = $this->security->get_csrf_token_name();
		$payload['csrf_hash'] = $this->security->get_csrf_hash();

		return $this->output
			->set_status_header($status)
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode($payload));
	}

	private function _build_meta($page)
	{
		$og_image = base_url('assets/images/baner_photo_.webp');
		$pages = array(
			'home' => array(
				'title'       => 'PaperOn – Premium Thermal Paper Rolls & Barcode Labels',
				'description' => 'Shop 55 GSM and 72 GSM thermal paper rolls (57mm & 78mm), KOT rolls, barcode labels, and custom-printed billing supplies with pan-India delivery.',
				'canonical'   => base_url()
			),
			'about' => array(
				'title'       => 'About PaperOn – Thermal Paper Rolls & Label Supplier',
				'description' => 'Learn about PaperOn (Define Softwares Private Limited), our BPA-free 55/72 GSM thermal paper rolls, barcode labels, and pan-India wholesale supply.',
				'canonical'   => base_url('About')
			),
			'contact' => array(
				'title'       => 'Contact PaperOn – Bulk Thermal Roll & Label Enquiries',
				'description' => 'Contact PaperOn in Surat for wholesale thermal paper roll pricing, custom logo printing, sample specifications, and pan-India delivery quotes.',
				'canonical'   => base_url('Contact')
			),
			'privacy' => array(
				'title'       => 'Privacy Policy – PaperOn',
				'description' => 'Read the PaperOn Privacy Policy detailing how business contact, enquiry, and order information is protected by Define Softwares Private Limited.',
				'canonical'   => base_url('privacy')
			),
			'terms' => array(
				'title'       => 'Terms & Conditions – PaperOn',
				'description' => 'Review PaperOn Terms and Conditions covering thermal roll specifications, custom printing, wholesale orders, storage, and shipping.',
				'canonical'   => base_url('terms')
			),
			'refund' => array(
				'title'       => 'Refund & Cancellation Policy – PaperOn',
				'description' => 'Read PaperOn Refund & Cancellation Policy for order cancellations before dispatch, damaged-in-transit replacements, and refund timelines.',
				'canonical'   => base_url('refund')
			)
		);

		$meta = isset($pages[$page]) ? $pages[$page] : $pages['home'];
		$meta['og_title']       = $meta['title'];
		$meta['og_description'] = $meta['description'];
		$meta['og_image']       = $og_image;
		return $meta;
	}
}
