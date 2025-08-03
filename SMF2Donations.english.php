<?php

/**
 * SMF2Donations
 * A comprehensive donation management system for SMF 2.1.6+
 * 
 * @package SMF2Donations
 * @version 1.0.0
 * @author SMF2Donations Team
 * @copyright 2025
 * @license BSD 3-Clause
 *
 * Contains all text strings used in the donation system in English
 */

if (!defined('SMF'))
    die('Hacking attempt...');

//=======================================================
// Menu & Navigation
//=======================================================
$txt['smf2donations_menu'] = 'Donations';
$txt['smf2donations_menu_donate'] = 'Make Donation';
$txt['smf2donations_menu_history'] = 'View History';
$txt['smf2donations_menu_title'] = 'Donations';
$txt['smf2donations_make_donation'] = 'Make a Donation';
$txt['smf2donations_view_history'] = 'Donation History';
$txt['smf2donations_view_goals'] = 'Goals & Progress';
$txt['smf2donations_page_title'] = 'Community Donations';

//=======================================================
// Donation Form
//=======================================================
$txt['smf2donations_support_community'] = 'Support Our Community';
$txt['smf2donations_choose_amount'] = 'Choose Your Donation Amount';
$txt['smf2donations_recommended'] = 'Recommended';
$txt['smf2donations_custom_amount'] = 'Enter Custom Amount';
$txt['smf2donations_select_amount'] = 'Select Donation Amount:';
$txt['smf2donations_enter_amount'] = 'Enter amount (e.g., 25.00)';
$txt['smf2donations_amount_error'] = 'Please enter a valid amount greater than $0.50';
$txt['smf2donations_invalid_amount'] = 'Please enter a valid amount greater than $0.50';
$txt['smf2donations_select_currency'] = 'Select Your Currency';
$txt['smf2donations_privacy_setting'] = 'Privacy Setting';
$txt['smf2donations_show_username'] = 'Yes! - Show my username publicly';
$txt['smf2donations_show_name'] = 'Yes! - Show my username publicly';
$txt['smf2donations_anonymous'] = 'No - Keep my donation anonymous';
$txt['smf2donations_make_recurring'] = 'Make this a monthly recurring donation';
$txt['smf2donations_recurring'] = 'Make this a monthly recurring donation';
$txt['smf2donations_donate_button'] = 'Donate with PayPal';
$txt['smf2donations_donate_paypal'] = 'Donate with PayPal';
$txt['smf2donations_item_name'] = 'Community Support Donation';

//=======================================================
// Donation Success & Messaging
//=======================================================
$txt['smf2donations_success_title'] = 'Donation Successful!';
$txt['smf2donations_thank_you'] = 'Thank You for Your Donation!';
$txt['smf2donations_donation_received'] = 'Your donation has been received and is greatly appreciated.';
$txt['smf2donations_success_message'] = 'Your donation has been processed successfully. You should receive a confirmation email from PayPal shortly.';
$txt['smf2donations_cancelled_title'] = 'Donation Cancelled';
$txt['smf2donations_cancelled_message'] = 'Your donation was cancelled. No charges were made to your account.';
$txt['smf2donations_try_again'] = 'Try donating again';

//=======================================================
// Private Messages
//=======================================================
$txt['smf2donations_pm_subject'] = 'Thank you for your donation of %s %s!';
$txt['smf2donations_pm_body'] = 'Dear member,

Thank you so much for your generous donation of %s %s to support our community!

Your contribution helps us maintain and improve the forum for everyone. We truly appreciate your support.

Best regards,
The Forum Team';

//=======================================================
// Admin Dashboard
//=======================================================
$txt['smf2donations_admin_title'] = 'SMF2Donations';
$txt['smf2donations_dashboard'] = 'Dashboard';
$txt['smf2donations_admin_dashboard'] = 'SMF2Donations Dashboard';
$txt['smf2donations_total_raised'] = 'Total Raised';
$txt['smf2donations_total_donations'] = 'Total Donations';
$txt['smf2donations_this_month'] = 'This Month';
$txt['smf2donations_recent_activity'] = 'Recent Activity';

