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
 * SMF2Donations - Data Importer (Admin Interface)
 */

// Prevent direct access
if (!defined('SMF')) {
    die('Direct access not allowed.');
}

/**
 * Admin Import Interface
 */
function smf2donations_admin_import()
{
    global $context, $txt, $scripturl, $sourcedir;
    
    // Check permissions
    isAllowedTo('smf2donations_manage');
    
    $context['page_title'] = $txt['smf2donations_admin_import'] ?? 'Import Legacy Donations';
    $context['sub_template'] = 'smf2donations_import';
    
    // Initialize context variables
    $context['import_stats'] = null;
    $context['import_complete'] = false;
    $context['source_table_exists'] = false;
    $context['preview_data'] = array();
    
    // Check if source table exists
    $context['source_table_exists'] = checkSourceTable();
    
    // Handle different actions
    if (isset($_GET['sa'])) {
        switch ($_GET['sa']) {
            case 'preview':
                if ($context['source_table_exists']) {
                    $context['preview_data'] = getPreviewData();
                }
                break;
                
            case 'import':
                if (isset($_POST['confirm_import']) && checkSession()) {
                    $context['import_stats'] = runImport();
                    $context['import_complete'] = true;
                }
                break;
        }
    }
    
    // Get statistics about existing data
    $context['existing_stats'] = getExistingStats();
}

/**
 * Check if source table exists and get basic info
 */
function checkSourceTable()
{
    global $smcFunc, $db_prefix, $context;
    
    $tables = $smcFunc['db_list_tables']();
    $source_exists = false;
    
    foreach ($tables as $table) {
        if ($table == $db_prefix . 'treas_donations') {
            $source_exists = true;
            break;
        }
    }
    
    if ($source_exists) {
        // Get count of records in source table
        $request = $smcFunc['db_query']('', '
            SELECT COUNT(*) as total FROM {db_prefix}treas_donations'
        );
        $row = $smcFunc['db_fetch_assoc']($request);
        $context['source_record_count'] = $row['total'];
        $smcFunc['db_free_result']($request);
        
        // Get date range
        $request = $smcFunc['db_query']('', '
            SELECT 
                MIN(payment_date) as earliest,
                MAX(payment_date) as latest
            FROM {db_prefix}treas_donations
            WHERE payment_date > 0'
        );
        if ($smcFunc['db_num_rows']($request) > 0) {
            $row = $smcFunc['db_fetch_assoc']($request);
            $context['source_date_range'] = array(
                'earliest' => $row['earliest'],
                'latest' => $row['latest']
            );
        }
        $smcFunc['db_free_result']($request);
    }
    
    return $source_exists;
}

/**
 * Get preview of data to be imported
 */
function getPreviewData()
{
    global $smcFunc;
    
    $preview = array();
    
    $request = $smcFunc['db_query']('', '
        SELECT 
            id, user_id, txn_id, mc_gross, mc_currency, 
            payment_status, payment_date, payer_email,
            first_name, last_name
        FROM {db_prefix}treas_donations
        ORDER BY payment_date DESC
        LIMIT 10'
    );
    
    while ($row = $smcFunc['db_fetch_assoc']($request)) {
        $preview[] = array(
            'id' => $row['id'],
            'user_id' => $row['user_id'],
            'txn_id' => $row['txn_id'],
            'amount' => $row['mc_gross'],
            'currency' => $row['mc_currency'],
            'status' => $row['payment_status'],
            'date' => $row['payment_date'],
            'email' => $row['payer_email'],
            'name' => trim($row['first_name'] . ' ' . $row['last_name'])
        );
    }
    $smcFunc['db_free_result']($request);
    
    return $preview;
}

/**
 * Get statistics about existing SMF2Donations data
 */
function getExistingStats()
{
    global $smcFunc;
    
    $stats = array(
        'total_donations' => 0,
        'total_amount' => 0,
        'unique_txns' => 0
    );
    
    // Check if destination table exists
    $tables = $smcFunc['db_list_tables']();
    $dest_exists = false;
    
    foreach ($tables as $table) {
        if ($table == $GLOBALS['db_prefix'] . 'smf2donations') {
            $dest_exists = true;
            break;
        }
    }
    
    if ($dest_exists) {
        $request = $smcFunc['db_query']('', '
            SELECT 
                COUNT(*) as total_donations,
                SUM(amount) as total_amount,
                COUNT(DISTINCT transaction_id) as unique_txns
            FROM {db_prefix}smf2donations'
        );
        
        if ($smcFunc['db_num_rows']($request) > 0) {
            $stats = $smcFunc['db_fetch_assoc']($request);
        }
        $smcFunc['db_free_result']($request);
    }
    
    return $stats;
}

