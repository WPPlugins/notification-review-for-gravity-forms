<?php
/**
 * Plugin Name:       Notification Review for Gravity Forms
 * Plugin URI:        https://www.lunr.pro/plugins/notification-review
 * Description:       Adds a "Notification Review" submenu item under Forms to display a table of all Gravity Forms notifications with Send To, From Name, From Email, Reply To, BCC, and Subject, with filtering by form status, form title, and search by email or subject.
 * Version:           1.4.1
 * Author:            LunrPro
 * Author URI:        https://www.lunr.pro
 * License:           GPL-2.0+
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       notification-review-for-gravity-forms
 * Requires at least: 6.0
 * Requires PHP:      7.4
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly
}

if (!class_exists('GFAPI')) {
	return; // Gravity Forms not active
}

// Add submenu with high priority to appear at the bottom
add_action('admin_menu', 'notification_review_add_submenu', 999);

// Enqueue stylesheet and script for the Notification Review page
add_action('admin_enqueue_scripts', 'notification_review_enqueue_assets');

function notification_review_add_submenu() {
	$hook = add_submenu_page(
		'gf_edit_forms', // Parent slug
		'Notification Review',
		'Notification Review',
		'manage_options', // Capability
		'notification_review',
		'notification_review_page_callback'
	);

	// Instantiate the table early to enable Screen Options (column toggles)
	add_action( 'load-' . $hook, function() {
		new notification_Review_Table();
	} );
}

function notification_review_enqueue_assets($hook) {
	$screen = get_current_screen();
	if ($screen && $screen->id === 'forms_page_notification_review') {
		wp_enqueue_style(
			'notification-review-styles',
			plugin_dir_url(__FILE__) . 'css/notification-review.css',
			[],
			'1.0'
		);
		wp_enqueue_script(
			'notification-review-script',
			plugin_dir_url(__FILE__) . 'js/notification-review.js',
			['jquery'],
			'1.0',
			true
		);
	}
}

function notification_review_page_callback() {
	if (!current_user_can('manage_options')) {
		wp_die('Sorry, you are not allowed to access this page.');
	}

	// Set default page value
	$page_value = 'notification_review';

	// Check nonce before accessing $_REQUEST['page']
	if ( isset( $_REQUEST['notification_review_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['notification_review_nonce'] ) ), 'notification_review_action' ) && isset( $_REQUEST['page'] ) ) {
		$page_value = sanitize_text_field( wp_unslash( $_REQUEST['page'] ) );
	}
	?>
	
	<div class="wrap">
		<h1>Notification Review</h1>
		<form method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>" id="notification-review-form">
			<input type="hidden" name="page" value="<?php echo esc_attr( $page_value ); ?>" />
			<?php wp_nonce_field('notification_review_action', 'notification_review_nonce'); ?>
			<?php
			$table = new notification_Review_Table();
			$table->prepare_items();
			$table->display();
			?>
		</form>
	</div>
	<?php
}

if (!class_exists('WP_List_Table')) {
	require_once(ABSPATH . 'wp-admin/includes/class-wp-list-table.php');
}

class notification_Review_Table extends WP_List_Table {
	private $data = [];

	public function __construct() {
		parent::__construct([
			'singular' => 'notification',
			'plural' => 'notifications',
			'ajax' => false
		]);
		
		$this->compute_data();
	}

	private function compute_data() {
		$forms = GFAPI::get_forms(null, false); // Include inactive forms
		$status = 'active';
		$selected_form_id = 'all';
		$notif_status = 'all';

		if ( isset( $_REQUEST['notification_review_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['notification_review_nonce'] ) ), 'notification_review_action' ) ) {
			$status = isset( $_REQUEST['status'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['status'] ) ) : 'active';
			$selected_form_id = isset( $_REQUEST['form_id'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['form_id'] ) ) : 'all';
			$notif_status = isset( $_REQUEST['notif_status'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['notif_status'] ) ) : 'all';
		}

		// Validate status
		if ( ! in_array( $status, [ 'all', 'active', 'inactive' ], true ) ) {
			$status = 'active';
		}

		// Validate selected_form_id (either 'all' or numeric)
		if ( $selected_form_id !== 'all' && ! is_numeric( $selected_form_id ) ) {
			$selected_form_id = 'all';
		}

		// Validate notif_status
		if ( ! in_array( $notif_status, [ 'all', 'active', 'inactive' ], true ) ) {
			$notif_status = 'all';
		}

		$data = [];

		foreach ($forms as $form) {
			$form_status = isset($form['is_active']) && (string) $form['is_active'] === '1' ? 'active' : 'inactive';

			if ($status !== 'all' && $form_status !== $status) {
				continue;
			}

			if ($selected_form_id !== 'all' && $form['id'] != $selected_form_id) {
				continue;
			}

			$notifications = isset($form['notifications']) ? $form['notifications'] : [];

			foreach ($notifications as $notif_id => $notif) {
				$notif_active = isset($notif['isActive']) ? (bool) $notif['isActive'] : true;

				if ($notif_status !== 'all' && ($notif_active ? 'active' : 'inactive') !== $notif_status) {
					continue;
				}

				$row = [
					'form_id' => $form['id'],
					'form_title' => $form['title'],
					'notification_id' => $notif_id,
					'notification_name' => isset($notif['name']) && $notif['name'] ? $notif['name'] : 'Unnamed',
					'to_type' => isset($notif['toType']) ? $notif['toType'] : 'email',
					'send_to' => $this->get_recipient_display($this->get_recipients($notif, $form['id'])),
					'from_name' => isset($notif['fromName']) ? trim($notif['fromName']) : '',
					'from_email' => isset($notif['from']) ? trim($notif['from']) : '',
					'reply_to' => isset($notif['replyTo']) ? trim($notif['replyTo']) : '',
					'bcc' => isset($notif['bcc']) ? trim($notif['bcc']) : '',
					'subject' => isset($notif['subject']) ? trim($notif['subject']) : '',
				];

				$data[] = $row;
			}
		}

		$this->data = $data;
	}

	private function get_recipients($notification, $form_id) {
		$recipients = [];

		$to_type = isset($notification['toType']) ? $notification['toType'] : 'email';
		$to = isset($notification['to']) ? trim($notification['to']) : '';

		if ($to_type === 'email' || $to_type === 'hidden') {
			if ($to) {
				$recipients[] = $this->get_recipient_display($to);
			}
		} elseif ($to_type === 'field') {
			$field_label = 'Unknown';
			if ($to && $form_id) {
				$form = GFAPI::get_form($form_id);
				foreach ($form['fields'] as $field) {
					if ($field->id == $to) {
						$field_label = !empty($field->label) ? $field->label : 'Unknown';
						break;
					}
				}
			}
			$recipients[] = 'From field ' . $this->get_recipient_display($to) . ' (' . esc_html($field_label) . ')';
		} elseif ($to_type === 'routing') {
			$routing = isset($notification['routing']) ? $notification['routing'] : [];
			foreach ($routing as $rule) {
				$email = isset($rule['email']) ? trim($rule['email']) : '';
				$field_id = isset($rule['fieldId']) ? $rule['fieldId'] : '';
				$operator = isset($rule['operator']) ? $rule['operator'] : '';
				$value = isset($rule['value']) ? $rule['value'] : '';
				if ($email) {
					$display = $this->get_recipient_display($email);
					if ($field_id) {
						$display .= ' (based on field ' . $field_id;
						if ($operator && $value) {
							$display .= ' ' . $operator . ' "' . esc_html($value) . '"';
						}
						$display .= ')';
					}
					$recipients[] = $display;
				}
			}
		}

		$cc = isset($notification['cc']) ? trim($notification['cc']) : '';
		if ($cc) {
			$recipients[] = $this->get_recipient_display($cc);
		}

		$bcc = isset($notification['bcc']) ? trim($notification['bcc']) : '';
		if ($bcc) {
			$recipients[] = $this->get_recipient_display($bcc);
		}

		return implode(', ', $recipients);
	}

	private function get_recipient_display($value) {
		return esc_html($value);
	}

	public function get_columns() {
		return [
			'form_id' => 'Form ID',
			'form_title' => 'Form Title',
			'notification_name' => 'Notification Name',
			'send_to' => 'Send To',
			'from_name' => 'From Name',
			'from_email' => 'From Email',
			'reply_to' => 'Reply To',
			'bcc' => 'BCC',
			'subject' => 'Subject',
			'edit' => 'Edit Notification',
		];
	}

	public function get_sortable_columns() {
		return [
			'form_id' => ['form_id', false],
			'form_title' => ['form_title', false],
			'notification_name' => ['notification_name', false],
		];
	}

	protected function column_default($item, $column_name) {
		switch ($column_name) {
			case 'form_title':
				$edit_link = admin_url('admin.php?page=gf_edit_forms&id=' . $item['form_id']);
				return '<a href="' . esc_url($edit_link) . '">' . esc_html($item['form_title']) . '</a>';
			case 'notification_name':
				$edit_link = admin_url('admin.php?page=gf_edit_forms&view=settings&subview=notification&id=' . $item['form_id'] . '&nid=' . $item['notification_id']);
				return '<a href="' . esc_url($edit_link) . '">' . esc_html($item['notification_name']) . '</a>';
			case 'edit':
				$edit_link = admin_url('admin.php?page=gf_edit_forms&view=settings&subview=notification&id=' . $item['form_id'] . '&nid=' . $item['notification_id']);
				return '<a href="' . esc_url($edit_link) . '">Edit</a>';
			default:
				return esc_html($item[$column_name]);
		}
	}

	public function prepare_items() {
		$columns = $this->get_columns();
		$hidden = [];
		$sortable = $this->get_sortable_columns();
		$this->_column_headers = [$columns, $hidden, $sortable];

		$data = $this->data;

		$search = '';
		$orderby = 'form_id';
		$order = 'asc';

		if ( isset( $_REQUEST['notification_review_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['notification_review_nonce'] ) ), 'notification_review_action' ) ) {
			$search = isset( $_REQUEST['s'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['s'] ) ) : '';
		}

		// Sort parameters only change the display order (no data is changed), and the column
		// header links don't carry the form nonce, so they are read without it. Both values
		// are validated against allow-lists below.
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if ( isset( $_REQUEST['orderby'] ) ) {
			$orderby = sanitize_key( wp_unslash( $_REQUEST['orderby'] ) );
		}
		if ( isset( $_REQUEST['order'] ) ) {
			$order = strtolower( sanitize_text_field( wp_unslash( $_REQUEST['order'] ) ) );
		}
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		// Validate orderby against sortable columns
		$sortable_columns = $this->get_sortable_columns();
		if ( ! array_key_exists( $orderby, $sortable_columns ) ) {
			$orderby = 'form_id';
		}

		// Validate order
		if ( ! in_array( $order, [ 'asc', 'desc' ], true ) ) {
			$order = 'asc';
		}

		if ($search) {
			$data = array_filter($data, function ($row) use ($search) {
				foreach (['send_to', 'from_name', 'from_email', 'reply_to', 'bcc', 'subject'] as $key) {
					if (stripos($row[$key], $search) !== false) {
						return true;
					}
				}
				return false;
			});
		}

		if (in_array($orderby, ['form_title', 'form_id', 'notification_name'])) {
			usort($data, function($a, $b) use ($orderby, $order) {
				// Form IDs sort numerically (so 9 comes before 10); text columns sort case-insensitively.
				$cmp = ( 'form_id' === $orderby )
					? ( (int) $a['form_id'] <=> (int) $b['form_id'] )
					: strcasecmp( (string) $a[ $orderby ], (string) $b[ $orderby ] );
				return ($order === 'asc') ? $cmp : -$cmp;
			});
		}

		$this->items = $data;
	}

	public function display() {
		?>
		<div class="tablenav top">
			<div class="alignleft actions">
				<!-- Search Box -->
				<?php $this->search_box('Search by email or subject', 'search_id'); ?>
				
				<!-- Form Selector -->
				<?php $this->form_title_filter(); ?>
				
				<!-- Form Status Filter -->
				<?php $this->status_filter(); ?>
				
				<!-- Notification Status Filter -->
				<?php $this->notif_status_filter(); ?>
				
				<!-- Reset Filters -->
				<p class="notification-filter">
					<button type="button" id="reset-filters" class="button">Reset Filters</button>
				</p>
			</div>
			<?php $this->tablenav('top'); ?>
		</div>
		<?php
		parent::display();
	}

	public function status_filter() {
		$status = isset( $_REQUEST['notification_review_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['notification_review_nonce'] ) ), 'notification_review_action' ) && isset( $_REQUEST['status'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['status'] ) ) : 'active';
		?>
		<p class="notification-filter">
			<select name="status" id="status-filter">
				<option value="all" <?php selected($status, 'all'); ?>>All Forms</option>
				<option value="active" <?php selected($status, 'active'); ?>>Active Forms</option>
				<option value="inactive" <?php selected($status, 'inactive'); ?>>Inactive Forms</option>
			</select>
			<?php submit_button('Filter by Status', '', '', false, ['id' => 'status-submit']); ?>
		</p>
		<?php
	}

	public function notif_status_filter() {
		$notif_status = isset( $_REQUEST['notification_review_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['notification_review_nonce'] ) ), 'notification_review_action' ) && isset( $_REQUEST['notif_status'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['notif_status'] ) ) : 'all';
		?>
		<p class="notification-filter">
			<select name="notif_status" id="notif-status-filter">
				<option value="all" <?php selected($notif_status, 'all'); ?>>All Notifications</option>
				<option value="active" <?php selected($notif_status, 'active'); ?>>Active Notifications</option>
				<option value="inactive" <?php selected($notif_status, 'inactive'); ?>>Inactive Notifications</option>
			</select>
			<?php submit_button('Filter by Notification Status', '', '', false, ['id' => 'notif-status-submit']); ?>
		</p>
		<?php
	}

	public function form_title_filter() {
		$status = isset( $_REQUEST['notification_review_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['notification_review_nonce'] ) ), 'notification_review_action' ) && isset( $_REQUEST['status'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['status'] ) ) : 'active';
		$selected_form_id = isset( $_REQUEST['notification_review_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['notification_review_nonce'] ) ), 'notification_review_action' ) && isset( $_REQUEST['form_id'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['form_id'] ) ) : 'all';
		$forms = GFAPI::get_forms(null, false); // Include inactive forms
		$filtered_forms = [];
		foreach ($forms as $form) {
			$form_status = isset($form['is_active']) && (string) $form['is_active'] === '1' ? 'active' : 'inactive';
			if ($status !== 'all' && $form_status !== $status) {
				continue;
			}
			$filtered_forms[] = $form;
		}
		// Sort forms alphabetically by title
		usort($filtered_forms, function($a, $b) {
			return strcmp($a['title'], $b['title']);
		});
		?>
		<p class="notification-filter">
			<select name="form_id" id="form-title-filter">
				<option value="all" <?php selected($selected_form_id, 'all'); ?>>All Forms</option>
				<?php foreach ($filtered_forms as $form) : ?>
					<option value="<?php echo esc_attr($form['id']); ?>" <?php selected($selected_form_id, $form['id']); ?>>
						<?php echo esc_html($form['title']); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<?php submit_button('Filter by Form', '', '', false, ['id' => 'form-title-submit']); ?>
		</p>
		<?php
	}

	public function search_box($text, $input_id) {
		$input_id = $input_id . '-search-input';
		?>
		<p class="notification-filter">
			<label class="screen-reader-text" for="<?php echo esc_attr($input_id); ?>"><?php echo esc_html( $text ); ?>:</label>
			<input type="search" id="<?php echo esc_attr($input_id); ?>" name="s" value="<?php _admin_search_query(); ?>" />
			<?php submit_button($text, '', '', false, ['id' => 'search-submit']); ?>
		</p>
		<?php
	}
}