//=======================================================
// Admin Settings
//=======================================================
$txt['smf2donations_admin_settings'] = 'SMF2Donations Settings';
$txt['smf2donations_settings'] = 'Settings';
$txt['smf2donations_enable'] = 'Enable Donations';
$txt['smf2donations_enable_desc'] = 'Enable the donation system on your forum';
$txt['smf2donations_paypal_email'] = 'PayPal Business Email';
$txt['smf2donations_paypal_email_desc'] = 'The PayPal email address that will receive donations';
$txt['smf2donations_currencies'] = 'Supported Currencies';
$txt['smf2donations_currencies_desc'] = 'Comma-separated list of currency codes (USD,EUR,GBP,etc.)';
$txt['smf2donations_amounts'] = 'Preset Amounts';
$txt['smf2donations_amounts_desc'] = 'Comma-separated list of preset donation amounts';
$txt['smf2donations_default_amount'] = 'Default Amount';
$txt['smf2donations_default_currency'] = 'Default Currency';
$txt['smf2donations_base_currency'] = 'Base Currency';
$txt['smf2donations_base_currency_desc'] = 'Currency used for goal tracking and statistics';
$txt['smf2donations_donor_group'] = 'Donor Member Group';
$txt['smf2donations_donor_group_desc'] = 'Member group to assign verified donors to';
$txt['smf2donations_thank_you_pm'] = 'Send Thank You PM';
$txt['smf2donations_thank_you_pm_desc'] = 'Send a private message to donors after successful donation';
$txt['smf2donations_show_ticker'] = 'Show Donation Ticker';
$txt['smf2donations_show_ticker_desc'] = 'Display recent donations ticker';
$txt['smf2donations_show_progress'] = 'Show Progress Bar';
$txt['smf2donations_show_progress_desc'] = 'Display monthly goal progress bar';
$txt['smf2donations_logo_url'] = 'Logo URL';
$txt['smf2donations_logo_url_desc'] = 'URL to the image shown on PayPal pages';
$txt['smf2donations_enable_recurring'] = 'Enable Recurring Donations';
$txt['smf2donations_enable_recurring_desc'] = 'Allow users to set up monthly recurring donations';
$txt['smf2donations_save_settings'] = 'Save Settings';
$txt['smf2donations_settings_saved'] = 'Settings saved successfully!';

//=======================================================
// Goal Management
//=======================================================
$txt['smf2donations_goals'] = 'Goals Management';
$txt['smf2donations_admin_goals'] = 'Goals Management';
$txt['smf2donations_set_goal'] = 'Set Monthly Goal';
$txt['smf2donations_goal'] = 'Donation Goal';
$txt['smf2donations_goal_desc'] = 'Monthly donation goal amount';
$txt['smf2donations_goal_month'] = 'Month';
$txt['smf2donations_goal_amount'] = 'Goal Amount';
$txt['smf2donations_goal_currency'] = 'Currency';
$txt['smf2donations_goal_text'] = '%s %s raised of %s %s goal for %s';
$txt['smf2donations_current_goal'] = 'Current Goal';
$txt['smf2donations_goals_title'] = 'Donation Goals';
$txt['smf2donations_goals_history'] = 'Goals History';
$txt['smf2donations_goal_updated'] = 'Goal updated successfully!';

//=======================================================
// Donation History
//=======================================================
$txt['smf2donations_admin_history'] = 'Donation History';
$txt['smf2donations_history'] = 'Donation History';
$txt['smf2donations_history_title'] = 'Donation History';
$txt['smf2donations_your_donations'] = 'Your Donations';
$txt['smf2donations_recent_donations'] = 'Recent Donations';
$txt['smf2donations_top_donors'] = 'Top Donors';
$txt['smf2donations_anonymous_donor'] = 'Anonymous Donor';
$txt['smf2donations_total_donated'] = 'Total Donated';
$txt['smf2donations_last_donation'] = 'Last Donation';
$txt['smf2donations_amount'] = 'Amount';
$txt['smf2donations_currency'] = 'Currency';
$txt['smf2donations_date'] = 'Date';
$txt['smf2donations_status'] = 'Status';
$txt['smf2donations_public'] = 'Public';
$txt['smf2donations_raised'] = 'Raised';
$txt['smf2donations_progress'] = 'Progress';
$txt['smf2donations_transaction_id'] = 'Transaction ID';
$txt['smf2donations_payer_email'] = 'Payer Email';
$txt['smf2donations_member'] = 'Member';
$txt['smf2donations_payment_status'] = 'Payment Status';

//=======================================================
// Errors
//=======================================================
$txt['smf2donations_error_no_paypal'] = 'PayPal email address not configured';
$txt['smf2donations_error_disabled'] = 'Donations are currently disabled.';
$txt['smf2donations_error_invalid_amount'] = 'Invalid donation amount';
$txt['smf2donations_error_no_permission'] = 'You do not have permission to make donations.';
$txt['smf2donations_error_processing'] = 'Error processing donation';

//=======================================================
// Permissions
//=======================================================
$txt['permissiongroup_smf2donations'] = 'SMF2Donations';
$txt['permissionname_smf2donations_donate'] = 'Make donations';
$txt['permissionname_smf2donations_view'] = 'View donation information';
$txt['permissionname_smf2donations_admin'] = 'Administer donations';
$txt['permissionhelp_smf2donations_view'] = 'Allow members to view the donations area and see donation progress.';
$txt['permissionhelp_smf2donations_make'] = 'Allow members to make donations to the forum.';

?>
