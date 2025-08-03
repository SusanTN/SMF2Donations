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
 * Main Script
 */
 
if (!defined('SMF'))
    die('No direct access...');

// Plugin Information
$mod_info = array(
    'name' => 'SMF2Donations',
    'version' => '1.0.0',
    'author' => 'SMF2Donations Team',
    'description' => 'Complete donation management system with PayPal integration',
    'hooks' => array(
        'integrate_actions' => '$sourcedir/SMF2Donations.php|SMF2Donations::addActions',
        'integrate_admin_areas' => '$sourcedir/SMF2Donations.php|SMF2Donations::adminAreas',
        'integrate_load_permissions' => '$sourcedir/SMF2Donations.php|SMF2Donations::loadPermissions',
        'integrate_menu_buttons' => '$sourcedir/SMF2Donations.php|SMF2Donations::menuButtons',
        'integrate_load_theme' => '$sourcedir/SMF2Donations.php|SMF2Donations::loadTheme',
    ),
);

/**
 * Main SMF2Donations Class
 */
class SMF2Donations
{
    public static $version = '1.0.0';
    
    /**
     * Add custom actions to SMF
     */
    public static function addActions(&$actionArray)
    {
        $actionArray['donations'] = array('SMF2Donations.php', 'SMF2Donations::donationAction');
        $actionArray['ipndopro'] = array('SMF2Donations.php', 'SMF2Donations::ipnHandler');
    }
    
    /**
     * Add admin areas
     */
    public static function adminAreas(&$admin_areas)
    {
        global $txt;
        
        loadLanguage('SMF2Donations');
        
        $admin_areas['donations'] = array(
            'title' => $txt['smf2donations_admin_title'],
            'permission' => array('admin_forum'),
            'areas' => array(
                'donations_dashboard' => array(
                    'label' => $txt['smf2donations_dashboard'],
                    'file' => 'SMF2Donations.php',
                    'function' => 'SMF2Donations::adminDashboard',
                    'icon' => 'packages.png',
                ),
                'donations_settings' => array(
                    'label' => $txt['smf2donations_settings'],
                    'file' => 'SMF2Donations.php',
                    'function' => 'SMF2Donations::adminSettings',
                ),
                'donations_goals' => array(
                    'label' => $txt['smf2donations_goals'],
                    'file' => 'SMF2Donations.php',
                    'function' => 'SMF2Donations::adminGoals',
                ),
                'donations_history' => array(
                    'label' => $txt['smf2donations_history'],
                    'file' => 'SMF2Donations.php',
                    'function' => 'SMF2Donations::adminHistory',
                ),
                'smf2donations_import' => array(
                    'label' => $txt['smf2donations_admin_import'],
                    'function' => 'smf2donations_admin_import',
                    'icon' => 'package_ops.png',
                     'subsections' => array(),
                ),				
            ),
        );
    }
    
    /**
     * Load permissions
     */
    public static function loadPermissions(&$permissionGroups, &$permissionList)
    {
        global $txt;
        
        loadLanguage('SMF2Donations');
        
        $permissionGroups['membergroup']['simple'] = array('smf2donations_view', 'smf2donations_donate');
        $permissionGroups['membergroup']['classic'] = array('smf2donations_view', 'smf2donations_donate');
        
        $permissionList['membergroup']['smf2donations_view'] = array(false, 'general', 'view_basic_info');
        $permissionList['membergroup']['smf2donations_donate'] = array(false, 'general', 'view_basic_info');
    }
    
    /**
     * Add menu buttons
     */
    public static function menuButtons(&$buttons)
    {
        global $txt, $context, $modSettings;
        
        if (empty($modSettings['smf2donations_enable']))
            return;
            
        loadLanguage('SMF2Donations');
        
        $buttons['donations'] = array(
            'title' => $txt['smf2donations_menu_title'],
            'href' => $GLOBALS['scripturl'] . '?action=donations',
            'icon' => 'donate.png',
            'show' => allowedTo('smf2donations_view'),
            'sub_buttons' => array(
                'donate' => array(
                    'title' => $txt['smf2donations_make_donation'],
                    'href' => $GLOBALS['scripturl'] . '?action=donations;sa=donate',
                    'show' => allowedTo('smf2donations_donate'),
                ),
                'history' => array(
                    'title' => $txt['smf2donations_view_history'],
                    'href' => $GLOBALS['scripturl'] . '?action=donations;sa=history',
                    'show' => true,
                ),
                'goals' => array(
                    'title' => $txt['smf2donations_view_goals'],
                    'href' => $GLOBALS['scripturl'] . '?action=donations;sa=goals',
                    'show' => true,
                ),
            ),
        );
    }
    
