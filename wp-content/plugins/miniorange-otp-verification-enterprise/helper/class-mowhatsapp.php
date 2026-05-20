<?php
/**Load administrator changes for MoWhatsApp
 *
 * @package miniorange-otp-verification/helper
 */

namespace OTP\Helper;

use OTP\Traits\Instance;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MocURLCall;
use OTP\Handler\MoActionHandlerHandler;
use OTP\Objects\TabDetails;
use OTP\Objects\Tabs;
use OTP\Objects\VerificationType;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * This class is for Whatsapp Verification and all its functions
 */
if ( ! class_exists( 'MoWhatsApp' ) ) {
	/**
	 * MoWhatsApp class
	 */
	class MoWhatsApp {

		use Instance;
		/**
		 * Action variable for whatsapp backup gateway.
		 *
		 * @var string
		 */
		public $sms_backup_option;
		/** Constructor */
		protected function __construct() {
			add_filter( 'mo_wa_send_otp_token', array( $this, 'mo_wa_send_otp_token' ), 99, 5 );
			add_filter( 'mo_wa_validate_otp_token', array( $this, 'mo_wa_validate_otp_token' ), 99, 2 );
			add_filter( 'mo_wa_premium_view', array( $this, 'mo_init_func' ), 1, 1 );
		}

		/**
		 * Returns the view for WhatsApp feature.
		 *
		 * @param string $view  for the view for WhatsApp settigns.
		 */
		public function mo_init_func( $view ) {
			/**
			 * Variable declaration.
			 *
			 * @var MoActionHandlerHandler $admin_handler */
			$admin_handler = MoActionHandlerHandler::instance();

			$nonce                       = $admin_handler->get_nonce_value();
			$registered                  = MoUtility::micr();
			$activated                   = MoUtility::mclv();
			$access_token                = get_mo_option( 'mo_whatsapp_access_token' );
			$phone_number_id             = get_mo_option( 'mo_whatsapp_phone_number_id' );
			$template_name               = get_mo_option( 'mo_whatsapp_template_name' );
			$template_lang               = get_mo_option( 'mo_whatsapp_template_language' );
			$whatsapp_enabled            = get_mo_option( 'mo_whatsapp_enable' ) ? 'checked' : '';
			$mo_whatsapp_type            = get_mo_option( 'mo_whatsapp_type' );
			$mo_email_id                 = get_mo_option( 'mo_whatsapp_email_id' );
			$mo_password                 = get_mo_option( 'mo_whatsapp_password' );
			$mo_whatsapp                 = 'mo_whatsapp';
			$whatsapp_type_bussiness     = 'bussiness_whatsapp';
			$wa_business_otp_enabled     = get_mo_option( 'mo_whatsapp_otp_enable' );
			$sms_otp_method              = false === $wa_business_otp_enabled || '1' === $wa_business_otp_enabled ? 'checked' : '';
			$sms_notification_method     = get_mo_option( 'mo_whatsapp_notification_enable' ) ? 'checked' : '';
			$whatsapp_business_hide      = $mo_whatsapp_type !== $whatsapp_type_bussiness ? 'hidden' : '';
			$whatsapp_miniorange_hide    = $mo_whatsapp_type !== $mo_whatsapp ? 'hidden' : '';
			$whatsapp_business_enabled   = $mo_whatsapp_type === $whatsapp_type_bussiness ? 'checked' : '';
			$whatsapp_miniorange_enabled = $mo_whatsapp_type === $mo_whatsapp ? 'checked' : '';
			$this->sms_backup_option     = get_mo_option( 'mo_sms_as_backup' ) ? 'checked' : '';
			$disabled                    = ( $registered && $activated ) ? '' : 'disabled';
			$tab_details                 = TabDetails::instance();
			$request_uri                 = remove_query_arg( array( 'addon', 'form', 'subpage' ), isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '' ); // phpcs:ignore -- false positive.
			$notification_url            = add_query_arg( array( 'page' => $tab_details->tab_details[ Tabs::NOTIFICATIONS ]->menu_slug ), $request_uri );
			$view                        = '
			<div id="whatsappTable" class="mo_registration_table_layout">
				<form name="whatsapp_form" method="post" action="" id="mo_whatsapp_settings">
					<input type="hidden" name="option" value="mo_otp_whatsapp_settings" />' . wp_nonce_field( $nonce ) . '
					<div class="mo-header">
						<p class="mo-heading flex-1">' . esc_html( mo_( 'WhatsApp Configuration Settings' ) ) . '</p>
						<input type="submit" name="save" ' . esc_attr( $disabled ) . '
									class="mo-button inverted" value="' . esc_attr( mo_( 'Save Settings' ) ) . '">
					</div>
					<div class="mo_otp_whatsapp">
						<input type="checkbox"
							' . esc_attr( $disabled ) . ' 
							id="whatsapp_default" 
							class="app_enable" 
							data-toggle="whatsapp_options" 
							name="mo_whatsapp_enable" 
							value="1"
							' . esc_attr( $whatsapp_enabled ) . ' />
						<strong>' . esc_html( mo_( 'Enable WhatsApp Messages:' ) ) . '</strong><br><br>
						<div class="mo_whatsapp_container mo_registration_help_desc">
							<b>' . esc_html( mo_( 'Choose between miniOrange account or your personal bussiness account' ) ) . '</b>
							<p>
								<input  type="radio" data-toggle="whatsapp_mo_options" id="mo_whatsapp" ' . esc_attr( $disabled ) . ' class="app_enable" name="mo_whatsapp_type" value="' . esc_attr( $mo_whatsapp ) . '" ' . esc_attr( $whatsapp_miniorange_enabled ) . ' />
									
										<strong>' . esc_html( mo_( 'Enable WhatsApp using miniOrange' ) ) . '</strong>
							</p>
							<div class="wp_miniorange_details mo_registration_help_desc_internal w-[75%] ' . esc_attr( $whatsapp_miniorange_hide ) . '" id="whatsapp_mo_options" >
								<div class="flex gap-mo-4 py-mo-4">
									<div class="mo-input-wrapper">
										<label class="mo-input-label">' . esc_html( mo_( 'miniOrange email Id' ) ) . '</label>
										<input class="mo-form-input w-full" placeholder="Enter the miniOrange email id" value="' . esc_attr( $mo_email_id ) . '" type="text" name="mo_whatsapp_email_id" id="mo_whatsapp_email_id" >
									</div>
									<div class="mo-input-wrapper">
										<label class="mo-input-label">' . esc_html( mo_( 'Password' ) ) . '</label>
										<input class="mo-form-input w-full" placeholder="Enter the password" value="' . esc_attr( $mo_password ) . '" type="password" name="mo_whatsapp_password" id="mo_whatsapp_password" >
									</div>
								</div>
							</div>
							<p>
								<input  type="radio" id="business_whatsapp" ' . esc_attr( $disabled ) . ' class="app_enable" 
										data-toggle="whatsapp_businesss_options" name="mo_whatsapp_type" value="' . esc_attr( $whatsapp_type_bussiness ) . '" ' . esc_attr( $whatsapp_business_enabled ) . ' />
									
										<strong>' . esc_html( mo_( 'Use Personal WhatsApp Bussiness Account' ) ) . '</strong>
							</p>
								
							<div class="wp_business_details mo_registration_help_desc_internal flex flex-col gap-mo-4 w-[75%] ' . esc_attr( $whatsapp_business_hide ) . '" id="whatsapp_businesss_options">
								<div class="flex gap-mo-4 py-mo-4">
									<div class="mo-input-wrapper">
										<label class="mo-input-label">' . esc_html( mo_( 'Phone Number Id' ) ) . '</label>
										<input class="mo-form-input w-full" placeholder="Enter the Phone Number Id" value="' . esc_attr( $phone_number_id ) . '" type="text" name="mo_whatsapp_phone_number_id" id="mo_whatsapp_phone_number_id" >
									</div>
									<div class="mo-input-wrapper">
										<label class="mo-input-label">' . esc_html( mo_( 'Template Language Code' ) ) . '</label>
										<input class="mo-form-input w-full" placeholder="Enter the Template Name" value="' . esc_attr( $template_lang ) . '" type="text" name="mo_whatsapp_template_language" id="mo_whatsapp_template_language" >
									</div>
								</div>
								<div class="mo-input-wrapper">
									<label class="mo-input-label">' . esc_html( mo_( 'Enter Access Token' ) ) . '</label>
									<textarea name="mo_whatsapp_access_token" rows="3" class="mo-textarea" id="mo_whatsapp_access_token" >' . esc_html( $access_token ) . '</textarea>
								</div>
								<div class="flex gap-mo-6 py-mo-2 w-full">
									<div>
										<input type="checkbox"
										' . esc_attr( $disabled ) . ' 
										id="mo_whatsapp_otp_enable" 
										class="app_enable" 
										data-toggle="whatsapp_options" 
										name="mo_whatsapp_otp_enable" 
										value="1"
										' . esc_attr( $sms_otp_method ) . ' />
											<strong>' . esc_html( mo_( 'Enable WhatsApp OTP Verification' ) ) . '</strong><br>
										<div class="mo_registration_help_desc" >
											<div class="mo-input-wrapper">
												<label class="mo-input-label">' . esc_html( mo_( 'OTP Template Name' ) ) . '</label>
												<input class="mo-form-input" placeholder="' . esc_attr( mo_( 'Enter the OTP Template Name' ) ) . '" value="' . esc_attr( $template_name ) . '" type="text" name="mo_whatsapp_template_name" id="mo_whatsapp_template_name" >
											</div>
										</div>
									</div>
									<div class="flex">
										<div>
											<input type="checkbox"
											' . esc_attr( $disabled ) . ' 
											id="mo_whatsapp_notification_enable" 
											class="app_enable" 
											data-toggle="whatsapp_options" 
											name="mo_whatsapp_notification_enable" 
											value="1"
											' . esc_attr( $sms_notification_method ) . ' />
												<strong>' . esc_html( mo_( 'Enable WhatsApp Notifications' ) ) . '</strong>
										</div>
										<i><a class="mx-mo-1 text-xs" href="' . esc_attr( $notification_url ) . '" target="_blank">' . esc_html( mo_( '[Click here to configure notification\'s templates]' ) ) . '</a></i>     	
									</div>
								</div>
							</div>
							<div>
								<input type="checkbox"
								' . esc_attr( $disabled ) . ' 
								id="mo_sms_as_backup" 
								class="app_enable" 
								data-toggle="whatsapp_options" 
								name="mo_sms_as_backup" 
								value="1"
								' . esc_attr( $this->sms_backup_option ) . ' />
									<strong>' . esc_html( mo_( 'Enable OTP over SMS as backup option.' ) ) . '</strong><br>
							</div>
						</div>
					</div>
				</form>
			</div>';
			return $view;
		}

		/**
		 * Calls the server to send an OTP to the user's phone or email
		 *
		 * @param string $auth_type  OTP Type - EMAIL or SMS.
		 * @param string $otp        OTP generated.
		 * @param string $email     Email Address of the user.
		 * @param string $phone     Phone Number of the user.
		 * @param string $data user data.
		 * @return array
		 */
		public function mo_wa_send_otp_token( $auth_type, $otp, $email, $phone, $data ) {
			$content = $this->mo_send_whatsapp_token( $auth_type, $otp, $email, $phone, $data );
			return $content;
		}
		/**
		 * Calls the server to send an OTP to the user's phone or email
		 *
		 * @param string $auth_type  OTP Type - EMAIL or SMS.
		 * @param string $otp        OTP generated.
		 * @param string $email     the data of the user.
		 * @param string $phone     Phone Number of the user.
		 * @param string $data     the data of the user.
		 * @return mixed
		 */
		public function mo_send_whatsapp_token( $auth_type, $otp, $email, $phone, $data ) {
			$transaction_id = null;
			if ( is_null( $otp ) ) {
				$mo_otp_length = get_mo_option( 'otp_length' ) ? get_mo_option( 'otp_length' ) : 5;
				$otp           = wp_rand( pow( 10, $mo_otp_length - 1 ), pow( 10, $mo_otp_length ) - 1 );
				$otp           = apply_filters( 'mo_alphanumeric_otp_filter', $otp );

				$customer_key   = get_mo_option( 'admin_customer_key' );
				$string_to_hash = $customer_key . $otp;
				$transaction_id = hash( 'sha512', $string_to_hash );
			}

			$access_token     = get_mo_option( 'mo_whatsapp_access_token' );
			$phone_number_id  = get_mo_option( 'mo_whatsapp_phone_number_id' );
			$mo_whatsapp_type = get_mo_option( 'mo_whatsapp_type' );
			$parameter        = array(
				array(
					'type'       => 'body',
					'parameters' => array(
						array(
							'type' => 'text',
							'text' => $otp,
						),
					),
				),
				array(
					'type'       => 'button',
					'sub_type'   => 'url',
					'index'      => '0',
					'parameters' => array(
						array(
							'type' => 'text',
							'text' => $otp,
						),
					),
				),
			);
			if ( 'WHATSAPP_NOTIFICATION' === $auth_type ) {
				$message         = $data['template_name'];
				$parameter_array = array();
				$sms_tags        = explode( ';', $data['sms_tags'] );
				foreach ( $sms_tags as $keys => $values ) {
					$parameter_array[] = array(
						'type' => 'text',
						'text' => empty( $values ) ? '-' : $values,
					);
				}
				$parameter = array(
					array(
						'type'       => 'body',
						'parameters' => wp_json_encode( $parameter_array ),
					),
				);
			} else {
				$message = get_mo_option( 'mo_whatsapp_template_name' );
			}
			if ( 'mo_whatsapp' === $mo_whatsapp_type ) {
				$response = $this->mo_send_otp_token( $phone, $otp );
				$response = json_decode( $response, true );
				if ( $response && isset( $response['status'] ) && 'ERROR' === $response['status'] ) {
					return false;
				}
			} else {
				$response = $this->mo_send_whatsapp_notif_meta( $message, $phone, $access_token, $phone_number_id, $parameter );
				$response = isset( json_decode( $response )->error ) ? json_decode( $response )->error : null;
				if ( ! is_null( $response ) ) {
					return false;
				}
			}
			if ( empty( $transaction_id ) ) {
				return true;
			}
			$content = $this->mo_check_txn_id( $transaction_id );
			return $content;

		}

		/**
		 * Checks if the transaction ID is stored.
		 *
		 * @param string $transaction_id  Transaction ID.
		 * @return string | void
		 */
		private function mo_check_txn_id( $transaction_id ) {
			MoPHPSessions::add_session_var( 'mo_otptoken', true );
			MoPHPSessions::add_session_var( 'sent_on', time() );
			return json_encode(
				array(
					'status'     => 'SUCCESS',
					'txId'       => $transaction_id,
					'moAuthType' => VerificationType::WHATSAPP,
				)
			);
		}

		/**
		 * Calls the server to send SMS to the user's phone or email
		 *
		 * @param string $message  SMS text.
		 * @param string $phone     Phone Number of the user.
		 * @param string $access_token   whatsapp access token.
		 * @param string $phone_number_id whatsapp phone number id.
		 * @param array  $parameter whatsapp message template parameters.
		 * @return string
		 */
		public function mo_send_whatsapp_notif_meta( $message, $phone, $access_token, $phone_number_id, $parameter = null ) {

			$url      = moConstants::WP_HOST . $phone_number_id . '/messages';
			$language = get_mo_option( 'mo_whatsapp_template_language' );

			$fields = array(
				'messaging_product' => 'whatsapp',
				'recipient_type'    => 'individual',
				'to'                => $phone,
				'type'              => 'template',
				'template'          => array(
					'name'       => $message,
					'language'   => array( 'code' => $language ),
					'components' => $parameter,
				),
			);

			$bearer_token = $access_token;
			$headers      = array(
				'Accept'        => ' application/json',
				'Authorization' => 'Bearer ' . $bearer_token,
				'Content-Type'  => 'application/json',
			);
			$json         = wp_json_encode( $fields );
			$response     = MocURLCall::call_api( $url, $json, $headers );
			return $response;
		}

		/**
		 * Calls the server to send SMS to the user's phone or email
		 *
		 * @param string $phone     Phone Number of the user.
		 * @param string $otp     otp sent to the user.
		 * @return string
		 */
		public function mo_send_otp_token( $phone, $otp ) {
			$url                = MoConstants::HOSTNAME . '/moas/api/plugin/whatsapp/bsp/send';
			$customer_key       = get_mo_option( 'admin_customer_key' );
			$mo_email_id        = get_mo_option( 'admin_email' ) ? get_mo_option( 'admin_email' ) : '';
			$mo_password        = get_mo_option( 'mo_whatsapp_password' ) ? get_mo_option( 'mo_whatsapp_password' ) : '';
			$country_code       = MoUtility::get_country_code( $phone );
			$phone_without_code = substr( $phone, strlen( $country_code ) );
			/*only to send otp via whatsapp on miniOrange and/or custom gateway*/
			$fields   = array(
				'templateId'        => 'mo_wp_otp',
				'phoneNumber'       => $phone_without_code,
				'template'          => array(
					'languageCode' => 'en',
				),
				'messaging_product' => 'whatsapp',
				'customerEmail'     => $mo_email_id,
				'checkCustomer'     => true,
				'isDefault'         => true,
				'customerId'        => $customer_key,
				'customerPassword'  => $mo_password,
				'otpCode'           => $otp,
				'templateType'      => 'Template',
				'type'              => 'Template',
				'recipient_type'    => 'individual',
				'countryCode'       => $country_code,
			);
			$json     = wp_json_encode( $fields );
			$response = MocURLCall::call_api( $url, $json );
			MoUtility::mo_update_whatsapp_transations( $response );
			return $response;
		}

		/**
		 * Calls the server to validate the OTP
		 *
		 * @param string $transaction_id      Transaction ID from session.
		 * @param string $otp_token OTP Token to validate.
		 * @return string
		 */
		public function mo_wa_validate_otp_token( $transaction_id, $otp_token ) {

			$customer_key = get_mo_option( 'admin_customer_key' );
			if ( MoPHPSessions::get_session_var( 'mo_otptoken' ) ) {
				$pass = $this->mo_check_time_stamp( MoPHPSessions::get_session_var( 'sent_on' ), time() );
				$pass = $this->mo_check_transaction_id( $customer_key, $otp_token, $transaction_id, $pass );
				if ( $pass ) {
					$content = array( 'status' => MoConstants::SUCCESS );
					MoPHPSessions::unset_session( 'mo_otptoken' );
				} else {
					$content = array( 'status' => MoConstants::FAILURE );
				}
			} else {
				$content = array( 'status' => MoConstants::FAILURE );
			}
			return wp_json_encode( $content );
		}

		/**
		 * This function checks the time otp was sent to and the time
		 * user is validating the otp. The time difference shouldn't be
		 * more that 60 seconds.
		 *
		 * @param string $sent_time      the time otp was sent to.
		 * @param string $validated_time the time otp was validated.
		 *
		 * @return bool
		 */
		private function mo_check_time_stamp( $sent_time, $validated_time ) {
			$mo_otp_validity = get_mo_option( 'otp_validity' ) ? get_mo_option( 'otp_validity' ) : 5;
			$diff            = round( abs( $validated_time - $sent_time ) / 60, 2 );
			return $diff > $mo_otp_validity ? false : true;
		}

		/**
		 * This function checks and compares the transaction set in session
		 * and one generated during validation. Both need to match for the
		 * otp to be validated.
		 *
		 * @param string $customer_key    the customer key of the user.
		 * @param string $otp_token       otp token entered by the user.
		 * @param string $transaction_id  the transaction id in session.
		 * @param string $pass           the boolean value passed after the time check.
		 *
		 * @return bool
		 */
		private function mo_check_transaction_id( $customer_key, $otp_token, $transaction_id, $pass ) {
			if ( ! $pass ) {
				return false;
			}
			$string_to_hash = $customer_key . $otp_token;
			$txt_id         = hash( 'sha512', $string_to_hash );
			return $txt_id === $transaction_id;
		}
	}
}
