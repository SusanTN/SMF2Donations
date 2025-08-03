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
 * SMF2Donations - Uninstallation Script
 */

// Prevent direct access
if (!defined('SMF')) {
    die('Direct access not allowed.');
}

// Uninstall SMF2Donations
function smf2donations_uninstall() {
    global $smcFunc, $db_prefix;
    
    // Remove settings
    $settings_to_remove = array(
        'smf2donations_enable',
        'smf2donations_paypal_email',
        'smf2donations_currencies',
        'smf2donations_amounts',
        'smf2donations_default_amount',
        'smf2donations_default_currency',
        'smf2donations_monthly_goal',
        'smf2donations_base_currency',
        'smf2donations_donor_group',
        'smf2donations_thank_you_pm',
        'smf2donations_show_ticker',
        'smf2donations_show_progress',
        'smf2donations_logo_url',
    );
    
    // Remove settings from database
    foreach ($settings_to_remove as $setting) {
        $smcFunc['db_query']('', '
            DELETE FROM {db_prefix}settings
            WHERE variable = {string:setting}',
            array(
                'setting' => $setting,
            )
        );
    }
    
    // Remove permissions
    $smcFunc['db_query']('', '
        DELETE FROM {db_prefix}permissions
        WHERE permission LIKE {string:permission_pattern}',
        array(
            'permission_pattern' => 'smf2donations_%',
        )
    );
    
    // Optional: Remove tables (uncomment if you want to remove all data)
    // WARNING: This will permanently delete all donation data!
    /*
    $smcFunc['db_query']('', 'DROP TABLE IF EXISTS {db_prefix}smf2donations');
    $smcFunc['db_query']('', 'DROP TABLE IF EXISTS {db_prefix}smf2donations_goals');
    */
    
    // Note: Tables are left intact by default to preserve donation history
    // If you want to completely remove all data, uncomment the DROP TABLE statements above
    
    return true;
}

// Run uninstallation
if (function_exists('smf2donations_uninstall')) {
    smf2donations_uninstall();
}

?>