    /**
     * Load theme additions
     */
    public static function loadTheme()
    {
        global $context, $modSettings;
        
        if (!empty($modSettings['smf2donations_show_ticker']))
            $context['smf2donations_ticker'] = self::getDonationTicker();
            
        if (!empty($modSettings['smf2donations_show_progress']))
            $context['smf2donations_progress'] = self::getGoalProgress();
    }
    
    /**
     * Main donation action handler
     */
    public static function donationAction()
    {
        global $context, $txt;
        
        loadLanguage('SMF2Donations');
        loadTemplate('SMF2Donations');
        
        $subactions = array(
            'donate' => 'donateForm',
            'history' => 'donationHistory',
            'goals' => 'donationGoals',
            'success' => 'donationSuccess',
            'cancel' => 'donationCancel',
        );
        
        $sa = isset($_GET['sa']) && isset($subactions[$_GET['sa']]) ? $_GET['sa'] : 'donate';
        
        $context['page_title'] = $txt['smf2donations_page_title'];
        $context['sub_template'] = 'donation_' . $sa;
        
        call_user_func(array('SMF2Donations', $subactions[$sa]));
    }
    
    /**
     * Display donation form
     */
    public static function donateForm()
    {
        global $context, $modSettings, $user_info, $txt, $scripturl;
        
        isAllowedTo('smf2donations_donate');
        
        $context['donation_paypal_email'] = $modSettings['smf2donations_paypal_email'] ?? '';
        $context['donation_logo_url'] = $modSettings['smf2donations_logo_url'] ?? '';
        
        $context['donations_settings'] = array(
            'paypal_email' => $modSettings['smf2donations_paypal_email'] ?? '',
            'currencies' => explode(',', $modSettings['smf2donations_currencies'] ?? 'USD,EUR,GBP,CAD'),
            'amounts' => explode(',', $modSettings['smf2donations_amounts'] ?? '5,10,20,50,100'),
            'default_amount' => $modSettings['smf2donations_default_amount'] ?? '10',
            'default_currency' => $modSettings['smf2donations_default_currency'] ?? 'USD',
            'notify_url' => $scripturl . '?action=donations;sa=ipn',
            'return_url' => $scripturl . '?action=donations;sa=success',
            'cancel_url' => $scripturl . '?action=donations;sa=cancel',
            'logo_url' => $modSettings['smf2donations_logo_url'] ?? '',
        );
        
        $context['user_id'] = $user_info['id'];
        $context['user_name'] = $user_info['name'];
        
        // Get current goal progress
        $context['goal_progress'] = self::getGoalProgress();
    }
    