/**
 * Run the actual import process
 */
function runImport()
{
    global $smcFunc, $db_prefix;
    
    $import_stats = array(
        'total_found' => 0,
        'imported' => 0,
        'skipped' => 0,
        'errors' => 0,
        'error_messages' => array()
    );
    
    // Get existing transaction IDs to avoid duplicates
    $existing_txns = array();
    $request = $smcFunc['db_query']('', '
        SELECT transaction_id FROM {db_prefix}smf2donations
        WHERE transaction_id != {string:empty}',
        array('empty' => '')
    );
    while ($row = $smcFunc['db_fetch_assoc']($request)) {
        $existing_txns[] = $row['transaction_id'];
    }
    $smcFunc['db_free_result']($request);
    
    // Get all donation records from source table
    $request = $smcFunc['db_query']('', '
        SELECT * FROM {db_prefix}treas_donations
        ORDER BY payment_date ASC'
    );
    
    $import_stats['total_found'] = $smcFunc['db_num_rows']($request);
    
    while ($row = $smcFunc['db_fetch_assoc']($request)) {
        // Skip if transaction ID already exists
        if (!empty($row['txn_id']) && in_array($row['txn_id'], $existing_txns)) {
            $import_stats['skipped']++;
            continue;
        }
        
        // Map and validate data
        $donation_data = mapTreasuryData($row);
        
        if ($donation_data === false) {
            $import_stats['errors']++;
            $import_stats['error_messages'][] = 'Invalid data for record ID: ' . $row['id'];
            continue;
        }
        
        // Insert into SMF2Donations table
        try {
            $smcFunc['db_insert']('',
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
                    $donation_data['member_id'],
                    $donation_data['amount'],
                    $donation_data['currency_code'],
                    $donation_data['transaction_id'],
                    $donation_data['payer_email'],
                    $donation_data['date_donated'],
                    $donation_data['is_anonymous'],
                    $donation_data['payment_status'],
                ),
                array('id_donation')
            );
            
            $import_stats['imported']++;
            
        } catch (Exception $e) {
            $import_stats['errors']++;
            $import_stats['error_messages'][] = 'Database error for record ID ' . $row['id'] . ': ' . $e->getMessage();
        }
    }
    
    $smcFunc['db_free_result']($request);
    
    // Update donation goals if we imported data
    if ($import_stats['imported'] > 0) {
        updateMonthlyGoals();
    }
    
    return $import_stats;
}

/**
 * Map treasury donation data to SMF2Donations format
 */
