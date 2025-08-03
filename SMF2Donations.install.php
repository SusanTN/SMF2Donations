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
 * SMF2Donations - Installation Script
 */

// Prevent direct access
if (!defined('SMF')) {
    die('Direct access not allowed.');
}

// Install SMF2Donations tables and data
function smf2donations_install() {
    global $smcFunc, $db_prefix;
    
    // Create donations table
    $smcFunc['db_query']('', "
        CREATE TABLE IF NOT EXISTS {$db_prefix}smf2donations (
            id_donation int(10) unsigned NOT NULL AUTO_INCREMENT,
            member_id int(10) unsigned NOT NULL DEFAULT 0,
            amount decimal(10,2) NOT NULL DEFAULT 0.00,
            currency_code varchar(3) NOT NULL DEFAULT 'USD',
            transaction_id varchar(100) NOT NULL DEFAULT '',
            payer_email varchar(255) NOT NULL DEFAULT '',
            date_donated int(10) unsigned NOT NULL DEFAULT 0,
            is_anonymous tinyint(1) NOT NULL DEFAULT 0,
            payment_status varchar(50) NOT NULL DEFAULT '',
            PRIMARY KEY (id_donation),
            KEY member_id (member_id),
            KEY transaction_id (transaction_id),
            KEY date_donated (date_donated)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci"
    );
    
    // Create donation goals table
    $smcFunc['db_query']('', "
        CREATE TABLE IF NOT EXISTS {$db_prefix}smf2donations_goals (
            id_goal int(10) unsigned NOT NULL AUTO_INCREMENT,
            month varchar(7) NOT NULL,
            goal_amount decimal(10,2) NOT NULL DEFAULT 0.00,
            amount_raised decimal(10,2) NOT NULL DEFAULT 0.00,
            currency_code varchar(3) NOT NULL DEFAULT 'USD',
            PRIMARY KEY (id_goal),
            UNIQUE KEY month (month)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci"
    );
    
    // Add default settings
    updateSettings(array(
        'smf2donations_enable' => '1',
        'smf2donations_paypal_email' => '',
        'smf2donations_currencies' => 'USD,EUR,GBP,CAD',
        'smf2donations_amounts' => '5,10,20,50,100',
        'smf2donations_default_amount' => '10',
        'smf2donations_default_currency' => 'USD',
        'smf2donations_monthly_goal' => '500',
        'smf2donations_base_currency' => 'USD',
        'smf2donations_donor_group' => '0',
        'smf2donations_thank_you_pm' => '1',
        'smf2donations_show_ticker' => '1',
        'smf2donations_show_progress' => '1',
        'smf2donations_logo_url' => '',
    ));
    
    // Add permissions to admin group
    $request = $smcFunc['db_query']('', '
        SELECT id_group FROM {db_prefix}membergroups
        WHERE group_name = {string:admin_group}
        LIMIT 1',
        array(
            'admin_group' => 'Administrator',
        )
    );
    
    if ($smcFunc['db_num_rows']($request) > 0) {
        $row = $smcFunc['db_fetch_assoc']($request);
        $admin_group = $row['id_group'];
        
        // Add admin permissions
        $smcFunc['db_insert']('ignore',
            '{db_prefix}permissions',
            array('id_group' => 'int', 'permission' => 'string'),
            array(
                array($admin_group, 'smf2donations_manage'),
                array($admin_group, 'smf2donations_view'),
                array(-1, 'smf2donations_donate'), // Everyone can donate
            ),
            array('id_group', 'permission')
        );
    }
    $smcFunc['db_free_result']($request);
    
    // Create current month goal if none exists
    $current_month = date('Y-m');
    $request = $smcFunc['db_query']('', '
        SELECT id_goal FROM {db_prefix}smf2donations_goals
        WHERE month = {string:month}
        LIMIT 1',
        array(
            'month' => $current_month,
        )
    );
    
    if ($smcFunc['db_num_rows']($request) == 0) {
        $smcFunc['db_insert']('',
            '{db_prefix}smf2donations_goals',
            array(
                'month' => 'string',
                'goal_amount' => 'float',
                'amount_raised' => 'float',
                'currency_code' => 'string',
            ),
            array(
                $current_month,
                500.00,
                0.00,
                'USD',
            ),
            array('id_goal')
        );
    }
    $smcFunc['db_free_result']($request);
    
    return true;
}

// Run installation
if (function_exists('smf2donations_install')) {
    smf2donations_install();
}

?>