    /**
     * Display donation history
     */
    public static function donationHistory()
    {
        global $context, $smcFunc, $user_info;
        
        $context['donations'] = array();
        
        // Get user's donation history if logged in
        if (!empty($user_info['id'])) {
            $request = $smcFunc['db_query']('', '
                SELECT amount, currency_code, date_donated, is_anonymous, transaction_id
                FROM {db_prefix}smf2donations
                WHERE member_id = {int:member_id}
                ORDER BY date_donated DESC
                LIMIT 50',
                array('member_id' => $user_info['id'])
            );
            
            while ($row = $smcFunc['db_fetch_assoc']($request)) {
            $context['donations'][] = $row;
        }
        $smcFunc['db_free_result']($request);
        
        // Pagination info
        $context['page_index'] = constructPageIndex(
            $GLOBALS['scripturl'] . '?action=admin;area=donations_history',
            $start,
            $total_donations,
            $limit
        );
        $context['start'] = $start;
    }
    
    /**
     * Get donation statistics
     */
    private static function getDonationStats()
    {
        global $smcFunc;
        
        $stats = array();
        
        // Total donations
        $request = $smcFunc['db_query']('', '
            SELECT COUNT(*) as total_donations, SUM(amount) as total_amount
            FROM {db_prefix}smf2donations'
        );
        
        if ($row = $smcFunc['db_fetch_assoc']($request)) {
            $stats['total_donations'] = $row['total_donations'];
            $stats['total_amount'] = $row['total_amount'];
        }
        $smcFunc['db_free_result']($request);
        
        // This month
        $current_month = date('Y-m-01');
        $request = $smcFunc['db_query']('', '
            SELECT COUNT(*) as month_donations, SUM(amount) as month_amount
            FROM {db_prefix}smf2donations
            WHERE date_donated >= {int:month_start}',
            array('month_start' => strtotime($current_month))
        );
        
        if ($row = $smcFunc['db_fetch_assoc']($request)) {
            $stats['month_donations'] = $row['month_donations'];
            $stats['month_amount'] = $row['month_amount'];
        }
        $smcFunc['db_free_result']($request);
        
        return $stats;
    }
    
    /**
     * Install database tables
     */
    public static function install()
    {
        global $smcFunc;
        
        // SMF2Donations table
        $smcFunc['db_query']('', '
            CREATE TABLE IF NOT EXISTS {db_prefix}smf2donations (
                id_donation int(10) unsigned NOT NULL AUTO_INCREMENT,
                member_id int(10) unsigned NOT NULL DEFAULT 0,
                amount decimal(10,2) NOT NULL DEFAULT 0.00,
                currency_code varchar(3) NOT NULL DEFAULT "USD",
                transaction_id varchar(100) NOT NULL DEFAULT "",
                payer_email varchar(255) NOT NULL DEFAULT "",
                date_donated int(10) unsigned NOT NULL DEFAULT 0,
                is_anonymous tinyint(1) NOT NULL DEFAULT 0,
                payment_status varchar(50) NOT NULL DEFAULT "",
                PRIMARY KEY (id_donation),
                KEY member_id (member_id),
                KEY transaction_id (transaction_id),
                KEY date_donated (date_donated)
            ) ENGINE=MyISAM'
        );
        
        // Goals table
        $smcFunc['db_query']('', '
            CREATE TABLE IF NOT EXISTS {db_prefix}smf2donations_goals (
                id_goal int(10) unsigned NOT NULL AUTO_INCREMENT,
                month varchar(7) NOT NULL,
                goal_amount decimal(10,2) NOT NULL DEFAULT 0.00,
                amount_raised decimal(10,2) NOT NULL DEFAULT 0.00,
                currency_code varchar(3) NOT NULL DEFAULT "USD",
                PRIMARY KEY (id_goal),
                UNIQUE KEY month (month)
            ) ENGINE=MyISAM'
        );
        
        // Default settings
        updateSettings(array(
            'smf2donations_enable' => 1,
            'smf2donations_currencies' => 'USD,EUR,GBP,CAD,AUD',
            'smf2donations_amounts' => '5,10,20,50,100',
            'smf2donations_default_amount' => '10',
            'smf2donations_default_currency' => 'USD',
            'smf2donations_base_currency' => 'USD',
            'smf2donations_monthly_goal' => 500,
            'smf2donations_show_ticker' => 1,
            'smf2donations_show_progress' => 1,
        ));
    }
    
    /**
     * Uninstall - remove tables and settings
     */
    public static function uninstall()
    {
        global $smcFunc;
        
        $smcFunc['db_query']('', 'DROP TABLE IF EXISTS {db_prefix}smf2donations');
        $smcFunc['db_query']('', 'DROP TABLE IF EXISTS {db_prefix}smf2donations_goals');
        
        // Remove settings
        $settings_to_remove = array(
            'smf2donations_enable', 'smf2donations_paypal_email', 'smf2donations_currencies',
            'smf2donations_amounts', 'smf2donations_default_amount', 'smf2donations_default_currency',
            'smf2donations_monthly_goal', 'smf2donations_base_currency', 'smf2donations_donor_group',
            'smf2donations_thank_you_pm', 'smf2donations_show_ticker', 'smf2donations_show_progress',
            'smf2donations_logo_url'
        );
        
        foreach ($settings_to_remove as $setting) {
            $smcFunc['db_query']('', '
                DELETE FROM {db_prefix}settings WHERE variable = {string:setting}',
                array('setting' => $setting)
            );
        }
    }
}
?> {
                $context['donations'][] = $row;
            }
            $smcFunc['db_free_result']($request);
        }
        
        // Get recent public donations
        $context['recent_donations'] = self::getRecentDonations();
        $context['top_donors'] = self::getTopDonors();
    }
    
    /**
     * Display donation goals
     */
    public static function donationGoals()
    {
        global $context;
        
        $context['goal_progress'] = self::getGoalProgress();
        $context['goals_history'] = self::getGoalsHistory();
    }
    
    /**
     * Donation success page
     */
    public static function donationSuccess()
    {
        global $context, $txt;
        
        $context['page_title'] = $txt['smf2donations_success_title'];
    }
    
    /**
     * Donation cancelled page
     */
    public static function donationCancel()
    {
        global $context, $txt;
        
        $context['page_title'] = $txt['smf2donations_cancelled_title'];
    }
    
    /**
     * PayPal IPN Handler
     */
    public static function ipnHandler()
    {
        global $smcFunc, $modSettings;
        
        // Verify this is from PayPal
        $raw_post_data = file_get_contents('php://input');
        $raw_post_array = explode('&', $raw_post_data);
        $myPost = array();
        
        foreach ($raw_post_array as $keyval) {
            $keyval = explode('=', $keyval);
            if (count($keyval) == 2)
                $myPost[$keyval[0]] = urldecode($keyval[1]);
        }
        
        // Build verification request
        $req = 'cmd=_notify-validate';
        foreach ($myPost as $key => $value) {
            $value = urlencode(stripslashes($value));
            $req .= "&$key=$value";
        }
        
        // Post back to PayPal for verification
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://ipnpb.paypal.com/cgi-bin/webscr');
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $req);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_FORBID_REUSE, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Connection: Close'));
        
        $res = curl_exec($ch);
        curl_close($ch);
        
        if (strcmp($res, "VERIFIED") == 0) {
            self::processVerifiedDonation($_POST);
        }
        
        exit;
    }
    
    /**
     * Process verified donation
     */
    private static function processVerifiedDonation($post_data)
    {
        global $smcFunc, $modSettings;
        
        $payment_status = $post_data['payment_status'] ?? '';
        $payment_amount = floatval($post_data['mc_gross'] ?? 0);
        $payment_currency = $post_data['mc_currency'] ?? '';
        $txn_id = $post_data['txn_id'] ?? '';
        $payer_email = $post_data['payer_email'] ?? '';
        $custom = $post_data['custom'] ?? '';
        
        // Extract member ID from custom field
        $member_id = 0;
        if (preg_match('/^(\d+)_/', $custom, $matches)) {
            $member_id = intval($matches[1]);
        }
        
        // Only process completed payments
        if ($payment_status !== 'Completed')
            return;
            
        // Check if transaction already exists
        $request = $smcFunc['db_query']('', '
            SELECT id_donation FROM {db_prefix}smf2donations
            WHERE transaction_id = {string:txn_id}',
            array('txn_id' => $txn_id)
        );
        
        if ($smcFunc['db_num_rows']($request) > 0) {
            $smcFunc['db_free_result']($request);
            return; // Already processed
        }
        $smcFunc['db_free_result']($request);
        
        // Insert donation record
        $smcFunc['db_insert']('insert',
            '{db_prefix}smf2donations',
            array(
                'member_id' => 'int',
                'amount' => 'float',
                'currency_code' => 'string',
                'transaction_id' => 'string',
                'payer_email' => 'string',
                'date_donated' => 'int',
                'is_anonymous' => 'int',
                'payment_status' => 'string',
            ),
            array(
                $member_id,
                $payment_amount,
                $payment_currency,
                $txn_id,
                $payer_email,
                time(),
                0, // Will be updated based on form data
                $payment_status,
            ),
            array('id_donation')
        );
        
        // Update monthly goal
        self::updateMonthlyGoal($payment_amount, $payment_currency);
        
        // Assign donor group
        if ($member_id > 0 && !empty($modSettings['smf2donations_donor_group'])) {
            self::assignDonorGroup($member_id);
        }
        
        // Send thank you PM
        if ($member_id > 0 && !empty($modSettings['smf2donations_thank_you_pm'])) {
            self::sendThankYouPM($member_id, $payment_amount, $payment_currency);
        }
    }
    
    /**
     * Update monthly goal progress
     */
    private static function updateMonthlyGoal($amount, $currency)
    {
        global $smcFunc, $modSettings;
        
        // Convert to base currency if needed
        $base_currency = $modSettings['smf2donations_base_currency'] ?? 'USD';
        $converted_amount = self::convertCurrency($amount, $currency, $base_currency);
        
        $current_month = date('Y-m');
        
        // Update or insert monthly total
        $smcFunc['db_query']('', '
            INSERT INTO {db_prefix}smf2donations_goals (month, amount_raised, currency_code)
            VALUES ({string:month}, {float:amount}, {string:currency})
            ON DUPLICATE KEY UPDATE amount_raised = amount_raised + {float:amount}',
            array(
                'month' => $current_month,
                'amount' => $converted_amount,
                'currency' => $base_currency,
            )
        );
    }
    
    /**
     * Assign donor to special group
     */
    private static function assignDonorGroup($member_id)
    {
        global $smcFunc, $modSettings;
        
        $donor_group = $modSettings['smf2donations_donor_group'] ?? 0;
        if (empty($donor_group))
            return;
            
        // Get current additional groups
        $request = $smcFunc['db_query']('', '
            SELECT additional_groups FROM {db_prefix}members
            WHERE id_member = {int:member_id}',
            array('member_id' => $member_id)
        );
        
        if ($row = $smcFunc['db_fetch_assoc']($request)) {
            $additional_groups = explode(',', $row['additional_groups']);
            if (!in_array($donor_group, $additional_groups)) {
                $additional_groups[] = $donor_group;
                $additional_groups = implode(',', array_filter($additional_groups));
                
                $smcFunc['db_query']('', '
                    UPDATE {db_prefix}members
                    SET additional_groups = {string:groups}
                    WHERE id_member = {int:member_id}',
                    array(
                        'groups' => $additional_groups,
                        'member_id' => $member_id,
                    )
                );
            }
        }
        $smcFunc['db_free_result']($request);
    }
    
    /**
     * Send thank you PM
     */
    private static function sendThankYouPM($member_id, $amount, $currency)
    {
        global $smcFunc, $modSettings, $txt;
        
        loadLanguage('SMF2Donations');
        
        $pm_subject = sprintf($txt['smf2donations_pm_subject'], $amount, $currency);
        $pm_body = sprintf($txt['smf2donations_pm_body'], $amount, $currency);
        
        // Insert PM
        $smcFunc['db_insert']('insert',
            '{db_prefix}personal_messages',
            array(
                'id_pm_head' => 'int',
                'id_member_from' => 'int',
                'deleted_by_sender' => 'int',
                'from_name' => 'string-255',
                'msgtime' => 'int',
                'subject' => 'string-255',
                'body' => 'text',
            ),
            array(
                0, // Will be updated
                0, // System message
                0,
                'System',
                time(),
                $pm_subject,
                $pm_body,
            ),
            array('id_pm')
        );
        
        $pm_id = $smcFunc['db_insert_id']('{db_prefix}personal_messages', 'id_pm');
        
        // Update PM head
        $smcFunc['db_query']('', '
            UPDATE {db_prefix}personal_messages
            SET id_pm_head = {int:pm_id}
            WHERE id_pm = {int:pm_id}',
            array('pm_id' => $pm_id)
        );
        
        // Insert recipient
        $smcFunc['db_insert']('insert',
            '{db_prefix}pm_recipients',
            array(
                'id_pm' => 'int',
                'id_member' => 'int',
                'labels' => 'string',
                'bcc' => 'int',
                'is_new' => 'int',
            ),
            array(
                $pm_id,
                $member_id,
                '-1',
                0,
                1,
            ),
            array()
        );
    }
    
    /**
     * Get donation ticker data
     */
    private static function getDonationTicker()
    {
        global $smcFunc;
        
        $ticker = array();
        
        $request = $smcFunc['db_query']('', '
            SELECT d.amount, d.currency_code, d.date_donated, m.real_name
            FROM {db_prefix}smf2donations AS d
            LEFT JOIN {db_prefix}members AS m ON (d.member_id = m.id_member)
            WHERE d.is_anonymous = 0
            ORDER BY d.date_donated DESC
            LIMIT 10'
        );
        
        while ($row = $smcFunc['db_fetch_assoc']($request)) {
            $ticker[] = $row;
        }
        $smcFunc['db_free_result']($request);
        
        return $ticker;
    }
    
    /**
     * Get goal progress
     */
    private static function getGoalProgress()
    {
        global $smcFunc, $modSettings;
        
        $current_month = date('Y-m');
        $goal_amount = floatval($modSettings['smf2donations_monthly_goal'] ?? 0);
        $base_currency = $modSettings['smf2donations_base_currency'] ?? 'USD';
        
        $request = $smcFunc['db_query']('', '
            SELECT amount_raised FROM {db_prefix}smf2donations_goals
            WHERE month = {string:month}',
            array('month' => $current_month)
        );
        
        $raised = 0;
        if ($row = $smcFunc['db_fetch_assoc']($request)) {
            $raised = floatval($row['amount_raised']);
        }
        $smcFunc['db_free_result']($request);
        
        $percentage = $goal_amount > 0 ? min(100, ($raised / $goal_amount) * 100) : 0;
        
        return array(
            'goal' => $goal_amount,
            'raised' => $raised,
            'percentage' => $percentage,
            'currency' => $base_currency,
            'month' => date('F Y'),
        );
    }
    
    /**
     * Get recent donations
     */
    private static function getRecentDonations($limit = 20)
    {
        global $smcFunc;
        
        $donations = array();
        
        $request = $smcFunc['db_query']('', '
            SELECT d.amount, d.currency_code, d.date_donated, d.is_anonymous, m.real_name
            FROM {db_prefix}smf2donations AS d
            LEFT JOIN {db_prefix}members AS m ON (d.member_id = m.id_member)
            ORDER BY d.date_donated DESC
            LIMIT {int:limit}',
            array('limit' => $limit)
        );
        
        while ($row = $smcFunc['db_fetch_assoc']($request)) {
            $donations[] = $row;
        }
        $smcFunc['db_free_result']($request);
        
        return $donations;
    }
    
    /**
     * Get top donors
     */
    private static function getTopDonors($limit = 10)
    {
        global $smcFunc;
        
        $donors = array();
        
        $request = $smcFunc['db_query']('', '
            SELECT SUM(d.amount) as total_donated, d.currency_code, m.real_name
            FROM {db_prefix}smf2donations AS d
            LEFT JOIN {db_prefix}members AS m ON (d.member_id = m.id_member)
            WHERE d.is_anonymous = 0 AND d.member_id > 0
            GROUP BY d.member_id
            ORDER BY total_donated DESC
            LIMIT {int:limit}',
            array('limit' => $limit)
        );
        
        while ($row = $smcFunc['db_fetch_assoc']($request)) {
            $donors[] = $row;
        }
        $smcFunc['db_free_result']($request);
        
        return $donors;
    }
    
    /**
     * Get goals history
     */
    private static function getGoalsHistory($months = 12)
    {
        global $smcFunc;
        
        $history = array();
        
        $request = $smcFunc['db_query']('', '
            SELECT month, amount_raised, goal_amount, currency_code
            FROM {db_prefix}smf2donations_goals
            ORDER BY month DESC
            LIMIT {int:months}',
            array('months' => $months)
        );
        
        while ($row = $smcFunc['db_fetch_assoc']($request)) {
            $history[] = $row;
        }
        $smcFunc['db_free_result']($request);
        
        return $history;
    }
    
    /**
     * Convert currency (basic implementation)
     */
    private static function convertCurrency($amount, $from, $to)
    {
        if ($from === $to)
            return $amount;
            
        // In a real implementation, you'd use an exchange rate API
        // For now, return the original amount
        return $amount;
    }
    
    /**
     * Admin Dashboard
     */
    public static function adminDashboard()
    {
        global $context, $txt, $smcFunc;
        
        loadTemplate('SMF2DonationsAdmin');
        $context['sub_template'] = 'smf2donations_dashboard';
        $context['page_title'] = $txt['smf2donations_admin_dashboard'];
        
        // Get statistics
        $context['stats'] = self::getDonationStats();
        $context['recent_donations'] = self::getRecentDonations(50);
        $context['goal_progress'] = self::getGoalProgress();
    }
    
    /**
     * Admin Settings
     */
    public static function adminSettings()
    {
        global $context, $txt, $modSettings, $smcFunc;
        
        loadTemplate('SMF2DonationsAdmin');
        $context['sub_template'] = 'smf2donations_settings';
        $context['page_title'] = $txt['smf2donations_admin_settings'];
        
        if (isset($_POST['save_settings'])) {
            checkSession();
            
            $settings = array(
                'smf2donations_enable' => !empty($_POST['smf2donations_enable']),
                'smf2donations_paypal_email' => $_POST['smf2donations_paypal_email'] ?? '',
                'smf2donations_currencies' => $_POST['smf2donations_currencies'] ?? 'USD',
                'smf2donations_amounts' => $_POST['smf2donations_amounts'] ?? '5,10,20,50',
                'smf2donations_default_amount' => $_POST['smf2donations_default_amount'] ?? '10',
                'smf2donations_default_currency' => $_POST['smf2donations_default_currency'] ?? 'USD',
                'smf2donations_monthly_goal' => floatval($_POST['smf2donations_monthly_goal'] ?? 0),
                'smf2donations_base_currency' => $_POST['smf2donations_base_currency'] ?? 'USD',
                'smf2donations_donor_group' => intval($_POST['smf2donations_donor_group'] ?? 0),
                'smf2donations_thank_you_pm' => !empty($_POST['smf2donations_thank_you_pm']),
                'smf2donations_show_ticker' => !empty($_POST['smf2donations_show_ticker']),
                'smf2donations_show_progress' => !empty($_POST['smf2donations_show_progress']),
                'smf2donations_logo_url' => $_POST['smf2donations_logo_url'] ?? '',
            );
            
            foreach ($settings as $setting => $value) {
                updateSettings(array($setting => $value));
            }
            
            redirectexit('action=admin;area=donations_settings;saved');
        }
        
        $context['saved'] = isset($_GET['saved']);
    }
    
    /**
     * Admin Goals Management
     */
    public static function adminGoals()
    {
        global $context, $txt, $smcFunc;
        
        loadTemplate('SMF2DonationsAdmin');
        $context['sub_template'] = 'smf2donations_goals';
        $context['page_title'] = $txt['smf2donations_admin_goals'];
        
        if (isset($_POST['update_goal'])) {
            checkSession();
            
            $month = $_POST['goal_month'] ?? date('Y-m');
            $amount = floatval($_POST['goal_amount'] ?? 0);
            $currency = $_POST['goal_currency'] ?? 'USD';
            
            $smcFunc['db_query']('', '
                INSERT INTO {db_prefix}smf2donations_goals (month, goal_amount, currency_code)
                VALUES ({string:month}, {float:amount}, {string:currency})
                ON DUPLICATE KEY UPDATE goal_amount = {float:amount}',
                array(
                    'month' => $month,
                    'amount' => $amount,
                    'currency' => $currency,
                )
            );
            
            redirectexit('action=admin;area=donations_goals;updated');
        }
        
        $context['goals_history'] = self::getGoalsHistory(24);
        $context['updated'] = isset($_GET['updated']);
    }
    
    /**
     * Admin History
     */
    public static function adminHistory()
    {
        global $context, $txt, $smcFunc;
        
        loadTemplate('SMF2DonationsAdmin');
        $context['sub_template'] = 'smf2donations_history';
        $context['page_title'] = $txt['smf2donations_admin_history'];
        
        // Pagination
        $start = isset($_GET['start']) ? intval($_GET['start']) : 0;
        $limit = 50;
        
        // Get total count
        $request = $smcFunc['db_query']('', '
            SELECT COUNT(*) FROM {db_prefix}smf2donations'
        );
        list($total_donations) = $smcFunc['db_fetch_row']($request);
        $smcFunc['db_free_result']($request);
        
        // Get donations
        $context['donations'] = array();
        $request = $smcFunc['db_query']('', '
            SELECT d.*, m.real_name
            FROM {db_prefix}smf2donations AS d
            LEFT JOIN {db_prefix}members AS m ON (d.member_id = m.id_member)
            ORDER BY d.date_donated DESC
            LIMIT {int:start}, {int:limit}',
            array('start' => $start, 'limit' => $limit)
        );
        
        while ($row = $smcFunc['db_fetch_assoc']($request))