function mapTreasuryData($row) {
    global $smcFunc;
    
    // Validate required fields
    if (empty($row['mc_gross']) || $row['mc_gross'] == '0') {
        return false;
    }
    
    // Map member ID - try to match by user_id first, then by email
    $member_id = 0;
    if (!empty($row['user_id']) && $row['user_id'] > 0) {
        $member_id = (int)$row['user_id'];
    } elseif (!empty($row['payer_email'])) {
        // Try to find member by email
        $request = $smcFunc['db_query']('', '
            SELECT id_member FROM {db_prefix}members
            WHERE email_address = {string:email}
            LIMIT 1',
            array('email' => $row['payer_email'])
        );
        if ($smcFunc['db_num_rows']($request) > 0) {
            $member_row = $smcFunc['db_fetch_assoc']($request);
            $member_id = $member_row['id_member'];
        }
        $smcFunc['db_free_result']($request);
    }
    
    // Clean and validate amount
    $amount = floatval(str_replace(',', '', $row['mc_gross']));
    if ($amount <= 0) {
        return false;
    }
    
    // Clean currency code
    $currency_code = !empty($row['mc_currency']) ? strtoupper(substr($row['mc_currency'], 0, 3)) : 'USD';
    if ($currency_code == '0') {
        $currency_code = 'USD';
    }
    
    // Transaction ID
    $transaction_id = !empty($row['txn_id']) ? substr($row['txn_id'], 0, 100) : '';
    if ($transaction_id == '0') {
        $transaction_id = 'IMPORT_' . $row['id'] . '_' . time();
    }
    
    // Payer email
    $payer_email = !empty($row['payer_email']) ? substr($row['payer_email'], 0, 255) : '';
    if ($payer_email == '0') {
        $payer_email = '';
    }
    
    // Date - handle both timestamp and current_timestamp() default
    $date_donated = 0;
    if (!empty($row['payment_date']) && is_numeric($row['payment_date'])) {
        $date_donated = (int)$row['payment_date'];
    } else {
        $date_donated = time(); // Use current time if date is invalid
    }
    
    // Anonymous check - if no member found or member_id is 0
    $is_anonymous = ($member_id == 0) ? 1 : 0;
    
    // Payment status
    $payment_status = !empty($row['payment_status']) ? $row['payment_status'] : 'Completed';
    if ($payment_status == '0') {
        $payment_status = 'Completed';
    }
    
    return array(
        'member_id' => $member_id,
        'amount' => $amount,
        'currency_code' => $currency_code,
        'transaction_id' => $transaction_id,
        'payer_email' => $payer_email,
        'date_donated' => $date_donated,
        'is_anonymous' => $is_anonymous,
        'payment_status' => $payment_status,
    );
}

/**
 * Update monthly goals with imported donation amounts
 */
function updateMonthlyGoals() {
    global $smcFunc;
    
    // Get all donations grouped by month
    $request = $smcFunc['db_query']('', '
        SELECT 
            DATE_FORMAT(FROM_UNIXTIME(date_donated), "%Y-%m") as month,
            SUM(amount) as total_amount,
            currency_code
        FROM {db_prefix}smf2donations
        WHERE payment_status IN ("Completed", "completed", "Pending", "pending")
        GROUP BY month, currency_code
        ORDER BY month ASC'
    );
    
    while ($row = $smcFunc['db_fetch_assoc']($request)) {
        // Check if goal exists for this month
        $goal_request = $smcFunc['db_query']('', '
            SELECT id_goal, amount_raised FROM {db_prefix}smf2donations_goals
            WHERE month = {string:month} AND currency_code = {string:currency}',
            array(
                'month' => $row['month'],
                'currency' => $row['currency_code']
            )
        );
        
        if ($smcFunc['db_num_rows']($goal_request) > 0) {
            // Update existing goal
            $smcFunc['db_query']('', '
                UPDATE {db_prefix}smf2donations_goals
                SET amount_raised = {float:amount}
                WHERE month = {string:month} AND currency_code = {string:currency}',
                array(
                    'amount' => $row['total_amount'],
                    'month' => $row['month'],
                    'currency' => $row['currency_code']
                )
            );
        } else {
            // Create new goal
            $smcFunc['db_insert']('',
                '{db_prefix}smf2donations_goals',
                array(
                    'month' => 'string',
                    'goal_amount' => 'float',
                    'amount_raised' => 'float',
                    'currency_code' => 'string',
                ),
                array(
                    $row['month'],
                    500.00, // Default goal amount
                    $row['total_amount'],
                    $row['currency_code'],
                ),
                array('id_goal')
            );
        }
        $smcFunc['db_free_result']($goal_request);
    }
    $smcFunc['db_free_result']($request);
}

?>

/**
 * Map treasury donation data to SMF2Donations format
 */
function mapTreasuryData($row) {
    global $smcFunc;
    
    // Validate required fields
    if (empty($row['mc_gross']) || $row['mc_gross'] == '0') {
        return false;
    }
    
    // Map member ID - try to match by user_id first, then by email
    $member_id = 0;
    if (!empty($row['user_id']) && $row['user_id'] > 0) {
        $member_id = (int)$row['user_id'];
    } elseif (!empty($row['payer_email'])) {
        // Try to find member by email
        $request = $smcFunc['db_query']('', '
            SELECT id_member FROM {db_prefix}members
            WHERE email_address = {string:email}
            LIMIT 1',
            array('email' => $row['payer_email'])
        );
        if ($smcFunc['db_num_rows']($request) > 0) {
            $member_row = $smcFunc['db_fetch_assoc']($request);
            $member_id = $member_row['id_member'];
        }
        $smcFunc['db_free_result']($request);
    }
    
    // Clean and validate amount
    $amount = floatval(str_replace(',', '', $row['mc_gross']));
    if ($amount <= 0) {
        return false;
    }
    
    // Clean currency code
    $currency_code = !empty($row['mc_currency']) ? strtoupper(substr($row['mc_currency'], 0, 3)) : 'USD';
    if ($currency_code == '0') {
        $currency_code = 'USD';
    }
    
    // Transaction ID
    $transaction_id = !empty($row['txn_id']) ? substr($row['txn_id'], 0, 100) : '';
    if ($transaction_id == '0') {
        $transaction_id = 'IMPORT_' . $row['id'] . '_' . time();
    }
    
    // Payer email
    $payer_email = !empty($row['payer_email']) ? substr($row['payer_email'], 0, 255) : '';
    if ($payer_email == '0') {
        $payer_email = '';
    }
    
    // Date - handle both timestamp and current_timestamp() default
    $date_donated = 0;
    if (!empty($row['payment_date']) && is_numeric($row['payment_date'])) {
        $date_donated = (int)$row['payment_date'];
    } else {
        $date_donated = time(); // Use current time if date is invalid
    }
    
    // Anonymous check - if no member found or member_id is 0
    $is_anonymous = ($member_id == 0) ? 1 : 0;
    
    // Payment status
    $payment_status = !empty($row['payment_status']) ? $row['payment_status'] : 'Completed';
    if ($payment_status == '0') {
        $payment_status = 'Completed';
    }
    
    return array(
        'member_id' => $member_id,
        'amount' => $amount,
        'currency_code' => $currency_code,
        'transaction_id' => $transaction_id,
        'payer_email' => $payer_email,
        'date_donated' => $date_donated,
        'is_anonymous' => $is_anonymous,
        'payment_status' => $payment_status,
    );
}

/**
 * Update monthly goals with imported donation amounts
 */
function updateMonthlyGoals() {
    global $smcFunc;
    
    // Get all donations grouped by month
    $request = $smcFunc['db_query']('', '
        SELECT 
            DATE_FORMAT(FROM_UNIXTIME(date_donated), "%Y-%m") as month,
            SUM(amount) as total_amount,
            currency_code
        FROM {db_prefix}smf2donations
        WHERE payment_status IN ("Completed", "completed", "Pending", "pending")
        GROUP BY month, currency_code
        ORDER BY month ASC'
    );
    
    while ($row = $smcFunc['db_fetch_assoc']($request)) {
        // Check if goal exists for this month
        $goal_request = $smcFunc['db_query']('', '
            SELECT id_goal, amount_raised FROM {db_prefix}smf2donations_goals
            WHERE month = {string:month} AND currency_code = {string:currency}',
            array(
                'month' => $row['month'],
                'currency' => $row['currency_code']
            )
        );
        
        if ($smcFunc['db_num_rows']($goal_request) > 0) {
            // Update existing goal
            $smcFunc['db_query']('', '
                UPDATE {db_prefix}smf2donations_goals
                SET amount_raised = {float:amount}
                WHERE month = {string:month} AND currency_code = {string:currency}',
                array(
                    'amount' => $row['total_amount'],
                    'month' => $row['month'],
                    'currency' => $row['currency_code']
                )
            );
        } else {
            // Create new goal
            $smcFunc['db_insert']('',
                '{db_prefix}smf2donations_goals',
                array(
                    'month' => 'string',
                    'goal_amount' => 'float',
                    'amount_raised' => 'float',
                    'currency_code' => 'string',
                ),
                array(
                    $row['month'],
                    500.00, // Default goal amount
                    $row['total_amount'],
                    $row['currency_code'],
                ),
                array('id_goal')
            );
        }
        $smcFunc['db_free_result']($goal_request);
    }
    $smcFunc['db_free_result']($request);
}

// Auto-run import if this file is executed directly during package installation
if (basename($_SERVER['SCRIPT_NAME']) == 'SMF2Donations.importer.php') {
    smf2donations_import_data();
}

?>